<?php

/**
 * AJAC filter tours by taxonomy term
 */
function do_filter_tours()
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

    $start = isset($_POST['params']['start']) && $_POST['params']['start'] ? $_POST['params']['start'] : '';
    $ourTour = isset($_POST['params']['ourTour']) && ($_POST['params']['ourTour']) ? ($_POST['params']['ourTour']) : '';
    $level = isset($_POST['params']['level']) && ($_POST['params']['level']) ? ($_POST['params']['level']) : '';
    $day = isset($_POST['params']['numberDay']) && ($_POST['params']['numberDay']) ? ($_POST['params']['numberDay']) : '';
    $page = isset($_POST['params']['page']) && !empty($_POST['params']['page']) ? ($_POST['params']['page']) : 1;
    $order  = isset($_POST['params']['order']) ? ($_POST['params']['order']) : 'DESC';
    $tax  = isset($_POST['params']['tax']) ? ($_POST['params']['tax']) : '';
    $popu  = isset($_POST['params']['popular']) ? ($_POST['params']['popular']) : '';

    $posts_per_page = 12;

    $args = array(
        'post_type'      => 'tour-guide',
        'page'           => $page,
        'posts_per_page' => $posts_per_page,
        'offset'         => $page == '' && $page == 1 ? 0 : ($page - 1) * $posts_per_page,
        'tax_query'      => array('relation' => 'AND'),
        'order' => $order,
    );

    if (!empty($start)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'real_location',
            'field'    => 'name',
            'terms'    => $start,
            'operator' => 'IN',
        );
    }

    if (!empty($ourTour)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'our-tour',
            'field'    => 'name',
            'terms'    => $ourTour,
            'operator' => 'IN',
        );
    }

    if (!empty($level)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'tour_level',
            'field'    => 'name',
            'terms'    => $level,
            'operator' => 'IN',
        );
    }

    if (!empty($day)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'number-day',
            'field'    => 'name',
            'terms'    => $day,
            'operator' => 'IN',
        );
    }

    if (!empty($popu)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'popular',
            'field'    => 'slug',
            'terms'    => 'yes',
            'operator' => 'IN',
        );
    }

    if (!empty($tax)) {
        $args[] = array(
            'meta_key' => $tax,
            // 'orderby' => 'meta_value_num',
        );
    }

    if ($tax == "price") {
        $args = array(
            'post_type' => 'tour-guide', 
            'meta_key' => 'tour_price', 
            'orderby' => 'meta_value_num', 
            'order' => $order, 
            'page'           => $page,
            'posts_per_page' => $posts_per_page,
            'offset'         => $page == '' && $page == 1 ? 0 : ($page - 1) * $posts_per_page,
            'meta_query' => array(
                array(
                    'key' => 'tour_price', 
                    'type' => 'NUMERIC', 
                    'compare' => 'EXISTS' 
                )
            )
        );
    }

    $qry = new WP_Query($args);

    ob_start();
    if ($qry->have_posts()) :
        while ($qry->have_posts()) : $qry->the_post(); ?>
            <div class="all-tours-item">
                <div class="tourList-slide-info">
                    <div class="tourList-slide-info-img">
                        <a href="<?php the_permalink() ?>">
                            <img src="<?php the_post_thumbnail_url() ?>" alt="">
                        </a>
                    </div>
                    <?php
                    $rows = get_field('tour_price');
                    ?>
                    <div class="tour-item-price"> From <span> <?php if ($rows) {
                                                                    echo $rows;
                                                                } else {
                                                                    echo "1000";
                                                                } ?> USD </span> </div>
                    <h3 class="tour-item-title"> <a href="<?php the_permalink() ?>"> <?php the_title() ?></a> </h3>
                    <div class="tour-info-list">
                        <div class="tour-info-detail-item">
                            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-1.svg">
                            <span> Duration: </span>
                            <span> <?php if (get_field('duration')) {
                                        echo esc_html(get_field('duration'));
                                    } ?></span>
                        </div>
                        <div class="tour-info-detail-item">
                            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Component-147.svg">

                            <span> Destinations: </span>
                            <span>

                                <?php echo esc_html(get_field('short_destination')); ?>
                            </span>
                        </div>
                        <div class="tour-info-detail-item">
                            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/ROAD.svg">
                            <span> Tour Level: </span>
                            <?php $postId =  get_the_ID(); ?>
                            <?php $level = wp_get_object_terms($postId, 'tour_level', array('fields' => 'names')); ?>
                            <span>
                                <?php if($level){echo ($level[0]);}else{echo("Chill Level Tours");} ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="tour-item-btn">
                    <button class="book-tour-btn-g btn-global book-tour-by-item" data-slug="<?php echo get_the_ID(); ?>">
                        <a href="javascript:void(0)">BOOK NOW &nbsp; <span>+</span> </a>
                    </button>
                    <button class="details-btn btn-global">
                        <a href="<?php the_permalink(); ?>">
                            Details &nbsp;
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                                <path d="M4.08398 8H13.4173M13.4173 8L9.41732 4M13.4173 8L9.41732 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </button>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                            <path d="M3.63845 12.5565C5.19545 14.1044 7.91084 16.2499 11.0002 16.2499C14.0895 16.2499 16.8043 14.1044 18.3614 12.5565C18.772 12.1482 18.978 11.9434 19.1088 11.5426C19.202 11.2566 19.202 10.7434 19.1088 10.4574C18.978 10.0566 18.772 9.85174 18.3613 9.44347C16.8043 7.89557 14.0895 5.75 11.0002 5.75C7.91084 5.75 5.19545 7.89557 3.63845 9.44347C3.2275 9.85202 3.022 10.0564 2.8912 10.4574C2.79791 10.7434 2.79791 11.2566 2.8912 11.5426C3.022 11.9436 3.22749 12.1479 3.63845 12.5565Z" stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M9.25 11C9.25 11.9665 10.0335 12.75 11 12.75C11.9665 12.75 12.75 11.9665 12.75 11C12.75 10.0335 11.9665 9.25 11 9.25C10.0335 9.25 9.25 10.0335 9.25 11Z" stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>
                <div class="tourList-slide-info-img-hover" style="background: linear-gradient(180deg,rgba(0,0,0,0.7) 0%,rgba(0,0,0,0.70) 100%), url(<?php the_post_thumbnail_url() ?>); background-position: center; background-size: cover; background-repeat: no-repeat;">
                    <img data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/bg.jpg" alt="" class="info-img-hover-bg"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/bg.jpg" alt="" class="info-img-hover-bg" /></noscript>
                    <div class="info-img-hover-header">
                        <p class="info-img-hover-header-title">
                            <?php the_title() ?>
                        </p>
                        <div class="info-img-hover-header-price">
                            <span>From</span>
                            <?php
                                $rows = get_field('tour_price');
                                ?>
                            <span><?php if ($rows) {echo $rows;
                                                                } else {
                                                                    echo "1000";
                                                                } ?></span>
                        </div>
                    </div>
                    <div class="info-img-hover-sub">
                        <div class="info-img-hover-sub-item">
                            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-12.svg" alt="">
                            <span>Duration:</span>
                            <span> <?php if (get_field('duration')) {
                                        echo esc_html(get_field('duration'));
                                    } ?></span>
                        </div>
                        <div class="info-img-hover-sub-item">
                            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/ROAD-1.svg" alt="">
                            <span> Tour Level: </span>
                            <?php $postId =  get_the_ID(); ?>
                            <?php $level = wp_get_object_terms($postId, 'tour_level', array('fields' => 'names')); ?>
                            <span>
                                <?php if($level){echo ($level[0]);}else{echo("Chill Level Tours");} ?>
                            </span>
                        </div>
                    </div>
                    <div class="info-img-hover-main">
                        <div class="info-img-hover-main-highlight">
                            <div>HIGHLIGHT</div>
                            <?php
                            $highlights = get_field('highlight');
                            if ($highlights) {
                                foreach ($highlights as $tour) {
                            ?>
                                    <p>
                                        <?php echo ($tour['content']); ?>
                                    </p>
                                <?php }
                            } else {
                                ?>
                                <p>- Off the beaten track</p>
                                <p>- Motobike tour with local driver</p>
                                <p>- Meeting more friend long life</p>
                                <p>- Try Vietnam cuisine</p>
                                <p>- Meditation/ swimming on waterfall</p>
                                <p>- Family Dinner and more</p>
                            <?php
                            } ?>
                        </div>
                        <div class="info-img-hover-main-destination">
                            <div>DESTINATIONS:</div>
                            <ol>
                                <?php
                                $rows = get_field('destination');
                                if ($rows) {
                                    foreach ($rows as $row) { ?>
                                        <li><?php echo ($row['title']); ?> </li>
                                <?php   }
                                } ?>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

        <?php endwhile;
         echo '<div class="loader">';
        echo '<div class="loading">';
        echo '</div>';
        echo '</div>';
        /**
         * Pagination
         */
        vb_ajax_pager_tours($qry, $page);

        $response = [
            'status' => 200,
            'found' => $qry->found_posts
        ];
    else :
        $response = [
            'status'  => 201,
            'message' => '<div style="height: 5rem">Không có bài viết nào được tìm thấy</div>' . '<div class="loader"><div class="loading"></div></div>'

        ];

    endif;

    $response['content'] = ob_get_clean();

    die(json_encode($response));
}
add_action('wp_ajax_nopriv_do_filter_tours', 'do_filter_tours');
add_action('wp_ajax_do_filter_tours', 'do_filter_tours');
/**
 * Pagination
 */
function vb_ajax_pager_tours($query = null, $paged = 1)
{

    if (!$query)
        return;

    $paginate = paginate_links([

        'base'      => '%_%',
        'type'      => 'array',
        'total'     => $query->max_num_pages,
        'format'    => '#page=%#%',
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
            <ul id="number-pages" class="page-numbers pagination nav-pagination links text-center">
                <?php
                foreach ($paginate as $page) :
                ?>
                    <li><?php echo $page; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

<?php endif;
}

add_action('wp_ajax_nopriv_filterContent', 'filterContent');
add_action('wp_ajax_filterContent', 'filterContent');
function filterContent()
{
    $response = [
        'status'  => 500,
        'message' => 'Something is wrong, please try again later ...',
        'content' => false,
        'titleBanner' => false,
        'description' => false,
        'title' => false,
        'found'   => 0
    ];

    $our_tour = isset($_POST['params']['ourTour']) && $_POST['params']['ourTour'] ? $_POST['params']['ourTour'] : '';
    $term = get_term_by('name', $our_tour, 'our-tour');
    $titles = get_field('title', 'our-tour_' . $term->term_id);
    $contents = get_field('content', 'our-tour_' . $term->term_id);
    
    if($term->description != ""){
        $contentBanner = $term->description;
    }else{
        $contentBanner = "Honda's motorcycle lineup encompasses a wide range of options, from sleek and nimble scooters to powerful and stylish sport bikes. Explore the open road with confidence on a Honda motorcycle";
    }
    
    if($titles != ""){
        $title = $titles;
    }else{
        $title = "VIETNAM MOTORBIKE TOURS";
    }
    
    if($contents != ""){
        $content = $contents;
    }else{
        $content = "As our lives revolve increasingly around material possessions, people are recognizing the significance of their overall well-being. This realization has led to a surge in the popularity of motorcycle tours in Vietnam among international travelers. These Vietnam motorbike tours offer efficient and convenient travel options, becoming a hot trend for motorcycle riders all over the world.
                One of the remarkable advantages of these tours is the opportunity to immerse oneself in the natural wonders of Vietnam, fostering stress reduction and potentially transforming one’s perspective on life. Moreover, our local tour guides can take you on hidden paths, unveiling the enchanting secrets and allure of Vietnam. Embark on any of our motorcycle tours, and you will witness firsthand the astounding beauty of Vietnam. Join us, the Vietnam Motorbike Tour Expert, for an unforgettable adventure!";
    }
    
    $response['title'] = $title;
    $response['titleBanner'] = $term->name;
    $response['description'] = $contentBanner;
    $response['content'] = $content;
    die(json_encode($response));
}
