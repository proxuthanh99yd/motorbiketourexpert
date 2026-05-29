<?php
@ini_set('display_errors', '0');
error_reporting(0);

require_once('custom-function.php');
require_once('custom-destination.php');
require_once('custom-searchtour.php');
function enqueue_homepage_styles()
{
    // Check if the current page is using the 'customhome.php' template
    if (is_page_template('customhome.php')) {
        // Enqueue homepage.css before customHomepage.css
        //         wp_enqueue_style('homepage_search', get_theme_file_uri() . '/assets/css/homepage.css');
        wp_enqueue_style('homepage_search', get_stylesheet_directory_uri() . '/assets/css/homepage.css', array(), '1.0.1', 'all');
        wp_enqueue_style('homepage', get_stylesheet_directory_uri() . '/assets/css/customHomepage.css', array('homepage_search'), '1.0.1', 'all');
    }
}
add_action('wp_enqueue_scripts', 'enqueue_homepage_styles');


function add_custom_scripts_and_styles()
{
    if (is_page('gallery')) {
        wp_enqueue_script('custom-script1', get_stylesheet_directory_uri() . '/assets/js/gallery.js', array(), '1.0.44', true);
        wp_enqueue_style('gallery', get_stylesheet_directory_uri() . '/assets/css/gallery.css', array(), '1.0.4', 'all');
        wp_enqueue_style('global', get_stylesheet_directory_uri() . '/assets/css/global.css', array(), '1.0.15', 'all');
    }
    if (is_page('tour-callendar')) {
        wp_enqueue_script('custom-script1', get_stylesheet_directory_uri() . '/assets/js/gallery.js', array(), '1.0.0', true);
        wp_enqueue_style('global', get_stylesheet_directory_uri() . '/assets/css/global.css', array(), '1.0.15', 'all');
        wp_enqueue_style('gallery', get_stylesheet_directory_uri() . '/assets/css/gallery.css', array(), '1.0.0', 'all');
    }
    if (is_page("useful-blog")) {
        wp_enqueue_script('dev-js', get_stylesheet_directory_uri() . '/assets/js/dev.js', array(), '1.0.25', true);
    }
    if (is_page("destination")) {
        wp_enqueue_script('destination-js', get_stylesheet_directory_uri() . '/assets/js/destination.js', array(), '1.0.12', true);
        wp_enqueue_style('destinations', get_stylesheet_directory_uri() . '/assets/css/destinations.css', array(), '1.0.1', 'all');
        wp_enqueue_style('global', get_stylesheet_directory_uri() . '/assets/css/global.css', array(), '1.0.2', 'all');
    }
    if (is_page_template("tour-price.php")) {
        wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css', array(), '1.0.15');
        wp_enqueue_style('tourPrices', get_theme_file_uri() . '/assets/css/tourPrices.css');
    }
    if (is_page_template("tour-guide.php")) {
        wp_enqueue_style('global', get_stylesheet_directory_uri() . '/assets/css/global.css', array(), '1.0.15', 'all');
        wp_enqueue_style('tourGuide', get_theme_file_uri() . '/assets/css/tourGuide.css');
    }
    if (is_archive()) {
        wp_enqueue_script('all-tours-script', get_theme_file_uri('/assets/js/allTours.js'), array('jquery'), '1.0.43', true);
    }
    if (is_singular('motor')) {
        // Enqueue global stylesheet
        wp_enqueue_style('bikeDetail', get_stylesheet_directory_uri() . '/assets/css/bikeDetail.css', array(), '1.0.3', 'all');
        wp_enqueue_style('global', get_stylesheet_directory_uri() . '/assets/css/global.css', array('bikeDetail'), '1.0.16', 'all');
        // Enqueue bikeDetail stylesheet, making it dependent on global stylesheet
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
        "rewrite" => ["slug" => "motorbike-tours-vietnam", "with_front" => true],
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
        "has_archive" => false,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "rewrite" => ["slug" => "destination", "with_front" => true],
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

    /**
     * Post Type: Manager Tour.
     */

    $labels = [
        "name" => __("Manager Tour", "flatsome"),
        "singular_name" => __("Manager Tour", "flatsome"),
    ];

    $args = [
        "label" => __("Manager Tour", "flatsome"),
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
        "rewrite" => ["slug" => "manager_tour", "with_front" => true],
        "query_var" => true,
        "menu_icon" => "dashicons-admin-generic",
        "supports" => ["title"],
        "show_in_graphql" => false,
    ];

    register_post_type("manager_tour", $args);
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
        "publicly_queryable" => false,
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

add_action('admin_menu', 'rudr_top_lvl_menu');

function rudr_top_lvl_menu()
{

    add_menu_page(
        'Sale Settings', // page <title>Title</title>
        'Sale', // link text
        'manage_options', // user capabilities
        'rudr_sale', // page slug
        'rudr_sale_page_callback', // this function prints the page content
        'dashicons-tag', // icon (from Dashicons for example)
        55 // menu position
    );
}

function rudr_sale_page_callback()
{
?>
<div class="wrap">
    <h1><?php echo get_admin_page_title() ?></h1>
    <form method="post" action="options.php">
        <?php
            settings_fields('rudr_sale_settings'); // settings group name
            do_settings_sections('rudr_sale'); // just a page slug
            submit_button(); // "Save Changes" button
            ?>
    </form>
</div>
<?php
}

add_action('admin_init',  'rudr_settings_fields');
function rudr_settings_fields()
{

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
    register_setting($option_group, 'sale_on', 'rudr_sanitize_checkbox');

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
function rudr_checkbox($args)
{
    $value = get_option('sale_on');
?>
<label>
    <input type="checkbox" name="sale_on" <?php checked($value, 'yes') ?> /> Yes
</label>
<?php
}

// custom sanitization function for a checkbox field
function rudr_sanitize_checkbox($value)
{
    return 'on' == $value ? 'yes' : 'no';
}

add_action('admin_notices', 'rudr_notice');

function rudr_notice()
{

    if (
        isset($_GET['page'])
        && 'rudr_slider' == $_GET['page']
        && isset($_GET['settings-updated'])
        && true == $_GET['settings-updated']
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
            get_template_part('content-tour-guide', null, ['term' => "challenging"]);
        endwhile; ?>
<?= wp_reset_postdata(); ?>
<?php else : ?>
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
            get_template_part('template-parts/item_hover', null, ['term' => "challenging"]);
        endwhile; ?>
<?= wp_reset_postdata(); ?>
<?php else : ?>
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
            get_template_part('content-tour-guide', null, ['term' => "chill"]);
        endwhile; ?>
<?php wp_reset_postdata(); ?>
<?php else : ?>
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
            get_template_part('template-parts/item_hover', null, ['term' => "chill"]);
        endwhile; ?>
<?php wp_reset_postdata(); ?>
<?php else : ?>
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
            get_template_part('content-tour-guide', null, ['term' => "average"]);
        endwhile;
        wp_reset_postdata(); ?>
<?php else : ?>
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
            get_template_part('template-parts/item_hover', null, ['term' => "average"]);
        endwhile;
        wp_reset_postdata(); ?>
<?php else : ?>
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
        'order' => 'ASC',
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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
        'posts_per_page' => 6,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query'      => array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'popular',
                'terms'    => 'yes',
                'field'    => 'slug',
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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
        'tax_query'      => array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'popular',
                'terms'    => 'yes',
                'field'    => 'slug',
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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
        'tax_query'      => array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'popular',
                'terms'    => 'yes',
                'field'    => 'slug',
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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
            get_template_part('content-tour-guide', null, ['term' => ""]);
        endwhile;
        wp_reset_postdata(); ?>
<?php else : ?>
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
<?php endif;
    return ob_get_clean();
}
add_shortcode('all_tour', 'all_tour');

function the_most_popular_tour($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 8,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query'      => array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'popular',
                'terms'    => 'yes',
                'field'    => 'slug',
            )
        ),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
<?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('content-tour-guide', null, ['term' => ""]);
        endwhile;
        wp_reset_postdata(); ?>
<?php else : ?>
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
<?php endif;
    return ob_get_clean();
}
add_shortcode('the_most_popular_tour', 'the_most_popular_tour');

function the_most_popular_tour_hover($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 8,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query'      => array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'popular',
                'terms'    => 'yes',
                'field'    => 'slug',
            )
        ),
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
<?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/item_hover', null, ['term' => ""]);
        endwhile;
        wp_reset_postdata(); ?>
<?php endif;
    return ob_get_clean();
}
add_shortcode('the_most_popular_tour_hover', 'the_most_popular_tour_hover');

function let_ride_with_us_tour($atts)
{
    $is_tour_extensions = $atts['is_tour_extensions'] ?? false;
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 8,
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
        'meta_key' => 'order_index'
    );

    if ($is_tour_extensions) {
        $arr['tax_query'] = array(
            array(
                'taxonomy' => 'our-tour',
                'terms' => 'tour-extensions',
                'field' => 'slug',
            )
        );
        if (is_singular('tour-guide')) {
            $arr['post__not_in'] = array(get_the_ID());
        }
    }
    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
<?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('content-tour-guide', null, ['term' => ""]);
        endwhile;
        wp_reset_postdata(); ?>
<?php else : ?>
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
<?php endif;
    return ob_get_clean();
}
add_shortcode('let_ride_with_us_tour', 'let_ride_with_us_tour');



function let_ride_with_us_tour_hover($atts)
{
    $is_tour_extensions = $atts['is_tour_extensions'] ?? false;
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 8,
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
        'meta_key' => 'order_index'
    );

    if ($is_tour_extensions) {
        $arr['tax_query'] = array(
            array(
                'taxonomy' => 'our-tour',
                'terms' => 'tour-extensions',
                'field' => 'slug',
            )
        );
        if (is_singular('tour-guide')) {
            $arr['post__not_in'] = array(get_the_ID());
        }
    }
    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
<?php while ($my_query->have_posts()) :
            $my_query->the_post();
            get_template_part('template-parts/item_hover', null, ['term' => "", 'is_tour_extensions' => $is_tour_extensions]);
        endwhile;
        wp_reset_postdata(); ?>
<?php endif;
    return ob_get_clean();
}
add_shortcode('let_ride_with_us_tour_hover', 'let_ride_with_us_tour_hover');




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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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

    // Check if order_by is empty or not set, and set default values accordingly
    if (empty($order_by)) {
        $order = 'DESC'; // Default order
    } else {
        $order = $order_by; // Or any default you prefer when order_by is provided
    }

    // Initialize arguments
    $args = array(
        'post_type' => 'amazing-destination',
        'post_status' => 'publish',
        'orderby' => 'post_date',
        'order' => $order,
        'tax_query' => array('relation' => 'AND'),
    );

    // Add tax query for discover
    if (!empty($discover)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'discover',
            'field'    => 'name',
            'terms'    => $discover,
            'operator' => 'IN',
        );
    }

    // Add tax query for trail
    if (!empty($trail_in)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'trail',
            'field'    => 'name',
            'terms'    => $trail_in,
            'operator' => 'IN',
        );
    }

    // Add tax query for experience
    if (!empty($exp)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'experience',
            'field'    => 'name',
            'terms'    => $exp,
            'operator' => 'IN',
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
        wp_reset_postdata();
    }

    // 	 if ($posts->have_posts()) {
    //         while ($posts->have_posts()) {
    //             $posts->the_post();
    //             $destination = get_post();
    //             $result[] = $destination;
    //         }
    //         wp_reset_postdata();
    //     } else {
    //         echo '<p>' . __('There are no posts yet', 'flatsome') . '</p>';
    //     }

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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
        'hide_empty' => false,
        'orderby' => 'meta_value_num',
        'order' => 'ASC',
        'meta_key' => 'custom_sort',
        'meta_query' => array(
            array(
                'key'       => 'show_menu',
                'value'     => '1',
                'compare' => '==',
            )
        ),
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

function get_all_filter_join_tour($month, $year, $limit = 10)
{
    $month = $month;
    $year = $year;
    $dateTime = $month . '-' . $year;
    $result = [];
    // Query Arguments
    $args = array(
        'post_type'     => 'tour-guide',
        'tax_query'     => array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'callendar',
                'terms' => 'yes',
                'field' => 'slug'
            )
        ),
    );

    //     if (!empty($month)) {
    //         $args['tax_query'][] = array(
    //             'taxonomy' => 'tour_time',
    //             'field'    => 'slug',
    //             'terms'    => $month,
    //         );
    //     }

    //     if (!empty($year)) {
    //         $args['tax_query'][] = array(
    //             'taxonomy' => 'tour_year',
    //             'field'    => 'slug',
    //             'terms'    => $year,
    //         );
    //     }

    if (!empty($dateTime)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'datetime',
            'field'    => 'slug',
            'terms'    => $dateTime,
        );
    }
    // The Query
    $posts = new WP_Query($args);
    // 	var_dump($posts);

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

    global $monthParam;
    global $yearParam;
    $monthParam = $month;
    $yearParam = $year;
    echo content_join_tour($month, $year);
    exit;
}

add_action('wp_ajax_get_ajax_filter_join_tour_home', 'get_ajax_filter_join_tour_home');
add_action('wp_ajax_nopriv_get_ajax_filter_join_tour_home', 'get_ajax_filter_join_tour_home');

function content_join_tour($month = null, $year = null)
{
    if (!$month || !$year) {
        $currentDate = new DateTime(); // Lấy ngày hiện tại
        $currentDate->modify('+1 month'); // Thêm 1 tháng
        $month = $month ?: intval($currentDate->format('m')); // Lấy tháng tiếp theo
        $year = $year ?: intval($currentDate->format('Y')); // Lấy năm (vẫn là năm hiện tại nếu không bị vượt qua năm sau)
    }

    $rs = '';
    $tours = get_all_filter_join_tour($month, $year);
    $rs .= get_template_part('template-parts/filter_join_tour_home', null, ['tours' => $tours]);
    return $rs;
}

add_shortcode('content_join_tour', 'content_join_tour');



require_once get_stylesheet_directory() . '/template-parts/available-join/helpers.php';

function okhub_get_available_join_tour_rows()
{
    $args = array(
        'post_type'      => 'tour-guide',
        'posts_per_page' => -1,
        'tax_query'      => array(
            array(
                'taxonomy' => 'callendar',
                'terms'    => 'yes',
                'field'    => 'slug',
            ),
        ),
    );
    $posts = new WP_Query($args);
    $rows  = [];

    if ($posts->have_posts()) {
        while ($posts->have_posts()) {
            $posts->the_post();
            $post_id   = get_the_ID();
            $dates     = get_field('date_time', $post_id);
            $price     = get_field('tour_price', $post_id);
            $title     = get_the_title();
            $permalink = get_the_permalink();

            if (!$dates) {
                continue;
            }

            foreach ($dates as $date) {
                $ngay_di = $date['ngay_di'];
                if (empty($ngay_di)) {
                    continue;
                }
                $slot = intval($date['slot_number'] ?? 0);
                $rows[] = array(
                    'id'        => $post_id,
                    'title'     => $title,
                    'permalink' => $permalink,
                    'ngay_di'   => $ngay_di,
                    'ngay_ve'   => $date['ngay_ve'] ?? '',
                    'price'     => $price,
                    'slot'      => $slot,
                );
            }
        }
        wp_reset_postdata();
    }

    return $rows;
}

function okhub_get_available_join_tours($limit_months = 12)
{
    $timestamp   = function_exists('current_time') ? current_time('timestamp') : time();
    $start_year  = intval(date('Y', $timestamp));
    $start_month = intval(date('n', $timestamp));
    $rows        = okhub_get_available_join_tour_rows();

    return okhub_available_join_group_rows_by_window($rows, $start_year, $start_month, $limit_months);
}

function okhub_get_tours_for_year($year)
{
    return okhub_get_available_join_tours(12);
}

function okhub_render_available_join_table($year = null)
{
    $grouped = okhub_get_available_join_tours(12);
    get_template_part('template-parts/filter_join_tour_home_table', null, ['grouped' => $grouped]);
}

function okhub_ajax_available_join_table()
{
    $year = intval($_POST['year'] ?? date('Y'));
    okhub_render_available_join_table($year);
    wp_die();
}

add_action('wp_ajax_okhub_available_join_table', 'okhub_ajax_available_join_table');
add_action('wp_ajax_nopriv_okhub_available_join_table', 'okhub_ajax_available_join_table');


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
    if (isset($atts['time'])) {
        global $month_slug;
        $month_slug = $atts['time'];
    }
    if (isset($atts['year'])) {
        global $year_slug;
        $year_slug = $atts['year'];
    }
    $date_time = $month_slug . '-' . $year_slug;
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'tax_query' => array(
            'relation' => 'AND',
            //             array(
            //                 'taxonomy' => 'tour_time',
            //                 'terms' => $atts['time'],
            //                 'field' => 'slug',
            //             ),
            //             array(
            //                 'taxonomy' => 'tour_year',
            //                 'terms' => $atts['year'],
            //                 'field' => 'slug',
            //             ),
            array(
                'taxonomy' => 'datetime',
                'terms' => $date_time,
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
<!--         <p><?php _e('There is no Tour this month', 'flatsome'); ?></p> -->
<?php endif;
    return ob_get_clean();
}
add_shortcode('tour_month', 'tour_month');

function tour_month_hover($atts)
{
    if ($atts['year'] == '') {
        $atts['year'] =  '20' . intval(date('y'));
    }
    if (isset($atts['time'])) {
        global $month_slug;
        $month_slug = $atts['time'];
    }
    if (isset($atts['year'])) {
        global $year_slug;
        $year_slug = $atts['year'];
    }
    $date_time = $month_slug . '-' . $year_slug;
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
                'taxonomy' => 'datetime',
                'terms' => $date_time,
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
            get_template_part('template-parts/item_hover_callendar', null, ['term' => ""]);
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
            get_template_part('template-parts/item_hover', null, ['term' => ""]);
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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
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
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
<?php endif;
    return ob_get_clean();
}
add_shortcode('souvernir_slide_click', 'souvernir_slide_click');

function get_weather_data($lat, $lng)
{
    $weather_info = [];
    if ($lat == "" && $lng == "") {
        $weather_info = array(
            'temp_max' => 0,
            'temp_min' => 0,
            'rain' => 0
        );
    } else {
        $apiKey = '2a83aa1cece6322db3f94d7b43d53b39';
        $apiUrl = "https://api.openweathermap.org/data/2.5/forecast?lat={$lat}&lon={$lng}&cnt=7&appid={$apiKey}&units=metric";

        // Make the API request
        $response = file_get_contents($apiUrl);

        // Check for errors
        if ($response === FALSE) {
            return 'Error occurred while fetching weather data.';
        }

        // Decode the JSON response
        $data = json_decode($response, true);

        // Initialize arrays to hold daily min and max temps
        $daily_temps = [];

        foreach ($data['list'] as $item) {
            $date = date('Y-m-d', $item['dt']);
            $temp = $item['main']['temp'];

            // Initialize daily min/max temps if not set
            if (!isset($daily_temps[$date])) {
                $daily_temps[$date] = [
                    'temp_min' => $temp,
                    'temp_max' => $temp
                ];
            } else {
                // Update daily min/max temps
                if ($temp < $daily_temps[$date]['temp_min']) {
                    $daily_temps[$date]['temp_min'] = $temp;
                }
                if ($temp > $daily_temps[$date]['temp_max']) {
                    $daily_temps[$date]['temp_max'] = $temp;
                }
            }
        }

        // Find overall min and max temps
        $overall_temp_min = min(array_column($daily_temps, 'temp_min'));
        $overall_temp_max = max(array_column($daily_temps, 'temp_max'));

        // Round the temperatures to the nearest integer
        $overall_temp_min_rounded = round($overall_temp_min);
        $overall_temp_max_rounded = round($overall_temp_max);

        $weather_info = array(
            'temp_max' => $overall_temp_max_rounded,
            'temp_min' => $overall_temp_min_rounded,
            'rain' => 0  // Rain calculation can be added here similarly if needed
        );
    }

    return $weather_info;
}



function get_post_term()
{
    $page = isset($_POST['params']['page']) && !empty($_POST['params']['page']) ? ($_POST['params']['page']) : 1;
    $slug = isset($_POST['params']['tax']) && !empty($_POST['params']['tax']) ? ($_POST['params']['tax']) : "";

    $start = isset($_POST['params']['start']) && $_POST['params']['start'] ? $_POST['params']['start'] : '';
    $ourTour = isset($_POST['params']['ourTour']) && ($_POST['params']['ourTour']) ? ($_POST['params']['ourTour']) : '';
    $level = isset($_POST['params']['level']) && ($_POST['params']['level']) ? ($_POST['params']['level']) : '';
    $day = isset($_POST['params']['numberDay']) && ($_POST['params']['numberDay']) ? ($_POST['params']['numberDay']) : '';

    $posts_per_page = 12;
    $args = array(
        'post_type' => 'tour-guide',
        'posts_per_page' => $posts_per_page,
        'page'           => $page,
        'offset'         => $page == '' && $page == 1 ? 0 : ($page - 1) * $posts_per_page,
        'tax_query'      => array('relation' => 'AND'),
    );

    if (!empty($slug)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'our-tour',
            'field' => 'slug',
            'terms' => $slug,
            'operator' => 'IN',
        );
    }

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
            'field'    => 'slug',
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
                <img src="/wp-content/uploads/2024/05/Group-1.svg">
                <span> Duration: </span>
                <span> <?php if (get_field('duration')) {
                                        echo esc_html(get_field('duration'));
                                    } ?> </span>
            </div>
            <div class="tour-info-detail-item">
                <img src="/wp-content/uploads/2024/05/Component-147.svg">

                <span> Destinations: </span>
                <span>
                    <?php echo esc_html(get_field('short_destination')); ?>
                </span>
            </div>
            <div class="tour-info-detail-item">
                <img src="/wp-content/uploads/2024/05/ROAD.svg">
                <span> Tour Level: </span>
                <?php $postId =  get_the_ID(); ?>
                <?php $level = wp_get_object_terms($postId, 'tour_level', array('fields' => 'names')); ?>
                <span>
                    <?php if ($level) {
                                    echo ($level[0]);
                                } else {
                                    echo ("Chill Level Tours");
                                } ?>
                </span>
            </div>
        </div>

    </div>
    <div class="tour-item-btn">
        <button class="book-tour-btn-g btn-global book-tour-by-item" data-slug="<?php echo get_the_ID(); ?>">
            Book now &nbsp; <span>+</span>
        </button>
        <button class="details-btn btn-global">
            <a href="<?php the_permalink() ?>">
                Details &nbsp;
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                    <path d="M4.08398 8H13.4173M13.4173 8L9.41732 4M13.4173 8L9.41732 12" stroke="white"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </button>

        <div>
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                <path
                    d="M3.63845 12.5565C5.19545 14.1044 7.91084 16.2499 11.0002 16.2499C14.0895 16.2499 16.8043 14.1044 18.3614 12.5565C18.772 12.1482 18.978 11.9434 19.1088 11.5426C19.202 11.2566 19.202 10.7434 19.1088 10.4574C18.978 10.0566 18.772 9.85174 18.3613 9.44347C16.8043 7.89557 14.0895 5.75 11.0002 5.75C7.91084 5.75 5.19545 7.89557 3.63845 9.44347C3.2275 9.85202 3.022 10.0564 2.8912 10.4574C2.79791 10.7434 2.79791 11.2566 2.8912 11.5426C3.022 11.9436 3.22749 12.1479 3.63845 12.5565Z"
                    stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                <path
                    d="M9.25 11C9.25 11.9665 10.0335 12.75 11 12.75C11.9665 12.75 12.75 11.9665 12.75 11C12.75 10.0335 11.9665 9.25 11 9.25C10.0335 9.25 9.25 10.0335 9.25 11Z"
                    stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
    </div>
    <div class="tourList-slide-info-img-hover"
        style="background: linear-gradient(180deg,rgba(0,0,0,0.7) 0%,rgba(0,0,0,0.70) 100%), url(<?php the_post_thumbnail_url() ?>); background-position: center; background-size: cover; background-repeat: no-repeat;">
        <div class="info-img-hover-header">
            <p class="info-img-hover-header-title">
                <?php the_title() ?> </p>
            <div class="info-img-hover-header-price">
                <span>From</span>
                <?php
                            $rows = get_field('tour_price');
                            ?>
                <span> $<?php echo $rows ? $rows : '1000'; ?> USD</span>
            </div>
        </div>
        <div class="info-img-hover-sub">
            <div class="info-img-hover-sub-item">
                <img src="/wp-content/uploads/2024/04/Component-148.png" alt="">
                <span>Duration:</span>
                <span> <?php if (get_field('duration')) {
                                        echo esc_html(get_field('duration'));
                                    } ?> </span>
            </div>
            <div class="info-img-hover-sub-item">
                <img src="/wp-content/uploads/2024/04/ROAD.png" alt="">
                <span> Tour Level: </span>
                <?php $postId =  get_the_ID(); ?>
                <?php $level = wp_get_object_terms($postId, 'tour_level', array('fields' => 'names')); ?>
                <span>
                    <?php if ($level) {
                                    echo ($level[0]);
                                } else {
                                    echo ("Chill Level Tours");
                                } ?>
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
                <span>-<?php echo ($tour['content']); ?></span>
                <?php }
                            } else { ?>
                <span>-Experienced English-speaking tour guides (+ mechanic)</span>
                <span>-Quality Honda XR150L/CRF250L/CRF300L or other bikes with all
                    fuel</span>
                <span>-All meals on tour (All breakfasts, lunches, and dinners with
                    local Vietnamese food)</span>
                <span>-All accommodation on tour (twin share room in a hotel or stay at
                    a homestay as mentioned in itinerary)</span>
                <span>-Boat rides on lakes or crossing rivers as mentioned in the
                    itinerary</span>
                <?php } ?>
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
        devvn_corenavi_ajax($query, $page);

        $response = [
            'status' => 200,
            'found' => $query->found_posts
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
    $dataMotoSlug = array("honda-xr-150l", "honda-crf250l", "honda-crf300l");

    for ($i = 0; $i < count($dataMotoSlug); $i++) {
        $postMoto = get_page_by_path($dataMotoSlug[$i], OBJECT, 'motor');
        if ($postMoto) {
            $postId = $postMoto->ID;
            $price = get_field('price', $postMoto->ID);
            $arraySlug[] = $price;
        }
    }

    $tourSlug = $_POST['tourSlug'] ?? '';
    $tour = get_post($tourSlug);
    if (!$tour) {
        echo json_encode(['error' => 'Tour not found']);
        die();
    }

    $hightlights = get_field('highlight', $tour->ID);
    $des = get_field('destination', $tour->ID);
    $date_time_rows = get_field('date_time', $tour->ID);
    $departure_dates = [];

    if ($date_time_rows) {
        foreach ($date_time_rows as $date_time_row) {
            $departure_date = trim((string) ($date_time_row['ngay_di'] ?? ''));
            if ($departure_date !== '') {
                $departure_dates[] = $departure_date;
            }
        }
    }

    $departure_dates = array_values(array_unique($departure_dates));
    $calendar_terms = wp_get_post_terms($tour->ID, 'callendar');
    $has_calendar_departure = false;

    if (!is_wp_error($calendar_terms)) {
        foreach ($calendar_terms as $calendar_term) {
            if (strtolower($calendar_term->name) === 'yes' || strtolower($calendar_term->slug) === 'yes') {
                $has_calendar_departure = true;
                break;
            }
        }
    }

    // Get the first term of the 'tour_level' taxonomy
    $tourLevels = wp_get_post_terms($tour->ID, 'tour_level');
    $tourLevel = !empty($tourLevels) ? $tourLevels[0]->name : '';

    $data = array(
        'url' => $tour->guid,
        //         'title' => $tour->post_title,
        'title' => html_entity_decode($tour->post_title, ENT_QUOTES, 'UTF-8'),
        'thumbnail' => get_the_post_thumbnail_url($tour->ID),
        'price' => get_post_meta($tour->ID, 'tour_price', true),
        'href' => $tour->post_name,
        'duration' => get_post_meta($tour->ID, 'duration', true),
        'shortDestination' => get_post_meta($tour->ID, 'short_destination', true),
        'tourLevel' => $tourLevel, // Include the tour level term
        'hightlight' => $hightlights,
        'destination' => $des,
        'pickupFrom' => get_post_meta($tour->ID, 'pickup_from', true),
        'motor' => get_field('motor', $tour->ID),
        'motorList' => $arraySlug,
        'hasCalendarDeparture' => $has_calendar_departure,
        'departureDates' => $departure_dates,
    );

    $jsonData = json_encode($data);
    echo $jsonData;
    die();
}

add_action('wp_ajax_get_tour_by_slug', 'get_tour_by_slug');
add_action('wp_ajax_nopriv_get_tour_by_slug', 'get_tour_by_slug');



add_action('acf/save_post', 'checkTour', 20);
function checkTour($idTour, $quantity = 0, $startDate = '', $endDate = '')
{
    // 	$ar_date_time = get_field('date_time', $idTour);




    // 	foreach ($ar_date_time as $key => $value) {
    //     if ($value["ngay_di"] == $startDate && $value["ngay_ve"] == $endDate) {
    //       $ar_date_time[$key]["slot_number"] = intval($ar_date_time[$key]["slot_number"]) - intval($quantity);
    //     }
    //   }

    // 		echo "<pre>";
    // var_dump($startDate);
    // echo "</pre>";

    // 		echo "<pre>";
    // var_dump($endDate);
    // echo "</pre>";

    // 	echo "<pre>";
    // var_dump($ar_date_time);
    // echo "</pre>";
    // 	die();

    //   update_field( 'date_time', $ar_date_time, $idTour );

    $number = get_field('number_slot', $idTour);

    if ($quantity > $number) {
        return false;
    }

    $quanty = $number - $quantity;

    update_field('number_slot', $quanty, $idTour);

    return;
}

function send_email_and_redirect_to_homepage($email, $subject, $mess, $headers, $vpc_TxnResponseCode)
{
    wp_mail($email, $subject, $mess, $headers);

    $redirect_url = add_query_arg(array('variable_name' => $vpc_TxnResponseCode), home_url());
    wp_redirect($redirect_url);

    exit;
}

// custom search

// function modify_search_query($search, $query)
// {
//     global $wpdb;

//     if (is_page_template('search.php') && !is_admin() && isset($_GET['s'])) {
//         $search_terms = explode(' ', $_GET['s']);
//         $search = '';

//         foreach ($search_terms as $term) {
//             $term = esc_sql($wpdb->esc_like($term));
//             $search .= " AND (
//                 {$wpdb->posts}.post_title LIKE '%{$term}%'
//                 OR
//                 (SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'tour-guide' AND post_title LIKE '%{$term}%') > 0
//                 OR
//                 (SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'amazing-destination' AND post_title LIKE '%{$term}%') > 0
//                 OR
//                 (SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'motor' AND post_title LIKE '%{$term}%') > 0
//             )";
//         }

//         $search .= " AND ({$wpdb->posts}.post_type = 'post' OR {$wpdb->posts}.post_type = 'tour-guide' OR {$wpdb->posts}.post_type = 'amazing-destination' OR {$wpdb->posts}.post_type = 'motor')";
//     }

//     return $search;
// }

// add_filter('pre_get_posts', 'modify_search_query', 10, 2);


function allTour($atts)
{
    ob_start();
    $arr = array(
        'post_type'  => 'tour-guide',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
        'meta_key' => 'order_index'
    );

    $my_query = new wp_query($arr);
    if ($my_query->have_posts()) : ?>
<?php while ($my_query->have_posts()) : $my_query->the_post(); ?>
<div class="all-tours-item">
    <div class="tourList-slide-info">
        <div class="tourList-slide-info-img">
            <a href="<?php the_permalink() ?>">
                <?php
                            $alt_text = get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true);
                            if (empty($alt_text)) {
                                $alt_text = get_the_title();
                            }
                            ?>
                <img src="<?php the_post_thumbnail_url() ?>" alt="<?php echo esc_attr($alt_text); ?>">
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
                <img src="/wp-content/uploads/2024/05/Group-1.svg">
                <span> Duration: </span>
                <span class="title-item-list"> <?php if (get_field('duration')) {
                                                                echo esc_html(get_field('duration'));
                                                            } ?></span>
            </div>
            <div class="tour-info-detail-item">
                <img src="/wp-content/uploads/2024/05/Component-147.svg">

                <span> Destinations: </span>
                <span class="title-item-list">
                    <?php echo esc_html(get_field('short_destination')); ?>
                </span>
            </div>
            <div class="tour-info-detail-item">
                <img src="/wp-content/uploads/2024/05/ROAD.svg">
                <span> Tour Level: </span>
                <?php $postId =  get_the_ID(); ?>
                <?php $level = wp_get_object_terms($postId, 'tour_level', array('fields' => 'names')); ?>
                <span class="title-item-list">
                    <?php if ($level) {
                                    echo ($level[0]);
                                } else {
                                    echo ("Chill Level Tours");
                                } ?>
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
                    <path d="M4.08398 8H13.4173M13.4173 8L9.41732 4M13.4173 8L9.41732 12" stroke="white"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </button>
        <div>
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                <path
                    d="M3.63845 12.5565C5.19545 14.1044 7.91084 16.2499 11.0002 16.2499C14.0895 16.2499 16.8043 14.1044 18.3614 12.5565C18.772 12.1482 18.978 11.9434 19.1088 11.5426C19.202 11.2566 19.202 10.7434 19.1088 10.4574C18.978 10.0566 18.772 9.85174 18.3613 9.44347C16.8043 7.89557 14.0895 5.75 11.0002 5.75C7.91084 5.75 5.19545 7.89557 3.63845 9.44347C3.2275 9.85202 3.022 10.0564 2.8912 10.4574C2.79791 10.7434 2.79791 11.2566 2.8912 11.5426C3.022 11.9436 3.22749 12.1479 3.63845 12.5565Z"
                    stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                <path
                    d="M9.25 11C9.25 11.9665 10.0335 12.75 11 12.75C11.9665 12.75 12.75 11.9665 12.75 11C12.75 10.0335 11.9665 9.25 11 9.25C10.0335 9.25 9.25 10.0335 9.25 11Z"
                    stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
    </div>
    <div class="tourList-slide-info-img-hover"
        style="background: linear-gradient(180deg,rgba(0,0,0,0.7) 0%,rgba(0,0,0,0.70) 100%), url(<?php the_post_thumbnail_url() ?>); background-position: center; background-size: cover; background-repeat: no-repeat;">
        <img data-src="/wp-content/uploads/2024/05/bg.webp" alt="" class="info-img-hover-bg"><noscript><img
                src="/wp-content/uploads/2024/05/bg.webp" alt="" class="info-img-hover-bg" /></noscript>
        <div class="info-img-hover-header">
            <p class="info-img-hover-header-title">
                <?php the_title() ?>
            </p>
            <div class="info-img-hover-header-price">
                <span>From</span>
                <?php
                            $rows = get_field('tour_price');
                            ?>
                <span><?php if ($rows) {
                                        echo $rows;
                                    } else {
                                        echo "1000";
                                    } ?></span>
            </div>
        </div>
        <div class="info-img-hover-sub">
            <div class="info-img-hover-sub-item">
                <img src="/wp-content/uploads/2024/04/Component-148.png" alt="">
                <span>Duration:</span>
                <span class="title-item-list"> <?php if (get_field('duration')) {
                                                                echo esc_html(get_field('duration'));
                                                            } ?></span>
            </div>
            <div class="info-img-hover-sub-item">
                <img src="/wp-content/uploads/2024/04/ROAD.png" alt="">
                <span> Tour Level: </span>
                <?php $postId =  get_the_ID(); ?>
                <?php $level = wp_get_object_terms($postId, 'tour_level', array('fields' => 'names')); ?>
                <span class="title-item-list">
                    <?php if ($level) {
                                    echo ($level[0]);
                                } else {
                                    echo ("Chill Level Tours");
                                } ?>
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

<?php endwhile; ?>
<?php
        $page = isset($_POST['params']['page']) && !empty($_POST['params']['page']) ? ($_POST['params']['page']) : 1;

        /**
         * Pagination
         */
        devvn_corenavi($my_query, $page);
        ?>

<?php wp_reset_postdata(); ?>

<?php else : ?>
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
<?php endif;
    return ob_get_clean();
}
add_shortcode('allTour', 'allTour');

function devvn_corenavi($query = null, $paged = 1)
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

function allTourbySlug($atts)
{
    $args = array(
        'post_type'      => 'tour-guide',
        'post__in'       => get_option('sticky_posts'),
        'orderby'        => 'date',
        'posts_per_page' => 12,
        'tax_query'      => array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'our-tour',
                'field'    => 'slug',
                'terms'    => $atts['item'],
            )
        ),
    );
    $is_tour_extensions = $atts['item'] == 'tour-extensions';
    $query = new WP_Query($args);
    ob_start();
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post(); ?>
<div class="all-tours-item">
    <div class="tourList-slide-info">
        <div class="tourList-slide-info-img">
            <?php
                        $alt_text = get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true);
                        if (empty($alt_text)) {
                            $alt_text = get_the_title(); // Sử dụng tiêu đề bài viết nếu không có alt text
                        }
                        ?>
            <a href="<?php the_permalink() ?>"><img src="<?php the_post_thumbnail_url() ?>"
                    alt="<?php echo esc_attr($alt_text); ?>"></a>
        </div>
        <?php
                    $rows = get_field('tour_price');
                    if ($rows) {
                    ?>
        <div class="tour-item-price"> From <span> $<?php echo $rows; ?> USD </span> </div>
        <?php  } else { ?>
        <div class="tour-item-price"> From <span> 1000 USD </span> </div>

        <?php } ?>
        <p class="tour-item-title"> <a href="<?php the_permalink() ?>"> <?php the_title() ?> </a> </p>
        <div class="tour-info-list">
            <div class="tour-info-detail-item">
                <img src="/wp-content/uploads/2024/05/Group-1.svg">
                <span> Duration: </span>
                <span class="title-item-list"> <?php if (get_field('duration')) {
                                                                echo esc_html(get_field('duration'));
                                                            } ?> </span>
            </div>
            <div class="tour-info-detail-item">
                <img src="/wp-content/uploads/2024/05/Component-147.svg">

                <span> Destinations: </span>
                <span class="title-item-list">
                    <?php echo esc_html(get_field('short_destination')); ?>
                </span>
            </div>
            <?php if (!$is_tour_extensions) : ?>
            <div class="tour-info-detail-item">
                <img src="/wp-content/uploads/2024/05/ROAD.svg">
                <span> Tour Level: </span>
                <?php $postId =  get_the_ID(); ?>
                <?php $level = wp_get_object_terms($postId, 'tour_level', array('fields' => 'names')); ?>
                <span class="title-item-list">
                    <?php if ($level) {
                                        echo ($level[0]);
                                    } else {
                                        echo ("Chill Level Tours");
                                    } ?>
                </span>
            </div>
            <?php endif; ?>
        </div>

    </div>
    <div class="tour-item-btn">
        <button class="book-tour-btn-g btn-global book-tour-by-item" data-slug="<?php echo get_the_ID(); ?>">
            Book now &nbsp; <span>+</span>
        </button>
        <button class="details-btn btn-global">
            <a href="<?php the_permalink() ?>">
                Details &nbsp;
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                    <path d="M4.08398 8H13.4173M13.4173 8L9.41732 4M13.4173 8L9.41732 12" stroke="white"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </button>

        <div>
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                <path
                    d="M3.63845 12.5565C5.19545 14.1044 7.91084 16.2499 11.0002 16.2499C14.0895 16.2499 16.8043 14.1044 18.3614 12.5565C18.772 12.1482 18.978 11.9434 19.1088 11.5426C19.202 11.2566 19.202 10.7434 19.1088 10.4574C18.978 10.0566 18.772 9.85174 18.3613 9.44347C16.8043 7.89557 14.0895 5.75 11.0002 5.75C7.91084 5.75 5.19545 7.89557 3.63845 9.44347C3.2275 9.85202 3.022 10.0564 2.8912 10.4574C2.79791 10.7434 2.79791 11.2566 2.8912 11.5426C3.022 11.9436 3.22749 12.1479 3.63845 12.5565Z"
                    stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                <path
                    d="M9.25 11C9.25 11.9665 10.0335 12.75 11 12.75C11.9665 12.75 12.75 11.9665 12.75 11C12.75 10.0335 11.9665 9.25 11 9.25C10.0335 9.25 9.25 10.0335 9.25 11Z"
                    stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
    </div>
    <div class="tourList-slide-info-img-hover"
        style="background: linear-gradient(180deg,rgba(0,0,0,0.7) 0%,rgba(0,0,0,0.70) 100%), url(<?php the_post_thumbnail_url() ?>); background-position: center; background-size: cover; background-repeat: no-repeat;">
        <div class="info-img-hover-header">
            <p class="info-img-hover-header-title">
                <?php the_title() ?> </p>
            <div class="info-img-hover-header-price">
                <span>From</span>
                <?php
                            $rows = get_field('tour_price');
                            ?>
                <span> $<?php echo $rows ? $rows : '1000'; ?> USD</span>
            </div>
        </div>
        <div class="info-img-hover-sub">
            <div class="info-img-hover-sub-item">
                <img src="/wp-content/uploads/2024/05/Group-12.svg" alt="">
                <span>Duration:</span>
                <span class="title-item-list"> <?php if (get_field('duration')) {
                                                                echo esc_html(get_field('duration'));
                                                            } ?> </span>
            </div>
            <?php if (!$is_tour_extensions) : ?>
            <div class="info-img-hover-sub-item">
                <img src="/wp-content/uploads/2024/05/ROAD-1.svg" alt="">
                <span> Tour Level: </span>
                <?php $postId =  get_the_ID(); ?>
                <?php $level = wp_get_object_terms($postId, 'tour_level', array('fields' => 'names')); ?>
                <span class="title-item-list">
                    <?php if ($level) {
                                        echo ($level[0]);
                                    } else {
                                        echo ("Chill Level Tours");
                                    } ?>
                </span>
            </div>
            <?php endif; ?>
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
                            } else { ?>
                <span>-Experienced English-speaking tour guides (+ mechanic)</span>
                <span>-Quality Honda XR150L/CRF250L/CRF300L or other bikes with all
                    fuel</span>
                <span>-All meals on tour (All breakfasts, lunches, and dinners with
                    local Vietnamese food)</span>
                <span>-All accommodation on tour (twin share room in a hotel or stay at
                    a homestay as mentioned in itinerary)</span>
                <span>-Boat rides on lakes or crossing rivers as mentioned in the
                    itinerary</span>
                <?php } ?>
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
<?php endwhile; ?>
<?php
        $page = isset($_POST['params']['page']) && !empty($_POST['params']['page']) ? ($_POST['params']['page']) : 1;

        /**
         * Pagination
         */
        devvn_corenavi2($query, $page);
        ?>

<?php wp_reset_postdata(); ?>

<?php else : ?>
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
<?php endif;
    return ob_get_clean();
}

add_shortcode('allTourbySlug', 'allTourbySlug');

function devvn_corenavi2($query = null, $paged = 1)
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


function allblog($atts)
{
    $args = [
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 12,
        'paged' => get_query_var('paged'),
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
    <?php
                $alt_text = get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true);
                if (empty($alt_text)) {
                    $alt_text = get_the_title(); // Sử dụng tiêu đề bài viết nếu không có alt text
                }
                ?>
    <img src="<?php the_post_thumbnail_url() ?>" alt="<?php echo esc_attr($alt_text); ?>">
    <div class="maybeYdk-category">
        <div>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path
                    d="M2.66406 5.33301H13.3307M2.66406 5.33301V11.1998C2.66406 11.9465 2.66406 12.3197 2.80939 12.6049C2.93722 12.8558 3.14104 13.06 3.39193 13.1878C3.67686 13.333 4.05006 13.333 4.79534 13.333H11.1995C11.9447 13.333 12.3174 13.333 12.6023 13.1878C12.8532 13.06 13.0577 12.8558 13.1855 12.6049C13.3307 12.32 13.3307 11.9473 13.3307 11.2021V5.33301M2.66406 5.33301V4.7998C2.66406 4.05307 2.66406 3.67942 2.80939 3.39421C2.93722 3.14332 3.14104 2.9395 3.39193 2.81167C3.67714 2.66634 4.05079 2.66634 4.79753 2.66634H5.33073M13.3307 5.33301V4.79761C13.3307 4.05234 13.3307 3.67914 13.1855 3.39421C13.0577 3.14332 12.8532 2.9395 12.6023 2.81167C12.3171 2.66634 11.9443 2.66634 11.1975 2.66634H10.6641M10.6641 1.33301V2.66634M10.6641 2.66634H5.33073M5.33073 1.33301V2.66634"
                    stroke="#262626" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <?php echo get_the_date('j F Y'); ?>
        </div>
    </div>
    <p><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></p>
    <div class="maybe-ydk-item-hover">
        <a href="<?php the_permalink() ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M4.16675 10H15.8334M15.8334 10L10.8334 5M15.8334 10L10.8334 15" stroke="white" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" />
            </svg></a><img src="/wp-content/uploads/2024/05/sign-road.svg" alt="">
    </div>
</div>
<?php endwhile;
        echo '</div>'; ?>
<?php
        $page = isset($_POST['params']['page']) && !empty($_POST['params']['page']) ? ($_POST['params']['page']) : 1;

        /**
         * Pagination
         */
        devvn_corenavi3($qry, $page);
        ?>

<?php wp_reset_postdata(); ?>

<?php else : ?>
<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
<?php endif;
    return ob_get_clean();
}
add_shortcode('allblog', 'allblog');
function devvn_corenavi3($query = null, $paged = 1)
{
    if (!$query) return;

    $big = 999999999;
    $paginate = paginate_links([
        'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'type'      => 'array',
        'total'     => $query->max_num_pages,
        'format'    => '?paged=%#%',
        'current'   => max(1, $paged),
        'prev_text' => '<svg xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none"><path d="M5.47544 0.285767L0.525391 5.00005L5.47544 9.71434" stroke="#9E1F63" stroke-width="0.600003"/></svg>',
        'next_text' => '<svg xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none"><path d="M0.527344 9.71434L5.47739 5.00005L0.527344 0.285767" stroke="#9E1F63" stroke-width="0.600003"/></svg>',
        'mid_size'  => 1,
        'end_size'  => 1
    ]);

    if ($query->max_num_pages > 1) : ?>

<div class="text-center">
    <ul id="number-pages" class="page-numbers pagination nav-pagination links text-center">
        <?php foreach ($paginate as $page) : ?>
        <li><?php echo preg_replace_callback(
                            '/<a\b[^>]*href=["\']?([^"\']+)["\']?[^>]*>(.*?)<\/a>/i',
                            function ($matches) {
                                $page_number = preg_replace('/\D/', '', $matches[1]); // Lấy số trang từ href
                                return '<span data-page="' . $page_number . '">' . $matches[2] . '</span>';
                            },
                            $page
                        ); ?></li>
        <?php endforeach; ?>
    </ul>
</div>

<?php endif;
}





function allDestination()
{
    $args = array(
        'post_type'      => 'amazing-destination',
        'post_status'    => 'publish',
        'posts_per_page' => 8,
        'paged' => get_query_var('paged'),
        'order' => 'DESC',
    );
    $qry = new WP_Query($args);
    ob_start();

    if ($qry->have_posts()) :
        echo '<div class="swiper-wrapper">';
        while ($qry->have_posts()) : $qry->the_post(); ?>
<?php
            $lng = get_field('lng');
            $lat = get_field('lat');
            $weater = get_weather_data($lat, $lng);
            $max_temp = $weater['temp_max'] ?? "0";
            $min_temp = $weater['temp_min'] ?? "0";
            $rain_max = $weater['rain'] ?? "0";
            ?>
<div class="swiper-slide">
    <div class=" top-destinations-item-picture">
        <a href="<?php the_permalink() ?>">
            <img src="<?php the_post_thumbnail_url() ?>" alt="" class="top-destinations-item-main-picture">
        </a>
    </div>
    <a href="<?php the_permalink() ?>" class="top-destinations-item-overlay"></a>
    <div>
        <div class="top-destinations-item-info">
            <p> <a href="<?php the_permalink() ?>"> <?php the_title() ?> </a> </p>
            <div class="top-destinations-item-info-destination">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <path
                        d="M2.91666 5.78833C2.91666 8.61856 5.3926 10.959 6.48852 11.8564C6.64536 11.9848 6.72472 12.0498 6.84174 12.0827C6.93285 12.1084 7.06695 12.1084 7.15807 12.0827C7.27531 12.0497 7.35411 11.9854 7.51155 11.8565C8.60746 10.9591 11.0833 8.61882 11.0833 5.78859C11.0833 4.71752 10.6531 3.6902 9.88732 2.93284C9.12155 2.17548 8.083 1.75 7.00004 1.75C5.91707 1.75 4.87841 2.17554 4.11264 2.9329C3.34686 3.69026 2.91666 4.71726 2.91666 5.78833Z"
                        stroke="#262626" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path
                        d="M5.83332 5.25C5.83332 5.89433 6.35566 6.41667 6.99999 6.41667C7.64432 6.41667 8.16666 5.89433 8.16666 5.25C8.16666 4.60567 7.64432 4.08333 6.99999 4.08333C6.35566 4.08333 5.83332 4.60567 5.83332 5.25Z"
                        stroke="#262626" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <span><?php echo esc_html(get_field('address')); ?></span>
            </div>
        </div>
        <div class="top-destinations-item-info-2">
            <div>
                <img data-lazyloaded="1" src="/wp-content/uploads/2024/05/degree.svg">
                <span><?php echo $min_temp; ?> - <?php echo $max_temp; ?> degree</span>
            </div>
            <div>
                <img data-lazyloaded="1" src="/wp-content/uploads/2024/05/cloud-2.svg">
                <span><?php echo $rain_max ?> mm</span>
            </div>
            <div class="position-btn-mb">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="18" viewBox="0 0 16 18" fill="none">
                    <circle cx="8.05205" cy="5.55498" r="4.32549" fill="#1A1A1A" />
                    <path
                        d="M9.4569 13.8594C12.7497 14.0488 15.2318 14.8951 15.2318 15.9101C15.2318 17.0637 12.0189 18.0001 8.05341 18.0001C4.08911 18.0001 0.875 17.0637 0.875 15.9101C0.875 14.9068 3.29998 14.0694 6.53476 13.8659L9.4569 13.8594Z"
                        fill="#1A1A1A" />
                    <path
                        d="M7.98939 0C11.096 0 13.6147 2.51865 13.6147 5.6261C13.6147 7.37995 11.2444 11.0434 9.45654 13.8593C9.26927 14.1543 9.08836 14.44 8.91724 14.7132C8.50043 15.3788 7.47825 15.3788 7.06374 14.7118C6.89608 14.442 6.71852 14.1589 6.5344 13.8657C4.75582 11.0357 2.36328 7.2733 2.36328 5.6261C2.36328 2.51865 4.88193 0 7.98939 0ZM10.5028 5.41402C10.5028 4.02878 9.37381 2.89943 7.98939 2.89943C6.60415 2.89943 5.4752 4.02878 5.4752 5.41402C5.4752 6.79845 6.60415 7.9274 7.98939 7.9274C9.37381 7.9274 10.5028 6.79845 10.5028 5.41402Z"
                        fill="#F96515" />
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
            <img src="<?php echo $image; ?>" alt="">
        </div>
        <?php }
                    } ?>
    </div>
    <div class="top-destinations-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round"></path>
        </svg>
    </div>
</div>

<?php endwhile;

        /**
         * Pagination
         */
        vb_ajax_pager_destination($qry, $page = 1);

        $response = [
            'status' => 200,
            'found' => $qry->found_posts
        ];

        echo '</div>';
    else :

        $response = [
            'status'  => 201,
            'message' => __('There are no posts yet', 'cm')
        ];

        echo '</div>';

    endif;

    return ob_get_clean();
}
add_shortcode('allDestination', 'allDestination');

function devvn_corenavi4($query = null, $paged = 1)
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

function getcontent($attr)
{
    $term = get_term_by('name', $attr['item'], 'our-tour');
    $titles = get_field('title', 'our-tour_' . $term->term_id);
    $contents = get_field('content', 'our-tour_' . $term->term_id);
}

// change math_title for our-tour
add_filter('rank_math/frontend/title', 'custom_rank_math_title', 10, 1);
function custom_rank_math_title($title)
{
    if (is_tax('our-tour')) {
        $category_id = get_queried_object_id();

        $acf_title = get_field('title', 'our-tour_' . $category_id);

        if ($acf_title) {
            $title = $acf_title;
        }
    }
    return $title;
}

add_filter('rank_math/frontend/title', 'custom_rank_math_title_tour_guide', 10, 1);
add_filter('rank_math/frontend/description', 'custom_rank_math_description_tour_guide', 10, 1);

function custom_rank_math_title_tour_guide($title)
{
    if (is_post_type_archive('tour-guide')) {
        $custom_title = get_field('title', 'option');
        if ($custom_title) {
            $title = $custom_title;
        }
    }
    return $title;
}

function custom_rank_math_description_tour_guide($description)
{
    if (is_post_type_archive('tour-guide')) {
        $custom_description = get_field('description', 'option');
        if ($custom_description) {
            $description = $custom_description;
        }
    }
    return $description;
}

add_action('rest_api_init', function () {
    register_rest_route('okhub/v1', '/gettour', array(
        'methods' => 'GET',
        'callback' => 'get_tour',
        'permission_callback' => '__return_true'
    ));

    register_rest_route('okhub/v1', '/getcontent', array(
        'methods' => 'GET',
        'callback' => 'getContents',
        'permission_callback' => '__return_true'
    ));
});

function get_tour($data)
{
    // Default sorting parameters
    $orderby = 'date'; // Default sorting by date
    $order = 'DESC'; // Default sorting order

    $page = isset($data['page']) ? absint($data['page']) : 1;
    $posts_per_page = isset($data['limit']) ? $data['limit'] : 12;
    $offset = $page == '' && $page == 1 ? 0 : ($page - 1) * $posts_per_page;

    $ourTour = isset($data['our_tour']) ? $data['our_tour'] : "";
    $level = isset($data['level']) ? $data['level'] : "";
    $start = isset($data['start']) ? $data['start'] : "";
    $day = isset($data['day']) ? $data['day'] : "";

    $args = array(
        'post_type'      => 'tour-guide',
        'post_status'    => 'publish',
        'page'           => $page,
        'posts_per_page' => $posts_per_page,
        'offset' => $offset,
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

    // Sorting by price
    if (isset($data['price_order'])) {
        $price_order = strtoupper($data['price_order']);
        if ($price_order === 'ASC' || $price_order === 'DESC') {
            $orderby = 'meta_value_num';
            $order = $price_order;
            $args['orderby'] = $orderby;
            $args['order'] = $order;
            $args['meta_key'] = 'tour_price';
        }
    }
    // Sorting by most viewed 	
    if (isset($data['most_view_order'])) {
        $most_view_order = strtoupper($data['most_view_order']);
        if ($most_view_order === 'ASC' || $most_view_order === 'DESC') {
            $orderby = 'meta_value_num';
            $order = $most_view_order;
            $args['orderby'] = $orderby;
            $args['order'] = $order;
            $args['meta_key'] = 'order_index';
        }
    }

    // Sorting by date
    if (isset($data['date_order'])) {
        $date_order = strtoupper($data['date_order']);
        if ($date_order === 'ASC' || $date_order === 'DESC') {
            $orderby = 'date';
            $order = $date_order;
            $args['orderby'] = $orderby;
            $args['order'] = $order;
        }
    }



    //count item
    $argCount = array(
        'post_type'      => 'tour-guide',
        'post_status' => 'publish',
        'page'           => $page,
        'posts_per_page' => -1,
        'offset' => $offset,
        'tax_query' => array(
            'relation' => 'AND',
            //             array(
            //                 'taxonomy' => 'callendar',
            //                 'terms' => 'yes',
            //                 'field' => 'slug',
            //                 'operator' => 'NOT IN',
            //             )
        ),
    );

    if (!empty($start)) {
        $argCount['tax_query'][] = array(
            'taxonomy' => 'real_location',
            'field'    => 'name',
            'terms'    => $start,
            'operator' => 'IN',
        );
    }

    if (!empty($ourTour)) {
        $argCount['tax_query'][] = array(
            'taxonomy' => 'our-tour',
            'field'    => 'name',
            'terms'    => $ourTour,
            'operator' => 'IN',
        );
    }

    if (!empty($level)) {
        $argCount['tax_query'][] = array(
            'taxonomy' => 'tour_level',
            'field'    => 'name',
            'terms'    => $level,
            'operator' => 'IN',
        );
    }

    if (!empty($day)) {
        $argCount['tax_query'][] = array(
            'taxonomy' => 'number-day',
            'field'    => 'name',
            'terms'    => $day,
            'operator' => 'IN',
        );
    }

    $formatted_results = [];

    $itemCount = new WP_Query($argCount);
    $products = $itemCount->get_posts();
    $product_count = count($products);
    $formatted_results["countItem"] = $product_count;

    $itemQuery = new WP_Query($args);
    $items = $itemQuery->get_posts();
    if ($items) {
        foreach ($items as $item) {
            $formatted_results['data'][] =  itemData($item);
        }
        return rest_ensure_response($formatted_results);
    } else {
        //         return new WP_Error('invalid_item', 'Không có bài viết nào được tìm thấy');
        return new WP_Error('Tour not found', 'Không có Tour nào được tìm thấy', array('status' => 404));
    }
}

function getContents($data)
{
    $ourTour = isset($data['our_tour']) ? $data['our_tour'] : "";
    $term = get_term_by('name', $ourTour, 'our-tour');
    $titles = get_field('title', 'our-tour_' . $term->term_id);
    $contents = get_field('content', 'our-tour_' . $term->term_id);

    if ($term->description != "") {
        $contentBanner = $term->description;
    } else {
        $contentBanner = "Honda's motorcycle lineup encompasses a wide range of options, from sleek and nimble scooters to powerful and stylish sport bikes. Explore the open road with confidence on a Honda motorcycle";
    }

    if ($titles != "") {
        $title = $titles;
    } else {
        $title = "Northern VietNam Motorbike Tour";
    }

    if ($term->name != "") {
        $name = $term->name;
    } else {
        $name = "Northern Vietnam Motorbike Tours Overview";
    }

    if ($contents != "") {
        $content = $contents;
    }
    //     } else {
    //         $content = "As our lives revolve increasingly around material possessions, people are recognizing the significance of their overall well-being. This realization has led to a surge in the popularity of motorcycle tours in Vietnam among international travelers. These Vietnam motorbike tours offer efficient and convenient travel options, becoming a hot trend for motorcycle riders all over the world.
    //                 One of the remarkable advantages of these tours is the opportunity to immerse oneself in the natural wonders of Vietnam, fostering stress reduction and potentially transforming one’s perspective on life. Moreover, our local tour guides can take you on hidden paths, unveiling the enchanting secrets and allure of Vietnam. Embark on any of our motorcycle tours, and you will witness firsthand the astounding beauty of Vietnam. Join us, the Vietnam Motorbike Tour Expert, for an unforgettable adventure!";
    //     }

    $formatted_results = [
        "titleBanner" => $title,
        "titleContent" => $name,
        "descriptionBanner" => $contentBanner,
        "content" => $content,
    ];

    return $formatted_results;
}

// format data product
function itemData($product)
{
    $all_destinations = [];
    $price = get_post_meta($product->ID, 'tour_price', true);
    if ($price == "") {
        $prices = 1000;
    } else {
        $prices = $price;
    }
    $level = wp_get_object_terms($product->ID, 'tour_level', array('fields' => 'names'));
    if ($level) {
        $tour_level = $level[0];
    } else {
        $tour_level =  "Chill Level Tours";
    }
    $duration = get_post_meta($product->ID, 'duration', true);
    $short_destination = get_post_meta($product->ID, 'short_destination', true);

    $destination = get_post_meta($product->ID, 'destination', true);
    $destinations = get_field('destination', $product->ID);
    if ($destinations) {
        foreach ($destinations as $index => $destination) {
            $destination_data = array();
            foreach ($destination as $sub_field_key => $sub_field_value) {
                $destination_data[] = $sub_field_value;
            }
            $all_destinations[] = $destination_data;
        }
    }

    $highlights = get_field('highlight', $product->ID);
    $highlight = [];
    if ($highlights) {
        foreach ($highlights as $index => $highlightss) {
            $highlight_data = array();
            foreach ($highlightss as $subhi => $highlight_value) {
                $highlight_data[] = $highlight_value;
            }
            $highlight[] = $highlight_data;
        }
    } else {
        $highlight = '<p>- Off the beaten track</p>
                                <p>- Motobike tour with local driver</p>
                                <p>- Meeting more friend long life</p>
                                <p>- Try Vietnam cuisine</p>
                                <p>- Meditation/ swimming on waterfall</p>
                                <p>- Family Dinner and more</p>';
    }
    $data = [
        "id" => $product->ID,
        "name" => $product->post_title,
        "slug" => $product->post_name,
        "link" => $product->guid,
        "price" => $prices,
        "duration" => $duration,
        "short_destination" => $short_destination,
        "tour_level" => $tour_level,
        "highlight" => $highlight,
        "destination" => $all_destinations,
        'thumb' => get_the_post_thumbnail_url($product->ID),
    ];

    return $data;
}

// api get AVAILABLE TOURS
function available_tours_api_endpoint()
{
    register_rest_route('okhub/v1', '/available_tours', array(
        'methods'  => 'GET',
        'callback' => 'get_available_tours',
    ));
}
add_action('rest_api_init', 'available_tours_api_endpoint');

function get_available_tours($data)
{

    $page = isset($data['page']) ? absint($data['page']) : 1;
    $per_page = isset($data['per_page']) ? absint($data['per_page']) : $default_per_page;
    $location = !empty($data['location']) ? sanitize_text_field($data['location']) : '';
    $country = !empty($data['country']) ? sanitize_text_field($data['country']) : '';

    $args = array(
        'post_type'      => 'tour-guide',
        'orderby' => 'title',
        'order' => 'DESC',
        'tax_query'      => array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'featured',
                'field'    => 'slug',
                'terms'    => 'prioritize',
                'operator' => 'NOT IN',
            ),
            array(
                'relation' => 'OR',
                array(
                    'taxonomy' => 'location',
                    'field'    => 'slug',
                    'terms'    => $location,
                ),
                array(
                    'taxonomy' => 'country',
                    'field'    => 'slug',
                    'terms'    => $country,
                ),
            ),
        ),
    );

    $events_query = new WP_Query($args);

    $events = $events_query->posts;
}

// function modify_canonical_for_motorbike_tours() {

// 	$queried_object = get_queried_object();
// // 	var_dump($queried_object);
//     if ($queried_object && isset($queried_object->slug) && $queried_object->slug === 'motorbike-tours-vietnam') { 
//         // Vô hiệu hóa canonical của Rank Math
//         add_filter('rank_math/frontend/canonical', function() {
//             return false;
//         });

//         // Thêm thẻ canonical mới trỏ về "/"
//         add_action('wp_head', function() {
//             echo '<link rel="canonical" href="' . esc_url(home_url('/')) . '" />';
//         }, 1);
//     }
// }
// add_action('wp', 'modify_canonical_for_motorbike_tours');
// 

// Render calendar cards cho 1 (month, year) — dùng chung cho SSR + AJAX
function okhub_render_callendar_month_html($month, $year)
{
    global $month_slug, $year_slug;
    $month     = max(1, min(12, intval($month)));
    $year      = intval($year);
    $month_slug = 'thang-' . $month;
    $year_slug  = (string) $year;
    $date_time  = $month_slug . '-' . $year_slug;

    $query = new WP_Query([
        'post_type'      => 'tour-guide',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'tax_query'      => [
            'relation' => 'AND',
            ['taxonomy' => 'datetime', 'terms' => $date_time, 'field' => 'slug'],
            ['taxonomy' => 'callendar', 'terms' => 'yes', 'field' => 'slug'],
        ],
    ]);

    ob_start();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            get_template_part('content-tour-calendar');
        }
        wp_reset_postdata();
    }
    return ob_get_clean();
}

function okhub_callendar_month_endpoint()
{
    register_rest_route('okhub/v1', '/callendar-month', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => function ($req) {
            $month = absint($req->get_param('month'));
            $year  = absint($req->get_param('year'));
            if ($month < 1 || $month > 12) {
                return new WP_REST_Response(['html' => ''], 200);
            }
            if ($year < 2000 || $year > 2100) {
                $year = intval(date('Y'));
            }
            return new WP_REST_Response([
                'html'  => okhub_render_callendar_month_html($month, $year),
                'month' => $month,
                'year'  => $year,
            ], 200);
        },
    ]);
}
add_action('rest_api_init', 'okhub_callendar_month_endpoint');

function modify_canonical_for_specific_archive_url()
{
    // Kiểm tra nếu là archive của post type 'tour-guide'
    if (is_post_type_archive('tour-guide')) {
        // Lấy đường dẫn hiện tại
        $current_url = add_query_arg(null, null, home_url($GLOBALS['wp']->request));

        // URL cụ thể mà bạn muốn thay đổi canonical
        $target_url = home_url('motorbike-tours-vietnam');

        // So sánh URL và áp dụng thay đổi nếu khớp
        if ($current_url === $target_url) {
            add_filter('rank_math/frontend/canonical', function () use ($target_url) {
                return home_url(''); // Trả về URL mong muốn cho canonical
            });
        }
    }
}
add_action('wp', 'modify_canonical_for_specific_archive_url');

function redirect_pagination_to_destination()
{
    // Kiểm tra nếu URL hiện tại là một trang phân trang của 'destination'
    if (is_singular() || is_archive()) {
        global $wp;
        $current_url = home_url($wp->request);

        // Kiểm tra điều kiện phân trang
        if (preg_match('#^destination/page/\d+$#', $wp->request)) {
            wp_redirect(home_url('destination'), 301);
            exit;
        }
    }
}
add_action('template_redirect', 'redirect_pagination_to_destination');





// // Function to modify the title on search pages
// function custom_search_title($title) {
//     if (is_search()) {
// 		$search_query = get_search_query();
//         $title = 'Search for: ' . $search_query; // Replace with your custom title
//     }
//     return $title;
// }
// add_filter('pre_get_document_title', 'custom_search_title');

// // Function to add a custom meta description on search pages
// function custom_search_meta_description() {
//     if (is_search()) {
//         echo '<meta name="description" content="Custom Search Page Description" />';
//     }
// }
// add_action('wp_head', 'custom_search_meta_description');


function yourprefix_get_menu_items($menu_name)
{
    if (($locations = get_nav_menu_locations()) && isset($locations[$menu_name])) {
        $menu = wp_get_nav_menu_object($locations[$menu_name]);
        return wp_get_nav_menu_items($menu->term_id);
    }
}

function custom_dequeue_styles()
{
    // Loại bỏ style
    //     wp_dequeue_style('contact-form-7');
    //     wp_dequeue_script('contact-form-7');
    // 	wp_dequeue_style('flatsome-main');
    wp_dequeue_script('flatsome-js');
    wp_dequeue_style('wp-emoji-styles');
    //     wp_dequeue_style('dashicons');
    //     wp_deregister_style('dashicons');
}

add_action('wp_enqueue_scripts', 'custom_dequeue_styles', 1000);

// taxonomy post-category publicly_queryable false
function load_tripadvisor_content()
{
    echo do_shortcode("[trustindex no-registration=tripadvisor]");
    wp_die(); // Terminate immediately after sending the response
}
add_action('wp_ajax_load_tripadvisor_content', 'load_tripadvisor_content');
add_action('wp_ajax_nopriv_load_tripadvisor_content', 'load_tripadvisor_content');

function modify_category_taxonomy_args($args, $taxonomy)
{
    if ($taxonomy === 'post-category') {
        $args['publicly_queryable'] = false;
    }
    return $args;
}
add_filter('register_taxonomy_args', 'modify_category_taxonomy_args', 10, 2);

// add_action('wpcf7_before_send_mail', function($contact_form) {
//     $submission = WPCF7_Submission::get_instance();
//     if ($submission) {
//         $data = $submission->get_posted_data();

//         // Xử lý nameTour
//         if (isset($data['nameTour'])) {
//             $data['nameTour'] = html_entity_decode($data['nameTour'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
//             $data['nameTour'] = str_replace(['–', '—', '&#8211;', '&#8212;'], '-', $data['nameTour']);
//         }

//         // Xử lý nameTourContact
//         if (isset($data['nameTourContact'])) {
//             $data['nameTourContact'] = html_entity_decode($data['nameTourContact'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
//             $data['nameTourContact'] = str_replace(['–', '—', '&#8211;', '&#8212;'], '-', $data['nameTourContact']);
//         }

//         // Gán lại data đã xử lý
//         $submission->set_posted_data($data);
//     }
// });

add_filter('wpcf7_special_mail_tags', function ($output, $name) {
    if ($name === 'nameTourContact') {
        $output = html_entity_decode($output);
        // Thay tất cả các dấu gạch ngang thành '0'
        $output = str_replace(['–', '—', '&#8211;', '&#8212;'], '0', $output);
        error_log('Filter wpcf7_special_mail_tags chạy với name = ' . $name);
    } else {
        error_log('Lỗiiiiiii');
    }
    return $output;
}, 10, 2);

add_filter('perfmatters_delay_js_exclusions', function ($excluded_scripts) {
    $cf7_exclusions = array(
        'contact-form-7/includes/js/index.js',
        'contact-form-7/includes/swv/js/index.js',
        'contact-form-7/modules/recaptcha/index.js',
        'google.com/recaptcha/api.js',
        'wpcf7_recaptcha',
        '_wpcf7_recaptcha_response',
        'wpcf7-redirect-script-js',
    );

    return array_values(array_unique(array_merge($excluded_scripts, $cf7_exclusions)));
});

/**
 * Temporary switch: disable Contact Form 7 reCAPTCHA checks while testing.
 * Set to false to re-enable reCAPTCHA immediately.
 */
add_action('init', function () {
    $disable_cf7_recaptcha_for_testing = false;

    if (! $disable_cf7_recaptcha_for_testing) {
        return;
    }

    // Skip CF7's server-side reCAPTCHA spam validation hook.
    remove_filter('wpcf7_spam', 'wpcf7_recaptcha_verify_response', 9);
});


// canonical search page


add_action('wp_head', function () {
    // Trường hợp 1: URL với tham số ?data=*
    if (is_page_template('search.php') && isset($_GET['data']) && !is_paged()) {
        // Trang tìm kiếm có tham số data, canonical trỏ về chính nó
        $current_url = home_url(add_query_arg(null, null)); // Lấy full URL hiện tại
        //         echo '<link rel="canonical" href="' . esc_url($current_url) . '" />';
        echo '<link rel="canonical" href="' . esc_url(home_url('/search')) . '" />';
    }

    // Trường hợp 2: URL phân trang (page/2, page/3, ...)
    elseif (is_page_template('search.php') && is_paged() && !isset($_GET['data'])) {
        // Trang phân trang không có tham số data, canonical trỏ về trang chính /search
        echo '<link rel="canonical" href="' . esc_url(home_url('/search')) . '" />';
    }

    // Trường hợp 3: URL phân trang với tham số ?data=*
    elseif (is_page_template('search.php') && is_paged() && isset($_GET['data'])) {
        // Trang phân trang với tham số data, canonical trỏ về URL với tham số data
        $base_url = home_url('/search') . '?data=' . esc_attr($_GET['data']); // URL không phân trang nhưng có tham số data
        // 		echo '<link rel="canonical" href="' . esc_url($base_url) . '" />';
        echo '<link rel="canonical" href="' . esc_url(home_url('/search')) . '" />';
    }
});

remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);
add_filter('rank_math/frontend/disable_adjacent_rel_links', '__return_true');
// Hàm chèn Schema thủ công (User tự nhập cả thẻ <script>)
add_action('wp_head', 'add_custom_schema_header_manual');

function add_custom_schema_header_manual()
{
    // 1. Lấy đối tượng danh mục/trang hiện tại
    $term = get_queried_object();

    // 2. Kiểm tra xem ACF có hoạt động không
    if (function_exists('get_field') && $term) {

        // 3. Lấy dữ liệu thô (quan trọng: tham số false)
        // Lệnh này giữ nguyên các thẻ <script> bạn nhập, không bị WordPress mã hóa thành văn bản
        $script = get_field('script', $term, false);

        if ($script) {
            echo "\n";
            echo $script; // In ra chính xác những gì bạn nhập trong ô ACF
            echo "\n";
        }
    }
}
