<?php
// add js
function devjs()
{
    wp_enqueue_script('devjs', get_stylesheet_directory_uri() . '/assets/js/dev.js', array(), '1.0.1', true);
}
add_action('wp_enqueue_scripts', 'devjs');

/**
 * AJAC filter posts by taxonomy term
 */
function vb_filter_posts()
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

    $tax  = sanitize_text_field($_POST['params']['tax']);
    $term = sanitize_text_field($_POST['params']['term']);
    $page = intval($_POST['params']['page']);
    $qty  = intval($_POST['params']['qty']);

    /**
     * Check if term exists
     */
    if (!term_exists($term, $tax) && $term != 'all-terms') :
        $response = [
            'status'  => 501,
            'message' => 'Term doesn\'t exist',
            'content' => 0
        ];

        die(json_encode($response));
    endif;

    if ($term == 'all-terms') :

        $tax_qry[] = [
            'taxonomy' => $tax,
            'field'    => 'slug',
            'terms'    => $term,
            'operator' => 'NOT IN'
        ];
    else :
        $tax_qry[] = [
            'taxonomy' => $tax,
            'field'    => 'slug',
            'terms'    => $term,
        ];
    endif;

    /**
     * Setup query
     */
    $args = [
        'paged'          => $page,
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => $qty,
        'tax_query'      => $tax_qry,
        'orderby' => 'date',
        'order' => 'DESC'
    ];

    $qry = new WP_Query($args);
    ob_start();
    if ($qry->have_posts()) :
        echo '<div class="maybe-ydk-list">';
        while ($qry->have_posts()) : $qry->the_post(); ?>

            <div class="maybe-ydk-item">
                <a class="overlay-blogItem" href="<?php the_permalink() ?>"></a>
                <img src="<?php the_post_thumbnail_url() ?>">
                <div class="maybeYdk-category">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M2.66406 5.33301H13.3307M2.66406 5.33301V11.1998C2.66406 11.9465 2.66406 12.3197 2.80939 12.6049C2.93722 12.8558 3.14104 13.06 3.39193 13.1878C3.67686 13.333 4.05006 13.333 4.79534 13.333H11.1995C11.9447 13.333 12.3174 13.333 12.6023 13.1878C12.8532 13.06 13.0577 12.8558 13.1855 12.6049C13.3307 12.32 13.3307 11.9473 13.3307 11.2021V5.33301M2.66406 5.33301V4.7998C2.66406 4.05307 2.66406 3.67942 2.80939 3.39421C2.93722 3.14332 3.14104 2.9395 3.39193 2.81167C3.67714 2.66634 4.05079 2.66634 4.79753 2.66634H5.33073M13.3307 5.33301V4.79761C13.3307 4.05234 13.3307 3.67914 13.1855 3.39421C13.0577 3.14332 12.8532 2.9395 12.6023 2.81167C12.3171 2.66634 11.9443 2.66634 11.1975 2.66634H10.6641M10.6641 1.33301V2.66634M10.6641 2.66634H5.33073M5.33073 1.33301V2.66634" stroke="#262626" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <?php echo get_the_date('j F Y'); ?>
                    </div>
                </div>
                <h3><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h3>
                <div class="maybe-ydk-item-hover">
                    <a href="<?php the_permalink() ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M4.16675 10H15.8334M15.8334 10L10.8334 5M15.8334 10L10.8334 15" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg></a><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/sign-road.svg" alt="">
                </div>
            </div>
    <?php endwhile;

        /**
         * Pagination
         */
        vb_ajax_pager($qry, $page);

        $response = [
            'status' => 200,
            'found' => $qry->found_posts
        ];


    else :

        $response = [
            'status'  => 201,
            'message' => __('Không có bài viết nào được tìm thấy', 'cm')
        ];

        echo '</div>';

    endif;

    $response['content'] = ob_get_clean();

    die(json_encode($response));
}
add_action('wp_ajax_do_filter_posts', 'vb_filter_posts');
add_action('wp_ajax_nopriv_do_filter_posts', 'vb_filter_posts');


/**
 * Shortocde for displaying terms filter and results on page
 */
function vb_filter_posts_sc($atts)
{
    ob_start(); ?>
    <div id="container-async" data-paged="12" class="maybe-ydk box-container">
        <div class="maybe-ydk-category-list">
            <?php
            $terms = get_terms(array(
                'taxonomy' => 'post-category',
                'hide_empty' => false,
            ));
            foreach ($terms as $term) {
            ?>
                <div class="maybe-ydk-category-item">
                    <a href="<?php echo get_term_link($term) ?>" data-filter="post-category" data-term="<?php echo $term->slug; ?>" data-page="1" class="item_category"><?php echo $term->name; ?></a>
                </div>
            <?php } ?>
            <div class="maybe-ydk-category-item">
                <a data-term="all-terms" data-page="1" data-filter="post-category">View all</a>
            </div>
        </div>

        <div id="blog-post"></div>
    </div>

    <?php $result = ob_get_clean();

    return $result;
}
add_shortcode('ajax_filter_posts', 'vb_filter_posts_sc');


/**
 * Pagination
 */
function vb_ajax_pager($query = null, $paged = 1)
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
