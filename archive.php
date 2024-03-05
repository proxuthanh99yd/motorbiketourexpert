<?php
wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
wp_enqueue_style('allTours', get_theme_file_uri() . '/assets/css/allTours.css');
get_header();

global $post;

$term_id = get_queried_object()->term_id;

$title = get_field('title', 'our-tour_' . $term_id);
$content = get_field('content', 'our-tour_' . $term_id);

$name = get_queried_object()->name;
$description = get_queried_object()->description;
?>

<style>
    .banner-search-tour-input-title img:nth-child(1),
    .banner-search-tour-input-title img:nth-child(5),
    .banner-search-tour-input-title img:nth-child(4) {
        display: block;
    }

    .tour-by-cate {
        color: #222;
    }

    .all-tours-list-container {
        margin-top: 2.5rem;
    }

    .all-tours-list-container {
        margin-bottom: 3.5rem;
    }

    @media only screen and (max-width: 767px) {
        .all-tours-list-container {
            margin-bottom: 16rem;
        }
    }
</style>

<div class="all-tours">
    <div class="child-page-banner banner-trigger">
        <div class="child-page-banner-overlay">
        </div>
        <div class="child-page-banner-container">
            <h1 class="child-page-banner-title">
                <?php echo $name; ?>
            </h1>
            <p class="child-page-banner-description">
                <?php echo $description; ?>
            </p>
        </div>
    </div>
    <div class="breadcrumb">
        <div class="box-container">
            <span class="bread-crumb-text"><a href="/">Vietnam Motorbike Tour Expert</a></span>
            <span class="bread-crumb-link">/ <?php echo $name; ?></span>
        </div>
    </div>
    <div id="all-tours" class="all-tours-list-container box-container">
        <input type="hidden" data-value="<?php echo get_queried_object()->slug;  ?>">
        <div class="all-tours-list">
        </div>
    </div>
	
	<?php
    if (isset($title) && isset($content)) {
    ?>
        <div class="northern-vietnam-overview">
            <h2 class="section-title"> <?php echo $title; ?> </h2>
            <div class="northern-vietnam-content">
                <p> <?php echo $content; ?></p>
            </div>
            <button>
                SEE MORE
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                    <path d="M3.83333 6L8.5 10.6667L13.1667 6" stroke="#262626" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </button>
            <button>
                COLLAPSE
                <svg style="transform: rotate(180deg)" xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                    <path d="M3.83333 6L8.5 10.6667L13.1667 6" stroke="#262626" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </button>
        </div>
</div>
<?php } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?php echo get_theme_file_uri() . '/assets/js/loadTourSearch.js'; ?>"> </script>

<?php
get_footer();
?>