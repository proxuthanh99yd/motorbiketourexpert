# Asset Enqueue System — Okhub Theme

## How It Works

All CSS/JS registration happens in `import-assets/import-css-js.php` via a mapping array.

```php
$wp_enqueue_mapping = [
    // --- STYLES ---
    [
        'type'      => 'style',
        'handle'    => 'global',
        'src'       => get_theme_file_uri('/assets/css/global.css'),
        'deps'      => [],
        'ver'       => THEME_VERSION,
        'in_footer' => false,
        'condition'  => true,                    // Always load
    ],
    [
        'type'      => 'style',
        'handle'    => 'home-page',
        'src'       => get_theme_file_uri('/template-parts/home-page/assets/styles.css'),
        'deps'      => [],
        'ver'       => THEME_VERSION,
        'in_footer' => false,
        'condition'  => is_page_template('front-page.php'),  // Only on home
    ],

    // --- SCRIPTS ---
    [
        'type'      => 'script',
        'handle'    => 'home-page',
        'src'       => get_theme_file_uri('/template-parts/home-page/assets/scripts.js'),
        'deps'      => [],
        'ver'       => THEME_VERSION,
        'in_footer' => true,
        'condition'  => is_page_template('front-page.php'),
    ],
];
```

### Enqueue loop
```php
foreach ($wp_enqueue_mapping as $wp_enqueue) {
    if (!$wp_enqueue['condition']) continue;

    if ($wp_enqueue['type'] == 'style') {
        wp_enqueue_style(
            $wp_enqueue['handle'],
            $wp_enqueue['src'],
            $wp_enqueue['deps'],
            $wp_enqueue['ver']
        );
    } else {
        wp_enqueue_script(
            $wp_enqueue['handle'],
            $wp_enqueue['src'],
            $wp_enqueue['deps'],
            $wp_enqueue['ver'],
            $wp_enqueue['in_footer']
        );
    }
}
```

---

## Adding a New Page

When creating a new page (e.g., `/about`), add these entries:

```php
// Style
[
    'type'      => 'style',
    'handle'    => 'about-page',
    'src'       => get_theme_file_uri('/template-parts/about-page/assets/styles.css'),
    'deps'      => [],
    'ver'       => THEME_VERSION,
    'in_footer' => false,
    'condition'  => is_page_template('page-about.php'),
],

// Script (only if page has interactivity)
[
    'type'      => 'script',
    'handle'    => 'about-page',
    'src'       => get_theme_file_uri('/template-parts/about-page/assets/scripts.js'),
    'deps'      => [],
    'ver'       => THEME_VERSION,
    'in_footer' => true,
    'condition'  => is_page_template('page-about.php'),
],
```

---

## Condition Patterns

```php
// Specific page template
'condition' => is_page_template('front-page.php')
'condition' => is_page_template('page-contact.php')

// WooCommerce pages
'condition' => is_shop() || is_product_taxonomy()
'condition' => is_singular('product')

// Always load (global assets)
'condition' => true

// Blog pages
'condition' => is_home() || is_singular('post') || is_category()

// Search
'condition' => is_search()
```

---

## Module Scripts

Scripts using ES `import`/`export` need `type="module"`. This is handled via a filter:

```php
function add_type_attribute($tag, $handle, $src) {
    $module_handles = [
        'home-page',
        'components',
        'header',
        'single-product',
        'product-listing',
        'contact-page',
        'search-page',
    ];

    if (!in_array($handle, $module_handles, true)) {
        return $tag;
    }

    $tag = '<script type="module" src="' . esc_url($src) . '"></script>';
    return $tag;
}
add_filter('script_loader_tag', 'add_type_attribute', 10, 3);
```

**When adding a new page with module scripts**, add its handle to `$module_handles`.

---

## External Libraries (CDN)

Already loaded globally — don't re-enqueue:

```php
// GSAP (CDN)
wp_enqueue_script('gsap-core', 'https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/gsap.min.js');
wp_enqueue_script('gsap-st', 'https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/ScrollTrigger.min.js');
wp_enqueue_script('gsap-ease', 'https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/CustomEase.min.js');

// Swiper (local)
wp_enqueue_script('swiper', get_theme_file_uri('/assets/js/swiper-bundle.min.js'));
wp_enqueue_style('swiper', get_theme_file_uri('/assets/css/swiper-bundle.min.css'));

// Lenis (CDN)
wp_enqueue_script('lenis', 'https://cdn.jsdelivr.net/npm/lenis@1.2.3/dist/lenis.min.js');

// AOS (CDN)
wp_enqueue_style('aos', 'https://cdn.jsdelivr.net/npm/aos@3.0.0-beta.6/dist/aos.css');
wp_enqueue_script('aos', 'https://cdn.jsdelivr.net/npm/aos@3.0.0-beta.6/dist/aos.js');
```

---

## Font Enqueue

```php
// Google Fonts
wp_enqueue_style('font-phudu',
    'https://fonts.googleapis.com/css2?family=Phudu:wght@300..900&display=swap',
    [], THEME_VERSION
);

// Preconnect hints
function my_add_preconnects($hints, $relation) {
    if ($relation === 'preconnect') {
        $hints[] = ['href' => 'https://fonts.googleapis.com', 'crossorigin' => true];
        $hints[] = ['href' => 'https://fonts.gstatic.com', 'crossorigin' => true];
    }
    return $hints;
}
add_filter('wp_resource_hints', 'my_add_preconnects', 10, 2);
```

---

## Version Strategy

```php
// Development — cache bust every reload
define('THEME_VERSION', time());

// Production — use theme version
define('THEME_VERSION', wp_get_theme()->get('Version'));
```

Currently set to `time()` for development.

---

## Dequeue WP Defaults

`import-assets/reset-css-js.php` removes WordPress default bloat:

```php
// Remove block library CSS
wp_dequeue_style('wp-block-library');
wp_dequeue_style('wp-block-library-theme');

// Remove Gutenberg inline CSS
wp_dequeue_style('global-styles');

// Remove emoji scripts
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
```

---

## Checklist for New Pages

1. Create page template: `page-{name}.php` with `Template Name:` header
2. Create section orchestrator: `template-parts/{name}/index.php`
3. Create section folders with `index.php` + `assets/`
4. Add CSS entry to `$wp_enqueue_mapping` with correct condition
5. Add JS entry to `$wp_enqueue_mapping` (if interactive)
6. Add handle to `$module_handles` array (if using ES modules)
7. Assign page template in WordPress admin
