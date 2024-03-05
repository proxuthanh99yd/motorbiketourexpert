<?php
require_once('custom-function.php');
require_once('custom-destination.php');
require_once('custom-searchtour.php');

function add_custom_scripts_and_styles()
{
    if (is_page('gallery')) {
        wp_enqueue_script('custom-script1', get_stylesheet_directory_uri() . '/assets/js/gallery.js', array(), '1.0.26', true);
        wp_enqueue_style('global', get_stylesheet_directory_uri() . '/assets/css/global.css', array(), '1.0.1', 'all');
        wp_enqueue_style('gallery', get_stylesheet_directory_uri() . '/assets/css/gallery.css', array(), '1.0.0', 'all');
    }
    if (is_page('tour-callendar')) {
        wp_enqueue_script('custom-script1', get_stylesheet_directory_uri() . '/assets/js/gallery.js', array(), '1.0.0', true);
        wp_enqueue_style('global', get_stylesheet_directory_uri() . '/assets/css/global.css', array(), '1.0.1', 'all');
        wp_enqueue_style('gallery', get_stylesheet_directory_uri() . '/assets/css/gallery.css', array(), '1.0.0', 'all');
    }
    if (is_page("useful-blog")) {
        wp_enqueue_script('dev-js', get_stylesheet_directory_uri() . '/assets/js/dev.js', array(), '1.0.9', true);
    }
    if (is_page("destination")) {
        wp_enqueue_script('destination-js', get_stylesheet_directory_uri() . '/assets/js/destination.js', array(), '1.0.1', true);
    }
    if (is_archive()) {
        wp_enqueue_script('all-tours-script', get_theme_file_uri('/assets/js/allTours.js'), array('jquery'), '1.0.7', true);
    }
}

add_action('wp_enqueue_scripts', 'add_custom_scripts_and_styles');

function cptui_register_my_cpts()
{
    /**
     * Post Type: Tour.
     */

    $labels = [
        "name" => __("Tour", "flatsome"),
        "singular_name" => __("Tour", "flatsome"),
    ];

    $args = [
        "label" => __("Tour", "flatsome"),
        "labels" => $labels,
        "description" => "",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "has_archive" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "rewrite" => ["slug" => "tour", "with_front" => true],
        "query_var" => true,
        "menu_icon" => "dashicons-location-alt",
        "supports" => ["title", "thumbnail", "editor"],
        "show_in_graphql" => false,
    ];

    register_post_type("tour-guide", $args);

    /**
     * Post Type: FAQ.
     */

    $labels = [
        "name" => __("Faq", "flatsome"),
        "singular_name" => __("Faq", "flatsome"),
    ];

    $args = [
        "label" => __("Faq", "flatsome"),
        "labels" => $labels,
        "description" => "",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "has_archive" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "rewrite" => ["slug" => "faq", "with_front" => true],
        "query_var" => true,
        "menu_icon" => "dashicons-location-alt",
        "supports" => ["title", "thumbnail", "editor"],
        "show_in_graphql" => false,
    ];

    register_post_type("faq", $args);

    /**
     * Post Type: Motor
     */

    $labels = [
        "name" => __("Motor", "flatsome"),
        "singular_name" => __("Motor", "flatsome"),
    ];

    $args = [
        "label" => __("Motor", "flatsome"),
        "labels" => $labels,
        "description" => "",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "has_archive" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "rewrite" => ["slug" => "motor", "with_front" => true],
        "query_var" => true,
        "menu_icon" => "dashicons-car",
        "supports" => ["title", "thumbnail", "editor"],
        "show_in_graphql" => false,
    ];

    register_post_type("motor", $args);

    /**
     * Post Type: Expert
     */

    $labels = [
        "name" => __("Expert", "flatsome"),
        "singular_name" => __("Expert", "flatsome"),
    ];

    $args = [
        "label" => __("Expert", "flatsome"),
        "labels" => $labels,
        "description" => "",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "has_archive" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "rewrite" => ["slug" => "agent", "with_front" => true],
        "query_var" => true,
        "menu_icon" => "dashicons-businessman",
        "supports" => ["title", "thumbnail", "editor"],
        "show_in_graphql" => false,
    ];

    register_post_type("agent", $args);

    /**
     * Post Type: Amazing Destination
     */

    $labels = [
        "name" => __("Amazing Destination", "flatsome"),
        "singular_name" => __("Amazing Destination", "flatsome"),
    ];

    $args = [
        "label" => __("Amazing Destination", "flatsome"),
        "labels" => $labels,
        "description" => "",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "has_archive" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "rewrite" => ["slug" => "amazing-destination", "with_front" => true],
        "query_var" => true,
        "menu_icon" => "dashicons-car",
        "supports" => ["title", "thumbnail", "editor"],
        "show_in_graphql" => false,
    ];

    register_post_type("amazing-destination", $args);

    /**
     * Post Type:Shop
     */

    $labels = [
        "name" => __("Souvernir", "flatsome"),
        "singular_name" => __("Souvernir", "flatsome"),
    ];

    $args = [
        "label" => __("Souvernir", "flatsome"),
        "labels" => $labels,
        "description" => "",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "has_archive" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "rewrite" => ["slug" => "souvernir", "with_front" => true],
        "query_var" => true,
        "menu_icon" => "dashicons-store",
        "supports" => ["title", "thumbnail", "editor"],
        "show_in_graphql" => false,
    ];

    register_post_type("souvernir", $args);
	
}

add_action("init", "cptui_register_my_cpts");

function cptui_register_my_taxes()
{
    /**
     * Taxonomy: Category Faq
     */

    $labels = [
        "name" => __("Category", "flatsome"),
        "singular_name" => __("Category", "flatsome"),
    ];

    $args = [
        "label" => __("Category", "flatsome"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => ["slug" => "category", "with_front" => true],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "rest_base" => "tour_time",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy("category", ["faq"], $args);

    /**
     * Taxonomy: Thoi Gian
     */

    $labels = [
        "name" => __("Time", "flatsome"),
        "singular_name" => __("Time", "flatsome"),
    ];

    $args = [
        "label" => __("Time", "flatsome"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => ["slug" => "thoi-gian", "with_front" => true],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "rest_base" => "tour_time",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy("tour_time", ["tour-guide"], $args);

    /**
     * Taxonomy: Nam
     */

    $labels = [
        "name" => __("Year", "flatsome"),
        "singular_name" => __("Year", "flatsome"),
    ];

    $args = [
        "label" => __("Year", "flatsome"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => ["slug" => "tour_year", "with_front" => true],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "rest_base" => "tour_year",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy("tour_year", ["tour-guide"], $args);

    /**
     * Taxonomy: Nơi xuất phát
     */

    $labels = [
        "name" => __("Nơi xuất phát", "flatsome"),
        "singular_name" => __("Nơi xuất phát", "flatsome"),
    ];

    $args = [
        "label" => __("Nơi xuất phát", "flatsome"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => [
            "slug" => "start",
            "with_front" => true,
            "hierarchical" => true,
        ],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "rest_base" => "real_location",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy("real_location", ["tour-guide"], $args);

    /**
     * Taxonomy: Number days
     */

    $labels = [
        "name" => __("Khoảng Ngày", "flatsome"),
        "singular_name" => __("Khoảng Ngày", "flatsome"),
    ];

    $args = [
        "label" => __("Khoảng Ngày", "flatsome"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => [
            "slug" => "number-day",
            "with_front" => true,
            "hierarchical" => true,
        ],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "rest_base" => "number-day",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy("number-day", ["tour-guide"], $args);

    /**
     * Taxonomy: our tour
     */

    $labels = [
        "name" => __("Our Tour", "flatsome"),
        "singular_name" => __("Our Tour", "flatsome"),
    ];

    $args = [
        "label" => __("Our Tour", "flatsome"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => ["slug" => "our-tour", "with_front" => true],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "rest_base" => "our-tour",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy("our-tour", ["tour-guide"], $args);

    /**
     * Taxonomy: number day
     */

    $labels = [
        "name" => __("Avaiable", "flatsome"),
        "singular_name" => __("Avaiable", "flatsome"),
    ];

    $args = [
        "label" => __("Avaiable", "flatsome"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => ["slug" => "avaiable", "with_front" => true],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "rest_base" => "tour_avaiable",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy("tour_avaiable", ["tour-guide"], $args);


    /**
     * Taxonomy: Level.
     */

    $labels = [
        "name" => __("Level", "flatsome"),
        "singular_name" => __("Level", "flatsome"),
    ];

    $args = [
        "label" => __("Level", "flatsome"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => [
            "slug" => "level",
            "with_front" => true,
            "hierarchical" => true,
        ],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "rest_base" => "tour_level",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy("tour_level", ["tour-guide"], $args);

    /**
     * Taxonomy: Popular
     */

    $labels = [
        "name" => __("Popular", "flatsome"),
        "singular_name" => __("Popular", "flatsome"),
    ];

    $args = [
        "label" => __("Popular", "flatsome"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => [
            "slug" => "popular",
            "with_front" => true,
            "hierarchical" => true,
        ],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "rest_base" => "popular",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy("popular", ["tour-guide"], $args);


    /**
     * Taxonomy: Suitable type.
     */

    $labels = [
        "name" => __("Suitable type", "flatsome"),
        "singular_name" => __("Suitable type", "flatsome"),
    ];

    $args = [
        "label" => __("Suitable type", "flatsome"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => [
            "slug" => "level",
            "with_front" => true,
            "hierarchical" => true,
        ],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "rest_base" => "suitable_type",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy("suitable_type", ["tour-guide"], $args);

    /**
     * Taxonomy: Category souvernir
     */

    $labels = [
        "name" => __("Category", "flatsome"),
        "singular_name" => __("Category", "flatsome"),
    ];

    $args = [
        "label" => __("Category", "flatsome"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => ["slug" => "souvernir-category", "with_front" => true, "hierarchical" => true,],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "rest_base" => "tour_time",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy("souvernir-category", ["souvernir"], $args);

    /**
     * Taxonomy: Discover
     */

    $labels = [
        "name" => __("Discover", "flatsome"),
        "singular_name" => __("Discover", "flatsome"),
    ];

    $args = [
        "label" => __("Discover", "flatsome"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => ["slug" => "discover", "with_front" => true, "hierarchical" => true,],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "rest_base" => "discover",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy("discover", ["amazing-destination"], $args);

    /**
     * Taxonomy: Trail
     */

    $labels = [
        "name" => __("Trail", "flatsome"),
        "singular_name" => __("Trail", "flatsome"),
    ];

    $args = [
        "label" => __("Trail", "flatsome"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => ["slug" => "trail", "with_front" => true, "hierarchical" => true,],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "rest_base" => "trail",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy("trail", ["amazing-destination"], $args);

    /**
     * Taxonomy: Exprience
     */

    $labels = [
        "name" => __("Exprience", "flatsome"),
        "singular_name" => __("Exprience", "flatsome"),
    ];

    $args = [
        "label" => __("Experience", "flatsome"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => ["slug" => "exprience", "with_front" => true, "hierarchical" => true,],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "rest_base" => "exprience",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy("experience", ["amazing-destination"], $args);
}
add_action("init", "cptui_register_my_taxes");

// setting acf

add_action( 'admin_menu', 'rudr_top_lvl_menu' );
 
function rudr_top_lvl_menu(){
 
	add_menu_page(
		'Sale Settings', // page <title>Title</title>
		'Sale', // link text
		'manage_options', // user capabilities
		'rudr_sale', // page slug
		'rudr_sale_page_callback', // this function prints the page content
		'dashicons-tag', // icon (from Dashicons for example)
		55// menu position
	);
}
 
function rudr_sale_page_callback(){
	?>
		<div class="wrap">
			<h1><?php echo get_admin_page_title() ?></h1>
			<form method="post" action="options.php">
				<?php
					settings_fields( 'rudr_sale_settings' ); // settings group name
					do_settings_sections( 'rudr_sale' ); // just a page slug
					submit_button(); // "Save Changes" button
				?>
			</form>
		</div>
	<?php
}

add_action( 'admin_init',  'rudr_settings_fields' );
function rudr_settings_fields(){

	// I created variables to make the things clearer
	$page_slug = 'rudr_sale';
	$option_group = 'rudr_sale_settings';

	// 1. create section
	add_settings_section(
		'rudr_section_id', // section ID
		'', // title (optional)
		'', // callback function to display the section (optional)
		$page_slug
	);

	// 2. register fields
	register_setting( $option_group, 'sale_on', 'rudr_sanitize_checkbox' );

	// 3. add fields
	add_settings_field(
		'sale',
		'Display sale',
		'rudr_checkbox', // function to print the field
		$page_slug,
		'rudr_section_id' // section ID
	);


}
// custom callback function to print checkbox field HTML
function rudr_checkbox( $args ) {
	$value = get_option( 'sale_on' );
	?>
		<label>
			<input type="checkbox" name="sale_on" <?php checked( $value, 'yes' ) ?> /> Yes
		</label>
	<?php
}

// custom sanitization function for a checkbox field
function rudr_sanitize_checkbox( $value ) {
	return 'on' == $value ? 'yes' : 'no';
}

add_action( 'admin_notices', 'rudr_notice' );

function rudr_notice() {

	if(
		isset( $_GET[ 'page' ] ) 
		&& 'rudr_slider' == $_GET[ 'page' ]
		&& isset( $_GET[ 'settings-updated' ] ) 
		&& true == $_GET[ 'settings-updated' ]
	) {
		?>
			<div class="notice notice-success is-dismissible">
				<p>
					<strong>Sale settings saved.</strong>
				</p>
			</div>
		<?php
	}

}



// code function

function challenging_tour($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'tour_level',
                'terms' => 'challenging',
                'field' => 'slug',
            )
        ),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('content-tour-guide');
        endwhile; ?>
        <?= wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('challenging_tour', 'challenging_tour');

function challenging_tour_hover($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'tour_level',
                'terms' => 'challenging',
                'field' => 'slug',
            )
        ),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/item_hover');
        endwhile; ?>
        <?= wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('challenging_tour_hover', 'challenging_tour_hover');

function chill_tour($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'tour_level',
                'terms' => 'chill',
                'field' => 'slug',
            )
        ),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('content-tour-guide');
        endwhile; ?>
        <?php wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('chill_tour', 'chill_tour');

function chill_tour_hover($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'tour_level',
                'terms' => 'chill',
                'field' => 'slug',
            )
        ),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/item_hover');
        endwhile; ?>
        <?php wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('chill_tour_hover', 'chill_tour_hover');

function average_tour($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'tour_level',
                'terms' => 'average',
                'field' => 'slug',
            )
        ),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('content-tour-guide');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('average_tour', 'average_tour');

function average_tour_hover($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'tour_level',
                'terms' => 'average',
                'field' => 'slug',
            )
        ),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/item_hover');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('average_tour_hover', 'average_tour_hover');

function avaiable_tour($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 8,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'tour_avaiable',
                'terms' => 'yes',
                'field' => 'slug',
            )
        ),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('content-tour-guide3');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('avaiable_tour', 'avaiable_tour');

function amazing_destination($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'amazing-destination',
        'post_status' => 'publish',
        'posts_per_page' => 5,
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $my_query = new wp_query($arr);

    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('content-amazing-destination');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('amazing_destination', 'amazing_destination');

function amazing_destination_all($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'amazing-destination',
        'post_status' => 'publish',
        'posts_per_page' => 8,
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/des_amazing');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('amazing_destination_all', 'amazing_destination_all');


function bike($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'motor',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        // 'tax_query' => array(
        //     array(
        //         'taxonomy' => 'tour_avaiable',
        //         'terms' => 'yes',
        //         'field' => 'slug',
        //     )
        // ),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('content-bike');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('bike', 'bike');

function agent($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'agent',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/tour_guide');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('agent', 'agent');

function agentview($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'agent',
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/tour_guide_view');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('agentview', 'agentview');

function agentcontent($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'agent',
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/tour_guide_content');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('agentcontent', 'agentcontent');

function popub_motor($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'motor',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/popub_motor');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('popub_motor', 'popub_motor');

function orther_motor($atts)
{
    ob_start();
    $current_post_id = get_the_ID();
    $arr = array(
        'post_type'  => 'motor',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'post__not_in'   => array($current_post_id),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('content-bike');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('orther_motor', 'orther_motor');

function popular_tour($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'popular',
                'terms' => 'yes',
                'field' => 'slug',
            )
        ),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('content-popular');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('popular_tour', 'popular_tour');

function popular_tour_new($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'popular',
                'terms' => 'yes',
                'field' => 'slug',
            )
        ),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/popular_item');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('popular_tour_new', 'popular_tour_new');

function popular_tour_new_hover($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'popular',
                'terms' => 'yes',
                'field' => 'slug',
            )
        ),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/popular_item_hover');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('popular_tour_new_hover', 'popular_tour_new_hover');

function all_tour($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 8,
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('content-tour-guide');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('all_tour', 'all_tour');

function all_blog($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/btp_blog');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('all_blog', 'all_blog');

function comparestrlw($a, $b)
{
    if (strtolower(trim($a)) == strtolower(trim($b))) {
        return true;
    }
    return false;
}

function get_all_amazing_destination_by_filter($discover = '', $trail_in = '', $exp = '', $order_by = '')
{
    $result = [];
    // Query Argument
    if (isset($order_by)) {
        $args = array(
            'post_type' => 'amazing-destination',
            'post_status' => 'publish',
            'orderby' => 'post_date',
            'order' => $order_by,
            'tax_query' => array(
                array(
                    'taxonomy' => 'discover',
                    'terms' => $discover,
                    'field' => 'name',
                ),
                array(
                    'taxonomy' => 'trail',
                    'terms' => $trail_in,
                    'field' => 'name',
                ),
                array(
                    'taxonomy' => 'experience',
                    'terms' => $exp,
                    'field' => 'name',
                )
            ),
        );
    } else {
        $args = array(
            'post_type' => 'amazing-destination',
            'post_status' => 'publish',
            'tax_query' => array(
                array(
                    'taxonomy' => 'discover',
                    'terms' => $discover,
                    'field' => 'name',
                ),
                array(
                    'taxonomy' => 'trail',
                    'terms' => $trail_in,
                    'field' => 'name',
                ),
                array(
                    'taxonomy' => 'experience',
                    'terms' => $exp,
                    'field' => 'name',
                )
            ),
        );
    }

    // The Query
    $posts = new WP_Query($args);

    if ($posts->have_posts()) {
        while ($posts->have_posts()) {
            $posts->the_post();
            $destination = get_post();
            $result[] = $destination;
        }
    }
    return $result;
}


function tour_by_filter()
{
    $ourTour = $_POST['our_tour'];
    $level = $_POST['level'];
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'tax_query' => array(
            array(
                'taxonomy' => 'our-tour',
                'terms' => $ourTour,
                'field' => 'name',
            )
        ),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/item_tour');
        endwhile; ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nàos', 'flatsome'); ?></p>
    <?php endif;
    wp_reset_postdata();
}
add_action('wp_ajax_nopriv_tour_by_filter', 'tour_by_filter');
add_action('wp_ajax_tour_by_filter', 'tour_by_filter');


function get_ajax_amazing_destination_home()
{
    $response = '';
    $discover = $_POST['discover'] ?? '';
    $trail_in = $_POST['trail_in'] ?? '';
    $exp = $_POST['exp'] ?? '';

    $destinations = get_all_amazing_destination_by_filter($discover, $trail_in, $exp);
    $destinations = array_chunk($destinations, 10);
    $array_des = $destinations[0] ?? [];

    $response .= get_template_part('template-parts/amazing_destination_home', null, ['destinations' => $array_des]);

    echo $response;
    exit; // leave ajax call
}

add_action('wp_ajax_get_ajax_amazing_destination_home', 'get_ajax_amazing_destination_home');
add_action('wp_ajax_nopriv_get_ajax_amazing_destination_home', 'get_ajax_amazing_destination_home');

// -----------------------Filter All Tour---------------------------------------------------

function get_ajax_all_tour_by_filter()
{
    $response = '';
    $start = $_POST['start'] ?? '';
    $our_tour = $_POST['our_tour'] ?? '';
    $number_day = $_POST['number_day'] ?? '';
    $level = $_POST['level'] ?? '';
    $price = $_POST['price'] ?? '';
    if ($price === "From highest") {
        $order = "DESC";
    } else {
        $order = "ASC";
    }
    $allTourSearch = get_all_tour_by_filter($start, $our_tour, $number_day, $level, $order);
    echo $response;
    exit;
}

add_action('wp_ajax_get_ajax_all_tour', 'get_ajax_all_tour');
add_action('wp_ajax_nopriv_get_ajax_all_tour', 'get_ajax_all_tour');

// function get_ajax_amazing_destination_page() {
//     $response = '';
//     $discover = $_POST['discover'] ?? '';
//     $trail_in = $_POST['trail_in'] ?? '';
//     $exp = $_POST['exp'] ?? '';
// 	$order_by = $_POST['order_by'] ?? '';
// 	if($order_by === "Relevance"){
// 		$order = "DESC";
// 	}else{
// 		$order = "ASC";
// 	}
//     $destinations = get_all_amazing_destination_by_filter($discover, $trail_in, $exp, $order);
//     $destinations = array_chunk($destinations, 10);
//     $array_des = $destinations[0] ?? [];

// //     $response .= get_template_part('template-parts/content-amazing-destination');
//   $response .= get_template_part('template-parts/amazing_destination_page', null, ['destinations' => $array_des] ); 

//     echo $response;
//     exit; // leave ajax call
// }

// add_action('wp_ajax_get_ajax_amazing_destination_page', 'get_ajax_amazing_destination_page');
// add_action('wp_ajax_nopriv_get_ajax_amazing_destination_page', 'get_ajax_amazing_destination_page');

function get_list_tour_level($tour)
{
    $result = [];
    $term_list = get_the_terms($tour->ID, 'tour_level');
    if (!$term_list) {
        return $result;
    }
    foreach ($term_list as $level) {
        $result[] = trim($level->name);
    }
    return array_unique($result);
}


function get_tour_level($tour)
{
    $tourlevel = get_field('tour_level', $tour->ID);
    return $tourlevel;
    //     $list = get_list_tour_level($tour);
    //     return $list[0] ?? '';
}

function tour_filtered_information($posts_per_page = 8)
{
    $page = $_GET['page'] ?? 1;
    $start = trim($_GET['start'] ?? '');
    $ourTour = trim($_GET['our_tour'] ?? '');
    $level = trim($_GET['level'] ?? '');
    $day = $_GET['day'] ?? '';
    $order  = 'DESC';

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

    $filtered_tours = [];

    $query = new WP_Query($args);
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            $tour = get_post();

            //choose tour
            $filtered_tours[] = $tour;

        endwhile;
        wp_reset_postdata();
    endif;


    return [
        'tours' => $filtered_tours,
        // 'page_count' => $page_count
    ];
}


/**
 * Pagination
 */
function ajax_pager_destination($query = null, $paged = 1)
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


function min_price_tour($tour)
{
    $prices = get_field('tour_price', $tour->ID);

    return $prices;
}

function get_combine_destination_tour($tour)
{
    $rs = '';
    if (!$tour->tour_details) {
        $tour_details = get_field('tour_details', $tour->ID);
        $tour->tour_details = $tour_details;
    }
    foreach ($tour->tour_details as $detail) {
        $des = $detail['end_location'] ?? '';
        $rs = $rs . $des . '-';
    }
    return $rs;
}

function get_short_destination($tour)
{

    $shortdes = get_field('short_destination', $tour->ID);
    if (!$shortdes) {
        return "";
    }
    return $shortdes;
}

function get_tour_highlight($tour)
{
    $rs = '';
    $hls = get_field('highlight', $tour->ID);
    if (!$hls) {
        return "";
    }
    foreach ($hls as $hl) {
        $content = $hl['content'] ?? '';
        $rs .= "<span>{$content}</span>";
    }
    return $rs;
}

function init_data_for_tour($tour)
{
    $tour_details = get_field('tour_details', get_the_ID());
    $tour->tour_details = $tour_details ? $tour_details : [];
    $tour->number_day = count($tour->tour_details);
}

function get_list_popular_tour()
{
    $result = [];
    $args = array(
        'post_type' => 'tour-guide',
        'posts_per_page' => 10,
        'post_status' => 'publish'
    );
    $query = new WP_Query($args);
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            $tour = get_post();
            init_data_for_tour($tour);
            $result[] = $tour;
        endwhile;
        wp_reset_postdata();
    endif;
    return $result;
}


function get_list_our_tour()
{
    $categories = get_terms([
        'taxonomy' => 'our-tour',
        'hide_empty' => false
    ]);
    return $categories;
}

function get_list_our_tour_array_name()
{
    $categories = get_list_our_tour();
    $result = [];

    foreach ($categories as $cat) {
        $result[] = $cat->name;
    }
    $result = array_unique($result);
    return $result;
}

function get_all_filter_join_tour($month,$year, $limit = 10)
{
    $month = $month;
    $year = $year;
    $result = [];
    // Query Arguments
    $args = array(
         'post_type'     => 'tour-guide',
        'tax_query'     => array('relation' => 'AND'),
    );
    
    if (!empty($month)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'tour_time',
            'field'    => 'slug',
            'terms'    => $month,
        );
    }

    if (!empty($year)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'tour_year',
            'field'    => 'slug',
            'terms'    => $year,
        );
    }

    // The Query
    $posts = new WP_Query($args);
    if ($posts->have_posts()) {
        while ($posts->have_posts()) {
            $posts->the_post();
            $tour = get_post();
            $result[] = $tour;
            if (count($result) > $limit) {
                break;
            }
        }
    }
    return $result;
}

function get_ajax_filter_join_tour_home()
{
    $month = $_POST['params']['month'] ?? '';
    $year = $_POST['params']['year'] ?? '';
    echo content_join_tour($month, $year);
    exit; // leave ajax call
}

add_action('wp_ajax_get_ajax_filter_join_tour_home', 'get_ajax_filter_join_tour_home');
add_action('wp_ajax_nopriv_get_ajax_filter_join_tour_home', 'get_ajax_filter_join_tour_home');

function content_join_tour($month = null,$year = null)
{
    if (!$month) {
        $month = intval(date('m'));
    }
    if (!$year) {
        $year = intval(date('y'));
    }
    $rs = '';
    $tours = get_all_filter_join_tour($month,$year);
    $rs .= get_template_part('template-parts/filter_join_tour_home', null, ['tours' => $tours]);
    return $rs;
}

add_shortcode('content_join_tour', 'content_join_tour');




function get_ajax_filter_tour_callendar()
{
    $atts['year'] = $_POST['year'] ?? '';
    echo tour_month($atts);
    exit; // leave ajax call
}

add_action('wp_ajax_get_ajax_filter_tour_callendar', 'get_ajax_filter_tour_callendar');
add_action('wp_ajax_nopriv_get_ajax_filter_tour_callendar', 'get_ajax_filter_tour_callendar');

function tour_month($atts)
{
    if ($atts['year'] == '') {
        $atts['year'] =  '20' . intval(date('y'));
    }
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
			'relation' => 'AND',
            array(
                'taxonomy' => 'tour_time',
                'terms' => $atts['time'],
                'field' => 'slug',
            ),
            array(
                'taxonomy' => 'tour_year',
                'terms' => $atts['year'],
                'field' => 'slug',
            ),
			array(
				'taxonomy' => 'callendar',
				'terms' => 'yes',
				'field' => 'slug'
			)
        ),
    );
    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('content-tour-guide3');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('tour_month', 'tour_month');

function tour_month_hover($atts)
{
    if ($atts['year'] == '') {
        $atts['year'] =  '20' . intval(date('y'));
    }
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
			'relation' => 'AND',
            array(
                'taxonomy' => 'tour_time',
                'terms' => $atts['time'],
                'field' => 'slug',
            ),
            array(
                'taxonomy' => 'tour_year',
                'terms' => $atts['year'],
                'field' => 'slug',
            ),
			array(
				'taxonomy' => 'callendar',
				'terms' => 'yes',
				'field' => 'slug'
			)
        ),
    );
    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/item_hover');
        endwhile;
        wp_reset_postdata(); ?>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('tour_month_hover', 'tour_month_hover');


function all_tour_hover($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 8,
        'orderby' => 'date',
        'order' => 'DESC'
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/item_hover');
        endwhile;
        wp_reset_postdata(); ?>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('all_tour_hover', 'all_tour_hover');

function get_all_motor_array()
{
    $rs = [];

    $args = array(
        'post_type' => array('motor')
    );

    $data_field_title = [];

    // The Query
    $posts = new WP_Query($args);
    if ($posts->have_posts()) {
        while ($posts->have_posts()) {
            $posts->the_post();
            $motor = get_post();
            $entity = [];
            $entity['thumbnail'] = wp_get_attachment_url(get_post_thumbnail_id($motor->ID), 'thumbnail');
            $entity['name'] = $motor->post_title;
            $entity['link'] = get_permalink();
            $entity['id'] = $motor->ID;
            $subfields = acf_maybe_get_field('vehicle_infor_item', $motor->ID)['sub_fields'];
            foreach ($subfields as $field) {
                $data_field_title[$field['name']] = $field['label'];
            }
            $attribute_data = get_field('vehicle_infor_item', $motor->ID);
            foreach ($attribute_data as $att_key => $value) {
                $entity['attribute'][$att_key] = [
                    'label' => $data_field_title[$att_key],
                    'value' => $value
                ];
            }

            $rs[$motor->ID] = $entity;
        }
    }
    return $rs;
}

function get_all_att_key_bike($bikes)
{
    $rs = [];
    foreach ($bikes as $bike) {
        if (!empty($bike['attribute'])) {
            foreach ($bike['attribute'] as $key => $item) {
                $rs[$key] = $item['label'];
            }
        }
    }
    return array_unique($rs);
}

function souvernir_slide($atts)
{
    ob_start();

    $arr = array(
        'post_type'  => 'souvernir',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'souvernir-category',
                'terms' => $atts['item'],
                'field' => 'slug',
            )
        ),
    );
    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/item_souverni');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('souvernir_slide', 'souvernir_slide');


function souvernir_slide_click($atts)
{
    ob_start();

    $arr = array(
        'post_type'  => 'souvernir',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'souvernir-category',
                'terms' => $atts['item'],
                'field' => 'slug',
            )
        ),
    );
    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
        <?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/click_souvernir');
        endwhile;
        wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
        <?php endif;
    return ob_get_clean();
}
add_shortcode('souvernir_slide_click', 'souvernir_slide_click');

function get_weather_data($lat, $lng)
{
    $apiKey = '2a83aa1cece6322db3f94d7b43d53b39';
    $apiUrl = "https://api.openweathermap.org/data/2.5/weather?lat={$lat}&lon={$lng}&appid={$apiKey}&units=metric";


    // Make the API request
    $response = file_get_contents($apiUrl);

    // Check for errors
    if ($response === FALSE) {
        return 'Error occurred while fetching weather data.';
    }

    // Decode the JSON response
    $data = json_decode($response, true);
    $weather_info = [];

    if(isset($data['rain'])){
        $weather_info = array(
            'temp_max' => number_format($data['main']['temp_max'], 0, '.', ','),
            'temp_min' => number_format($data['main']['temp_min'], 0, '.', ','),
            'rain' => isset($data['rain']) ? $data['rain']['1h'] : 0
        );
    }else{
        $weather_info = array(
            'temp_max' => number_format($data['main']['temp_max'], 0, '.', ','),
            'temp_min' => number_format($data['main']['temp_min'], 0, '.', ','),
        );
    }

    return $weather_info;
}

function get_post_term()
{
    $page = isset($_POST['params']['page']) && !empty($_POST['params']['page']) ? ($_POST['params']['page']) : 1;
    $slug = isset($_POST['params']['tax']) && !empty($_POST['params']['tax']) ? ($_POST['params']['tax']) : "";

    $posts_per_page = 12;
    $args = array(
        'post_type' => 'tour-guide',
        'posts_per_page' => $posts_per_page,
        'post__in' => get_option('sticky_posts'),
        'orderby' => 'date',
        'page'           => $page,
        'offset'         => $page == '' && $page == 1 ? 0 : ($page - 1) * $posts_per_page,
        'tax_query' => array(
            'relation' => 'OR',
            array(
                'taxonomy' => 'our-tour',
                'field' => 'slug',
                'terms' => $slug,
            )
        ),
    );
    $query = new WP_Query($args);
    ob_start();
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post(); ?>
            <div class="all-tours-item">
                <div class="tourList-slide-info">
                    <div class="tourList-slide-info-img">
                        <img src="<?php the_post_thumbnail_url() ?>" alt="">
                    </div>
                    <?php
                    $rows = get_field('tour_price');
                    if ($rows) {
                    ?>
                        <div class="tour-item-price"> From <span> $<?php echo $rows; ?> USD </span> </div>
                    <?php  } else { ?>
                        <div class="tour-item-price"> From <span> $1000 USD </span> </div>

                    <?php } ?>
                    <h3 class="tour-item-title"> <a href="<?php the_permalink() ?>"> <?php the_title() ?> </a> </h3>
                    <div class="tour-info-list">
                        <div class="tour-info-detail-item">
                            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-1.svg">
                            <span> Duration: </span>
                            <span> <?php if (get_field('duration')) {
                                        echo esc_html(get_field('duration'));
                                    } ?> </span>
                        </div>
                        <div class="tour-info-detail-item">
                            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Component-147.svg">

                            <span> Destinations: </span>
                            <span>
                                <?php
                                $rows = get_field('destination');
                                if ($rows) {
                                    foreach ($rows as $row) {
                                        echo ($row['title']);
                                    }
                                }
                                ?>
                            </span>
                        </div>
                        <div class="tour-info-detail-item">
                            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/ROAD.svg">
                            <span> Tour Level: </span>
                            <span> <?php echo esc_html(get_field('tour_level')); ?> </span>
                        </div>
                    </div>

                </div>
                <div class="tour-item-btn">
                    <button class="book-tour-btn-g btn-global book-tour-by-item" data-slug="<?php echo get_the_ID(); ?>">
                        <a href="javascript:void(0)">
                            Book now
                        </a>
                    </button>
                    <button class="details-btn btn-global">
                        <a href="<?php the_permalink() ?>" target="_blank">
                            Details
                        </a>
                    </button>

                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                            <path d="M3.63845 12.5565C5.19545 14.1044 7.91084 16.2499 11.0002 16.2499C14.0895 16.2499 16.8043 14.1044 18.3614 12.5565C18.772 12.1482 18.978 11.9434 19.1088 11.5426C19.202 11.2566 19.202 10.7434 19.1088 10.4574C18.978 10.0566 18.772 9.85174 18.3613 9.44347C16.8043 7.89557 14.0895 5.75 11.0002 5.75C7.91084 5.75 5.19545 7.89557 3.63845 9.44347C3.2275 9.85202 3.022 10.0564 2.8912 10.4574C2.79791 10.7434 2.79791 11.2566 2.8912 11.5426C3.022 11.9436 3.22749 12.1479 3.63845 12.5565Z" stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M9.25 11C9.25 11.9665 10.0335 12.75 11 12.75C11.9665 12.75 12.75 11.9665 12.75 11C12.75 10.0335 11.9665 9.25 11 9.25C10.0335 9.25 9.25 10.0335 9.25 11Z" stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>
                <div class="tourList-slide-info-img-hover">
                    <div class="info-img-hover-header">
                        <p class="info-img-hover-header-title">
                            <?php the_title() ?> </p>
                        <div class="info-img-hover-header-price">
                            <span>From</span>
                            <?php
                            $rows = get_field('tour_price');
                            ?>
                            <span> $<?php if ($rows) {
                                        echo $rows;
                                    } ?> USD/Day</span>
                        </div>
                    </div>
                    <div class="info-img-hover-sub">
                        <div class="info-img-hover-sub-item">
                            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-12.svg" alt="">
                            <span>Duration:</span>
                            <span> <?php if (get_field('duration')) {
                                        echo esc_html(get_field('duration'));
                                    } ?> </span>
                        </div>
                        <div class="info-img-hover-sub-item">
                            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/ROAD-1.svg" alt="">
                            <span>Tour level:</span>
                            <span>&gt;<?php echo esc_html(get_field('tour_level')); ?></span>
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
                                    <span>-<?php echo ($tour['content']); ?></span>
                            <?php }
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

        /**
         * Pagination
         */
        devvn_corenavi_ajax($query, $page);

        $response = [
            'status' => 200,
            'found' => $query->found_posts
        ];
    else :
        $response = [
            'status'  => 201,
            'message' => __('Không có bài viết nào được tìm thấy', 'cm')
        ];

    endif;

    $response['content'] = ob_get_clean();

    die(json_encode($response));
}
add_action('wp_ajax_get_post_term', 'get_post_term');
add_action('wp_ajax_nopriv_get_post_term', 'get_post_term');

function devvn_corenavi_ajax($query = null, $paged = 1)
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

add_filter('wpcf7_form_action_url', 'wpcf7_custom_form_action_url');
apply_filters('wpcf7_load_js', '__return_false');
function wpcf7_custom_form_action_url($url)
{
    $wpcf7 = WPCF7_ContactForm::get_current();
    $wpcf7_id = $wpcf7->id();

    $form_id = 2468;

    return $wpcf7_id == $form_id ? '/booktour' : $url;
}

function get_tour_by_slug($tourSlug)
{
	$arraySlug = [];
	$dataMotoSlug = array("honda-crf-300l", "honda-xr150l", "honda-crf300l");

	for ($i = 0; $i <= 2; $i++) {
		$postMoto = get_page_by_path($dataMotoSlug[$i], OBJECT, 'motor');
		$postId = $postMoto->ID;

		$price =  get_field('price', $postMoto->ID);
		$arraySlug[] = $price;
		$string = implode(', ', $price);
	}
	$tourSlug = $_POST['tourSlug'] ?? '';
	$tour = get_post($tourSlug);
	$hightlights = get_field('highlight', $tour->ID);
	$des = get_field('destination', $tour->ID);
// 	foreach(get_post_meta($tour->ID, 'highlight', false) as $hightlight){
// 		var_dump(get_post_meta($tour->ID, 'highlight', false));
// 		$hightlights[] = $hightlight['content'];
// 	}
	$data = array(
    'title' => $tour->post_title,
    'thumbnail' => get_the_post_thumbnail_url($tour->ID),
    'price' => get_post_meta($tour->ID, 'tour_price', true),
    'href' => $tour->post_name,
    'duration' => get_post_meta($tour->ID, 'duration', true),
    'shortDestination' => get_post_meta($tour->ID, 'short_destination', true),
    'tourLevel' => get_post_meta($tour->ID, 'tour_level', true),
    'hightlight' => $hightlights,
	'destination' => $des,
    'pickupFrom' => get_post_meta($tour->ID, 'pickup_from', true),
    'motor' => get_field('motor', $tour->ID),
	'motorList' => $arraySlug,
);

$jsonData = json_encode($data);
echo $jsonData;
die();

// 	echo (json_encode($data));
// 	return $tour;
// 	$object = new stdClass();
// 	$object->title = $tour['post_title'];
// 	return $object;
}
add_action('wp_ajax_get_tour_by_slug', 'get_tour_by_slug');
add_action('wp_ajax_nopriv_get_tour_by_slug', 'get_tour_by_slug');


function sendemailtocustomer($email){
    $to = $email;
    $subject = 'Giao dịch thành công';
    $message = 'A visit was made to the home page.';
    $headers = array('Content-Type: text/html; charset=UTF-8');
    
    wp_mail($to, $subject, $message, $headers); 
}

// When adding the action, specify that the function expects 1 argument
add_action('custom_registration_complete', 'sendemailtocustomer', 10, 1);

// When triggering the action, pass the email as an argument
do_action('custom_registration_complete', 'customer@example.com');