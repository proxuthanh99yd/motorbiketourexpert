# Audit Section — Quality Check for a Template Part

## Overview

Run a comprehensive quality audit on an existing section or component. Checks BEM naming, rem units, accessibility, performance, WordPress conventions, and reports issues with severity levels. Does NOT modify any files — read-only analysis.

## Usage

```
/audit-section [section-path-or-hint]
```

**Examples:**
```
/audit-section section-hero
/audit-section home-page/section-banner
/audit-section components/product-card
/audit-section template-parts/home-page/section-products
```

---

## Instructions

### Step 1 — Locate Section

1. If full path given → use directly
2. If hint given (e.g. `section-hero`) → search `template-parts/` for matching directory:
   - `template-parts/*/section-{hint}/`
   - `template-parts/*/{hint}/`
   - `template-parts/components/{hint}/`
3. If multiple matches → list them and ask user to pick
4. If no match → report and stop

### Step 2 — Read All Files

Read every file in the section directory:
- `index.php` (and any sub-template `.php` files)
- `assets/styles.css`
- `assets/scripts.js` (if exists)
- Any other files in the directory

Also read for context:
- `assets/css/_variables.css` — to know CSS custom properties available
- `assets/css/_reset.css` — to check base font-size (rem divisor)

### Step 3 — Run Audit Checks

#### 3A. Structure Check

| Check | Rule | Severity |
|-------|------|----------|
| Directory pattern | Must be folder-based (index.php + assets/), not flat file | 🔴 ERROR |
| File organization | CSS in `assets/styles.css`, JS in `assets/scripts.js` | 🔴 ERROR |
| File size | Each file < 500 lines | 🟡 WARN |
| Sub-templates | Complex sections should split into sub-templates | 🟡 WARN |

#### 3B. PHP / HTML Check

| Check | Rule | Severity |
|-------|------|----------|
| `get_template_part()` | Used for includes (not `include`/`require`) | 🔴 ERROR |
| `get_theme_file_uri()` | Used for asset paths (not hardcoded URLs) | 🔴 ERROR |
| Output escaping | All dynamic output uses `esc_html()`, `esc_attr()`, `esc_url()` | 🔴 ERROR |
| Inline styles | No `style=""` attributes in PHP/HTML | 🔴 ERROR |
| Figma URLs | No `figma.com/api/mcp/asset/` URLs remaining | 🔴 ERROR |
| Semantic HTML | Uses `<section>`, `<article>`, `<nav>`, `<ul>+<li>`, not div-soup | 🟡 WARN |
| Nesting depth | Max 4-5 levels of HTML nesting | 🟡 WARN |
| PHP syntax | `php -l` passes on all PHP files | 🔴 ERROR |

#### 3C. CSS Check

| Check | Rule | Severity |
|-------|------|----------|
| BEM naming | Classes follow `.section-{name}__element--modifier` pattern | 🔴 ERROR |
| rem units | All spacing/typography in rem (except `1px` borders) | 🔴 ERROR |
| No `px` values | Flag any `px` usage (except `1px` for borders) | 🔴 ERROR |
| No `gap` | Must use margin on children instead of gap | 🔴 ERROR |
| No `aspect-ratio` | Not allowed per project rules | 🔴 ERROR |
| No inline `!important` | Avoid `!important` unless overriding third-party | 🟡 WARN |
| Vietnamese class names | No Vietnamese words in class names | 🔴 ERROR |
| Color values | Should use CSS variables from `_variables.css` where possible | 🟢 INFO |
| Hover/focus states | Interactive elements should have `:hover` and `:focus` styles | 🟡 WARN |
| Media queries | Follow desktop-first with single breakpoint: `@media screen and (max-width: 639.98px)` | 🟢 INFO |

#### 3D. JavaScript Check (if scripts.js exists)

| Check | Rule | Severity |
|-------|------|----------|
| ES module | Should use `import`/`export` syntax | 🟡 WARN |
| No jQuery | Must not use jQuery (unless WooCommerce requires it) | 🔴 ERROR |
| Vietnamese variables | No Vietnamese in variable/function names | 🔴 ERROR |
| camelCase naming | Variables/functions should be camelCase | 🟡 WARN |
| Library usage | Swiper for carousels, GSAP for animations | 🟢 INFO |

#### 3E. Accessibility Check

| Check | Rule | Severity |
|-------|------|----------|
| Heading hierarchy | No skipped levels (e.g., h2 → h4), max one `<h1>` per page | 🔴 ERROR |
| Image alt text | All `<img>` have `alt` attribute (decorative = `alt="" aria-hidden="true"`) | 🔴 ERROR |
| Button/link text | All `<button>` and `<a>` have visible text or `aria-label` | 🔴 ERROR |
| ARIA roles | Correct usage where needed (e.g., carousel with `role="region"`) | 🟡 WARN |
| Color contrast | Flag very light text colors (< #999 on white) | 🟡 WARN |
| Keyboard navigation | Interactive elements should be keyboard-accessible | 🟡 WARN |

#### 3F. Performance Check

| Check | Rule | Severity |
|-------|------|----------|
| Image format | Prefer `.webp` for photos, `.svg` for icons/logos | 🟢 INFO |
| Lazy loading | Images below fold should have `loading="lazy"` | 🟡 WARN |
| wp_get_attachment_image | WordPress attachments use `wp_get_attachment_image()`, not manual `<img>` | 🔴 ERROR |
| Asset enqueue | CSS/JS registered in `import-css-js.php` with correct condition | 🟡 WARN |
| Unused CSS | Flag CSS selectors that don't match any HTML in the template | 🟢 INFO |

### Step 4 — Generate Report

```markdown
## Audit Report: {section-name}

**Path:** `template-parts/{page}/{section}/`
**Files:** {count} files ({total lines} lines)
**Audit date:** {date}

### Summary

| Severity | Count |
|----------|-------|
| 🔴 ERROR | {n} |
| 🟡 WARN  | {n} |
| 🟢 INFO  | {n} |

### 🔴 Errors (must fix)

| # | Category | File | Line | Issue | Fix |
|---|----------|------|------|-------|-----|
| 1 | CSS | styles.css | 24 | `padding: 20px` uses px | → `padding: 1.25rem` |
| 2 | PHP | index.php | 15 | Missing `esc_html()` on title output | → `<?= esc_html($title) ?>` |
| ... | | | | | |

### 🟡 Warnings (should fix)

| # | Category | File | Line | Issue | Suggestion |
|---|----------|------|------|-------|------------|
| 1 | A11Y | index.php | 30 | `<img>` missing `loading="lazy"` | Add for below-fold images |
| ... | | | | | |

### 🟢 Info (consider)

| # | Category | File | Line | Note |
|---|----------|------|------|------|
| 1 | CSS | styles.css | 5 | Could use `var(--color-primary)` instead of `#FF6B35` |
| ... | | | | |

### Passed Checks ✅

- ✅ Directory-based structure
- ✅ BEM naming convention
- ✅ No inline styles
- ✅ ...

### Quick Fix Commands

{If applicable, provide ready-to-run commands or suggest using /fix-to-figma}
```

---

## Rules

1. **Read-only** — never modify files, only report issues.
2. **Be specific** — include file name, line number, and exact issue for every finding.
3. **Provide fix suggestions** — for every error/warning, suggest the correct code.
4. **Project-specific rules** — respect the project's conventions (no `gap`, no `aspect-ratio`, etc.).
5. **Check context** — read `_variables.css` and `_reset.css` to understand the project's design system.
6. **Count lines** — report line numbers so the user can quickly locate issues.
7. **Prioritize errors** — errors first, then warnings, then info.
8. **Don't nitpick** — focus on real issues, not style preferences beyond project rules.
