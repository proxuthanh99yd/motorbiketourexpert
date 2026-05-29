<?php

/**
 * Template Name: Callendar
 * Template Post Type: page
 */
get_header();
wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
wp_enqueue_style('tourCallendar', get_theme_file_uri() . '/assets/css/tourCallendar.css');

$banner     = get_field('banner');
$label_tour = get_field('label_tour');
$current_yr = isset($_GET['yr']) ? intval($_GET['yr']) : intval(date('Y'));

$year_terms = get_terms([
    'taxonomy'   => 'tour_year',
    'hide_empty' => false,
    'meta_query' => [['key' => 'show_menu', 'value' => '1', 'compare' => '==']],
]);

$months_data = [
    ['name' => 'January',   'term' => 'thang-1'],
    ['name' => 'February',  'term' => 'thang-2'],
    ['name' => 'March',     'term' => 'thang-3'],
    ['name' => 'April',     'term' => 'thang-4'],
    ['name' => 'May',       'term' => 'thang-5'],
    ['name' => 'June',      'term' => 'thang-6'],
    ['name' => 'July',      'term' => 'thang-7'],
    ['name' => 'August',    'term' => 'thang-8'],
    ['name' => 'September', 'term' => 'thang-9'],
    ['name' => 'October',   'term' => 'thang-10'],
    ['name' => 'November',  'term' => 'thang-11'],
    ['name' => 'December',  'term' => 'thang-12'],
];

$is_current_year = $current_yr === intval(date('Y'));
$default_month   = $is_current_year ? intval(date('n')) : 1;
?>

<div class="child-page-banner banner-trigger" style="background-image: url(<?php echo ($banner['background']); ?>)">
    <div class="child-page-banner-overlay"></div>
    <div class="child-page-banner-container">
        <h1 class="child-page-banner-title"><?php echo ($banner['heading']); ?></h1>
        <p class="child-page-banner-description"><?php echo ($banner['description']); ?></p>
    </div>
</div>

<div class="breadcrumb">
    <div class="box-container">
        <span class="bread-crumb-text"><a href="/">Vietnam Motorbike Tours</a></span>
        <span class="bread-crumb-link">/ Join a Group</span>
    </div>
</div>

<div class="callendar-section box-container">
    <div class="callendar-heading">
        <div class="callendar-heading__title section-title"><?php echo esc_html($label_tour['title']); ?></div>
        <div class="callendar-heading__tabs">
            <?php foreach ($months_data as $i => $m) :
                $mnum   = $i + 1;
                $active = ($mnum === $default_month) ? ' callendar-heading__tab--active' : '';
            ?>
                <button class="callendar-heading__tab<?php echo $active; ?>" data-month="<?php echo $mnum; ?>"
                    type="button">
                    <?php echo esc_html($m['name']); ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="callendar-grid" data-active-month="<?php echo $default_month; ?>" data-year="<?php echo $current_yr; ?>"
        data-endpoint="<?php echo esc_url(rest_url('okhub/v1/callendar-month')); ?>">
        <?php echo okhub_render_callendar_month_html($default_month, $current_yr); ?>
    </div>

    <div class="callendar-empty" style="display:none;">No tours available for this month.</div>
    <div class="callendar-pagination"></div>

</div>

<script src="<?php echo esc_url(get_theme_file_uri('/assets/js/tourCallendar.js')); ?>"></script>
<?php get_footer(); ?>