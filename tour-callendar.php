<?php

/**
 * Template Name: Callendar 
 * Template Post Type: page
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */
// add css
get_header();
wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
wp_enqueue_style('tourCallendar', get_theme_file_uri() . '/assets/css/tourCallendar.css');
?>
<style>
    .child-page-banner.banner-trigger {
        overflow: hidden;
    }


    .eventTourSwiper::after {
        right: -1px !important;

    }

    .info-img-hover-main-highlight p {
        color: #f1f1f1;
        font-size: 0.875rem;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: 0.00219rem;

        margin-bottom: 0.25rem;
    }


    .event-tours-heading .sect ion-title {
        width: auto;
    }


    .tourList-slide-info- date {
        left: 0 !important;
        top: 0 !important;

    }

    .event-tours-heading {

        margin-top: 2 .5rem;
    }


    .event-tours-filter {
        margin-left: 4.3rem !important;
    }


    .event-tour-item {
        min-height: 22rem;

    }

    .eventTourSwiper .swiper-wrapper>p {

        margin-top: 1.25rem;
    }

    .eventTourSwiper .swiper-wrapper {

        min-height: 5rem;
    }

    .event-tours {

        margin-bottom: 6.25rem;
    }

    tour-info-detail-item>span:nth-child(3) {
        color: #454545 !important;
        font-weight: 400 !important;
    }

    .tour-info-detail-item>span:nth-child(4) {

        font-weight: 700;
        color: #1D1D1D;
    }


    .tourList-slide-info-img-hover .info-img- hover-header+img {
        display: none;
    }


    .event-tours-list {
        transition: all 0.3s;
        transform: translatex(100%);
        display: none;

    }

    .event-tours-list.active {
        display: block;
        transform: translatex(0)
    }

    .tourList-slide-info-date .tourlist-date {
        width: 7.6875rem;

        height: 2.25rem;
    }


    @media screen and (min-width: 768px) {
        .tour-item-btn>button:first-child:hover {
            background: #F96515;
        }
		.tourList-slide-info-img-hover .info-img-hover-header+img{
			display: none;
		}

        .event-tours {
            position: relative;
            min-height: 100vh;
        }
    }

    @media only screen and (max-width: 767px) {
        .event-tours {
            margin-bottom: 10.06rem;
        }

        .eventTourSwiper .swiper-wrapper>p {
            font-size: 3.2rem;
        }

        .info-img-hover-main-highlight p {
            font-size: 3.7333rem;
            color: #262626;
        }

        .tourList-slide-info-date .tourlist-date {
            width: 32.8rem;
            height: 9.6rem;
        }
    }
</style>
<div class="child-page-banner banner-trigger">
    <?php
    $banner = get_field('banner');
    ?>
    <div class="child-page-banner-overlay">
    </div>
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
        <span class="bread-crumb-text"><a href='/'>Vietnam Motorbike Tour Expert</a></span>
        <span class="bread-crumb-link">/ Tour Calendar</span>
    </div>
</div>
<div class="event-tours">
    <?php
    $label_tour = get_field('label_tour');
    ?>
    <div class="event-tours-heading box-container">
        <div class="section-title"><?php echo ($label_tour['title']); ?></div>
        <div class="event-tours-filter">
            <?php
            $categories = get_terms([
                'taxonomy' => 'tour_year',
                'hide_empty' => false
            ]);
            foreach ($categories as $cat) {
                $category_link = get_category_link($cat->cat_ID);
            ?>
                <span data-year="<?php echo $cat->name; ?>"> <?php echo $cat->name; ?> </span>
            <?php } ?>
        </div>
    </div>
    <div class="available-join-time">

        <div class="available-join-time-heading box-container">
            <?php
            $indexYear = 0;
            $categories = get_terms([
                'taxonomy' => 'tour_year',
                'hide_empty' => false
            ]);
            foreach ($categories as $cat) {
                $category_link = get_category_link($cat->cat_ID);
            ?>
                <?php if ($indexYear == 0) { ?>
                    <span data-year="<?php echo $cat->name; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M2 8.00033L5.33333 11.3337M2 8.00033L5.33333 4.66699M2 8.00033H14" stroke="#6A6A6A" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <?php echo $cat->name; ?>
                    </span>
                <?php } else { ?>
                    <span data-year="<?php echo $cat->name; ?>">
                        <?php echo $cat->name; ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M21 12L16 17M21 12L16 7M21 12H3" stroke="#6A6A6A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"> </path>
                        </svg>
                    </span>
            <?php }
                $indexYear++;
            } ?>
        </div>
        <div class="available-join-time-list">
            <div class="dot-line-horizoltal">
                <img loading="lazy" data-lazyloaded="1" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Line-422.svg" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Line-422.svg" data-ll-status="loaded" class="entered litespeed-loaded"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Line-422.svg"></noscript>
            </div>
            <div class="available-join-time-list-wrapper">
                <div class="available-join-time-item-page" data-month="0">
                    <div class="available-join-time-item-wrapper">
                        <div>Jan</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                            <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                        </svg>
                        <img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg" alt="">
                    </div>
                </div>
                <div class="available-join-time-item-page" data-month="1">
                    <div class="available-join-time-item-wrapper">
                        <div>Feb</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                            <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                        </svg>
                        <img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg" alt="">
                    </div>
                </div>
                <div class="available-join-time-item-page" data-month="2">
                    <div class="available-join-time-item-wrapper">
                        <div>Mar</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                            <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                        </svg>
                        <img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg" alt="">
                    </div>
                </div>
                <div class="available-join-time-item-page" data-month="3">
                    <div class="available-join-time-item-wrapper">
                        <div>Apr</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                            <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                        </svg>
                        <img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg" alt="">
                    </div>
                </div>
                <div class="available-join-time-item-page" data-month="4">
                    <div class="available-join-time-item-wrapper">
                        <div>May</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                            <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                        </svg>
                        <img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg" alt="">
                    </div>
                </div>
                <div class="available-join-time-item-page" data-month="5">
                    <div class="available-join-time-item-wrapper">
                        <div>June</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                            <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                        </svg>
                        <img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg" alt="">
                    </div>
                </div>
                <div class="available-join-time-item-page" data-month="6">
                    <div class="available-join-time-item-wrapper">
                        <div>July</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                            <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                        </svg>
                        <img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg" alt="">
                    </div>
                </div>
                <div class="available-join-time-item-page" data-month="7">
                    <div class="available-join-time-item-wrapper">
                        <div>Aug</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                            <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                        </svg>
                        <img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg" alt="">
                    </div>
                </div>
                <div class="available-join-time-item-page" data-month="8">
                    <div class="available-join-time-item-wrapper">
                        <div>Sep</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                            <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                        </svg>
                        <img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg" alt="">
                    </div>
                </div>
                <div class="available-join-time-item-page" data-month="9">
                    <div class="available-join-time-item-wrapper">
                        <div>Oct</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                            <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                        </svg>
                        <img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg" alt="">
                    </div>
                </div>
                <div class="available-join-time-item-page" data-month="10">
                    <div class="available-join-time-item-wrapper">
                        <div>Nov</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                            <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                        </svg>
                        <img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg" alt="">
                    </div>
                </div>
                <div class="available-join-time-item-page" data-month="11">
                    <div class="available-join-time-item-wrapper">
                        <div>Dec</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                            <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                        </svg>
                        <img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    $categories = get_terms([
        'taxonomy' => 'tour_year',
        'hide_empty' => false
    ]);
    foreach ($categories as $cat) {
        $category_link = get_category_link($cat->cat_ID);
    ?>
        <div class="event-tours-list" data-year="<?php echo $cat->name; ?>">

            <?php
            $index = 0;
            $months = array(
                array('name' => 'January', 'term' => 'thang-1'),
                array('name' => 'February', 'term' => 'thang-2'),
                array('name' => 'March', 'term' => 'thang-3'),
                array('name' => 'April', 'term' => 'thang-4'),
                array('name' => 'May', 'term' => 'thang-5'),
                array('name' => 'June', 'term' => 'thang-6'),
                array('name' => 'July', 'term' => 'thang-7'),
                array('name' => 'August', 'term' => 'thang-8'),
                array('name' => 'September', 'term' => 'thang-9'),
                array('name' => 'October', 'term' => 'thang-10'),
                array('name' => 'November', 'term' => 'thang-11'),
                array('name' => 'December', 'term' => 'thang-12'),
            );
            foreach ($months as $month) {
                $mon = $month['term'];
                $shortcode_result = do_shortcode("[tour_month time=$mon year='$cat->name']");
                $shortcode_hover = do_shortcode("[tour_month_hover time=$mon year='$cat->name']");

            ?>
                <div class="event-tour-item" data-month="<?php echo $index; ?>">
                    <div class="event-tour-time">
                        <span class="event-tour-month"> <?php echo $month['name']; ?> </span>
                        <span class="event-tour-year"> 2024 </span>
                    </div>
                    <div class="eventTourSlide">
                        <div class="swiper eventTourSwiper">
                            <div class="swiper-wrapper">
                                <?php echo  $shortcode_result; ?>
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
                            <?php echo  $shortcode_hover; ?>
                        </div>
                    </div>
                </div>
            <?php $index++;
            } ?>
        </div>
    <?php } ?>
</div>
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script>
            const eventToutSwiper = document.querySelectorAll('.eventTourSwiper')
            eventToutSwiper.forEach((item, index) => {
                var eventTourSwiper = new Swiper(item, {
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    },
                    breakpoints: {
                        240: {
                            slidesPerView: 1.15,
                            spaceBetween: 16,
                        },
                        768: {
                            slidesPerView: 3,
                            spaceBetween: 24,
                        }
                    }
                });
            })

            const tourItemBtn = document.querySelectorAll('.tour-item-btn>div')
            const tourItemHover = document.querySelectorAll('.tourList-slide-info-img-hover')
            const allToursMonth = document.querySelectorAll('.all-tours-item')

            function myViewFunction(x) {
                if (x.matches) { // If media query matches
                    let viewed = []
                    tourItemBtn.forEach((item, index) => {
                        viewed[index] = false
                        item.addEventListener('click', () => {
                            if (!viewed[index]) {
                                tourItemHover[index].style.visibility = 'visible'
                                tourItemHover[index].style.opacity = '1'
                                viewed[index] = true
                            } else {
                                tourItemHover[index].style.visibility = 'hidden'
                                tourItemHover[index].style.opacity = '0'
                                viewed[index] = false
                            }
                        })
                    })
                } else {
                    tourItemBtn.forEach((item, index) => {
                        item.addEventListener('mouseenter', () => {
                            tourItemHover[index].style.visibility = 'visible'
                            tourItemHover[index].style.opacity = '1'
							if(allToursMonth[index]){
                            	allToursMonth[index].style.zIndex = '2'
							}
                        })
                        item.addEventListener('mouseleave', () => {
                            tourItemHover[index].style.visibility = 'hidden'
                            tourItemHover[index].style.opacity = '0'
							if(allToursMonth[index]){
                            	allToursMonth[index].style.zIndex = '1'
							}
                        })
                    })
                }
            }

            // Create a MediaQueryList object
            var x = window.matchMedia("(max-width: 700px)")

            // Call listener function at run time
            myViewFunction(x);

            // Attach listener function on state changes
            x.addEventListener("change", function() {
                myViewFunction(x);
            });

            const yearFilter = document.querySelectorAll('.event-tours-filter span')
            const eventTourYear = document.querySelectorAll('.event-tour-year')
            const eventToutList = document.querySelectorAll('.event-tours-list')
            yearFilter.forEach((item, index) => {
                if (item.dataset.year == new Date().getFullYear()) {
                    item.classList.add('active')
                }
                item.addEventListener('click', () => {
                    item.classList.add('active')
                    eventTourYear.forEach((itm, indx) => {
                        itm.innerText = item.innerText
                    })
                    for (let i = 0; i < yearFilter.length; i++) {
                        if (index != i) {
                            yearFilter[i].classList.remove('active')
                        }
                    }
                    eventToutList.forEach((itm, indx) => {
                        if (itm.dataset.year == item.dataset.year) {
                            setTimeout(() => {
                                itm.style.display = 'block'
                            }, 100)
                            setTimeout(() => {
                                itm.classList.add('active')
                            }, 200)
                        } else {
                            itm.classList.remove('active')
                            setTimeout(() => {
                                itm.style.display = 'none'
                            }, 300)
                        }
                    })
                })
            })
            eventToutList.forEach((item, index) => {
                if (item.dataset.year == new Date().getFullYear()) {
                    item.classList.add('active')
                }
            })

            const eventTourItems = document.querySelectorAll('.event-tour-item')
            const monthTour = document.querySelectorAll('.available-join-time-item-page')
            monthTour.forEach((item, index) => {
                if (item.dataset.month == new Date().getMonth()) {
                    item.classList.add('active')
                    eventTourItems.forEach((itm, indx) => {
                        if (itm.dataset.month == item.dataset.month) {
                            itm.classList.add('active')
                        }
                    })
                }
                item.addEventListener('click', () => {
                    item.classList.add('active')
                    for (let i = 0; i < monthTour.length; i++) {
                        if (i != index) {
                            monthTour[i].classList.remove('active')
                        }
                    }
                    eventTourItems.forEach((itm, indx) => {
                        if (itm.dataset.month == item.dataset.month) {
                            itm.classList.add('active')
                        } else {
                            itm.classList.remove('active')
                        }
                    })
                })
            })

            const avaiTourFilter = document.querySelectorAll('.available-join-time-heading span')
            avaiTourFilter.forEach((item, index) => {
                if (item.dataset.year == new Date().getFullYear()) {
                    item.classList.add('active')
                }
                item.addEventListener('click', () => {
                    item.classList.add('active')
                    eventTourYear.forEach((itm, indx) => {
                        itm.innerText = item.innerText
                    })
                    for (let i = 0; i < yearFilter.length; i++) {
                        if (index != i) {
                            avaiTourFilter[i].classList.remove('active')
                        }
                    }
                    eventToutList.forEach((itm, indx) => {
                        if (itm.dataset.year == item.dataset.year) {
                            itm.classList.add('active')
                        } else {
                            itm.classList.remove('active')
                        }
                    })
                })
            })
            // 			  if(eventTourItems[0]){
            // 				eventTourItems[0].classList.add('active')
            // 			  }
            // 			  if(monthTour[0]){
            // 				monthTour[0].classList.add('active')
            // 			  }
            // 			  monthTour.forEach((item, index) => {
            // 				item.addEventListener('click', () => {
            // 					item.classList.add('active')
            // 					eventTourItems.forEach((itm, indx) => {
            // 						if(((itm-index)%12)==0){
            // 							eventTourItems[indx].classList.add('active')
            // 						}
            // 						for(let j=0; j<eventTourItems.length; j++){
            // 							if(((itm-index)%12)!=0){
            // 								eventTourItems[j].classList.remove('active')
            // 							}
            // 						}
            // 						for(let i=0; i<monthTour.length; i++){
            // 						if(index!=i){
            // 							eventTourItems[i].classList.remove('active')
            // 							monthTour[i].classList.remove('active')
            // 						}
            // 						}
            // 					})
            // 				})
            // 			  })

            // 			  const availableJoinTimeHeading = document.querySelectorAll('.available-join-time-heading span')
            // 			  if(availableJoinTimeHeading[0]){
            // 				availableJoinTimeHeading[0].classList.add('active')
            // 			  }
            // 			  availableJoinTimeHeading.forEach((item, index) => {
            // 				item.addEventListener('click', () => {
            // 					item.classList.add('active')
            // 					for(let i=0; i<availableJoinTimeHeading.length; i++){
            // 						if(index!=i){
            // 							availableJoinTimeHeading[i].classList.remove('active')
            // 						}
            // 					}
            // 				})
            // 			  })
        </script>
        <!-- 		<script src="<?php echo get_theme_file_uri() . '/assets/js/tourCallendar.js'; ?>"> </script> -->
        <?php
        get_footer();
        ?>