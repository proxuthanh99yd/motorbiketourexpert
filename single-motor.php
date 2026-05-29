<?php
get_header();

// wp_enqueue_style('global', get_stylesheet_directory_uri() . '/assets/css/global.css', array(), '1.0.13', 'all');
// wp_enqueue_style('bikeDetail', get_theme_file_uri() . '/assets/css/bikeDetail.css');
// Enqueue global stylesheet
// wp_enqueue_style('global', get_stylesheet_directory_uri() . '/assets/css/global.css', array(), '1.0.13', 'all');

// // Enqueue bikeDetail stylesheet, making it dependent on global stylesheet
// wp_enqueue_style('bikeDetail', get_stylesheet_directory_uri() . '/assets/css/bikeDetail.css', array('global'), '1.0.1', 'all');


global $post;

$post_id = get_the_ID();
?>


<style>
	.contact-btn.btn-global{
		border-right: 1px solid #262626;
	}
</style>
<?php 
    $banner = get_field("banner")
?> 
<div class="child-page-banner banner-trigger">
    <div class="child-page-banner-overlay">
    </div>
	<img  src="<?php echo $banner['image']; ?>" alt="background" />
    <div class="child-page-banner-container">
        <h1 class="child-page-banner-title">
            <?php echo ($banner['heading']); ?>
        </h1>
        <p class="child-page-banner-description">
            <?php echo ($banner['description']); ?>
        </p>
    </div>
</div>
<div class="breadcrumb">
    <div class="box-container">
        <span class="bread-crumb-text"><a href="/">Vietnam Motorbike Tours</a> / <a href='/our-motorcycles-in-vietnam'>Our
                bikes</a></span>
        <span class="bread-crumb-link">/ <?php the_title(); ?></span>
    </div>
</div>
<div class="bike-details">
    <?php $content_top = get_field('content_top') ?>
    <div class="best-moto-for-touring box-container">
        <h2 class="section-title"><?php echo ($content_top['title']) ?></h2>
        <div class="best-column-description">
            <div class="best-column-left">
                <div class="best-moto-description">
                    <div><?php echo ($content_top['description1']) ?></div>
                    <?php the_post_thumbnail() ?>
                </div>
            </div>
            <div class="best-column-right">
                <div class="best-column-right-text">
                    <div class="best-moto-description">
                        <div><?php echo ($content_top['description2']) ?>
                        </div>
                    </div>
                    <div class="best-moto-description">
                        <div><?php echo ($content_top['description3']) ?>
                        </div>
                    </div>
                </div>
                <div class="best-column-right-btn">
                    <span> Get detailed suggestions for your most suitable bikes </span>
                    <img src="/wp-content/uploads/2024/01/Line-458.svg" alt="">
                    <button class="btn-global">
                        <a href="/contact-us">
                            Contact us
                        </a>
                    </button>
                </div>
            </div>
        </div>
        <div class="btn-see-more">
            See more
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="15" viewBox="0 0 14 15" fill="none">
                <path d="M11.0859 5.16667L7.0026 9.25L2.91927 5.16667" stroke="#E35C13" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
        <div class="btn-see-less">
            See less
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="15" viewBox="0 0 14 15" fill="none">
                <path d="M11.0859 9.55111L7.0026 5.46777L2.91927 9.55111" stroke="#E35C13" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
    </div>
    <div class="bike-info box-container">
        <h2 class="section-title"> <?php the_title(); ?> </h2>
        <div class="bike-info-gallery">
            <div class="bike-info-gallery-vid">
                <!--                 <iframe width="560" height="315" src="<?php echo esc_html(get_field('link')); ?>"
                    title="YouTube video player" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen></iframe> -->
                <div class="youtube-video" data-video-id="<?php echo get_field('link'); ?>" data-src="https://www.youtube.com/embed/<?php echo get_field('link'); ?>?autoplay=1&loop=1&playlist=<?php echo get_field('link'); ?>">
                    <!-- Placeholder content or thumbnail image -->
                    <img src="https://i.ytimg.com/vi/<?php echo get_field('link'); ?>/maxresdefault.jpg" alt="Video Thumbnail">
                    <svg xmlns="http://www.w3.org/2000/svg" width="61" height="43" viewBox="0 0 61 43" fill="none">
                        <rect x="19.4062" y="11.2148" width="21.5991" height="21.5991" fill="white" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M50.844 42.4282H9.69809C4.42 42.4282 0.101562 38.0925 0.101562 32.7932V10.3352C0.101562 5.03594 4.42 0.700195 9.69809 0.700195H50.844C56.1221 0.700195 60.4405 5.03594 60.4405 10.3352V32.7932C60.4405 38.0925 56.1221 42.4282 50.844 42.4282ZM23.388 13.3537V31.1748L38.9864 22.1146L23.388 13.3537Z" fill="#E43535" />
                    </svg>
                </div>
            </div>
            <div class="bike-info-gallery-pictures">
                <div class="swiper bikeGallerySwiper">
                    <!--                     <div class="overlay_slide">

                    </div> -->
                    <div class="swiper-wrapper">
                        <?php
                        $rows = get_field('gallery');
                        if ($rows) {
                            $counter = 0; // Initialize a counter
                            foreach ($rows as $row) {
                                if ($counter < 5) { // Check if the counter is less than 5
                        ?>
                                    <div class="swiper-slide">
                                        <img src="<?php echo esc_url($row); ?>" />
                                    </div>
                        <?php
                                    $counter++; // Increment the counter
                                } else {
                                    break; // Exit the loop once 5 items have been displayed
                                }
                            }
                        }
                        ?>

                    </div>
                    <!--                     <div class="swiper-pagination"></div> -->
                    <div class="swiper-button-next">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="swiper-button-prev">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>
                <div class="bike-thumb-container">
                    <div class="swiper bikeThumbSwiper">
                        <div class="swiper-wrapper">
                            <?php
                            $rows = get_field('gallery');
                            if ($rows) {
                                foreach ($rows as $row) {
                            ?>
                                    <div class="swiper-slide">
                                        <img src="<?php echo ($row); ?>" />
                                    </div>
                            <?php }
                            } ?>
                        </div>
                    </div>
                    <div class="bike-thumb-fixed">
                        <img class="bike-thumb-fixed-img" src="<?php the_post_thumbnail_url() ?>">
                        <div class="bike-thumb-number-left">
                            <span></span>
                            <img src="/wp-content/uploads/2024/01/Image_02-2.svg">
                        </div>
                    </div>
                </div>
                <a href="/contact-us" class="btn-global">
                    Contact us &nbsp;
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M7.91872 3.54768C7.66561 2.91492 7.05276 2.5 6.37126 2.5H4.07895C3.20692 2.5 2.5 3.20675 2.5 4.07878C2.5 11.491 8.50898 17.5 15.9212 17.5C16.7933 17.5 17.5 16.793 17.5 15.921L17.5004 13.6283C17.5004 12.9468 17.0856 12.334 16.4528 12.0809L14.2558 11.2024C13.6874 10.9751 13.0402 11.0774 12.57 11.4693L12.0029 11.9422C11.3407 12.4941 10.3664 12.4502 9.75683 11.8407L8.16018 10.2425C7.55065 9.63302 7.50561 8.65945 8.05745 7.99724L8.53027 7.43025C8.92218 6.95996 9.02541 6.31263 8.79805 5.74424L7.91872 3.54768Z" fill="white" />
                    </svg>
                </a>
            </div>
        </div>
        <div class="bike-info-content">
            <?php
            $item_vehi = get_field('vehicle_infor_item');
            ?>
            <div class="bike-info-content-left">
                <div class="bike-info-content-overview bike-info-content-section">
                    <h3 class="bike-info-content-list-title"> 1. Overview </h3>
                    <div class="bike-info-content-overview-text">
                        <?php echo $item_vehi['short_description']; ?>

                    </div>
                </div>
                <div class="bike-info-content-highlight bike-info-content-section">
                    <h3 class="bike-info-content-list-title"> 2. Highlight </h3>
                    <ul>
                        <li>
                            <div>
                                <span> Capicity: </span>
                                <span> <?php echo esc_html($item_vehi['capicity']); ?> </span>
                            </div>
                        </li>
                        <li>
                            <div>
                                <span> Engine Type: </span>
                                <span> <?php echo esc_html($item_vehi['engine_type']); ?> </span>
                            </div>
                        </li>
                        <li>
                            <div>
                                <span> Max Power: </span>
                                <span> <?php echo esc_html($item_vehi['max_power']); ?> </span>
                            </div>
                        </li>
                        <li>
                            <div>
                                <span> Front suspension: </span>
                                <span> <?php echo esc_html($item_vehi['front_suspension']); ?> </span>
                            </div>
                        </li>
                        <li>
                            <div>
                                <span> Kerb weight: </span>
                                <span> <?php echo esc_html($item_vehi['front_suspension']); ?> </span>
                            </div>
                        </li>
                        <li>
                            <div>
                                <span> Rear suspension: </span>
                                <span> <?php echo esc_html($item_vehi['rear_suspension']); ?> </span>
                            </div>
                        </li>
                        <li>
                            <div>
                                <span> Seat height: </span>
                                <span> <?php echo esc_html($item_vehi['seat_height']); ?> </span>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="bike-info-content-specs bike-info-content-section">
                    <h3 class="bike-info-content-list-title"> 3. Specs </h3>
                    <div class="bike-info-content-specs-list">
                        <div class="bike-info-content-specs-item">
                            <h4>SUSPENSION:</h4>
                            <ul>
                                <li>
                                    <span> Front: </span>
                                    <div>
                                        <span> <?php echo esc_html($item_vehi['front_suspension']); ?> </span>
                                    </div>
                                </li>
                                <li>
                                    <span> Rear </span>
                                    <div>
                                        <span> <?php echo esc_html($item_vehi['rear_suspension']); ?> </span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="bike-info-content-specs-item">
                            <h4>TIRES:</h4>
                            <ul>
                                <li>
                                    <span> Front: </span>
                                    <div>
                                        <span> <?php echo esc_html($item_vehi['front_tires']); ?> </span>
                                    </div>
                                </li>
                                <li>
                                    <span> Rear: </span>
                                    <div>
                                        <span> <?php echo esc_html($item_vehi['rear_tires']); ?> </span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="bike-info-content-specs-item">
                            <h4>BRAKES:</h4>
                            <ul>
                                <li>
                                    <span> Front: </span>
                                    <div>
                                        <span> <?php echo esc_html($item_vehi['front_braker']); ?> </span>
                                    </div>
                                </li>
                                <li>
                                    <span> Rear </span>
                                    <div>
                                        <span> <?php echo esc_html(get_field('rear_braker')); ?> </span>
                                        <span> <?php echo esc_html($item_vehi['seat_height']); ?> </span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="bike-info-content-specs-item">
                            <h4>MEASUREMENTS:</h4>
                            <ul>
                                <li>
                                    <span> Rake (Caster Angle): </span>
                                    <span> <?php echo esc_html($item_vehi['measurements_rake']); ?>º </span>
                                </li>
                                <li>
                                    <span> Length: </span>
                                    <span> <?php echo esc_html($item_vehi['measurements_length']); ?> </span>
                                </li>
                                <li>
                                    <span> Seat Height: </span>
                                    <span> <?php echo esc_html(get_field('measurements_seat_height"')); ?> in </span>
                                    <span> <?php echo esc_html($item_vehi['seat_height']); ?> </span>
                                </li>
                                <li>
                                    <span> Trail: </span>
                                    <span> <?php echo esc_html(get_field('measurements_trail"')); ?> </span>
                                    <span> <?php echo esc_html($item_vehi['seat_height']); ?> </span>
                                </li>
                                <li>
                                    <span> Wheelbase: </span>
                                    <span> <?php echo esc_html($item_vehi['measurements_wheelbase']); ?> </span>
                                </li>
                                <li>
                                    <span> Ground Clearance: </span>
                                    <span> <?php echo esc_html(get_field('measurements_ground"')); ?> </span>
                                    <span> <?php echo esc_html($item_vehi['seat_height']); ?> </span>
                                </li>
                                <li>
                                    <span> Width: </span>
                                    <span> <?php echo esc_html($item_vehi['measurements_width']); ?> </span>
                                </li>
                                <li>
                                    <span> Height: </span>
                                    <span> <?php echo esc_html($item_vehi['measurements_height']); ?> </span>
                                </li>
                                <li>
                                    <span> Fuel Capacity: </span>
                                    <span> <?php echo esc_html($item_vehi['measurements_fuel']); ?> </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="bike-info-content-reviews bike-info-content-section">
                    <h3 class="bike-info-content-list-title"> 4. Reviews </h3>
                    <div class="bike-info-content-reviews-text">
                        <p><?php the_field('review'); ?></p>
                    </div>
                    <button>
                        SEE MORE
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                            <path d="M3.83333 6L8.5 10.6667L13.1667 6" stroke="#262626" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                    <button>
                        COLLAPSE
                        <svg style="transform:rotate(180deg)" xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                            <path d="M3.83333 6L8.5 10.6667L13.1667 6" stroke="#262626" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                </div>
                <div class="bike-info-content-suitable-tour">
                    <span class="bike-info-content-suitable-tour-title">Suitable tour type:</span>
                    <div class="bike-info-content-suitable-tour-list">
                        <?php
                        $termMain = get_terms([
                            "taxonomy" => "tour_level",
                            "hide_empty" => false,
                        ]);
                        foreach ($termMain as $cate) {
                            $term_image = get_field('image', 'tour_level_' . $cate->term_id);
                            $counts = $cate->count;
                        ?>
                            <div class="bike-info-content-suitable-tour-item">
                                <img src="<?php echo $term_image; ?>" alt="">

                                <!-- 							<span>
								<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/bikeicon.svg" alt="">
								<?php echo $counts; ?> Tour
							</span> -->
								<div>
									<h3>
										<?php echo $cate->name ?>
									</h3>
								</div>
                                <div class="bike-info-content-suitable-tour-item-overlay">
                                    <a href="/motorbike-tours-vietnam?start=&our_tour=&day=&level=<?php echo $cate->name; ?>">View all</a>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="bike-info-vid-mb bike-info-content-section">
                    <!--                     <iframe width="560" height="315" src="https://www.youtube.com/embed/wzj-9mnq_sU?si=5a_vBl8F6kbppVAU"
                        title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen></iframe> -->

                    <div class="youtube-video" data-video-id="<?php echo get_field('link'); ?>" data-src="https://www.youtube.com/embed/<?php echo get_field('link'); ?>?autoplay=1&loop=1&playlist=<?php echo get_field('link'); ?>">
                        <!-- Placeholder content or thumbnail image -->
                        <img src="https://i.ytimg.com/vi/<?php echo get_field('link'); ?>/maxresdefault.jpg" alt="Video Thumbnail">
                        <svg xmlns="http://www.w3.org/2000/svg" width="61" height="43" viewBox="0 0 61 43" fill="none">
                            <rect x="19.4062" y="11.2148" width="21.5991" height="21.5991" fill="white" />
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M50.844 42.4282H9.69809C4.42 42.4282 0.101562 38.0925 0.101562 32.7932V10.3352C0.101562 5.03594 4.42 0.700195 9.69809 0.700195H50.844C56.1221 0.700195 60.4405 5.03594 60.4405 10.3352V32.7932C60.4405 38.0925 56.1221 42.4282 50.844 42.4282ZM23.388 13.3537V31.1748L38.9864 22.1146L23.388 13.3537Z" fill="#E43535" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bike-info-content-right">
                <div>
                    <span class="bike-info-content-right-item active"> Overview </span>
                    <span class="bike-info-content-right-item"> Highlight </span>
                    <span class="bike-info-content-right-item"> Specs </span>
                    <span class="bike-info-content-right-item"> Reviews </span>
                    <span class="bike-info-content-right-item vid"> Videos </span>
                </div>
            </div>
        </div>
    </div>
    <div class="our-other-models">
        <h2 class="section-title"> OUR OTHER MOTOR MODELS </h2>
        <div class="swiper ourMotobikeSwiper">
            <div class="swiper-wrapper">
                <?php echo do_shortcode("[orther_motor]"); ?>
            </div>
            <div class="swiper-button-next">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            <div class="swiper-button-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
        </div>
    </div>
    <div class="let-ride-with-us">
        <h2 class="section-title box-container"> LET’S RIDE WITH US </h2>
        <div class="let-ride-with-us-slide">
            <div class="swiper letRideSwiper">
                <div class="swiper-wrapper">
                    <?php echo do_shortcode("[let_ride_with_us_tour]"); ?>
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
                <?php echo do_shortcode("[let_ride_with_us_tour_hover]"); ?>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/ScrollTrigger.min.js"></script>
<script src="<?php echo get_theme_file_uri() . '/assets/js/bikeDetail.js?v=1.0.1' . filemtime(get_theme_file_path('/assets/js/bikeDetail.js')); ?>">
</script>

<?php get_footer() ?>