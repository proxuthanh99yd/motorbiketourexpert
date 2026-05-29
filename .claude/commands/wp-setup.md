# WP Setup

## Overview

After `/figma-plan` + `/figma-build` have produced theme code, this command automates WordPress setup: creates the WP page, registers ACF field groups, uploads assets to Media Library, and adds the page to navigation menus — all via MCP.

## Usage

```
/wp-setup                     # Auto-detect most recent PLAN.md
/wp-setup [page-name]         # Specific page (e.g., front-page, about-us)
```

## Instructions

### Step 0 — Load Plan & Scan Code

#### 0a. Find the plan

If `page-name` is provided:
- Read `template-parts/{pageName}/PLAN.md`

If not provided:
- Glob `template-parts/*/PLAN.md` and pick the most recently modified one
- Extract `pageName` from the path

If no PLAN.md found → tell user to run `/figma-plan` first.

#### 0b. Extract page info from PLAN.md

From the plan, extract:
- **Page Name** (human-readable title, from the `## Plan: {Page Name}` header)
- **Page slug** (kebab-case `pageName`)
- **Template file** — `page-{pageName}.php` (verify it exists in theme root)
- **Viewport** — desktop or mobile

Read `page-{pageName}.php` to confirm the `Template Name:` header exists. Extract the template name string.

#### 0c. Extract text content from PLAN.md

Parse the `### Text Content` section in PLAN.md. This contains the real text from Figma design in YAML format:

```yaml
section-hero:
  title: "Chào mừng đến với Bệnh viện Đồng Tam"
  subtitle: "Hơn 20 năm kinh nghiệm chăm sóc sức khỏe"
  button: { title: "Đặt lịch khám", url: "#" }
  image: d-hero-banner.webp
```

Store this as the **content map** — it will be used in Step 5 to populate ACF field values with real text instead of placeholders.

If `### Text Content` section is missing in PLAN.md, fall back to extracting text from PHP template code (look for hardcoded strings, esc_html() calls).

#### 0d. Scan PHP templates for ACF fields

Grep all PHP files in `template-parts/{pageName}/` for ACF field usage:

```bash
grep -roh "get_field('[^']*')" template-parts/{pageName}/ | sort -u
```

This gives a list like:
```
get_field('banner')
get_field('services')
get_field('about_section')
```

These are the **top-level field names** that need ACF field groups.

#### 0e. Analyze field types from code context

For each top-level field, grep for how it's used to determine the field type:

| Code Pattern | ACF Field Type |
|---|---|
| `$field['title']` or `$field['text']` | **group** containing text sub-fields |
| `$field['image']` or `$field['ID']` or `wp_get_attachment_image($field)` | **image** (return format: array) |
| `$field['url']` + `$field['title']` together | **link** |
| `foreach ($field as $item)` | **repeater** |
| `$field` used directly as string (esc_html, echo) | **text** or **textarea** |
| `$field` used in `esc_url()` | **url** |
| `$field` used as boolean/condition | **true_false** |

Build a field structure map:
```
banner (group)
  ├── title (text)
  ├── subtitle (textarea)
  ├── image (image)
  └── button (link)
services (repeater)
  ├── icon (image)
  ├── title (text)
  └── description (textarea)
```

#### 0f. Scan for image assets

List all image files in the page's asset directory:

```bash
ls assets/images/{pageName}/
```

This includes all images (`d-*.webp`, `m-*.webp`) and icons (`ic-*.svg`).

#### 0g. Get site URL

```
mcp__wordpress__my-site-get-option({ key: "siteurl" })
```

Store the site URL for building asset URLs.

---

### Step 1 — Idempotent Check (page + ACF group)

#### 1a. Page check

```
mcp__wordpress__my-site-list-posts({
  post_type: "page",
  status: "any",
  per_page: 100
})
```

Search results for a page with the same template (`page-{pageName}.php`). If found:
- Report: "Page already exists (ID: {id}, status: {status}). Skipping page creation."
- Use the existing `post_id` for subsequent steps
- Ask user: "Page '{title}' already exists. Update ACF fields and assets? [Y/n]"

#### 1b. ACF field group check

```
mcp__wordpress__my-site-list-posts({
  post_type: "acf-field-group",
  status: "any",
  per_page: 100,
  search: "{Page Name}"
})
```

For each returned field group, fetch its location config and check if any location row contains `{ param: "page_template", operator: "==", value: "page-{pageName}.php" }`.

- If a matching group is found → record `existing_group_key` (the `_acf_*` post key or the group's ACF key, whichever the MCP returns). **Update mode** in Step 2: pass this same key so ACF updates in place.
- If no matching group found → **create mode**: use `group_{pageName}` as the new key.

Report: "ACF group {existing | new}: {group_key}".

---

### Step 2 — Register ACF Field Group

Using the field structure map from Step 0d **and** the key resolved in Step 1b, register the ACF field group via the custom MCP ability.

```
mcp__wordpress__my-site-register-acf-field-group({
  key: "{existing_group_key OR group_{pageName}}",
  title: "{Page Name} Fields",
  fields: [ ... field definitions ... ],
  location: [
    [{ param: "page_template", operator: "==", value: "page-{pageName}.php" }]
  ]
})
```

**Why this ability, not `acf/register-field-group`:** ACF Pro 6.8.0.1 has a naming inconsistency between doc and code (doc says `acf/create-field-group`, code registers `acf/register-field-group`). A future ACF patch likely fixes the rename → breaks pipeline. The custom `my-site-register-acf-field-group` (plugin `my-mcp-abilities`) is version-stable, uses `acf_import_field_group()` to persist to DB, idempotent by key.

A matching `key` triggers in-place update (stale fields are removed automatically) → safe to re-run this command without producing duplicate field groups.

**Field type mapping for ACF registration:**

| Detected Type | ACF `type` | Extra Config |
|---|---|---|
| text | `text` | — |
| textarea | `textarea` | `rows: 4` |
| wysiwyg | `wysiwyg` | `tabs: "visual"` |
| image | `image` | `return_format: "array", preview_size: "medium"` |
| link | `link` | `return_format: "array"` |
| url | `url` | — |
| true_false | `true_false` | — |
| group | `group` | `sub_fields: [...]`, `layout: "block"` |
| repeater | `repeater` | `sub_fields: [...]`, `layout: "block"`, `min: 0` |

**Field naming convention:**
- Field name = snake_case from the `get_field()` call
- Field label = Title Case (convert `hero_banner` → `Hero Banner`)
- Field key = `field_{pageName}_{fieldName}` (e.g., `field_front_page_banner`)

---

### Step 3 — Upload Assets to Media Library

For each image file in `assets/images/{pageName}/`:

1. Build the public URL:
   ```
   {siteUrl}/wp-content/themes/okhub-theme/assets/images/{pageName}/{filename}
   ```

2. Upload via MCP:
   ```
   mcp__wordpress__my-site-upload-from-url({
     url: "{public_url}",
     title: "{filename without extension}",
     alt_text: "{descriptive alt text from filename}"
   })
   ```

3. Record the mapping: `filename → attachment_id`

**Run uploads in parallel** (batch of 3-5 at a time to avoid overwhelming the server).

**Alt text generation from filename:**
- `d-hero-banner.webp` → `"Hero banner"`
- `ic-arrow-right.svg` → `"Arrow right icon"`
- `logo-company.svg` → `"Company logo"`

---

### Step 4 — Create WordPress Page

```
mcp__wordpress__my-site-create-post({
  post_type: "page",
  title: "{Page Name}",
  status: "draft",
  template: "page-{pageName}.php"
})
```

Store the returned `post_id`, `url`, `edit_url`.

---

### Step 5 — Populate ACF Field Values

Using the `post_id` from Step 4, `attachment_id` mapping from Step 3, and **text content map from Step 0c**, set ACF values with real content.

**Data sources (priority order):**
1. **Text content from PLAN.md** (Step 0c) — real text extracted from Figma design
2. **Attachment IDs** (Step 3) — for image fields, use uploaded media IDs
3. **Fallback: PHP template code** — if PLAN.md has no text content section, extract hardcoded strings from templates

**For image fields:** use the `attachment_id` from the upload mapping. Match filenames from the text content map (e.g., `image: d-hero-banner.webp` → find the attachment_id for that file).

**For text fields:** use exact text from Figma (from the content map), NOT generic placeholders.

**For link fields:** use `{ title: "Button label from Figma", url: "#" }`.

**For repeater fields:** populate ALL rows from the content map (not just 1 row).

```
mcp__wordpress__my-site-update-acf-fields({
  post_id: {post_id},
  fields: {
    "banner": {
      "title": "Chào mừng đến với Bệnh viện Đồng Tam",
      "subtitle": "Hơn 20 năm kinh nghiệm chăm sóc sức khỏe",
      "image": {attachment_id_for_d-hero-banner.webp},
      "button": { "title": "Đặt lịch khám", "url": "#" }
    },
    "services": [
      {
        "icon": {attachment_id_for_ic-heart.svg},
        "title": "Khám tổng quát",
        "description": "Kiểm tra sức khỏe toàn diện..."
      },
      {
        "icon": {attachment_id_for_ic-eye.svg},
        "title": "Nhãn khoa",
        "description": "Chăm sóc mắt chuyên sâu..."
      }
    ]
  }
})
```

**Note:** Link URLs default to `"#"` — user should update with real URLs after reviewing.

---

### Step 6 — Update Menu (if applicable)

#### 6a. Check for existing menus

```
mcp__wordpress__my-site-list-menus()
```

If no menus exist, skip this step and note it in the report.

#### 6b. Add page to primary menu

If a primary/main menu exists:

```
mcp__wordpress__my-site-create-menu-item({
  menu_id: {primary_menu_id},
  title: "{Page Name}",
  type: "post_type",
  object: "page",
  object_id: {post_id},
  position: 0
})
```

If no menus found, suggest the user create one in WordPress admin.

---

### Step 7 — Verify Setup

Run verification checks:

1. **Page exists** — `my-site/get-post({ post_id })` → confirm title, template, status
2. **ACF fields set** — `my-site/get-acf-fields({ post_id })` → confirm fields have values
3. **Assets uploaded** — `my-site/list-media({ search: pageName })` → confirm images exist

Report any failures and attempt to fix automatically.

---

### Step 8 — Report

```markdown
## WP Setup Complete: {pageName}

### Page Created
- **ID:** {post_id}
- **Title:** {title}
- **Template:** page-{pageName}.php
- **Status:** draft
- **URL:** {url}
- **Edit:** {edit_url}

### ACF Field Group Registered
- **Title:** {group_title}
- **Key:** group_{pageName}
- **Fields:** {count} fields
- **Location:** page_template == page-{pageName}.php
- **Field Structure:**
  ```
  {field_tree}
  ```

### Assets Uploaded ({count})
| Filename | Attachment ID | Media URL |
|----------|---------------|-----------|
| d-hero-banner.webp | 42 | http://site.local/wp-content/uploads/... |
| ... | ... | ... |

### Menu Updated
- **Menu:** {menu_name} (ID: {menu_id})
- **Item:** {title} → page ID {post_id}

### ACF Content Source
- **Text:** from Figma design (via PLAN.md) | **or** placeholder (if PLAN.md had no text content)
- **Images:** uploaded to Media Library (attachment IDs set)
- **Links:** URLs default to "#" — update with real URLs

### Next Steps
- [ ] Open WordPress admin → Pages → edit "{title}"
- [ ] Review ACF content — text is from Figma, verify it's correct
- [ ] Update link URLs (currently "#") with real destinations
- [ ] Preview the page at {url}
- [ ] Change status from Draft → Publish when ready
- [ ] Verify menu navigation works correctly
```

---

## Rules

1. **Always create pages as `draft`** — never auto-publish.
2. **Idempotent** — check if page/fields already exist before creating duplicates.
3. **Read code, don't guess** — field types come from scanning PHP templates, not from assumptions.
4. **Upload before setting fields** — assets need `attachment_id` before ACF fields can reference them.
5. **Report everything** — the user should know exactly what was created and what needs manual attention.
6. **Placeholder text is OK** — but flag it clearly so the user knows to replace it.
7. **Don't modify theme code** — this command only creates WordPress data (pages, fields, media, menu items).
8. **Handle errors gracefully** — if ACF registration fails, still create the page; if upload fails, skip that asset and note it.
9. **Use MCP tools exclusively** — all WordPress operations go through MCP abilities, never direct DB or REST API.
10. **Parallel where possible** — upload multiple assets simultaneously, but sequential for dependent steps (page must exist before setting ACF fields).
