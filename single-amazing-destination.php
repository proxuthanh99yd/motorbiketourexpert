<?php

global $post;

wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
wp_enqueue_style('destinationsDetails', get_theme_file_uri() . '/assets/css/destinationsDetails.css');


get_header();
?>
<style>
.info-img-hover-main .info-img-hover-main-highlight>p {
    color: #f1f1f1;
    font-size: 0.875rem;
    line-height: 150%;
    letter-spacing: 0.00219rem;
    margin-bottom: 0.25rem;
}

.tour-item-btn>button a>span {
    color: #fff;
}

img.half-width {
    width: 49%;
}

img.half-width:not(:last-child) {
    margin-right: 1%;
}

.lets-ride-with-us-slide {
    position: relative;
}

.destinations-detail-title {
    margin-left: 22rem;
    margin-top: 2.5rem;
}

.destinations-detail-content-left>div {
    border: 1px solid #c5c5c5;
    top: 6rem;
}

.tour-with-this-destination {
    margin-bottom: 6.25rem;
}

.tour-with-this-destination .section-title {
    text-align: center;
    color: #1A1A1A;
    text-transform: uppercase;
}

.tour-with-this-destination-slide {
    margin-top: 2rem;
}

.tourWithDestinationSwiper {
    width: 95.5rem;
    padding: 0 4rem !important;
    margin: 0 auto;
    margin-top: 1.5rem;
}

.tourList-slide-info .tour-info-detail-item span:nth-child(2) {
    color: #454545;
    font-weight: 400;
}

.tourList-slide-info .tour-info-detail-item span:nth-child(3) {
    color: #1D1D1D;
    font-weight: 700;
}

.tour-with-this-destination-slide {
    position: relative;
}

.tourWithDestinationSwiper::after,
.tourWithDestinationSwiper::before {
    content: '';
    background: #fff;
    width: 3.8rem;
    height: 100%;
    position: absolute;
    top: 0;
    z-index: 2;
}

.tourWithDestinationSwiper::after {
    right: 0;
}

.tourWithDestinationSwiper::before {
    left: 0;
}
	.tour-item-btn>button:first-child span,
	{
		color: #fff;
	}
@media screen and (min-width : 768px) {
    .destinations-detail-content-right-detail ul {
        padding-left: 1rem;
    }
}

@media only screen and (max-width: 767px) {
	.tour-item-btn > .book-tour-btn-g{
		color: #fff;
	}
	.tourList-slide-info .tour-info-detail-item span:nth-child(3){
		display: flex;
		flex-shrink: 0;
	}
	.tourList-slide-info .tour-info-detail-item span:last-child{
		white-space: nowrap;    
		overflow: hidden;      
		text-overflow: ellipsis;
	}
	.tour-item-btn>button:first-child span,
	.tour-item-btn>button a svg{
		display: none;
	}
    .info-img-hover-main .info-img-hover-main-highlight>p {
        font-size: 3.7333rem;
        color: #262626;
    }

    .tourList-slide-info .tour-info-detail-item span:nth-child(3) {
        font-weight: 400;
    }

    .tour-item-btn>button a {
        font-size: 3.73333rem;
    }

    .tour-item-btn>button:nth-child(2) {
        background: #E35C13;
    }

    .tourList-slide-info .tour-info-detail-item span:last-child {
        font-weight: 700;
        color: #1d1d1d;
    }

    .tour-item-btn>button a>span {
        display: none;
    }

    .destinations-detail-content-right-detail ul {
        padding-left: 4.5rem;
    }

    img.half-width:not(:last-child) {
        margin-right: 0%;
        margin-bottom: 2.67rem;
    }

    .tour-with-this-destination {
        margin-top: 16rem;
        margin-bottom: 16rem;
    }

    .destinations-detail-title {
        margin-left: 0;
        margin-top: 4.27rem;
    }

    .tour-with-this-destination .section-title {
        text-align: start;
    }

    .tourWithDestinationSwiper::after,
    .tourWithDestinationSwiper::before {
        display: none;
    }

    .tourWithDestinationSwiper {
        width: 100%;
        padding-left: 4.27rem !important;
        padding-right: 0 !important;
        padding-bottom: 6rem !important;
    }

    .tourWithDestinationSwiper .swiper-pagination {
        top: auto !important;
        bottom: 0;
        width: 43.46667rem !important;
        left: 50% !important;
        transform: translateX(-50%);
    }

    .tourList-slide-info-img-hover {
        width: calc((100% - 4.27rem) / 1.2);
        height: calc(100% - 18.8rem);
        bottom: 18.8rem;
    }

    .tourWithDestinationSwiper .swiper-pagination-progressbar .swiper-pagination-progressbar-fill {
        background: #262626;
    }
}
</style>

<div class="child-page-banner banner-trigger">
    <div class="child-page-banner-overlay">
    </div>
    <div class="child-page-banner-container">
        <h2 class="child-page-banner-title">
            Destinations
        </h2>
        <p class="child-page-banner-description">
            This is where you can find detailed answers to commonly asked questions about our products, services, and
            information related to our tours
        </p>
    </div>
</div>
<div class="breadcrumb">
    <div class="box-container">
        <span class="bread-crumb-text"><a href="/">Vietnam Motorbike Tour Expert</a></span>
        <span class="bread-crumb-link">/ <?php the_title(); ?></span>
    </div>
</div>
<?php
$lng = get_field('lng');
$lat = get_field('lat');
$weater = get_weather_data($lat, $lng);
$max_temp = $weater['temp_max'];
$min_temp = $weater['temp_min'];

$rain_max = $weater['rain'] ?? "";
// 
?>
<div class="destinations-detail-container box-container">
    <h1 class="destinations-detail-title"><?php the_title(); ?></h1>
    <div class="destinations-detail-content-weather-container mobile">
        <span class="destinations-detail-content-weather degree">
            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/degree.svg" alt="">
            <?php echo $max_temp ?> - <?php echo $min_temp ?> degree 
        </span>
        <span class="destinations-detail-content-weather cloud">
            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/cloud-2.svg" alt="">
            <?php echo $rain_max ?> mm
        </span>
        <div class="accu-weather"><img
                src="/wp-content/uploads/2024/03/image-1834.svg"></div>
    </div>
    <div class="destinations-detail-content">
        <div class="destinations-detail-content-left">
            <div>
                <div class="destination-map">
                    <iframe src="<?php echo esc_html(get_field('map')); ?>" width="600" height="450" style="border:0;"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <!-- 				<?php echo esc_html(get_field('map')); ?> -->
                </div>
                <div class="table-content desktop">
                    <div class="table-content-title">Content</div>
                    <div class="table-content-list">
                    </div>
                </div>
            </div>
        </div>
        <div class="table-content mobile">
            <div class="table-content-title">Content</div>
            <div class="table-content-list">
            </div>
        </div>
        <div class="destinations-detail-content-right">
            <div class="destinations-detail-content-weather-container desktop">
                <span class="destinations-detail-content-weather degree">
                    <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/degree.svg" alt="">
                    <?php echo $max_temp ?> - <?php echo $min_temp ?> degree
                </span>
                <span class="destinations-detail-content-weather cloud">
                    <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/cloud-2.svg" alt="">
                    <?php echo $rain_max ?> mm
                </span>
                <div class="accu-weather"><img
                        src="/wp-content/uploads/2024/03/image-1834.svg"></div>
            </div>
            <div class="destinations-detail-content-right-detail">
                <?php the_field('content'); ?>
                <!-- 				<img style="width: 48%;" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/Frame-1000005434.png" alt="">
				<img style="width: 48%;" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/Frame-1000005434.png" alt=""> -->
            </div>
            <div class="share-social">
                <span class="share-social-title">Share on:</span>
                <div class="social-icon-list">
                    <a href="https://www.facebook.com/Motorbiketourexpert/" target="_blank" rel="nofollow"
                        class="social-icon-item facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="22" viewBox="0 0 12 22" fill="none">
                            <path
                                d="M2.76557 21.9473H7.38281V13.0942H11.543L12 8.69491H7.38281V6.47358C7.38281 5.86317 7.89959 5.36832 8.53711 5.36832H12V0.947266H8.53711C5.34952 0.947266 2.76557 3.42149 2.76557 6.47358V8.69491H0.456974L0 13.0942H2.76557V21.9473Z"
                                fill="#454545" />
                        </svg>
                    </a>
                    <a class="social-icon-item insta"
                        href="https://www.instagram.com/accounts/login/?next=https%3A%2F%2Fwww.instagram.com%2Fmotorbike_tour_expert%2F"
                        target="_blank" rel="nofollow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27" fill="none">
                            <g clip-path="url(#clip0_1667_15400)">
                                <path
                                    d="M17.332 4.60156H8.66536C6.27213 4.60156 4.33203 6.54166 4.33203 8.9349V17.6016C4.33203 19.9948 6.27213 21.9349 8.66536 21.9349H17.332C19.7253 21.9349 21.6654 19.9948 21.6654 17.6016V8.9349C21.6654 6.54166 19.7253 4.60156 17.332 4.60156Z"
                                    stroke="#454545" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M13 16.5176C14.7949 16.5176 16.25 15.0625 16.25 13.2676C16.25 11.4727 14.7949 10.0176 13 10.0176C11.2051 10.0176 9.75 11.4727 9.75 13.2676C9.75 15.0625 11.2051 16.5176 13 16.5176Z"
                                    stroke="#454545" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M17.875 8.39258V8.39358" stroke="#454545" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                                <clipPath id="clip0_1667_15400">
                                    <rect width="26" height="26" fill="white" transform="translate(0 0.447266)" />
                                </clipPath>
                            </defs>
                        </svg>
                    </a>
                    <a class="social-icon-item youtube"
                        href="https://www.youtube.com/channel/UCxGrzn9AyddodBeHfHDFuWw/videos" target="_blank"
                        rel="nofollow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="29" viewBox="0 0 28 29" fill="none">
                            <path
                                d="M14.0072 22.4352H13.9838C13.9115 22.4352 6.67467 22.4212 4.84883 21.9254C3.84484 21.655 3.06074 20.8704 2.79083 19.8662C2.46251 18.014 2.30397 16.1356 2.31717 14.2546C2.30869 12.3704 2.47153 10.4894 2.80367 8.63472C3.081 7.62965 3.86164 6.8415 4.864 6.55456C6.63967 6.08789 13.677 6.08789 13.9757 6.08789H14.0002C14.0737 6.08789 21.3292 6.10189 23.1363 6.59772C24.1383 6.86957 24.9207 7.65251 25.192 8.65456C25.5308 10.5137 25.6898 12.4011 25.6668 14.2907C25.675 16.1726 25.5118 18.0512 25.1792 19.9036C24.9058 20.9064 24.1212 21.6893 23.1177 21.9604C21.3443 22.4306 14.3058 22.4352 14.0072 22.4352ZM11.6738 10.7604L11.668 17.7604L17.7487 14.2604L11.6738 10.7604Z"
                                fill="#454545" />
                        </svg>
                    </a>
                    <a href="https://twitter.com/VietnamBikers" target="_blank" rel="nofollow"
                        class="social-icon-item twitter">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                            <g clip-path="url(#clip0_1667_15417)">
                                <path
                                    d="M22.1643 5.93815C21.4008 6.27585 20.5912 6.49763 19.7623 6.59615C20.636 6.07359 21.29 5.25117 21.6023 4.28215C20.7823 4.77015 19.8833 5.11215 18.9463 5.29715C18.3169 4.62373 17.4826 4.17712 16.5732 4.02674C15.6638 3.87636 14.7302 4.03064 13.9175 4.46561C13.1048 4.90057 12.4586 5.59184 12.0794 6.43195C11.7001 7.27205 11.609 8.21393 11.8202 9.11115C10.1574 9.02781 8.53058 8.59568 7.04554 7.84282C5.56049 7.08996 4.25038 6.0332 3.20025 4.74115C2.82854 5.3796 2.63321 6.10538 2.63425 6.84415C2.63425 8.29415 3.37225 9.57515 4.49425 10.3252C3.83026 10.3042 3.18088 10.1249 2.60025 9.80215V9.85415C2.60045 10.8199 2.93462 11.7558 3.5461 12.5032C4.15758 13.2507 5.00873 13.7636 5.95525 13.9552C5.33886 14.1222 4.69256 14.1468 4.06525 14.0272C4.33212 14.8584 4.85226 15.5854 5.55284 16.1063C6.25343 16.6272 7.09938 16.9159 7.97225 16.9322C7.10473 17.6135 6.11143 18.1171 5.04913 18.4143C3.98683 18.7115 2.87638 18.7964 1.78125 18.6642C3.69295 19.8936 5.91835 20.5463 8.19125 20.5442C15.8842 20.5442 20.0913 14.1712 20.0913 8.64415C20.0913 8.46415 20.0863 8.28215 20.0783 8.10415C20.8971 7.51232 21.6038 6.77917 22.1653 5.93915L22.1643 5.93815Z"
                                    fill="#454545" />
                            </g>
                            <defs>
                                <clipPath id="clip0_1667_15417">
                                    <rect width="24" height="24" fill="white" transform="translate(0 0.447266)" />
                                </clipPath>
                            </defs>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="tour-with-this-destination">
    <h2 class="section-title box-container"> YOU MAYBE ALSO LIKE</h2>
    <div class="tour-with-this-destination-slide">
        <div class="swiper tourWithDestinationSwiper">
            <div class="swiper-wrapper">
                <?php echo do_shortcode("[all_tour]"); ?>
            </div>
            <div class="swiper-button-next btn-swiper-global">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <div class="swiper-button-prev btn-swiper-global">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <div class="swiper-pagination"></div>
        </div>
        <div class="slide-item-hover">
            <?php foreach (get_list_popular_tour() as $tour) : ?>
            <div class="tourList-slide-info-img-hover">
                <img data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/bg.jpg" alt=""
                    class="info-img-hover-bg"><noscript><img
                        src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/bg.jpg" alt=""
                        class="info-img-hover-bg" /></noscript>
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
                    <!-- 					<div class="info-img-hover-main-highlight">
						<div>HIGHLIGHT</div>
						<?= get_tour_highlight($tour) ?>
					</div> -->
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

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/ScrollTrigger.min.js"></script>
<script src="<?php echo get_theme_file_uri() . '/assets/js/destinationsDetails.js'; ?>"> </script>

<?php get_footer() ?>