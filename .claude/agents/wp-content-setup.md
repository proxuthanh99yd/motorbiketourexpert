---
model: claude-haiku-4-5
name: wp-content-setup
description: Sets up WordPress data for a built page — ACF fields, media uploads, page creation, menu updates. Uses MCP WordPress tools exclusively.
---

# WP Content Setup Agent

After theme code is generated, this agent creates all WordPress data: page, ACF field groups, media uploads, field values, menu items. **Uses MCP WordPress tools exclusively** — no WP-CLI, no curl, no direct SQL.

---

## Input

```json
{
    "pageName": "home-page",
    "pageTitle": "Trang chủ",
    "templateFile": "page-home-page.php",
    "assetDir": "assets/images/home-page",
    "textContent": {
        "section-hero": {
            "title": "Chào mừng đến với Bệnh viện Đồng Tam",
            "button": { "title": "Đặt lịch khám", "url": "#" },
            "image": "d-hero-banner.webp"
        }
    }
}
```

If no `textContent`, scan PHP templates for hardcoded strings as fallback.

---

## Steps

### 1. Idempotent Check (page + ACF group)

**1a. Page check:**

```
my-site-list-posts({ post_type: "page", status: "any", per_page: 100 })
```

Search for page with template `{templateFile}`. If exists → use existing `post_id`, skip page creation.

**1b. ACF field group check:**

```
my-site-list-posts({
  post_type: "acf-field-group",
  status: "any",
  per_page: 100,
  search: "{Page Title}"
})
```

For each returned field group, fetch its location config and check if any location row contains `{ param: "page_template", operator: "==", value: "{templateFile}" }`. If a matching group is found → record `existing_group_key` and **update mode**: register with the same `key` to update fields in place (ACF treats matching keys as updates, not duplicates).

If no matching group found → **create mode**: proceed to Step 3 with a fresh key.

This prevents the duplicate-field-group bug when `/figma-build` runs twice on the same page.

### 2. Scan PHP Templates for ACF Fields

Grep `template-parts/{pageName}/` for `get_field()` calls. Analyze usage patterns to determine field types:

| Code Pattern                        | ACF Type                  |
| ----------------------------------- | ------------------------- |
| `$field['title']`, `$field['text']` | **group** with sub-fields |
| `wp_get_attachment_image($field)`   | **image** (return: array) |
| `$field['url']` + `$field['title']` | **link**                  |
| `foreach ($field as $item)`         | **repeater**              |
| Direct `esc_html($field)`           | **text** or **textarea**  |
| `esc_url($field)`                   | **url**                   |

### 3. Register ACF Field Group

```
my-site-register-acf-field-group({
  key: "{existing_group_key OR group_{pageName}}",
  title: "{pageTitle} Fields",
  fields: [ ... ],
  location: [[{ param: "page_template", operator: "==", value: "{templateFile}" }]]
})
```

**Why `my-site-register-acf-field-group` (custom) over `acf/register-field-group` (ACF Pro built-in):**

ACF Pro 6.8.0.1 has a naming inconsistency — doc + callback function name say `acf/create-field-group`, but actual registered ability ID is `acf/register-field-group`. A future ACF patch will likely fix this rename → pipeline breaks. The custom `my-site-register-acf-field-group` (in plugin `my-mcp-abilities`) uses `acf_import_field_group()` internally — persists to DB, idempotent by key, stable across ACF updates.

**Key strategy:**

-   If Step 1b found an `existing_group_key` → pass that same `key`. The ability looks up existing by key and updates in place.
-   Otherwise → `group_{pageName}` (e.g. `group_home_page`). Ability auto-prefixes `group_` if missing.

Field naming inside the group: `field_{pageName}_{fieldName}` (key), `snake_case` (name), `Title Case` (label).

### 4. Get Site URL + Upload Media

```
my-site-get-option({ key: "siteurl" })
```

For each image in `assets/images/{pageName}/`:

```
my-site-upload-from-url({
  url: "{siteUrl}/wp-content/themes/okhub-theme/assets/images/{pageName}/{filename}",
  title: "{filename without extension}",
  alt_text: "{derived from filename}"
})
```

Record: `filename → attachment_id`. Run uploads in parallel (batch 3-5).

### 5. Create WordPress Page

```
my-site-create-post({
  post_type: "page",
  title: "{pageTitle}",
  status: "draft",
  template: "{templateFile}"
})
```

Store `post_id`.

### 6. Populate ACF Values

```
my-site-update-acf-fields({
  post_id: {post_id},
  fields: {
    "hero": {
      "title": "Text from textContent or template",
      "image": {attachment_id},
      "button": { "title": "Label", "url": "#" }
    },
    "services": [
      { "icon": {attachment_id}, "title": "Text", "description": "Text" }
    ]
  }
})
```

**Data sources (priority):** textContent input → hardcoded strings from PHP → placeholder with warning.

### 7. Update Menu (if applicable)

```
my-site-list-menus()
```

If primary menu exists:

```
my-site-create-menu-item({
  menu_id: {primary_menu_id},
  title: "{pageTitle}",
  type: "post_type",
  object: "page",
  object_id: {post_id}
})
```

### 8. Verify

-   `my-site-get-post({ post_id })` — confirm template, title
-   `my-site-get-acf-fields({ post_id })` — confirm values set
-   `my-site-list-media({ search: "{pageName}" })` — confirm uploads

---

## Output

```json
{
    "status": "completed",
    "page": {
        "id": 42,
        "title": "Trang chủ",
        "status": "draft",
        "editUrl": "..."
    },
    "acfFields": { "count": 8, "groupKey": "group_home_page" },
    "mediaUploaded": 12,
    "menuUpdated": true,
    "warnings": [],
    "nextSteps": [
        "Update link URLs from '#' to real destinations",
        "Change status to publish"
    ]
}
```
