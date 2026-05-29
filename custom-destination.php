<?php

/**
 * AJAC filter posts by taxonomy term
 */
function vb_filter_destination()
{
    /**
     * Default response
     */
    $response = [
        'status'  => 500,
        'message' => 'Something is wrong, please try again later ...',
        'content' => false,
        'found'   => 0
    ];

    $discover = isset($_POST['params']['discover']) && $_POST['params']['discover'] ? $_POST['params']['discover'] : '';
    $trail = isset($_POST['params']['trail']) && ($_POST['params']['trail']) ? ($_POST['params']['trail']) : '';
    $exp = isset($_POST['params']['experience']) && ($_POST['params']['experience']) ? ($_POST['params']['experience']) : '';
    $page = isset($_POST['params']['page']) && !empty($_POST['params']['page']) ? ($_POST['params']['page']) : 1;
    $order  = isset($_POST['params']['order']) ? ($_POST['params']['order']) : 'DESC';
    $posts_per_page = 8;

    /**
     * Setup query
     */
    $args = array(
        'post_type'      => 'amazing-destination',
        'post_status'    => 'publish',
        'paged'          => $page,
        'posts_per_page' => $posts_per_page,
        'offset'         => ($page - 1) * $posts_per_page,
        'tax_query'      => array('relation' => 'AND'),
        'order'          => $order,
        'orderby'        => 'modified',
    );

    if (!empty($discover)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'discover',
            'field'    => 'name',
            'terms'    => $discover,
            'operator' => 'IN',
        );
    }

    if (!empty($trail)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'trail',
            'field'    => 'name',
            'terms'    => $trail,
            'operator' => 'IN',
        );
    }

    if (!empty($exp)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'experience',
            'field'    => 'name',
            'terms'    => $exp,
            'operator' => 'IN',
        );
    }

    $qry = new WP_Query($args);
    ob_start();

    if ($qry->have_posts()) :
        echo '<div class="swiper-wrapper">';
        while ($qry->have_posts()) : $qry->the_post();
            $lng = get_field('lng');
            $lat = get_field('lat');
            $weather = get_weather_data($lat, $lng);
            $max_temp = $weather['temp_max'] ?? "0";
            $min_temp = $weather['temp_min'] ?? "0";
            $rain_max = $weather['rain'] ?? "0";
            ?>
            <div class="swiper-slide">
                <div class="top-destinations-item-picture">
                    <a href="<?php the_permalink() ?>">
                        <img data-lazyloaded="1" src="<?php the_post_thumbnail_url() ?>" alt="" class="top-destinations-item-main-picture entered litespeed-loaded" data-ll-status="loaded">
                    </a>
                </div>
                <a href="<?php the_permalink() ?>" class="top-destinations-item-overlay"></a>
                <div>
                    <div class="top-destinations-item-info">
                        <p><a href="<?php the_permalink() ?>"><?php the_title() ?></a></p>
                        <div class="top-destinations-item-info-destination">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                <path d="M2.91666 5.78833C2.91666 8.61856 5.3926 10.959 6.48852 11.8564C6.64536 11.9848 6.72472 12.0498 6.84174 12.0827C6.93285 12.1084 7.06695 12.1084 7.15807 12.0827C7.27531 12.0497 7.35411 11.9854 7.51155 11.8565C8.60746 10.9591 11.0833 8.61882 11.0833 5.78859C11.0833 4.71752 10.6531 3.6902 9.88732 2.93284C9.12155 2.17548 8.083 1.75 7.00004 1.75C5.91707 1.75 4.87841 2.17554 4.11264 2.9329C3.34686 3.69026 2.91666 4.71726 2.91666 5.78833Z" stroke="#262626" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M5.83332 5.25C5.83332 5.89433 6.35566 6.41667 6.99999 6.41667C7.64432 6.41667 8.16666 5.89433 8.16666 5.25C8.16666 4.60567 7.64432 4.08333 6.99999 4.08333C6.35566 4.08333 5.83332 4.60567 5.83332 5.25Z" stroke="#262626" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <span><?php echo esc_html(get_field('address')); ?></span>
                        </div>
                    </div>
                    <div class="top-destinations-item-info-2">
                        <div>
                            <img data-lazyloaded="1" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/degree.svg" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/degree.svg" data-ll-status="loaded" class="entered litespeed-loaded"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/degree.svg"></noscript>
                            <span><?php echo $min_temp; ?> - <?php echo $max_temp; ?> degree</span>
                        </div>
                        <div>
                            <img data-lazyloaded="1" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/cloud-2.svg" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/cloud-2.svg" data-ll-status="loaded" class="entered litespeed-loaded"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/cloud-2.svg"></noscript>
                            <span><?php echo $rain_max ?> mm</span>
                        </div>
                        <div class="position-btn-mb">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="18" viewBox="0 0 16 18" fill="none">
                                <circle cx="8.05205" cy="5.55498" r="4.32549" fill="#1A1A1A" />
                                <path d="M9.4569 13.8594C12.7497 14.0488 15.2318 14.8951 15.2318 15.9101C15.2318 17.0637 12.0189 18.0001 8.05341 18.0001C4.08911 18.0001 0.875 17.0637 0.875 15.9101C0.875 14.9068 3.29998 14.0694 6.53476 13.8659L9.4569 13.8594Z" fill="#1A1A1A" />
                                <path d="M7.98939 0C11.096 0 13.6147 2.51865 13.6147 5.6261C13.6147 7.37995 11.2444 11.0434 9.45654 13.8593C9.26927 14.1543 9.08836 14.44 8.91724 14.7132C8.50043 15.3788 7.47825 15.3788 7.06374 14.7118C6.89608 14.442 6.71852 14.1589 6.5344 13.8657C4.75582 11.0357 2.36328 7.2733 2.36328 5.6261C2.36328 2.51865 4.88193 0 7.98939 0ZM10.5028 5.41402C10.5028 4.02878 9.37381 2.89943 7.98939 2.89943C6.60415 2.89943 5.4752 4.02878 5.4752 5.41402C5.4752 6.79845 6.60415 7.9274 7.98939 7.9274C9.37381 7.9274 10.5028 6.79845 10.5028 5.41402Z" fill="#F96515" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="tour-info-thumbs">
                    <?php
                    $item = get_field('gallery');
                    if ($item) {
                        foreach ($item as $image) {
                            ?>
                            <div>
                                <img loading="lazy" data-lazyloaded="1" src="<?php echo $image; ?>" width="700" height="467" class="entered litespeed-loaded" alt="" decoding="async" data-sizes="(max-width: 700px) 100vw, 700px" data-ll-status="loaded" sizes="(max-width: 700px) 100vw, 700px">
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
                <div class="top-destinations-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
            </div>
        <?php
        endwhile;
		echo '<div class="loader">';
        echo '<div class="loading">';
        echo '</div>';
        echo '</div>'; // Close swiper-wrapper

        /**
         * Pagination
         */
        vb_ajax_pager_destination($qry, $page);

        $response = [
            'status' => 200,
            'found' => $qry->found_posts
        ];

		else :
			$response = [
				'status'  => 201,
				'message' => '<div class="swiper-wrapper"><div class="loader"><div class="loading"></div></div><p>' . __('There are no posts yet', 'flatsome') . '</p></div>'
			];
		endif;



    $response['content'] = ob_get_clean();

    die(json_encode($response));
}

add_action('wp_ajax_do_filter_destination', 'vb_filter_destination');
add_action('wp_ajax_nopriv_do_filter_destination', 'vb_filter_destination');


/**
 * Shortocde for displaying terms filter and results on page
 */
function vb_filter_destination_sc($atts)
{
    ob_start(); ?>
    <div id="container-async" data-paged="8" class="destinations-container box-container">
        <h2 class="destinations-title section-title">AMAZING DESTINATIONS</h2>
        <div class="destinations-filter-sort">
            <div>
                Sort by:
                <span class="destinations-sorted"></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                    <path d="M8.00323 8.6955L4.88183 5.72614C4.72339 5.57527 4.52961 5.5 4.30052 5.5C4.07144 5.5 3.87776 5.57529 3.71934 5.72614L3.23758 6.18431C3.07921 6.33495 3 6.51932 3 6.73718C3 6.95504 3.07921 7.13932 3.23758 7.29019L7.4187 11.2739C7.57714 11.4246 7.77089 11.5 8.00001 11.5C8.22913 11.5 8.42273 11.4246 8.58123 11.2739L12.7624 7.29021C12.9208 7.13934 13 6.95508 13 6.7372C13 6.51932 12.9208 6.33497 12.7624 6.18433L12.2807 5.72616C12.1223 5.57529 11.9297 5.50002 11.7026 5.50002C11.4757 5.50002 11.2809 5.57531 11.1182 5.72616L8.00323 8.6955Z" fill="#C5C5C5" />
                </svg>
                <ul>
                    <li data-sort="DESC">Newest</li>
                    <li data-sort="ASC">Oldest</li>
                </ul>
            </div>
        </div>
        <div id="container-async-left" class="destinations-container-left">
			<div>
				<div class="destinations-filter-list">
                <div class="destinations-filter-item">
                    <span class="destinations-filter-item-title">DISCOVER</span>
                    <div class="destinations-filter-item-box">
                        <div id="text1" class="destinations-filter-item-box-text discover">
                            <?php
                            $terms = get_terms(array('taxonomy' => 'discover', 'hide_empty' => false));
                            ?>
                            <span class="text1">Choose an option</span>
                            <div>
                                <span id="close" type="discover" class="close">x</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M12.6654 6L7.9987 10.6667L3.33203 6" stroke="#828282" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                        <ul class="destinations-filter-item-box-select discover">
                            <?php
                            foreach ($terms as $cat) {
                            ?>
                                <li data-filter="discover" data-page="1" data-term="<?php echo $cat->name; ?>">
                                    <?= $cat->name ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                <div class="destinations-filter-item">
                    <span class="destinations-filter-item-title">TRAILS IN</span>
                    <div class="destinations-filter-item-box">
                        <div id="text2" class="destinations-filter-item-box-text trails">
                            <?php
                            $terms = get_terms(array('taxonomy' => 'trail', 'hide_empty' => false));
                            ?>
                            <span class="text2">Choose an option</span>
                            <div>
                                <span id="close1" type="trails" class="close">x</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M12.6654 6L7.9987 10.6667L3.33203 6" stroke="#828282" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                        <ul class="destinations-filter-item-box-select">
                            <?php
                            foreach ($terms as $cat) {
                            ?>
                                <li data-filter="trail" data-page="1" data-term="<?php echo $cat->name; ?>"> <?= $cat->name ?>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                <div class="destinations-filter-item">
                    <span class="destinations-filter-item-title">FOR RIDER</span>
                    <div class="destinations-filter-item-box">
                        <div id="text3" class="destinations-filter-item-box-text rider">
                            <?php
                            $terms = get_terms(array('taxonomy' => 'experience', 'hide_empty' => false));
                            ?>
                            <span class="text3">Choose an option</span>
                            <div>
                                <span id="close2" type="rider" class="close">x</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M12.6654 6L7.9987 10.6667L3.33203 6" stroke="#828282" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                        <ul class="destinations-filter-item-box-select">
                            <?php
                            foreach ($terms as $cat) {
                            ?>
                                <li data-filter="experience" data-page="1" data-term="<?php echo $cat->name; ?>">
                                    <?= $cat->name ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="map-content content-right">
                <img src="/wp-content/uploads/2024/01/Property-1Group-1000004112.svg">
                <a href="/amazing-destination/sapa-motorbike-tours-and-more/">SaPa</a>
               	<a href="/amazing-destination/why-ha-giang-loop-tour-is-a-must-do/">Ha Giang</a>
                <a href="/amazing-destination/cao-bang-motorbike-northeast-vietnam/">Cao Bang</a>
                <a href="/amazing-destination/hanoi-motorbike-ride/">Ha Noi Capital</a>
                <a href="/amazing-destination/hue-ancient-capital-of-vietnam/">Hue</a>
                <a href="/amazing-destination/hoi-an-vietnam/">Hoi An</a>
                <a href="/amazing-destination/central-highlands-vietnam-offroad-motorcycle-ride-vietnam/">Central Highland <br> (Tay Nguyen)</a>
                <a href="/amazing-destination/the-ho-chi-minh-trail-motorbike-ride-from-north-to-south-vietnam/">Ho Chi Minh City</a>
                <a href="/amazing-destination/mekong-delta-south-vietnam-peaceful-land-with-rich-history-culture/">Mekong Delta</a>
                <a href="/amazing-destination/the-ho-chi-minh-trail-motorbike-ride-from-north-to-south-vietnam/">Ho Chi Minh trail</a>
                <span>Hoang Sa islands <br> (Vietnam)</span>
                <span>Truong Sa islands <br> (Vietnam)</span>
            </div>
        </div>
			</div>
            
        <div class="destinations-container-right">
            <div class="top-destinations">
                <div id="content-amazing" class="swiper topDestinationSwiper">
                    <?php echo do_shortcode("[allDestination]"); ?>
                    <div class="loader">
                        <div class="loading"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $result = ob_get_clean();

    return $result;
}
add_shortcode('ajax_filter_destination', 'vb_filter_destination_sc');


/**
 * Pagination
 */
function vb_ajax_pager_destination($query = null, $paged = 1)
{

    if (!$query)
        return;
	$big = 999999999;
    $paginate = paginate_links([
		'base'      => '%_%',
        'type'      => 'array',
        'total'     => $query->max_num_pages,
		'format' => '?paged=%#%',
        'current'   => max(1, $paged),
        'prev_text' => '<svg xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none"> <path d="M5.47544 0.285767L0.525391 5.00005L5.47544 9.71434" stroke="#9E1F63" stroke-width="0.600003"/> </svg>',
        'next_text' => '<svg xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none">
  <path d="M0.527344 9.71434L5.47739 5.00005L0.527344 0.285767" stroke="#9E1F63" stroke-width="0.600003"/>
</svg>',
        'mid_size' => 1,
        'end_size' => 1
    ]);

	
    if ($query->max_num_pages > 1) : ?>

        <div class="text-center">
            <ul class="page-numbers pagination nav-pagination links text-center">
                <?php
                foreach ($paginate as $page) :
                ?>
                    <li><?php echo $page; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

<?php endif;
}
