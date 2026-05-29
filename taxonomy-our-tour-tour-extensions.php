<?php
// wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
wp_enqueue_style('global', get_stylesheet_directory_uri() . '/assets/css/global.css', array(), '1.0.15', 'all');
wp_enqueue_style('allTours', get_theme_file_uri() . '/assets/css/allTours.css', array(), '1.0.7');
wp_enqueue_style('tourCallendar', get_theme_file_uri() . '/assets/css/tourCallendar.css');
get_header();

global $post;

$term_id = get_queried_object()->term_id;
$banner     = get_field('banner', 'term_' . $term_id);
$label_tour = get_field('label_tour', 'term_' . $term_id);
$slug = get_queried_object()->slug;

$title = get_field('title', 'our-tour_' . $term_id);
$taxonomy = get_queried_object();
$content = get_field('content', 'our-tour_' . $term_id);
$name = get_queried_object()->name ?? null;
$description = get_queried_object()->description;
$our_tour_search = $_GET['our_tour'] ?? null;
$start_search = $_GET['start'] ?? null;
$day_search = $_GET['day'] ?? null;
$level_search = $_GET['level'] ?? null;

?>

<style>
.all-tours-list {
    position: relative;
}

.loader {
    position: absolute;
    z-index: 12;
    display: none;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    /* background: rgba(255, 255, 255, 0.4); */
    background-color: rgba(255, 255, 255, 0.6);
    backdrop-filter: blur(2px);
}

.loading {
    font-size: 10px;
    width: 1em;
    height: 1em;
    border-radius: 50%;
    position: absolute;
    text-indent: -9999em;
    animation: mulShdSpin 1.1s infinite ease;
    transform: translateZ(0);
    top: 50%;
    left: 50%;

}

@keyframes mulShdSpin {

    0%,
    100% {
        box-shadow: 0em -2.6em 0em 0em #ff9900, 1.8em -1.8em 0 0em rgba(255, 153, 0, 0.2), 2.5em 0em 0 0em rgba(255, 153, 0, 0.2), 1.75em 1.75em 0 0em rgba(255, 153, 0, 0.2), 0em 2.5em 0 0em rgba(255, 153, 0, 0.2), -1.8em 1.8em 0 0em rgba(255, 153, 0, 0.2), -2.6em 0em 0 0em rgba(255, 153, 0, 0.5), -1.8em -1.8em 0 0em rgba(255, 153, 0, 0.7);
    }

    12.5% {
        box-shadow: 0em -2.6em 0em 0em rgba(255, 153, 0, 0.7), 1.8em -1.8em 0 0em #ff9900, 2.5em 0em 0 0em rgba(255, 153, 0, 0.2), 1.75em 1.75em 0 0em rgba(255, 153, 0, 0.2), 0em 2.5em 0 0em rgba(255, 153, 0, 0.2), -1.8em 1.8em 0 0em rgba(255, 153, 0, 0.2), -2.6em 0em 0 0em rgba(255, 153, 0, 0.2), -1.8em -1.8em 0 0em rgba(255, 153, 0, 0.5);
    }

    25% {
        box-shadow: 0em -2.6em 0em 0em rgba(255, 153, 0, 0.5), 1.8em -1.8em 0 0em rgba(255, 153, 0, 0.7), 2.5em 0em 0 0em #ff9900, 1.75em 1.75em 0 0em rgba(255, 153, 0, 0.2), 0em 2.5em 0 0em rgba(255, 153, 0, 0.2), -1.8em 1.8em 0 0em rgba(255, 153, 0, 0.2), -2.6em 0em 0 0em rgba(255, 153, 0, 0.2), -1.8em -1.8em 0 0em rgba(255, 153, 0, 0.2);
    }

    37.5% {
        box-shadow: 0em -2.6em 0em 0em rgba(255, 153, 0, 0.2), 1.8em -1.8em 0 0em rgba(255, 153, 0, 0.5), 2.5em 0em 0 0em rgba(255, 153, 0, 0.7), 1.75em 1.75em 0 0em #ff9900, 0em 2.5em 0 0em rgba(255, 153, 0, 0.2), -1.8em 1.8em 0 0em rgba(255, 153, 0, 0.2), -2.6em 0em 0 0em rgba(255, 153, 0, 0.2), -1.8em -1.8em 0 0em rgba(255, 153, 0, 0.2);
    }

    50% {
        box-shadow: 0em -2.6em 0em 0em rgba(255, 153, 0, 0.2), 1.8em -1.8em 0 0em rgba(255, 153, 0, 0.2), 2.5em 0em 0 0em rgba(255, 153, 0, 0.5), 1.75em 1.75em 0 0em rgba(255, 153, 0, 0.7), 0em 2.5em 0 0em #ff9900, -1.8em 1.8em 0 0em rgba(255, 153, 0, 0.2), -2.6em 0em 0 0em rgba(255, 153, 0, 0.2), -1.8em -1.8em 0 0em rgba(255, 153, 0, 0.2);
    }
}

.all-tours .banner-search-tour-input.our-tour-all {
    pointer-events: none;
}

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

.tour-item-btn>button:first-child span {
    color: #fff;
}

.tour-item-btn>button a svg {
    width: 1rem;
    height: 1rem;
}

.all-tours-list .nav-pagination>li>.current,
.nav-pagination>li>a:hover,
.nav-pagination>li>span:hover {
    background-color: #222 !important;
    border-color: #222 !important;
}

.all-tours-list div.text-center {
    position: relative;
    width: 88vw;
}

.all-tours .banner-search-tour-input.our-tour-all {
    cursor: not-allowed;
    pointer-events: auto;
}

ul {
    list-style: inside;
}

.northern-vietnam-overview ul li {
    margin-bottom: 1rem;
    font-size: 0.875rem;
    color: #000000;
    line-height: 150%;
}

.wp-caption {
    margin-bottom: 0;
}

.northern-vietnam-overview p {
    margin: 0.5rem 0;
    color: #000000;
    font-size: 0.875rem;
    line-height: 150%;
}

.northern-vietnam-overview h2 {
    color: #000000;
    margin: 1rem 0;
    font-size: 2.25rem;
}

.northern-vietnam-overview h2.section-title {
    margin-bottom: 0;
}

.northern-vietnam-overview h3 {
    color: #000000;
    margin: 1rem 0;
    font-size: 1.25rem;
}

.northern-vietnam-overview h2 strong {
    color: #000000;
    font-size: 1.375rem;
}

.northern-vietnam-overview .section-title {
    font-size: 2rem;
}

.all-tours-list .nav-pagination>li>a,
.all-tours-list .nav-pagination>li>span {
    border: unset !important;
    border-radius: unset !important;
}

.all-tours-list div.text-center li:first-child>a,
.all-tours-list div.text-center li:last-child>a {
    display: none;
}

.all-tours-list div.text-center {
    grid-column-start: 1;
}

@media screen and (min-width: 768px) {

    .tour-item-price,
    .tour-info-list {
        margin-left: 5%;
    }

    .tour-info-list {
        padding-top: 0.75rem;
        padding-bottom: 1.12rem;
    }
}

@media only screen and (max-width: 767px) {
    .tour-item-btn>button:first-child {
        color: #fff;
    }

    .all-tours-list {
        font-size: 3.73333rem;
    }

    .all-tours-list-container {
        margin-bottom: 16rem;
    }

    .tour-item-btn>button {
        color: #fff;
    }

    .tour-item-btn>button:first-child span,
    .tour-item-btn>button a svg {
        display: none;
    }

    .northern-vietnam-overview ul li {
        font-size: 3.73333rem;
        margin-bottom: 1.5rem;
    }

    .northern-vietnam-overview p {
        font-size: 3.73333rem;
        margin-bottom: 1.5rem;
    }

    .northern-vietnam-overview h2 {
        color: #000000;
        margin: 1.5rem 0;
        font-size: 4.5rem;
    }

    .northern-vietnam-overview h3 {
        color: #000000;
        margin: 1.5rem 0;
        font-size: 4.2rem;
    }

    .northern-vietnam-overview h4 {
        margin: 2rem 0;
    }

    .northern-vietnam-overview h2 strong {
        color: #000000;
        font-size: 4.375rem;
    }

    .northern-vietnam-overview .section-title {
        font-size: 6rem;
        max-width: none;
    }
}

.all-tours-list .tour-info-detail-item>span {
    color: #454545;
}
</style>

<div class="all-tours">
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
            <span class="bread-crumb-link">/ <?php echo $name; ?></span>
        </div>
    </div>
    <div id="all-tours" class="all-tours-list-container box-container">
        <input type="hidden" data-value="<?php echo get_queried_object()->slug; ?>">
        <div class="all-tours-list">
            <?php echo do_shortcode("[allTourbySlug item=$slug]"); ?>
            <div class="loader">
                <div class="loading"></div>
            </div>
        </div>
    </div>

    <?php
    if (isset($name) && isset($content)  && !empty($content)) {
    ?>
    <div class="northern-vietnam-overview">
        <!--             <h2 class="section-title"> <?php echo $name; ?> </h2> -->
        <?php if (!empty($content)) : ?>
        <div class="northern-vietnam-content">
            <p> <?php echo $content; ?></p>
        </div>

        <?php endif; ?>

    </div>
    <div class="overview-btn">
        <button>
            SEE MORE
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                <path d="M3.83333 6L8.5 10.6667L13.1667 6" stroke="#262626" stroke-width="1.33333"
                    stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </button>
        <button>
            COLLAPSE
            <svg style="transform: rotate(180deg)" xmlns="http://www.w3.org/2000/svg" width="17" height="16"
                viewBox="0 0 17 16" fill="none">
                <path d="M3.83333 6L8.5 10.6667L13.1667 6" stroke="#262626" stroke-width="1.33333"
                    stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </button>
    </div>
</div>
<?php } ?>
<!-- </div> -->

<!-- <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->
<script src="<?php echo get_theme_file_uri() . '/assets/js/loadTourSearchV8.js?v=0.1'; ?>"> </script>

<?php
get_footer();
?>