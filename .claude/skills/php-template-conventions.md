# PHP Template Conventions — Okhub Theme

## Section Template Structure

Every section lives in its own folder:
```
template-parts/{page-name}/section-{name}/
├── index.php
└── assets/
    ├── styles.css
    └── scripts.js     ← only if interactive
```

### Standard section pattern
```php
<?php
/**
 * Section: {Name}
 */

// 1. Fetch data (ACF, WP_Query, or hardcoded)
$data = get_field('section_field') ?: [];
$title = $data['title'] ?? '';

// 2. WP_Query if needed
$args = [
    'post_type'      => 'product',
    'post_status'    => 'publish',
    'posts_per_page' => 8,
    'orderby'        => 'date',
    'order'          => 'DESC',
];
$query = new WP_Query($args);
?>

<!-- 3. Semantic HTML wrapper -->
<section id="section-{name}" class="section-{name}">
    <div class="section-{name}__container container">

        <h2 class="section-{name}__title">
            <?= esc_html($title) ?>
        </h2>

        <!-- 4. Loop content -->
        <div class="section-{name}__content">
            <?php if ($query->have_posts()): ?>
                <?php while ($query->have_posts()): $query->the_post(); ?>
                    <?php get_template_part('template-parts/components/product/index'); ?>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php endif; ?>
        </div>

    </div>
</section>
```

---

## Data Fetching Patterns

### ACF Fields
```php
// Page fields
$banner = get_field('banner') ?: [];
$title = $banner['title'] ?? '';
$desc = $banner['desc'] ?? '';
$image_id = $banner['image']['ID'] ?? 0;
$link = $banner['link']['url'] ?? '#';
$link_target = $banner['link']['target'] ?? '_self';

// Term meta
$image = get_field('thumbnail', 'term_' . $term_id);

// ACF repeater
$slides = get_field('slides') ?: [];
foreach ($slides as $i => $slide) {
    $slide_title = $slide['title'] ?? '';
}
```

### WP_Query
```php
$args = [
    'post_type'      => 'product',
    'post_status'    => 'publish',
    'posts_per_page' => 8,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'tax_query'      => [
        [
            'taxonomy' => 'product_cat',
            'field'    => 'term_id',
            'terms'    => $cat_id,
        ],
    ],
];
$query = new WP_Query($args);

// Always reset after custom queries
wp_reset_postdata();
```

### WooCommerce Product Data
```php
$product = wc_get_product(get_the_ID());
$product_id = get_the_ID();
$product_title = get_the_title();
$product_link = get_permalink();
$thumb_id = get_post_thumbnail_id($product_id);
$sale_price = get_post_meta($product_id, '_sale_price_custom', true);
$video_url = get_field('video', $product_id);
```

---

## Output Escaping (MANDATORY)

```php
<!-- Plain text -->
<?= esc_html($title) ?>

<!-- URLs (href, src) -->
<a href="<?= esc_url($link) ?>">
<img src="<?= esc_url($image_url) ?>">

<!-- HTML attributes -->
<div data-index="<?= esc_attr($i) ?>" class="<?= esc_attr($class) ?>">

<!-- Rich text / WYSIWYG -->
<?= wp_kses_post($description) ?>

<!-- Conditional with ternary -->
<?= esc_url(($banner['link']['url'] ?? '') ?: '#') ?>
```

**Never output unescaped user/dynamic data.**

---

## Image Handling

### WordPress Attachment Images (ALWAYS use this)
```php
<?= wp_get_attachment_image($thumb_id, 'full', false, [
    'class'    => 'section-hero__image',
    'loading'  => 'lazy',
    'decoding' => 'async',
    'alt'      => esc_attr($product_title),
]) ?>
```

**Never manually build `<img>` tags for attachment images.**

### Fallback Image Pattern
```php
<?php
$thumb_id = get_post_thumbnail_id($product_id);
$fallback_id = 86;  // Default image attachment ID
$image_id = $thumb_id ?: $fallback_id;
?>
<?= wp_get_attachment_image($image_id, 'full', false, [
    'class'   => 'product__img',
    'loading' => 'lazy',
]) ?>
```

### Theme Static Images (from Figma)
```php
<!-- Decorative image -->
<img
    src="<?= get_theme_file_uri('/assets/images/home/d-hero-banner.webp') ?>"
    alt=""
    aria-hidden="true"
    class="section-hero__bg"
    loading="eager"
>

<!-- Content image -->
<img
    src="<?= get_theme_file_uri('/assets/images/home/d-about-photo.webp') ?>"
    alt="<?= esc_attr('Description') ?>"
    class="section-about__photo"
    loading="lazy"
>

<!-- SVG icon (inline or file) -->
<img
    src="<?= get_theme_file_uri('/assets/images/home/ic-arrow-right.svg') ?>"
    alt=""
    aria-hidden="true"
    class="section-hero__icon"
>
```

### Image Loading Rules
- **Above-fold** (hero, banner): `loading="eager"`
- **Below-fold**: `loading="lazy"` + `decoding="async"`
- **Decorative**: `alt="" aria-hidden="true"`
- **Content images**: descriptive `alt` text

---

## Template Inclusion

### Sections from page orchestrator
```php
<?php
// template-parts/home-page/index.php
get_template_part('template-parts/home-page/section-banner/index');
get_template_part('template-parts/home-page/section-about/index');
get_template_part('template-parts/home-page/section-products/index');
get_template_part('template-parts/home-page/section-events/index');
get_template_part('template-parts/home-page/section-blog/index');
?>
```

### Reusable components
```php
<!-- From within a loop -->
<?php get_template_part('template-parts/components/product/index'); ?>
<?php get_template_part('template-parts/components/blog-item/index'); ?>

<!-- With arguments -->
<?php get_template_part('template-parts/components/animated-button/index', null, [
    'text' => 'Xem thêm',
    'url'  => $link,
]); ?>
```

**Never use `include` or `require` — always `get_template_part()`.**

---

## Semantic HTML Elements

| Content | Element |
|---------|---------|
| Page section | `<section>` |
| Product card | `<article>` |
| Navigation | `<nav>` |
| List of items | `<ul>` + `<li>` |
| Clickable action | `<button>` |
| Navigation link | `<a href>` |
| Only ONE per page | `<h1>` |
| Section headings | `<h2>` |
| Sub-headings | `<h3>` |

### Heading Hierarchy
- **1 `<h1>` per page** — assigned to the hero/main section only
- Sequential: h1 → h2 → h3 (no skipping)
- Other sections use `<h2>` for their titles

---

## Video Elements
```php
<video
    src="<?= esc_url($video_url) ?>"
    playsinline
    muted
    loop
    preload="none"
    class="product__video"
></video>
```

---

## PHP Naming Conventions

```php
// Functions: snake_case with prefix
function okhub_get_product_data() { }
function cosplay_format_price($price) { }

// Variables: $snake_case
$product_title = '';
$banner_acf = [];
$thumb_id = 0;

// Constants: SCREAMING_SNAKE_CASE
define('THEME_VERSION', time());
define('IS_MOBILE', wp_is_mobile());
```

---

## Mobile Detection

```php
// Server-side detection (defined in inc/functions.php)
if (IS_MOBILE) {
    // Mobile-specific template
    get_template_part('template-parts/layouts/header/mobile');
} else {
    // Desktop template
    get_template_part('template-parts/layouts/header/desktop');
}
```

Used primarily for header/footer variants. CSS handles most responsive behavior.
