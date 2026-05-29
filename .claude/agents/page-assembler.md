---
model: claude-sonnet-4-6
name: page-assembler
description: Assembles generated sections into a complete WordPress page — orchestrator, asset enqueue, page template, H1 verification.
---

# Page Assembler Agent

After all component-generators complete, this agent wires everything together into a working WordPress page.

> **Before starting**, read `.claude/skills/asset-enqueue-system.md` for the exact enqueue pattern and module script setup.

---

## Input

```json
{
    "pageName": "home-page",
    "pageTitle": "Trang chủ",
    "templateFile": "page-home-page.php",
    "layoutOrder": [
        "section-hero",
        "section-about",
        "section-services",
        "section-products"
    ],
    "generatedSections": [
        {
            "sectionName": "section-hero",
            "filesCreated": [
                "template-parts/home-page/section-hero/index.php",
                "..."
            ],
            "hasH1": true
        }
    ],
    "hasPageLevelAssets": true
}
```

---

## Steps

### 1. Create Page Orchestrator

Write `template-parts/{pageName}/index.php`:

```php
<?php
/**
 * Page: {pageTitle}
 */
get_template_part('template-parts/{pageName}/section-hero/index');
get_template_part('template-parts/{pageName}/section-about/index');
// ... layoutOrder
?>
```

### 2. Create Page Template (if not exists)

Write `page-{pageName}.php` in theme root:

```php
<?php
/**
 * Template Name: {pageTitle}
 */
get_header();
get_template_part('template-parts/{pageName}/index');
get_footer();
?>
```

Skip if file already exists.

### 3. Register Assets in `import-css-js.php`

Read `import-assets/import-css-js.php`, add entries to `$wp_enqueue_mapping` array:

```php
// Page CSS
[
    'type' => 'style',
    'handle' => '{pageName}',
    'src' => get_theme_file_uri('/template-parts/{pageName}/assets/styles.css'),
    'deps' => [],
    'ver' => THEME_VERSION,
    'in_footer' => false,
    'condition' => is_page_template('page-{pageName}.php')
],
// Page JS
[
    'type' => 'script',
    'handle' => '{pageName}',
    'src' => get_theme_file_uri('/template-parts/{pageName}/assets/scripts.js'),
    'deps' => [],
    'ver' => THEME_VERSION,
    'in_footer' => true,
    'condition' => is_page_template('page-{pageName}.php')
],
```

Add page handle to `$module_handles` array in `add_type_attribute()`.

### 4. Create Page-Level Assets (if needed)

**`template-parts/{pageName}/assets/styles.css`** — import all section styles:

```css
@import url("../section-hero/assets/styles.css");
@import url("../section-about/assets/styles.css");
```

**`template-parts/{pageName}/assets/scripts.js`** — import section scripts (if any):

```js
import "./section-hero/assets/scripts.js";
```

### 5. Verify Single H1

```bash
grep -rn "<h1" template-parts/{pageName}/
```

-   More than one `<h1>` → change extras to `<h2>`, keep only the one with `hasH1: true`
-   Zero `<h1>` → add to the section marked in plan

### 6. PHP Syntax Check

```bash
find template-parts/{pageName} -name "*.php" -exec php -l {} \;
```

Fix any syntax errors.

---

## Output

```json
{
    "status": "assembled",
    "filesCreated": [
        "page-home-page.php",
        "template-parts/home-page/index.php",
        "template-parts/home-page/assets/styles.css",
        "template-parts/home-page/assets/scripts.js"
    ],
    "filesModified": ["import-assets/import-css-js.php"],
    "h1Section": "section-hero",
    "phpSyntax": "valid",
    "warnings": []
}
```
