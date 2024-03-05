<?php

/**
 * Template Name: Gallery
 * Template Post Type: page
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */
// wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
// wp_enqueue_style('gallery', get_theme_file_uri() . '/assets/css/gallery.css');
get_header();
?>
<style>
	.galleryDestinationSwiperPopUp {
		width: 65vw;
		height: calc(65vw * 9 / 16);
	}
	.galleryDestinationSwiperPopUp .swiper-slide img{
		width: 100%;
		height: 100%;
	}
	.galleryDestinationSwiperPopUp .swiper-button-next.btn-swiper-global{
		right: 1rem;
	}
	.galleryDestinationSwiperPopUp .swiper-button-prev.btn-swiper-global{
		left: 1rem;
	}
.gallery-filter input {
    font-size: 0.875rem;
    padding: 0.88rem;
    height: 3rem;
    width: 19.75rem;
    border: 1px solid #C5C5C5;
    outline: none;
    color: #A9A9A9;
}

.gallery-filter>img {
    position: absolute;
    right: 1.02rem;
    top: 30%;
    width: 1.25rem;
    height: 1.25rem;
}

datalist {
    position: absolute;
    background-color: white;
    border: 1px solid #C5C5C5;
    border-top: none;
    width: 19.75rem;
    padding: 0.88rem;
    max-height: 10rem;
    overflow-y: auto;
}

option {
    background-color: white;
    color: #222;
    margin-bottom: 1px;
    font-size: 0.875rem;
    cursor: pointer;
}

option:hover,
.active {
    background-color: #C5C5C5;
}

.gallery-filter-list>li {
    cursor: pointer;
}

.info-img-hover-main-highlight p {
    color: #f1f1f1;
    font-size: 0.875rem;
    font-weight: 400;
    line-height: 150%;
    letter-spacing: 0.00219rem;
    margin-bottom: 0.25rem;
}

.gallery-filter-lists>input {
    outline: none;
    padding: 0.48rem 0.88rem;
}

.gallery-filter-lists>input:hover {
    box-shadow: none;
}

.tour-item-btn>button a>span {
    color: #fff;
}

#popup-image-desItem {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 100vw;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: -1;
    visibility: hidden;
    background-color: rgba(0, 0, 0, 0.5);
    transition: all 0.5s;
    opacity: 0
}

#popup-image-desItem.active {
    visibility: visible;
    z-index: 99;
    opacity: 1;
}

#popup-image-desItem>img {
    width: 70vw;
    height: 75vh;
    transition: all 0.5s;
    object-fit: cover;
}

@media screen and (max-width: 767px) {
    .gallery-filter>img {
        width: 5.33333rem;
        height: 5.33333rem;
        right: 3.73rem;
    }

    .gallery-filter input {
        padding: 3.73rem;
    }

    .let-ride-with-us .tour-item-btn>button:nth-child(2) {
        background: #E35C13;
    }

    .tour-item-btn>button a {
        font-size: 3.73333rem;
    }

    .info-img-hover-main-highlight p {
        font-size: 3.7333rem;
        color: #262626;
    }

    .tour-item-btn>button a>span {
        display: none;
    }

    .gallery-filter input {
        width: 100%;
        height: 12.8rem;
        font-size: 3.73333rem;
    }

    datalist {
        max-height: 30rem;
        width: 100%;
    }

    option {
        font-size: 3.73333rem;
    }
}
</style>
<div id="popup-image-desItem">
<!--     <img src="" alt="image"> -->
	<div class="swiper galleryDestinationSwiperPopUp">
            <div class="swiper-wrapper">
                <?php
				$rows = get_field('pictures');
				if ($rows) {
					foreach ($rows as $row) {
						foreach ($row['gallery_img'] as $picture) {
				?>
                <div class="swiper-slide" data-destination="<?php echo $row['picture_destination']; ?>">
                    <img src="<?php echo $picture ?>" alt="">
                    <div class="destination-name">
                        <a href="<?php echo $row['map_url']; ?>" target="_blank">
                            <img src="/wp-content/uploads/2024/01/ggmapDes-1.svg">
                            <span> <?php echo $row['picture_destination']; ?> </span>
                        </a>
                    </div>
                </div>
                <?php }
					}
				} ?>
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
</div>
<div class="child-page-banner banner-trigger">

    <div class="child-page-banner-overlay">
    </div>
    <div class="child-page-banner-container">
        <h1 class="child-page-banner-title">
            Gallery
        </h1>
        <?php
		$rows = get_field('description');
		?>
        <p class="child-page-banner-description">
            <?php echo $rows ?>
        </p>
    </div>
</div>
<div class="breadcrumb">
    <div class="box-container">
        <span class="bread-crumb-text"><a href="/">Vietnam Motorbike Tour Expert</a></span>
        <span class="bread-crumb-link">/ Gallery</span>
    </div>
</div>
<div class="gallery-container">
    <div class="gallery-top box-container">
        <div class="galley-top-left">
            <img class="galley-top-left-icon"
                src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/bikeicon.svg">
            <span class="galley-top-left-title">Vietnam Motorbike Tour Photos</span>
            <div class="gallery-filter">
                <img src="/wp-content/uploads/2024/02/Chevron_Down.svg" />
                <input autocomplete="off" role="combobox" list="" id="input" name="browsers"
                    placeholder="Choose a destination">
                <datalist id="desGallery" role="listbox">
                    <?php
					$rows = get_field('pictures');
					if ($rows) {
						foreach ($rows as $row) {
					?>
                    <option value="<?php echo $row['picture_destination'] ?>"><?php echo $row['picture_destination'] ?>
                    </option>
                    <?php }
					} ?>
                </datalist>
            </div>
        </div>
        <div class="gallery-top-right">
            <span class="gallery-top-right-title">See more photos and videos about Vietnam motorcycle Tours</span>
            <div class="gallery-social-list">
                <div class="gallery-social-item">
                    <a href="https://www.facebook.com/Motorbiketourexpert" target="_blank" rel="nofollow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="22" viewBox="0 0 13 22" fill="none">
                            <path
                                d="M3.74213 21.5H8.35938V12.647H12.5196L12.9766 8.24764H8.35938V6.02632C8.35938 5.4159 8.87615 4.92105 9.51367 4.92105H12.9766V0.5H9.51367C6.32608 0.5 3.74213 2.97422 3.74213 6.02632V8.24764H1.43354L0.976562 12.647H3.74213V21.5Z"
                                fill="white" />
                        </svg>
                    </a>
                </div>
                <div class="gallery-social-item">
                    <a href="https://www.youtube.com/channel/UCxGrzn9AyddodBeHfHDFuWw/videos" target="_blank"
                        rel="nofollow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="29" height="28" viewBox="0 0 29 28" fill="none">
                            <path
                                d="M14.9876 21.988H14.9643C14.892 21.988 7.65514 21.974 5.8293 21.4781C4.8253 21.2077 4.04121 20.4231 3.7713 19.419C3.44298 17.5668 3.28444 15.6883 3.29764 13.8073C3.28915 11.9231 3.452 10.0421 3.78414 8.18746C4.06146 7.18239 4.8421 6.39423 5.84447 6.10729C7.62014 5.64063 14.6575 5.64062 14.9561 5.64062H14.9806C15.0541 5.64062 22.3096 5.65462 24.1168 6.15046C25.1187 6.4223 25.9012 7.20524 26.1725 8.20729C26.5113 10.0664 26.6703 11.9538 26.6473 13.8435C26.6555 15.7253 26.4923 17.604 26.1596 19.4563C25.8863 20.4592 25.1017 21.242 24.0981 21.5131C22.3248 21.9833 15.2863 21.988 14.9876 21.988ZM12.6543 10.3131L12.6485 17.3131L18.7291 13.8131L12.6543 10.3131Z"
                                fill="white" />
                        </svg>
                    </a>
                </div>
                <div class="gallery-social-item">
                    <a href="https://www.instagram.com/accounts/login/?next=https%3A%2F%2Fwww.instagram.com%2Fmotorbike_tour_expert%2F"
                        target="_blank" rel="nofollow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="29" height="28" viewBox="0 0 29 28" fill="none">
                            <g clip-path="url(#clip0_2353_33916)">
                                <path
                                    d="M19.6406 4.47461H10.3073C7.72996 4.47461 5.64062 6.56395 5.64062 9.14128V18.4746C5.64062 21.0519 7.72996 23.1413 10.3073 23.1413H19.6406C22.218 23.1413 24.3073 21.0519 24.3073 18.4746V9.14128C24.3073 6.56395 22.218 4.47461 19.6406 4.47461Z"
                                    stroke="white" stroke-width="2.15385" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path
                                    d="M14.9766 17.3066C16.9096 17.3066 18.4766 15.7396 18.4766 13.8066C18.4766 11.8736 16.9096 10.3066 14.9766 10.3066C13.0436 10.3066 11.4766 11.8736 11.4766 13.8066C11.4766 15.7396 13.0436 17.3066 14.9766 17.3066Z"
                                    stroke="white" stroke-width="2.15385" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path d="M20.2266 8.55664V8.55764" stroke="white" stroke-width="2.15385"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                                <clipPath id="clip0_2353_33916">
                                    <rect width="28" height="28" fill="white" transform="translate(0.976562)" />
                                </clipPath>
                            </defs>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="gallery-bottom-slide">
        <div class="swiper galleryDestinationSwiper">
            <div class="swiper-wrapper">
                <?php
				$rows = get_field('pictures');
				if ($rows) {
					foreach ($rows as $row) {
						foreach ($row['gallery_img'] as $picture) {
				?>
                <div class="swiper-slide" data-destination="<?php echo $row['picture_destination']; ?>">
                    <img src="<?php echo $picture ?>" alt="">
                    <div class="destination-name">
                        <a href="<?php echo $row['map_url']; ?>" target="_blank">
                            <img src="/wp-content/uploads/2024/01/ggmapDes-1.svg">
                            <span> <?php echo $row['picture_destination']; ?> </span>
                        </a>
                    </div>
                </div>
                <?php }
					}
				} ?>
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
        <div class="gallery-slide-hidden">
            <?php
			$rows = get_field('pictures');
			if ($rows) {
				foreach ($rows as $row) {
					foreach ($row['gallery_img'] as $picture) {
			?>
            <div class="swiper-slide" data-destination="<?php echo $row['picture_destination']; ?>">
                <img src="<?php echo $picture ?>" alt="">
                <div class="destination-name">
                    <a href="<?php echo $row['map_url']; ?>" target="_blank">
                        <img src="/wp-content/uploads/2024/01/ggmapDes-1.svg">
                        <span> <?php echo $row['picture_destination']; ?> </span>
                    </a>
                </div>
            </div>
            <?php }
				}
			} ?>
        </div>
    </div>
</div>
<div class="let-ride-with-us">
    <h2 class="section-title box-container"> LET'S RIDE WITH US </h2>
    <div class="let-ride-with-us-slide">
        <div class="swiper letRideSwiper">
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
                <!-- 				<img data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/bg.jpg" alt="" class="info-img-hover-bg"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/bg.jpg" alt="" class="info-img-hover-bg" /></noscript> -->
                <?php the_post_thumbnail() ?>
                <div class="info-img-hover-header">
                    <p class="info-img-hover-header-title">
                        <?= $tour->post_title  ?> </p>
                    <div class="info-img-hover-header-price">
                        <span>From</span>
                        <span><?= min_price_tour($tour) ? min_price_tour($tour) : '1000' ?> USD</span>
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
                        <span><?= get_tour_level($tour) ?></span>
                    </div>
                </div>
                <div class="info-img-hover-main">
                    <div class="info-img-hover-main-highlight">
                        <div>HIGHLIGHT</div>
                        <!-- 						<?= get_tour_highlight($tour) ?> -->
                        <?php
							$highlight = get_tour_highlight($tour);
							if (!empty($highlight)) {
								echo $highlight;
							} else {
							?>
                        <p>
                            - Off the beaten track
                        </p>
                        <p>
                            - Meeting more friend long life
                        </p>
                        <p>
                            - Meditation/ swimming on waterfall
                        </p>
                        <p>
                            - Motobike tour with local driver
                        </p>
                        <p>
                            - Try Vietnam cuisine
                        </p>
                        <p>
                            - Family Dinner and more
                        </p>
                        <?php
							}
							?>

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
<script>
const imagePopUpDes = document.querySelector("#popup-image-desItem swiper-slide")
const btnNextpop = document.querySelector("#popup-image-desItem .swiper-button-next")
const btnPrevpop = document.querySelector("#popup-image-desItem .swiper-button-prev")
console.log(btnPrevpop)
let flagPop = false
if (window.innerWidth >= 768) {
    window.addEventListener("click", (e) => {
        if (e.target.closest(".galleryDestinationSwiper") || e.target.closest("#popup-image-desItem .swiper-button-next") || e.target.closest("#popup-image-desItem .swiper-button-prev")) {
            const closestDesItemPage = e.target.closest(".swiper-slide")
            if (closestDesItemPage && !flagPop) {
                flagPop = true
                document.querySelector("#popup-image-desItem").classList.add("active")
            }
        } else {
            if (e.target !== imagePopUpDes) {
                flagPop = false
                document.querySelector("#popup-image-desItem").classList.remove("active")
            }
        }
    })
}
</script>
<?php
get_footer();
?>