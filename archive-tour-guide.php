<?php

/**
 * Template Name: All tours
 * Template Post Type: archieve 
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */
wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css', array(), '1.0.0');
wp_enqueue_style('allTours', get_theme_file_uri() . '/assets/css/allTours.css', array(), '1.0.0');
get_header();

$one_page_count = 12;

$data = tour_filtered_information($one_page_count);
// var_dump($data);

$filtered_tours  = $data['tours'];
// var_dump($filtered_tours);
// die();
// $page_count = $data['page_count'];

$cur_page = $_GET['page'] ?? 1;
$our_tour_search = $_GET['our_tour'] ?? null;
$start_search = $_GET['start'] ?? null;
$day_search = $_GET['day'] ?? null;
$level_search = $_GET['level'] ?? null;
?>
<style>
	.swiper.allToursPopularTOurSwiper .swiper-slide{
		border: 1px solid #C5C5C5;
	}
	.tour-item-btn>button a svg {
		width: 1rem;
		height: 1rem;
		display: none;
	}
	.tour-item-btn > button a span {
		width: 1rem;
		height: 1rem;
		display: none;
	}
	.tour-item-btn>button:nth-child(2):hover a svg {
		display: block;
	}
	.tour-item-btn>button:first-child:hover a span {
		display: block;
	}
	.all-tours-list div.text-center {
		position: relative;
		width: 88vw;
	}
	.all-tours-list div.text-center li:first-child > a,
	.all-tours-list div.text-center li:last-child > a {
		display: none;
	}
	.all-tours-list .nav-pagination>li>.current, .nav-pagination>li>a:hover, .nav-pagination>li>span:hover{
		background-color: #222 !important;
    	border-color: #222 !important;
	}
	.all-tours-list .nav-pagination>li>a, .all-tours-list .nav-pagination>li>span {
		border: unset !important;
		border-radius: unset !important;
	}
    .banner-search-tour-input-title img:nth-child(1),
    .banner-search-tour-input-title img:nth-child(5),
    .banner-search-tour-input-title img:nth-child(4) {
        display: block;
    }

    .banner-search-tour-input-choose {
        z-index: 2;
    }

    .tourList-slide-info-img-hover>img {
        position: absolute;
        width: 100%;
        height: 100%;
        z-index: -1;
        top: 0;
        bottom: 0;
        left: 0;
    }

    .info-img-hover-main-highlight p {
        color: #f1f1f1;
        font-size: 0.875rem;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: 0.00219rem;
        margin-bottom: 0.25rem;
    }

    @media only screen and (max-width: 767px) {
        .info-img-hover-main-highlight p {
            font-size: 3.7333rem;
            color: #262626;
        }
    }
</style>

<div class="all-tours">
    <div class="child-page-banner banner-trigger">
        <div class="child-page-banner-overlay">
        </div>
        <div class="child-page-banner-container">
            <h1 class="child-page-banner-title">
                Northern VietNam Motorbike Tour
            </h1>
            <p class="child-page-banner-description">
                Honda's motorcycle lineup encompasses a wide range of options, from sleek and nimble scooters to powerful and stylish sport bikes. Explore the open road with confidence on a Honda motorcycle.
            </p>
        </div>
    </div>
    <div class="breadcrumb">
        <div class="box-container">
            <span class="bread-crumb-text"><a href="/">Vietnam Motorbike Tour Expert</a></span>
            <span class="bread-crumb-link">/ All tours</span>
        </div>
    </div>
    <div class="banner-search-tour box-container">
        <div class="banner-search-tour-input our-tour-all">
            <div class="banner-search-tour-input-title">
                <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-12-1.svg">
                <span> Our Tour </span>
            </div>
            <div class="banner-search-tour-input-label">
                <span class="<?= $our_tour_search ? 'data' : '' ?>"><?= $our_tour_search ?? 'Choose Our Tour' ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                    <path d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z" fill="#C5C5C5" />
                </svg>
            </div>
            <ul class="banner-search-tour-input-choose">
                <?php
                $terms = get_terms(array('taxonomy' => 'our-tour', 'hide_empty' => false));
                foreach ($terms as $cat) {
                ?>
                    <li><?= $cat->name ?></li>
                <?php } ?>
            </ul>
        </div>
        <div class="banner-search-tour-input start-all">
            <div class="banner-search-tour-input-title">
                <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Component-147.svg">
                <span> Start City </span>
            </div>
            <div class="banner-search-tour-input-label">
                <?php
                $terms = get_terms(array('taxonomy' => 'real_location', 'hide_empty' => false));
                ?>
                <span class="<?= $start_search ? 'data' : '' ?>"><?= $start_search ??  'Choose start city' ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                    <path d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z" fill="#C5C5C5" />
                </svg>
            </div>
            <ul class="banner-search-tour-input-choose">
                <?php
                foreach ($terms as $cat) {
                ?>
                    <li><?= $cat->name ?></li>
                <?php } ?>
            </ul>
        </div>
        <div class="banner-search-tour-input number-day-all">
            <div class="banner-search-tour-input-title">
                <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group.svg">
                <span> Number of Days </span>
            </div>
            <div class="banner-search-tour-input-label">
                <?php
                $terms = get_terms(array('taxonomy' => 'number-day', 'hide_empty' => false));
                ?>
                <span class="<?= $day_search ? 'data' : '' ?>"><?= $day_search ??  'Number of days' ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                    <path d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z" fill="#C5C5C5" />
                </svg>
            </div>
            <ul class="banner-search-tour-input-choose">
                <?php
                foreach ($terms as $cat) {
                ?>
                    <li><?= $cat->name ?></li>
                <?php } ?>
            </ul>
        </div>
        <div class="banner-search-tour-input level-all">
            <div class="banner-search-tour-input-title">
                <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtcity.svg">
                <span> Tour Level </span>
            </div>
            <div class="banner-search-tour-input-label">
                <span class="<?= $level_search ? 'data' : '' ?>"><?= $level_search ?? 'Tour level' ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                    <path d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z" fill="#C5C5C5" />
                </svg>
            </div>
            <ul class="banner-search-tour-input-choose">
                <?php
                $terms = get_terms(array('taxonomy' => 'tour_level', 'hide_empty' => false));
                foreach ($terms as $cat) {
                ?>
                    <li><?= $cat->name ?></li>
                <?php } ?>
            </ul>
        </div>
        <button class="banner-button-search-tour" id="button-search-banner-tour"> SEARCH TOUR </button>
    </div>
    <div class="alltour-filter-selected">
        <div class="filter-left">
            <div class="filter-item" type="our_tour" <?= $our_tour_search ? 'style="display:block"' : '' ?>> Our Tour:
                <span><?= $our_tour_search ?></span>
                <svg class="close" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                    <path d="M9 1L1 9" stroke="#454545" stroke-linecap="round" />
                    <path d="M1 1L9 9" stroke="#454545" stroke-linecap="round" />
                </svg>
            </div>
            <div class="filter-item" type="start" <?= $start_search ? 'style="display:block"' : '' ?>> Start City:
                <span><?= $start_search ?></span>
                <svg class="close" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                    <path d="M9 1L1 9" stroke="#454545" stroke-linecap="round" />
                    <path d="M1 1L9 9" stroke="#454545" stroke-linecap="round" />
                </svg>
            </div>
            <div class="filter-item" type="day" <?= $day_search ? 'style="display:block"' : '' ?>> Number of Days:
                <span><?= $day_search ?></span>
                <svg class="close" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                    <path d="M9 1L1 9" stroke="#454545" stroke-linecap="round" />
                    <path d="M1 1L9 9" stroke="#454545" stroke-linecap="round" />
                </svg>
            </div>
            <div class="filter-item" type="level" <?= $level_search ? 'style="display:block"' : '' ?>> Tour Level:
                <span><?= $level_search ?></span>
                <svg class="close" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                    <path d="M9 1L1 9" stroke="#454545" stroke-linecap="round" />
                    <path d="M1 1L9 9" stroke="#454545" stroke-linecap="round" />
                </svg>
            </div>
        </div>
        <div class="filter-right">
            <div class="filter-right-wrapper"> Sort by:&nbsp;
                <span></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M8.00323 8.1955L4.88183 5.22614C4.72339 5.07527 4.52961 5 4.30052 5C4.07144 5 3.87776 5.07529 3.71934 5.22614L3.23758 5.68431C3.07921 5.83495 3 6.01932 3 6.23718C3 6.45504 3.07921 6.63932 3.23758 6.79019L7.4187 10.7739C7.57714 10.9246 7.77089 11 8.00001 11C8.22913 11 8.42273 10.9246 8.58123 10.7739L12.7624 6.79021C12.9208 6.63934 13 6.45508 13 6.2372C13 6.01932 12.9208 5.83497 12.7624 5.68433L12.2807 5.22616C12.1223 5.07529 11.9297 5.00002 11.7026 5.00002C11.4757 5.00002 11.2809 5.07531 11.1182 5.22616L8.00323 8.1955Z" fill="#C5C5C5" />
                </svg>
            </div>
            <ul id="sortby">
                <li data-filter data-sort="DESC">Newest</li>
                <li data-filter="popular">Popular</li>
                <li data-filter="post_views_count">Hot tour</li>
                <li data-filter="price" data-sort="ASC">Price from lowest</li>
                <li data-filter="price" data-sort="DESC">Price from highest</li>
            </ul>
        </div>
    </div>
    <div class="all-tours-list-container box-container">
        <div class="sort-mb">
            <div>
                Newest
            </div>
            <div>
                Popular
            </div>
            <div>
                Hot tour
            </div>
            <div class="price-filter-mb">
                <span>Price</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M10.6673 9.99967L8.00065 12.6663L5.33398 9.99967M5.33398 5.99967L8.00065 3.33301L10.6673 5.99967" stroke="#828282" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <ul class="price-filter-mb-list">
                    <li>
                        From highest
                    </li>
                    <li>
                        From lowest
                    </li>
                </ul>
            </div>
        </div>
        <div class="all-tours-list">
        </div>

    </div>
    <div class="allToursPopularTour">
        <h2 class="section-title"> POPULAR TOUR </h2>
        <div class="swiper aboutTextInfinite">
            <div class="swiper-wrapper">
                <div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
                <div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
                <div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
                <div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
            </div>
        </div>
        <div class="swiper allToursPopularTOurSwiper">
            <div class="swiper-wrapper">
                <?php echo do_shortcode("[popular_tour_new]"); ?>
            </div>
            <div class="swiper-button-next btn-swiper-global">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            <div class="swiper-button-prev btn-swiper-global">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            <div class="swiper-pagination"></div>
        </div>
        <div class="slide-item-hover">
            <?php echo do_shortcode("[popular_tour_new_hover]"); ?>
        </div>
    </div>
    <div class="top-destinations">
        <div class="top-destinations-heading">
            <h2 class="section-title"> Top destinations</h2>
            <button class="btn-global"> View all </button>
        </div>
        <div class="swiper topDestinationSwiper">
            <div class="swiper-wrapper">
                <?php echo do_shortcode("[amazing_destination_all]"); ?>
            </div>
            <div class="swiper-button-next btn-swiper-global">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
            <div class="swiper-button-prev btn-swiper-global">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
    <div class="northern-vietnam-overview">
        <h2 class="section-title"> Northern Vietnam Motorbike Tours Overview </h2>
        <div class="northern-vietnam-content">
            <p>As our lives revolve increasingly around material possessions, people are recognizing the significance of their overall well-being. This realization has led to a surge in the popularity of motorcycle tours in Vietnam among international travelers. These Vietnam motorbike tours offer efficient and convenient travel options, becoming a hot trend for motorcycle riders all over the world.
                One of the remarkable advantages of these tours is the opportunity to immerse oneself in the natural wonders of Vietnam, fostering stress reduction and potentially transforming one’s perspective on life. Moreover, our local tour guides can take you on hidden paths, unveiling the enchanting secrets and allure of Vietnam. Embark on any of our motorcycle tours, and you will witness firsthand the astounding beauty of Vietnam. Join us, the Vietnam Motorbike Tour Expert, for an unforgettable adventure!</p>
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

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?php echo get_theme_file_uri() . '/assets/js/searchAllTour.js'; ?>"> </script>

<?php
get_footer();
?>