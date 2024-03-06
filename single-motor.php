<?php
get_header();

wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
wp_enqueue_style('bikeDetail', get_theme_file_uri() . '/assets/css/bikeDetail.css');

global $post;

$post_id = get_the_ID();
?>


<style>
    @media screen and (max-width: 767px) {
        .bike-info-content-reviews button {
            font-size: 3.73333rem;
        }
    }

    .youtube-video {
        width: 100%;
        height: 100%;
        position: relative;
    }

    .youtube-video img {
        width: 100%;
        height: 100%;
    }

    .youtube-video svg {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        cursor: pointer;
    }

    .overlay_slide {
        position: absolute;
        width: 100%;
        left: 0;
        bottom: 0;
        height: 4.5rem;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.00) 0%, rgba(0, 0, 0, 0.61) 37.7%, #000 83.11%);
        z-index: 2;
    }

    .bike-info-gallery-pictures>a.btn-global {
        min-width: 12.1875rem;
        min-height: 3.5rem;
        background: #222;
        color: #fff;
        margin-top: 5.37rem;
        width: fit-content;
    }

    .bike-info-content-right>div {
        top: 6rem !important;
    }

    .bike-info-content-highlight ul li::before {
        background: url(https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Circle_Check-1.svg) !important;
        background-repeat: no-repeat !important;
        background-position: center center !important;
        background-size: contain !important;
        display: flex;
        flex-shrink: 0;
    }

    .bike-info-content-suitable-tour-item h3 {
        width: 100%;
    }

    .bike-info-content-highlight ul li {
        align-items: start !important;
    }

    .bike-info-content-highlight ul li::before {
        position: relative;
        top: 0.25rem;
    }

    @media screen and (min-width: 768px) {
        .letRideSwiper .swiper-pagination {
            display: none;
        }
    }

    .swiper-pagination-bullet {
        background: #f1f1f1;
    }

    .swiper-pagination-bullet-active {
        background: #E35C13;
    }

    .bike-info-content-reviews button {
        display: flex;
        /* 		flex-direction: column; */
        align-items: center;
        margin-top: 1.75rem;
        color: #262626;
        font-family: 'Trip Sans';
        font-size: 0.875rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: 0.00875rem;
        background: transparent;
        border: 0px;
        cursor: pointer;
        margin-left: auto;
        margin-right: auto;
    }

    .bike-info-content-reviews button:last-child {
        display: none;
    }

    .bike-info-content-reviews-text {
        display: flex;
        flex-direction: column;
        height: 2.7rem;
        overflow: hidden;
        position: relative;
    }

    .bike-info-content-reviews-text.active {
        height: fit-content;
    }

    .best-moto-description img {
        height: 16rem;
        object-fit: contain;
        margin-top: 1rem;
    }

    @media only screen and (max-width: 767px) {
        .best-moto-description img {
            height: 41.5248rem;
        }

        .bike-info-gallery-pictures>a.btn-global {
            display: none;
        }

        #compare-bike .popup-bike>div {
            width: 90rem;
        }

        .popup-bike .bike-item-popup {
            width: 29rem;
            height: 45rem;
        }

        .popup-bike .bike-item-popup>img {
            height: 30.3125rem;
        }

        .popup-bike .bike-item-popup>.name {
            font-size: 3.26667rem;
            flex-grow: 1;
            justify-content: center;
            text-align: center;
        }

        .our-other-models .ourMotobikeSwiper .swiper-slide:last-child {
            width: 82.4rem !important;
            border: 1px solid #000 !important;
        }
    }
</style>
<div class="child-page-banner banner-trigger">
    <div class="child-page-banner-overlay">
    </div>
    <div class="child-page-banner-container">
        <h1 class="child-page-banner-title">
            Our bikes
        </h1>
        <p class="child-page-banner-description">
            Honda's motorcycle lineup encompasses a wide range of options, from sleek and nimble scooters to powerful
            and stylish sport bikes. Explore the open road with confidence on a Honda motorcycle.
        </p>
    </div>
</div>
<div class="breadcrumb">
    <div class="box-container">
        <span class="bread-crumb-text"><a href="/">Vietnam Motorbike Tour Expert</a> / <a href='/our-bike'>Our
                bikes</a></span>
        <span class="bread-crumb-link">/ <?php the_title(); ?></span>
    </div>
</div>
<div class="bike-details">
    <div class="best-moto-for-touring box-container">
        <h2 class="section-title"> THE BEST MOTORCYLES FOR TOURING IN VIETNAM </h2>
        <div class="best-column-description">
            <div class="best-column-left">
                <div class="best-moto-description">
                    <div>We are so proud to say up to now (after the COVID-19 pandemic) We are still one of the
                        motorbike tour organizers in Vietnam who have the MOST and the BEST MOTORBIKES for any motorbike
                        tours in Vietnam.</div>
                    <!-- 					<img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/moto1-1.png"> -->
                    <?php the_post_thumbnail() ?>
                </div>
            </div>
            <div class="best-column-right">
                <div class="best-column-right-text">
                    <div class="best-moto-description">
                        <div>For some reason, most of Vietnamese people ride under 175cc motorbikes or scooters.
                            firstly, the bigger motorbike we have to import and the government charges an import tax of
                            at least 100% with a huge fee for registration so generally it may cost twice as expensive
                            as in a foreign country.( it’s too expensive for most people in Vietnam). Secondly,
                            Vietnamese traffic law allows motorbike’s maximum speed is 40 km/h in the city and 60 or
                            70km/h on high way. So the bigger bikes seem to be not necessary in Vietnam.
                        </div>
                    </div>
                    <div class="best-moto-description">
                        <div>Over the year riding motorbike tours in Vietnam we understood that a high quality bike is
                            one of the most important things to make the perfect motorbike trip. Vietnam Motorbike Tour
                            Expert is always doing our best and being not hesitant to invest a lot of time and money on
                            maintaining good quality of bikes or updating newest possible bikes. Below is the list of
                            bikes we usually use and did have great on and off-road trips by them!
                        </div>
                    </div>
                </div>
                <div class="best-column-right-btn">
                    <span> Get detailed suggestions for your most suitable bikes </span>
                    <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Line-458.svg" alt="">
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
                    <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Rectangle-34625053.png" alt="Video Thumbnail">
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
                            <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Image_02-2.svg">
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
                                <div class="bike-info-content-suitable-tour-item-overlay">
                                    <a href="/tour/?level=<?php echo $cate->name; ?>">View all</a>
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
                        <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Rectangle-34625053.png" alt="Video Thumbnail">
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
                    <?php
                    $args = array(
                        'post_type' => 'tour-guide',
                        'posts_per_page' => 10,
                    );
                    $query = new WP_Query($args);
                    if ($query->have_posts()) { ?>
                        <?php while ($query->have_posts()) {
                            $query->the_post(); ?>
                            <div class="swiper-slide all-tours-item">
                                <div class="tourList-slide-info">
                                    <div class="tourList-slide-info-img">
                                        <img src="<?php the_post_thumbnail_url() ?>" alt="">
                                    </div>
                                    <?php
                                    $rows = get_field('tour_price');
                                    ?>
                                    <div class="tour-item-price"> From <span> $<?php if ($rows) {
                                                                                    echo $rows[0]['price'];
                                                                                } ?> USD </span> </div>
                                    <h3 class="tour-item-title"> <a href="<?php the_permalink() ?>" target="_blank">
                                            <?php the_title() ?> </a> </h3>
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
                                            <span><?php
                                                    $rows = get_field('destination');
                                                    if ($rows) {


                                                        echo ($rows[0]['title'] . "-" . $rows[2]['title']);
                                                    }
                                                    ?></span>
                                        </div>
                                        <div class="tour-info-detail-item">
                                            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/ROAD.svg">
                                            <span> Tour Level: </span>
                                            <span> <?php if (get_field('tour_level')) {
                                                        echo esc_html(get_field('tour_level'));
                                                    } ?> </span>
                                        </div>

                                    </div>

                                </div>
                                <div class="tour-item-btn">
                                    <button class="book-tour-btn-g btn-global">
                                        <a href="" target="_blank">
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
                            </div>
                    <?php }
                        wp_reset_postdata();
                    } ?>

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
                <?php foreach (get_list_popular_tour() as $tour) : ?>
                    <?php $image = get_the_post_thumbnail_url($tour->ID); ?>
                    <div class="tourList-slide-info-img-hover">
                        <img data-src="<?php echo $image; ?>" alt="" class="info-img-hover-bg">
                        <div class="info-img-hover-header">
                            <p class="info-img-hover-header-title">
                                <?= $tour->post_title  ?> </p>
                            <div class="info-img-hover-header-price">
                                <span>From</span>
                                <span><?= min_price_tour($tour) ?> USD/Day</span>
                            </div>
                        </div>
                        <div class="info-img-hover-sub">
                            <div class="info-img-hover-sub-item">
                                <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-12.svg" alt="">
                                <span>Duration:</span>
                                <span> <?= $tour->number_day ?> Days / <?= $tour->number_day - 1 ?> Nights </span>
                            </div>
                            <div class="info-img-hover-sub-item">
                                <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/ROAD-1.svg" alt="">
                                <span>Tour level:</span>
                                <span>&gt; <?= get_tour_level($tour) ?></span>
                            </div>
                        </div>
                        <div class="info-img-hover-main">
                            <div class="info-img-hover-main-highlight">
                                <div>HIGHLIGHT</div>
                                <?= get_tour_highlight($tour) ?>
                            </div>
                            <div class="info-img-hover-main-destination">
                                <div>DESTINATIONS:</div>
                                <ol>
                                    <?php foreach ($tour->tour_details as $dt) : ?>
                                        <li> <?= $dt['end_location'] ?? '' ?> </li>
                                    <?php endforeach; ?>
                                </ol>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/ScrollTrigger.min.js"></script>
<!-- <script src="<?php echo get_theme_file_uri() . '/assets/js/bikeDetail.js'; ?>"> </script> -->
<script src="<?php echo get_theme_file_uri() . '/assets/js/bikeDetail.js?v=1.0.1' . filemtime(get_theme_file_path('/assets/js/bikeDetail.js')); ?>">
</script>

<?php get_footer() ?>