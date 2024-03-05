<?php
/**
 * Template Name: Home
 * Template Post Type: page
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */
// add css
wp_enqueue_style('homepage', get_theme_file_uri() . '/assets/css/homepage.css');

get_header();
$data = tour_filtered_information();
$filtered_tours  = $data['tours'];
$list_start_point = $data['start_list'];
$list_our_tour = $data['tour_list'];
$list_tour_level = $data['level_list'];
$list_number_day = $data['number_day_list'];
$year = intval(date("Y"));

?>
<main>
			<h1 class="hidden-h1">
				Motorbike Tour Expert - Best Vietnam Motorcycle Tour
			</h1>
			<div class="homepage-banner banner-trigger">
				<div class="swiper homepageBannerSwiper" id="id-homepage-banner">
					<div class="swiper-wrapper">
						<div class="swiper-slide">
							<iframe 
							id="video-banner-pc"
							frameborder="0" 
							src="https://www.youtube.com/embed/HamwNSmcm08?loop=1&playlist=HamwNSmcm08&controls=0&showinfo=0&autohide=1&modestbranding=1&frameborder=0&autoplay=1&mute=1&enablejsapi=1&listType=playlist&rel=0"
							title="VIETNAM MOTORBIKE TOUR EXPERT | Offering Amazing Motorcycle Tours in Vietnam" autoplay="1" allow="autoplay; encrypted-media;" allowfullscreen>
					</iframe>
						</div>
						<div class="swiper-slide">
<!-- 														<?php echo wp_get_attachment_image( 1345, 'full', "", array( "class" => "banner-img") );  ?> -->
							
							<picture>
								<source media="(min-width: 768px)" srcset="https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/Frame-1000005434.png">
								<source media="(max-width: 767px)" srcset="https://motorbiketourexpert.com/wp-content/uploads/2023/12/Frame-1000005428.png">
								<img loading="lazy" src="https://motorbiketourexpert.com/wp-content/uploads/2023/12/slide-banner1-min.jpg" alt="banner">
							</picture>

						</div>
						<div class="swiper-slide">
<!-- 														<?php echo wp_get_attachment_image( 1346, 'full', "", array( "class" => "banner-img") );  ?> -->
							<picture>
								<source media="(min-width: 768px)" srcset="https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/Frame-1000006631.png">
								<source media="(max-width: 767px)" srcset="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Frame-1000005429.png">
								<img loading="lazy" src="https://motorbiketourexpert.com/wp-content/uploads/2023/12/slide-banner1-min.jpg" alt="banner">
							</picture>
						</div>
					</div>
					<div class="swiper-button-next">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
							<path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					<div class="swiper-button-prev">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
							<path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
				</div>
				<div class="top-banner">
					<div class="swiper topheader">
						<div class="swiper-wrapper">
							<div class="swiper-slide"> 1ST RANKED ON TRIPADVISOR </div>
							<div class="swiper-slide"> 1ST RANKED ON TRIPADVISOR </div>
							<div class="swiper-slide"> 1ST RANKED ON TRIPADVISOR </div>
							<div class="swiper-slide"> 1ST RANKED ON TRIPADVISOR </div>
							<div class="swiper-slide"> 1ST RANKED ON TRIPADVISOR </div>
						</div>
					</div>
				</div>

				<div class="logo-travel-choice-banner">
					<img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/logo-travel-choice.svg">	
				</div>



			<div class="banner-search-tour ">
            <div class="banner-search-tour-input our-tour">
                <div class="banner-search-tour-input-title">
                    <img loading="lazy" src="/wp-content/uploads/2024/01/Component-148.svg">
					<img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/bikeicon.svg">
                    <span> Our Tour </span>
                </div>
                <div class="banner-search-tour-input-label">
                    <span>Choose Our Tour</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                        <path d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z" fill="#C5C5C5" />
                    </svg>
                </div>
                <ul class="banner-search-tour-input-choose">
                    <?php foreach ($list_our_tour as $our_tour_name) : ?>
                        <li> <?= $our_tour_name ?> </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="banner-search-tour-input start">
                <div class="banner-search-tour-input-title">
                    <img loading="lazy" src="/wp-content/uploads/2024/01/Component-148.svg">
					<img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/bikeicon.svg">
                    <span> Start City </span>
                </div>
                <div class="banner-search-tour-input-label">
                    <?php
						$terms = get_terms(array('taxonomy' => 'real_location', 'hide_empty' => false));
					?>
                     <span><?= $terms[0]->name  ?? 'Choose start city' ?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                        <path d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z" fill="#C5C5C5" />
                    </svg>
                </div>
                <ul class="banner-search-tour-input-choose">
                    <?php
						foreach ($terms as $cat) {
					?>
						<li> <?= $cat->name ?></li>
					<?php } ?>
                </ul>
            </div>
            <div class="banner-search-tour-input number-day">
                <div class="banner-search-tour-input-title">
                    <img loading="lazy" src="/wp-content/uploads/2024/01/Group-23.svg">
					<img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/bikeicon.svg">
                    <span> Number of Days </span>
                </div>
                <div class="banner-search-tour-input-label">
                    <?php
						$terms = get_terms(array('taxonomy' => 'number-day', 'hide_empty' => false));
					?>
                     <span><?= $terms[0]->name  ?? 'Number of days' ?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                        <path d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z" fill="#C5C5C5" />
                    </svg>
                </div>
                <ul class="banner-search-tour-input-choose">
                    <?php
						foreach ($terms as $cat) {
					?>
						<li> <?= $cat->name ?></li>
					<?php } ?>
				</ul>
            </div>
            <div class="banner-search-tour-input level">
                <div class="banner-search-tour-input-title">
                    <img loading="lazy" src="/wp-content/uploads/2024/01/Group-24.svg">
					<img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/bikeicon.svg">
                    <span> Tour Level </span>
                </div>
                <div class="banner-search-tour-input-label">
                    <span>Tour level</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                        <path d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z" fill="#C5C5C5" />
                    </svg>
                </div>
                <ul class="banner-search-tour-input-choose">
                    <?php foreach ($list_tour_level as $l) : ?>
                        <li> <?= $l ?> </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <button class="banner-button-search-tour" id="button-search-banner-tour"> SEARCH TOUR </button>
        </div>

			</div>
	<div class="why-we-are">
            <div class="box-container">
                <p class="why-we-are-title section-title"> WHY WE ARE THE #1 VIETNAM MOTORBIKE TOUR OPERATOR </p>
                <div class="why-we-are-list">
                    <div class="why-we-are-item">
                        <p class="why-we-are-item-title"> </p>
                        <p style="text-align: center;">Updated &amp; Well Maintained Bikes</p>
                        <p></p>
                        <img loading="lazy" class="why-we-are-item-img"
                            src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/bikeicon.svg" alt="">
                        <div class="why-we-are-item-line"></div>
                        <p class="why-we-are-item-description"> Proud to be a leading motorcycle tour organizer in
                            Vietnam with a large fleet of updated and well-maintained motorbikes </p>
                    </div>
                    <div class="why-we-are-item">
                        <p class="why-we-are-item-title"> </p>
                        <p style="text-align: center;">Flexibility &amp; Freedom</p>
                        <p></p>
                        <img loading="lazy" data-lazyloaded="1"
                            src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/Group-8.svg"
                            class="why-we-are-item-img entered litespeed-loaded"
                            data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/Group-8.svg"
                            alt="" data-ll-status="loaded"><noscript><img loading="lazy" class="why-we-are-item-img"
                                src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/Group-8.svg"
                                alt="" /></noscript>
                        <div class="why-we-are-item-line"></div>
                        <p class="why-we-are-item-description"> We like freedom &amp; we know the power of flexibility.
                            We’ll do our best to be flexible to make the tour to be the best possible experience for you
                        </p>
                    </div>
                    <div class="why-we-are-item">
                        <p class="why-we-are-item-title"> </p>
                        <p style="text-align: center;">Experienced &amp; Well- Educated Tour Guides</p>
                        <p></p>
                        <img loading="lazy" data-lazyloaded="1"
                            src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/freedomicon.svg"
                            class="why-we-are-item-img entered litespeed-loaded"
                            data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/freedomicon.svg"
                            alt="" data-ll-status="loaded"><noscript><img loading="lazy" class="why-we-are-item-img"
                                src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/freedomicon.svg"
                                alt="" /></noscript>
                        <div class="why-we-are-item-line"></div>
                        <p class="why-we-are-item-description"> 100% of our tour guides are well educated who are
                            passionate about two wheels. Their experience’s key element to make an exceptional tour </p>
                    </div>
                    <div class="why-we-are-item">
                        <p class="why-we-are-item-title"> </p>
                        <p style="text-align: center;">Safe &amp; Scenic Routes</p>
                        <p></p>
                        <img loading="lazy" data-lazyloaded="1"
                            src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/safeicon.svg"
                            class="why-we-are-item-img entered litespeed-loaded"
                            data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/safeicon.svg"
                            alt="" data-ll-status="loaded"><noscript><img loading="lazy" class="why-we-are-item-img"
                                src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/safeicon.svg"
                                alt="" /></noscript>
                        <div class="why-we-are-item-line"></div>
                        <p class="why-we-are-item-description"> Our touring routes are unique! Ride with us on safe and
                            interesting motorbike routes with beautiful view of nature and countryside </p>
                    </div>
                    <div class="why-we-are-item">
                        <p class="why-we-are-item-title"> </p>
                        <p style="text-align: center;">Special Bike Insurance Policy</p>
                        <p></p>
                        <img loading="lazy" data-lazyloaded="1"
                            src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/insurance.svg"
                            class="why-we-are-item-img entered litespeed-loaded"
                            data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/insurance.svg"
                            alt="" data-ll-status="loaded"><noscript><img loading="lazy" class="why-we-are-item-img"
                                src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/insurance.svg"
                                alt="" /></noscript>
                        <div class="why-we-are-item-line"></div>
                        <p class="why-we-are-item-description"> Worry - Free! Just relax and enjoy your ride. Our
                            special bike insurance covers every damages with just a small addtional cost </p>
                    </div>
                    <div class="why-we-are-item">
                        <p class="why-we-are-item-title"> </p>
                        <p style="text-align: center;">Good Value for Your Money</p>
                        <p></p>
                        <img loading="lazy" data-lazyloaded="1"
                            src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/WALLET.svg"
                            class="why-we-are-item-img entered litespeed-loaded"
                            data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/WALLET.svg" alt=""
                            data-ll-status="loaded"><noscript><img loading="lazy" class="why-we-are-item-img"
                                src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/WALLET.svg"
                                alt="" /></noscript>
                        <div class="why-we-are-item-line"></div>
                        <p class="why-we-are-item-description"> We value the worth of your dollar. Our tour service
                            ensures the best value for your money, offering unforgettable experiences at the most
                            reasonable cost </p>
                    </div>
                </div>
                <button> <a href="/tour"
                        >VIEW ALL TOURS</a> </button>
            </div>
        </div>
<!-- 			<div class="why-we-are">
				<div class="box-container">
					<p class="why-we-are-title section-title"> <?php echo(get_field('title_why')); ?> </p>
					<div class="why-we-are-list">
                        <?php
                                $rows = get_field('content');
                                if( $rows ) {
                                    foreach ($rows as $row) {
                                        $image = $row['image'];
                                ?>
                                        <div class="why-we-are-item">
                                            <p class="why-we-are-item-title"> <?php echo $row['title'] ?> </p>
                                            <img loading="lazy" class="why-we-are-item-img" src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($image); ?>" />
                                            <div class="why-we-are-item-line"></div>
                                            <p class="why-we-are-item-description"> <?php echo $row['description'] ?> </p>
                                        </div>
                                <?php }
                                } ?>
                        
                    </div>
					<button> <a href="https://motorbiketourexpert.com/motorbike-tours-vietnam/" target="_blank" rel="noopener noreferrer">VIEW ALL TOURS</a> </button>
				</div>
			</div> -->
			<div class="about-mte">
				<div class="about-mte-overlay"></div>
				<div class="about-mte-expert box-container">
					<div>
						<div class="about-mte-left">
							<div class="about-mte-heading">
								<h2 class="about-mte-title section-title">ABOUT VIETNAM MOTORBIKE TOUR EXPERT</h2>
								<div class="about-mte-btn">
<!-- 									<button class="about-button-primary btn-global book-tour"> Book now </button> -->
									<button class="about-button-primary btn-global"> 
										<a href="/tour">Our Tours</a>
									</button>
									<button class="about-button-secondary btn-global"> 
										<a href="/about-us">
											Read more 
											<svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
												<path d="M3.33333 8.5H12.6667M12.6667 8.5L8.66667 4.5M12.6667 8.5L8.66667 12.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
											</svg>
										</a>
									</button>
								</div>
							</div>
							<div class="about-mte-vid">
								<iframe width="560" height="315" src="https://www.youtube.com/embed/iaqMONzv7Ys?si=cd1UApz7HgI1tUio" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
							</div>
						</div>
						<div class="about-mte-right">
							<img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/Property-1Group-1000004112.svg">
							<noscript></noscript>
							<span>SaPa</span>
							<span>Ha Giang</span>
							<span>Cao Bang</span>
							<span>Ha Noi Capital</span>
							<span>Hue</span>
							<span>Hoi An</span>
							<span>Central Highland <br> (Tay Nguyen)</span>
							<span>Ho Chi Minh City</span>
							<span>Mekong Delta</span>
							<span>Ho Chi Minh trail</span>
							<span>Hoang Sa islands <br> (Vietnam)</span>
							<span>Truong Sa islands <br> (Vietnam)</span>
						</div>
						<div class="about-mte-vid-mobile">
							<iframe width="560" height="315" src="https://www.youtube.com/embed/iaqMONzv7Ys?si=cd1UApz7HgI1tUio" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
						</div>
					</div>
					<div class="about-mte-description">
						<div class="overlay-about-mte">
							
						</div>
						<div class="about-mte-description-wrapper">
							<div class="about-mte-description-item">
								 <p>
                                Riding off the beaten track through Vietnam, seeing breathtaking landscapes, beautiful
                                mountain passes, interesting historical relics, meeting friendly &amp; interesting
                                people…made us love our country more and gave us a special feeling.
                            </p>
								<svg xmlns="http://www.w3.org/2000/svg" width="32" height="6" viewBox="0 0 32 6" fill="none">
									<path d="M32 3L27 0.113249V5.88675L32 3ZM0 3.5H27.5V2.5H0V3.5Z" fill="white"/>
								</svg>
							</div>
							<div class="about-mte-description-item">
								<p>
                                We wanna take you there to share our love for Vietnam with you! Vietnam Motorbike Tour
                                Expert is a group of local tour operators and guides who have years of experience in
                                organizing and guiding motorcycle tours to any corners of the country, from majestic
                                North Vietnam, stunning Central highlands or on legendary Ho Chi Minh trail. </p>
								<svg xmlns="http://www.w3.org/2000/svg" width="32" height="6" viewBox="0 0 32 6" fill="none">
									<path d="M32 3L27 0.113249V5.88675L32 3ZM0 3.5H27.5V2.5H0V3.5Z" fill="white"/>
								</svg>
							</div>
							<div class="about-mte-description-item">
								<p>
                                Many years of riding motorbike tours in Vietnam with riders from all over the world have
                                taught us how to create a perfect motorcycle trip for you, tailored to your every
                                desire. We offer a wide variety of guided and personalized motorbike tours, each one
                                designed to suit your unique needs and preferences. So just contact us and we together
                                enjoy the adventure motorbike trip of your lifetime in Vietnam! </p>
							</div>
						</div>
						<svg class="about-mte-description-button-mb" xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
							<rect width="24" height="24" transform="translate(0 0.621094)" fill="white"/>
							<path d="M19 9.62109L12 16.6211L5 9.62109" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
				</div>
			</div>
			<div class="about-mte-btn-mb">
<!-- 				<button class="btn-global">
					<a href="https://motorbiketourexpert.com/motorbike-tours-vietnam/" target="_blank">Our Tours</a>
				</button> -->
				<button class="btn-global"> 
					<a href="/" target="_blank">
						Read more 
						<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
  <path d="M4.66699 10.6211H16.3337M16.3337 10.6211L11.3337 5.62109M16.3337 10.6211L11.3337 15.6211" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
					</a>
				</button>
			</div>
			<div class="most-popular-tour">
				<div class="swiper aboutTextInfinite">
					<div class="swiper-wrapper">
						<div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
						<div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
						<div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
						<div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
					</div>
				</div>
				<div class="ppTours box-container">
					<div class="swiper popularTours">
						<div class="swiper-wrapper">
							<?php echo do_shortcode("[popular_tour]"); ?>
						</div>
						<div class="swiper-pagination"></div>

					</div>
					<div class="swiper-button-next">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
							<path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					<div class="swiper-button-prev">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
							<path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					
					<a href="/tour" class="view-all">
						<span>View All</span>
						<svg xmlns="http://www.w3.org/2000/svg" width="57" height="12" viewBox="0 0 57 12" fill="none">
  <path d="M55.9209 6L50.9209 1M55.9209 6L50.9209 11M55.9209 6H1.07812" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
					</a>
					<img loading="lazy" class="ppTour-tripad-logo" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/Frame-1000005033.png">
				</div>
			</div>
    <div class="tourList">
        <div class="tourList-title-mb section-title box-container">OUR TOUR LEVELS</div>
        <div class="tourList-filter-category box-container">
            <div class="tourList-filter-category-wrapper">
                <button class="tourList-filter-category-item btn-global" style="background: rgb(34, 34, 34); color: rgb(255, 255, 255);">CHALLENGE</button>
                <button class="tourList-filter-category-item btn-global">AVERAGE</button>
                <button class="tourList-filter-category-item btn-global">CHILL</button>
            </div>
        </div>
        <div class="tourList-category" style="display: flex;">
            <div class="tourList-category-left">
                <h2 class="tourList-category-title section-title">Challenging Level Tours </h2>
                <div class="tourList-category-left-container">
                    <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" class="arrow-down" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/arrowdown.svg" alt=""><noscript><img loading="lazy" class="arrow-down" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/arrowdown.svg" alt=""></noscript>
                    <div class="tourList-category-short-description">
                        <div>
                            <p>
                                This collection of Vietnam motorcycle tours is designed for experienced riders. The
                                tours feature a blend of on and off-road tracks, with some offering up to 50% - 70
                                off-road tracks
                            </p>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/freedomicon.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/freedomicon.svg"></noscript>
                                    <span> Riding skill levels: </span>
                                </div>
                                <span class="year"> &gt; 5 years </span>
                            </div>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/ROAD.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/ROAD.svg"></noscript>
                                    <span> Offroad: </span>
                                </div>
                                <span>&gt; 60% </span>
                            </div>
                        </div>
                        <a class="btn-global" href="/" target="_blank"> View all </a>
                    </div>
                </div>
            </div>
            <div class="swiper tourListSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-9d9c2738fd7f4eb4" aria-live="polite">
                    <?php echo do_shortcode("[challenging_tour]"); ?>
                </div>
                <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-9d9c2738fd7f4eb4" aria-disabled="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-9d9c2738fd7f4eb4" aria-disabled="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
            </div>
            <div class="tourList-swiper-info">
                <?php echo do_shortcode("[challenging_tour_hover]"); ?>
            </div>
        </div>
        <div class="tourList-category">
            <div class="tourList-category-left">
                <h2 class="tourList-category-title section-title">MODERATE LEVEL TOURS </h2>
                <div class="tourList-category-left-container">
                    <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" class="arrow-down" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/arrowdown.svg" alt=""><noscript><img loading="lazy" class="arrow-down" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/arrowdown.svg" alt=""></noscript>
                    <div class="tourList-category-short-description">
                        <div>
                            <p>
                                These tours offer an interesting mixture of on-road and off-road riding, cater to
                                various rider preferences. We can adjust them to meet your expectations with easier
                                or harder routes
                            </p>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/freedomicon.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/freedomicon.svg"></noscript>
                                    <span> Riding skill levels: </span>
                                </div>
                                <span class="year"> &gt; 3 years </span>
                            </div>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/ROAD.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/ROAD.svg"></noscript>
                                    <span> Offroad: </span>
                                </div>
                                <span>+/- 50% </span>
                            </div>
                        </div>
                        <a class="btn-global" href="/" target="_blank"> View all </a>
                    </div>
                </div>
            </div>
            <div class="swiper tourListSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-9d9c2738fd7f4eb4" aria-live="polite">
                    <?php echo do_shortcode("[average_tour]"); ?>
                </div>
                <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-1559a70341b2825e" aria-disabled="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-1559a70341b2825e" aria-disabled="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
            </div>
            <div class="tourList-swiper-info">
                <?php echo do_shortcode("[average_tour_hover]"); ?>
            </div>
        </div>
        <div class="tourList-category">
            <div class="tourList-category-left">
                <h2 class="tourList-category-title section-title">Chill Level Tours </h2>
                <div class="tourList-category-left-container">
                    <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" class="arrow-down" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/arrowdown.svg" alt=""><noscript><img loading="lazy" class="arrow-down" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/arrowdown.svg" alt=""></noscript>
                    <div class="tourList-category-short-description">
                        <div>
                            <p>
                                A collection of relaxed Vietnam motorbike tours, featuring a mix of paved roads,
                                back roads, and easy off-road tracks. They can also be tailored to offer a more
                                challenging experience if you like
                            </p>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/freedomicon.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/freedomicon.svg"></noscript>
                                    <span> Riding skill levels: </span>
                                </div>
                                <span class="year"> &gt; 1 years </span>
                            </div>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/ROAD.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/ROAD.svg"></noscript>
                                    <span> Offroad: </span>
                                </div>
                                <span>&lt; 50% </span>
                            </div>
                        </div>
                        <a class="btn-global" href="https://motorbiketourexpert.com/chill-level-tours/" target="_blank"> View all </a>
                    </div>
                </div>
            </div>
            <div class="swiper tourListSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-9d9c2738fd7f4eb4" aria-live="polite">
                    <?php echo do_shortcode("[chill_tour]"); ?>
                </div>
                <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-6bf3dc91058b3fb27" aria-disabled="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-6bf3dc91058b3fb27" aria-disabled="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
            </div>
            <div class="tourList-swiper-info">
                <?php echo do_shortcode("[chill_tour_hover]"); ?>
            </div>
        </div>
    </div>
    <div class="customize-your-tour">
        <div class="customize-your-tour-overlay"></div>
        <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" class="customize-your-tour-img-absolute" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/68@2x-2.png"><noscript><img loading="lazy" class="customize-your-tour-img-absolute" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/68@2x-2.png"></noscript>
        <div class="box-container">
            <div class="customize-your-tour-text">
                <h2 class="section-title"> <?php echo esc_html(get_field('title_customize')); ?> </h2>
                <img loading="lazy" src="/wp-content/uploads/2024/01/Frame-1000005357.png" alt="">
                <p>
                    <?php echo esc_html(get_field('description_customize')); ?>
                </p>
            </div>
            <button class="book-tour"> <span>CUSTOMIZE <br> TOUR NOW</span> </button>
        </div>
    </div>
    <div class="available-join">
        <h2 class="section-title">AVAILABLE TOURS TO JOIN</h2>
        <div class="available-join-section-des">
            <p>
                We primarily organize private tours based on our clients' preferred dates. However, if you travel
                alone or prefer to tour with other riders, you can join one of our listed available tours with set
                departure dates below </p>
        </div>
        <div class="available-join-time box-container">
            <div class="available-join-time-heading">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                        <path d="M2.5 8.00033L5.83333 11.3337M2.5 8.00033L5.83333 4.66699M2.5 8.00033H14.5" stroke="#F96515" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round">
                        </path>
                    </svg>
                    <?= $year ?>
                </span>
                <span>
                    <?= $year+1 ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M21 12L16 17M21 12L16 7M21 12H3" stroke="#6A6A6A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
            <div class="available-join-time-list">
                <div class="dot-line-horizoltal">
                    <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Line-422.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Line-422.svg"></noscript>
                </div>
                <div class="available-join-time-list-wrapper">
                     <div class="available-join-time-item" month="1">
                        <div class="available-join-time-item-wrapper">
                            <div>Jan</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"></noscript>
                        </div>
                    </div>
                     <div class="available-join-time-item" month="2">
                        <div class="available-join-time-item-wrapper">
                            <div>Feb</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="3">
                        <div class="available-join-time-item-wrapper">
                            <div>Mar</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="4">
                        <div class="available-join-time-item-wrapper">
                            <div>Apr</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="5">
                        <div class="available-join-time-item-wrapper">
                            <div>May</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="6">
                        <div class="available-join-time-item-wrapper">
                            <div>Jun</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="7">
                        <div class="available-join-time-item-wrapper">
                            <div>Jul</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="8">
                        <div class="available-join-time-item-wrapper">
                            <div>Aug</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="9">
                        <div class="available-join-time-item-wrapper">
                            <div>Sep</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="10">
                        <div class="available-join-time-item-wrapper">
                            <div>Oct</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item active" month="11">
                        <div class="available-join-time-item-wrapper">
                            <div>Nov</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="12">
                        <div class="available-join-time-item-wrapper">
                            <div>Dec</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtbwwhite.svg"></noscript>
                        </div>
                    </div>
                </div>
            </div>
        </div>
             <?php echo do_shortcode("[content_join_tour]"); ?>
    </div>
    <div class="amazing-destinations">
        <h2 class="amazing-destinations-title section-title"> AMAZING DESTINATIONS </h2>
        <div class="amazing-destinations-select box-container">
            <div class="amazing-destinations-input">
                <div class="amazing-destinations-input-title"> DISCOVER </div>
                <div class="amazing-destinations-input-selected discover">
					<?php $term = get_terms(array('taxonomy' => 'discover', 'hide_empty' => false)) ?>
                    <span ><?= $term[0]->name  ?? '' ?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <path d="M25.3333 12L16 21.3333L6.66666 12" stroke="#F96515" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <ul>
                    <?php foreach ($term as $discover): ?>
                    	<li data-slug="<?= $discover->slug  ?? '' ?>"> <?= $discover->name ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
            <div class="amazing-destinations-input">
                <div class="amazing-destinations-input-title"> TRAILS IN</div>
                <div class="amazing-destinations-input-selected trail-in">
                    <?php $term = get_terms(array('taxonomy' => 'trail', 'hide_empty' => false)) ?>
                    <span data-slug="<?= $term[0]->slug  ?? '' ?>"><?= $term[0]->name  ?? '' ?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <path d="M25.3333 12L16 21.3333L6.66666 12" stroke="#F96515" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <ul>
                   <?php foreach ($term as $trail): ?>
                    	<li data-slug="<?= $trail->slug  ?? '' ?>"> <?= $trail->name ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
            <div class="amazing-destinations-input">
                <div class="amazing-destinations-input-title"> FOR </div>
                <div class="amazing-destinations-input-selected exp">
                    <?php $term = get_terms(array('taxonomy' => 'experience', 'hide_empty' => false)); ?>
                    <span data-slug="<?= $term[0]->slug  ?? '' ?>"><?= $term[0]->name  ?? '' ?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <path d="M25.3333 12L16 21.3333L6.66666 12" stroke="#F96515" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <ul>
               <?php foreach ($term as $experience): ?>
                    	<li data-slug="<?= $experience->slug  ?? '' ?>"> <?= $experience->name ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
            <div class="amazing-destinations-input-title experience"> EXPERIENCE RIDER </div>
        </div>
        <div class="swiper amazingDestinationSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
            <div class="swiper-wrapper" id="swiper-wrapper-ea8e9bd35a575624" aria-live="polite">
                <?php echo do_shortcode("[amazing_destination]"); ?> 
            </div>
            <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-ea8e9bd35a575624" aria-disabled="false">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
            <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-ea8e9bd35a575624" aria-disabled="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
            <div class="swiper-pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal">
                <span class="swiper-pagination-bullet swiper-pagination-bullet-active" tabindex="0" role="button" aria-label="Go to slide 1" aria-current="true"></span><span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 2"></span><span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 3"></span><span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 4"></span>
            </div>
			<div class="loader">
				
			</div>
        </div>
        <button class="btn-global">
            <a href="/destination/">SEE ALL</a>
        </button>
    </div>
    <div class="our-motobikes">
        <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" class="our-motorbikes-arrow1" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtarrow1.svg"><noscript><img loading="lazy" class="our-motorbikes-arrow1" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtarrow1.svg"></noscript>
        <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" class="our-motorbikes-arrow2" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtarrow2.svg"><noscript><img loading="lazy" class="our-motorbikes-arrow2" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/mtarrow2.svg"></noscript>
        <div class="our-motobikes-header box-container">
            <h2 class="section-title">WE CARE OUR MOTORBIKES</h2>
            <p class="our-motorbikes-title2-mobile">LIKE THE WAY WE CARE OUR CUSTOMERS</p>
            <button class="btn-global"><a href="https://motorbiketourexpert.com/our-motorbikes-to-tour-in-vietnam/" target="_blank">VIEW ALL</a></button>
        </div>
        <div class="box-bike-mb">
            <div class="swiper ourMotobikeSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-5edc32c3d8b4056a" aria-live="polite">

                    <?php echo do_shortcode("[bike]"); ?>


                </div>
                <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-5edc32c3d8b4056a" aria-disabled="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-5edc32c3d8b4056a" aria-disabled="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
            </div>
        </div>
        <p class="our-motorbikes-title2 section-title">LIKE THE WAY WE CARE OUR CUSTOMERS</p>
    </div>
    <div class="customer-satisfaction box-container">
        <div class="customer-satisfaction-heading">
            <p class="section-title">CUSTOMER SATISFACTION IS OUR PRIDE</p>
            <a class="customer-satisfaction-btn" href="https://www.tripadvisor.com.vn/Attraction_Review-g293924-d5566628-Reviews-Vietnam_Motorbike_Tour_Expert-Hanoi.html" rel="nofollow" target="_blank">
                <button class="btn-global"> View us on: </button>
                <button> <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/image-1815.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/image-1815.svg"></noscript>
                </button>
            </a>
        </div>
        <div class="tripadvisor-container" style="margin-top: 1.75rem;">
            <div class="ti-widget ti-trip" data-layout-id="4" data-set-id="light-background" data-pid="" data-pager-autoplay-timeout="6" data-review-target-width="300" data-language="en" style="">
                <div class="ti-widget-container ti-col-3">
                    <div class="ti-reviews-container">
                        <div class="ti-controls" style="">
                            <div class="ti-next" style="display: block;"></div>
                            <div class="ti-prev" style="display: block;"></div>
                        </div>
                        <div class="ti-reviews-container-wrapper">
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative;">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img"> <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://media-cdn.tripadvisor.com/media/photo-m/1280/2a/e1/e5/df/gewan58.jpg" alt="_gewan58"><noscript><img loading="lazy" src="https://media-cdn.tripadvisor.com/media/photo-m/1280/2a/e1/e5/df/gewan58.jpg" alt="_gewan58" /></noscript> </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name"> _gewan58 </div>
                                            <div class="ti-date">2023-11-25</div>
                                        </div>
                                    </div> <span class="ti-stars"><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style=""><strong>Ten day
                                            tour of the Mekong Delta including Phu Quoc Island</strong><br>Another
                                        fantastic adventure in Vietnam with Motor Bike Tour Expert. As always the
                                        ten day tour of the Delta was very well organised. Our tour guide Loc was
                                        very knowledgeable about the Delta region and went above and beyond to
                                        ensure we had a great experience. Amazing scenery, delicious food, fantastic
                                        hospitality from the friendliest people. Thanks again Chung Can @ Motor Bike
                                        Tour Expert.</div> <span class="ti-read-more" data-container=".ti-review-content" data-collapse-text="Hide" data-open-text="Read more" style="opacity: 0; pointer-events: none; display: none;"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative;">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img"> <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/f1/42/default-avatar-2020-20.jpg" alt="Tloins"><noscript><img loading="lazy" src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/f1/42/default-avatar-2020-20.jpg" alt="Tloins" /></noscript> </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name"> Tloins </div>
                                            <div class="ti-date">2023-11-22</div>
                                        </div>
                                    </div> <span class="ti-stars"><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star e"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style=""><strong>Vietnam
                                            Motorbike Expert: the best in VN</strong><br>We, The Leo Boys, have
                                        ridden extensively in SE Asia since 2008: Thailand, Cambodia Lao and Viet
                                        Nam. The team at Motorbike Tour Expert are the most welcoming, competent and
                                        accommodating organisation we have dealt with in all that time. They are the
                                        first people we contact when considering our next adventure: they have never
                                        disappointed. We know what we are getting: good accommodation, good bikes
                                        and expert guides. We have eliminated the downside, and now only deal with
                                        them. We just don't need to take chances any more, because we just ride with
                                        these guys. Thanks, Chung.. as always!</div> <span class="ti-read-more" data-container=".ti-review-content" data-collapse-text="Hide" data-open-text="Read more" style="opacity: 0; pointer-events: none; display: none;"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative;">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img"> <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/ea/b2/default-avatar-2020-69.jpg" alt="curtis5425"><noscript><img loading="lazy" src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/ea/b2/default-avatar-2020-69.jpg" alt="curtis5425" /></noscript> </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name"> curtis5425 </div>
                                            <div class="ti-date">2023-11-21</div>
                                        </div>
                                    </div> <span class="ti-stars"><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style=""><strong>10 day
                                            trip Mekong Delta and Phu Quoc Island</strong><br>Absolutely fantastic
                                        10 day trip to Mekong Delta and Phu Quoc Island. As always with these guys,
                                        a very friendly and knowledgeable guide, excellent accommodation, and
                                        wonderful food. Lots of laughs and some stunning scenery along the way.
                                        Thank you Chung for once again providing a truly memorable trip. If your
                                        considering a motorcycle tour in Vietnam these guys should be your 1st
                                        choice</div> <span class="ti-read-more" data-container=".ti-review-content" data-collapse-text="Hide" data-open-text="Read more" style="opacity: 0; pointer-events: none; display: none;"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative;">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img"> <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/ee/10/default-avatar-2020-8.jpg" alt="Kevin C"><noscript><img loading="lazy" src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/ee/10/default-avatar-2020-8.jpg" alt="Kevin C" /></noscript> </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name"> Kevin C </div>
                                            <div class="ti-date">2023-11-17</div>
                                        </div>
                                    </div> <span class="ti-stars"><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style=""><strong>Best
                                            tour I've been on</strong><br>Such an amazing ride. Johnny, our guide,
                                        was awesome. Super knowledgeable, friendly, and a great rider. The food was
                                        delicious and the accomodations were comfortable. Hope to come back and do
                                        it again.</div> <span class="ti-read-more" data-container=".ti-review-content" data-collapse-text="Hide" data-open-text="Read more" style="opacity: 0; pointer-events: none; display: none;"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative;">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img"> <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/e2/81/default-avatar-2020-43.jpg" alt="Evan L"><noscript><img loading="lazy" src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/e2/81/default-avatar-2020-43.jpg" alt="Evan L" /></noscript> </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name"> Evan L </div>
                                            <div class="ti-date">2023-11-17</div>
                                        </div>
                                    </div> <span class="ti-stars"><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style=""><strong>Perfect
                                            experience in vietnam</strong><br>One of the best experiences of my
                                        life. Everything is handled perfectly, from meals, to where you stay. Johnny
                                        was our guide and was excellence in every way. I would suggest this company
                                        to anyone, they go above and beyond for you.</div> <span class="ti-read-more" data-container=".ti-review-content" data-collapse-text="Hide" data-open-text="Read more" style="opacity: 0; pointer-events: none; display: none;"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative;">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img"> <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/e7/3d/default-avatar-2020-55.jpg" alt="Michael R"><noscript><img loading="lazy" src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/e7/3d/default-avatar-2020-55.jpg" alt="Michael R" /></noscript> </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name"> Michael R </div>
                                            <div class="ti-date">2023-11-09</div>
                                        </div>
                                    </div> <span class="ti-stars"><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style=""><strong>Amazing
                                            experience through North Vietnam</strong><br>We did the 4 day trip
                                        through north vietnam and I cannot recommend this company enough. Everything
                                        was absolutely perfect and our guides Kim and Tu were absolutely amazing
                                        with how they handled and took care of our group. Everywhere we stayed we
                                        felt so welcome and there was never an issue on the tour or with the service
                                        this company provided. I can't thank you enough for the memories that we now
                                        have and the friends we made along the way. I'm already looking at planning
                                        another trip next year. Thank you again and I cannot recommend this company
                                        anymore highly for their service.</div> <span class="ti-read-more" data-container=".ti-review-content" data-collapse-text="Hide" data-open-text="Read more" style="opacity: 0; pointer-events: none; display: none;"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative;">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img"> <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/f0/d5/default-avatar-2020-17.jpg" alt="Scott (Canada)"><noscript><img loading="lazy" src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/f0/d5/default-avatar-2020-17.jpg" alt="Scott (Canada)" /></noscript> </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name"> Scott (Canada) </div>
                                            <div class="ti-date">2023-11-08</div>
                                        </div>
                                    </div> <span class="ti-stars"><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style="">
                                        <strong>Spectacular Trip</strong><br>Another amazing trip. This is my third
                                        time using Motorbike Tour Expert while in Vietnam and they did not
                                        disappoint. Chung quickly replied to any questions we had and helped
                                        customize a 10 day trip to meet our requirements and schedule. I cannot say
                                        enough about our guide, Kim. He was excellent and found some amazing
                                        Homestays with lots of character for us to stay at. Kiim took us on some
                                        spectacular roads and scenic locations. We met many friendly locals during
                                        our tour and Kim answered our many questions and provided information on
                                        Vietnam culture, history, and way of life, all of which added to our trip
                                        experience. Looking forward to coming back again for another trip and would
                                        highly recommend Vietnam Motorbike Tour Expert.
                                    </div> <span class="ti-read-more" data-container=".ti-review-content" data-collapse-text="Hide" data-open-text="Read more" style="opacity: 0; pointer-events: none; display: none;"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative;">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img"> <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/eb/a3/default-avatar-2020-38.jpg" alt="Agnar Þór B"><noscript><img loading="lazy" src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/eb/a3/default-avatar-2020-38.jpg" alt="Agnar Þór B" /></noscript> </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name"> Agnar Þór B </div>
                                            <div class="ti-date">2023-11-04</div>
                                        </div>
                                    </div> <span class="ti-stars"><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style=""><strong>Vietnam
                                            Motorbike Tour Expert ! Johnny and crew thank for Awesome Time Okt
                                            2023</strong><br>Thank for the fun times and incredible memories. I will
                                        cherish them forever.Vietnam Motorbike Tour Expert ! Johnny and my man Too
                                        and crew "a fantastic team and perfect and professional.Watch for others
                                        Bikers 100% . 10 friends from Iceland and we explore Víetnam and the
                                        beautiful people, places and wonders of our diverse home called earth.
                                        Fantastic and great adventure. Love it and - I will never forget this
                                        experience. Awesome Time Víetnam and my new besties Johnny and Too. :) I
                                        hope to see you guys next year for more fun. A life-time adventure! You are
                                        one ride away from a good mood go for it :) Best Regard Aggi Sly.</div>
                                    <span class="ti-read-more" data-container=".ti-review-content" data-collapse-text="Hide" data-open-text="Read more" style="opacity: 0; pointer-events: none; display: none;"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative;">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img"> <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/f2/eb/default-avatar-2020-27.jpg" alt="Wanderer64919401338"><noscript><img loading="lazy" src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/f2/eb/default-avatar-2020-27.jpg" alt="Wanderer64919401338" /></noscript> </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name"> Wanderer64919401338 </div>
                                            <div class="ti-date">2023-11-03</div>
                                        </div>
                                    </div> <span class="ti-stars"><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style=""><strong>12 Day
                                            Northern Vietnam Loop</strong><br>We did the 12 day loop and it exceeded
                                        our expectations. Northern Vietnam is a place that everyone should see. This
                                        trip was such an amazing way to explore this beautiful place, because it
                                        allowed us to get off the beaten path and explore little single track trails
                                        to the tops of mountains and up and down into the valley and mountaintop
                                        villages. Every day was so different, but just as beautiful as the last. Our
                                        guide Tony was amazing. He took great care of us, making sure we had good
                                        food and plenty of it and comfortable places to stay. Tony was very safe,
                                        but adventurous, so we got to experience new trails with him as he is always
                                        searching for new and better off road options. This is definitely one of the
                                        top trips we have taken, so much so, that we are thinking about how we are
                                        going to make our way back here. There are a few different other motorbike
                                        tours companies, but from our experience and the other groups we saw along
                                        the way, this was the most organized, dialed, safe, professional and
                                        adventurous trip. We would highly recommend going on this trip and would
                                        definitely ask for Tony as a guide!</div> <span class="ti-read-more" data-container=".ti-review-content" data-collapse-text="Hide" data-open-text="Read more" style="opacity: 0; pointer-events: none; display: none;"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative;">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img"> <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/e8/5b/default-avatar-2020-61.jpg" alt="GBGBGBGBGB"><noscript><img loading="lazy" src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/e8/5b/default-avatar-2020-61.jpg" alt="GBGBGBGBGB" /></noscript> </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name"> GBGBGBGBGB </div>
                                            <div class="ti-date">2023-11-03</div>
                                        </div>
                                    </div> <span class="ti-stars"><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style="">
                                        <strong>Amazing</strong><br>The most amazing trip, the guides Johnny and Tu
                                        really know their stuff. Everything about the trip was great. The people,
                                        the food, the whole experience was amazing. Once in a lifetime trip.
                                    </div>
                                    <span class="ti-read-more" data-container=".ti-review-content" data-collapse-text="Hide" data-open-text="Read more" style="opacity: 0; pointer-events: none; display: none;"><span>&nbsp;</span></span>
                                </div>
                            </div>
                        </div>
                        <div class="ti-controls-line">
                            <div class="dot" style="width: 1px; left: 13%;"></div>
                        </div>
                    </div>
                    <div class="ti-footer">
                        <div class="ti-rating-text"> <span class="nowrap"><strong>Tripadvisor</strong> rating score:
                            </span><span class="nowrap"><strong>5.0</strong> of 5, </span><span class="nowrap">based
                                on <strong>435 reviews</strong></span> </div>
                    </div>
                </div>
            </div>
        </div>
        <a class="customer-satisfaction-btn-mb" href="https://www.tripadvisor.com.vn/Attraction_Review-g293924-d5566628-Reviews-Vietnam_Motorbike_Tour_Expert-Hanoi.html" target="_blank" rel="nofollow">
            <div>
                <button class="btn-global"> View us on:</button>
                <button><img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/image-1815.svg"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/image-1815.svg"></noscript></button>
            </div>
        </a>

    </div>
    <div class="airport-pickup">
        <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/image-1818.png"><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/image-1818.png" /></noscript>
        <div class="box-marquee-slide">
            <div class="swiper marqueeslide swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-1b43e962e0810ec73" aria-live="off" style="transition-duration: 5000ms; transform: translate3d(-923.2px, 0px, 0px);">

                    <div class="swiper-slide marqueeslide-item" style="width: 461.6px;" role="group" aria-label="2 / 5" data-swiper-slide-index="1">* Airport Pick-Up Included</div>
                    <div class="swiper-slide marqueeslide-item swiper-slide-prev" style="width: 461.6px;" role="group" aria-label="3 / 5" data-swiper-slide-index="2">* Airport Pick-Up Included</div>
                    <div class="swiper-slide marqueeslide-item swiper-slide-active" style="width: 461.6px;" role="group" aria-label="4 / 5" data-swiper-slide-index="3">* Airport Pick-Up Included</div>
                    <div class="swiper-slide marqueeslide-item swiper-slide-next" role="group" aria-label="5 / 5" data-swiper-slide-index="4" style="width: 461.6px;">* Airport Pick-Up Included</div>
                    <div class="swiper-slide marqueeslide-item" style="width: 461.6px;" role="group" aria-label="1 / 5" data-swiper-slide-index="0">* Airport Pick-Up Included</div>
                </div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
            </div>
        </div>
    </div>
    <div class="tour-guide">
        <div class="tour-guide-header box-container">
            <h2 class="section-title">OUR EXPERIENCED TOUR GUIDES</h2>
            <p>
                At Vietnam Motorbike Tour Expert, Tour Guides are a cheerful group that can show you the best places
                to visit, the best roads to ride, and the most authentic experiences to enjoy. Their knowledge and
                mindset will surprise riders while ensuring the safety, comfort, and fulfillment of satisfaction
                throughout the tour. </p>
            <button class="btn-global"> <a href="https://motorbiketourexpert.com/our-tour-guide/" target="_blank">
                    OUR TOUR GUIDE </a> </button>
        </div>
        <div class="swiper tourGuideSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
            <div class="swiper-wrapper" id="swiper-wrapper-c8925f7dc44c1707" aria-live="polite">
                <?php echo do_shortcode("[agent]"); ?>
            </div>


            <div class="swiper-button-next">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
            <div class="swiper-button-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
        </div>
    </div>
	
   <div class="maybe-ydk box-container">
        <div class="maybe-ydk-heading">
            <p class="section-title">MAYBE YOU DON’T KNOW</p>
            <button class="btn-global"><a href="https://motorbiketourexpert.com/useful-blog/" target="_blank"> SEE
                    ALL </a></button>
        </div>
        <div class="maybe-ydk-list">
            <div class="swiper maybeYdkSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-a4c1626b10e77b138" aria-live="polite">
                    <!-- loop -->
                    <?php
                    $args_my_query = array(
                        "post_type"    =>    "post",
                        'posts_per_page' => 5,
                        'orderby' => 'date',
                        'order' => 'DESC',
                    );
                    $my_query_blog = new WP_Query($args_my_query);
                    if ($my_query_blog->have_posts()) : ?>
                        <?php while ($my_query_blog->have_posts()) :
                            $my_query_blog->the_post();
                        ?>
                            <div class="swiper-slide">
                                <img loading="lazy" src="<?php the_post_thumbnail_url() ?>" width="768" height="439" class="" alt="" decoding="async" data-sizes="(max-width: 768px) 100vw, 768px">
                                <div class="maybeYdk-category">
                                    <div>
                                <?php 
                                    $category_detail=get_the_category(get_the_ID());
                                foreach($category_detail as $cd){
                                ?>
                                    <p><?php echo $cd->cat_name.","; ?></p>
                                <?php } ?>
                            </div>
                                </div>
                                <div class="maybeYdk-title"><a href="<?php the_permalink() ?>" target="_blank"><?php the_title(); ?></a></div>
                                <div class="maybe-ydk-item-hover">
                                    <a href="<?php the_permalink() ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path d="M4.16675 10H15.8334M15.8334 10L10.8334 5M15.8334 10L10.8334 15" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </a>
                                    <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/sign-road.svg" alt="">
                                </div>
                            </div>

                        <?php
                        endwhile;
                        wp_reset_postdata(); ?>
                    <?php else : ?>
                        <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
                    <?php endif;
                    ?>
                    <!-- loop -->

                </div>
                <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-a4c1626b10e77b138" aria-disabled="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M17.501 10.0007L13.3343 5.83398M17.501 10.0007L13.3343 14.1673M17.501 10.0007H2.50098" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round">
                        </path>
                    </svg>
                </div>
                <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-a4c1626b10e77b138" aria-disabled="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M2.50098 10.0007L6.66764 5.83398M2.50098 10.0007L6.66764 14.1673M2.50098 10.0007H17.501" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round">
                        </path>
                    </svg>
                </div>
                <div class="swiper-pagination swiper-pagination-fraction swiper-pagination-horizontal"><span class="swiper-pagination-current">1</span> / <span class="swiper-pagination-total">5</span>
                </div>
                <div class="swiper-pagination-mb"></div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
            </div>
            <!-- loop -->

            <?php
            $args_my_query = array(
                "post_type"    =>    "post",
                'posts_per_page' => 4,
                'orderby' => 'date',
                'order' => 'DESC',
            );
            $my_query = new WP_Query($args_my_query);
            if ($my_query->have_posts()) : ?>
                <?php while ($my_query->have_posts()) :
                    $my_query->the_post();
                ?>
                    <div class="maybe-ydk-item">
                        <img loading="lazy" data-lazyloaded="1" src="<?php the_post_thumbnail_url() ?>" width="643" height="313"  class="" alt="" decoding="async" data-sizes="(max-width: 643px) 100vw, 643px">
                        <div class="maybeYdk-category">
                            <div>
                                <?php 
                                    $category_detail=get_the_category(get_the_ID());
                                foreach($category_detail as $cd){
                                ?>
                                    <p><?php echo $cd->cat_name.","; ?></p>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="maybeYdk-title"><a href="<?php the_permalink() ?>" target="_blank"><?php the_title(); ?></a></div>
                        <div class="maybe-ydk-item-hover">
                            <a href="<?php the_permalink() ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M4.16675 10H15.8334M15.8334 10L10.8334 5M15.8334 10L10.8334 15" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </a>
                            <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/sign-road.svg" alt=""><noscript><img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/sign-road.svg" alt=""></noscript>
                        </div>
                    </div>

                <?php
                endwhile;
                wp_reset_postdata(); ?>
            <?php else : ?>
                <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
            <?php endif;
            ?>
            <!-- loop -->

        </div>
        <div class="button-seeall-mobile">
            <button class="btn-global">
                <a href="https://motorbiketourexpert.com/useful-blog/" target="_blank">
                    SEE ALL
                </a>
            </button>
        </div>
    </div>
    
    <div class="faq box-container">
        <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" class="faq-main-picture" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/faqimg.png"><noscript><img loading="lazy" class="faq-main-picture" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/faqimg.png" /></noscript>
        <div class="faq-container">
            <p class="section-title">FAQs</p>
            <div class="faq-list">
                <div class="faq-list-left">
                    <?php
                    $rows = get_field('list_fqa');
                    if ($rows) {
                        for ($k = 0; $k < count($rows); $k++) {
                            if ($k % 2 === 0) {
                                // 							foreach( $rows as $row ) { 
                    ?>
                                <div class="faq-item">
                                    <div class="faq-item-visible">
                                        <span><?php echo $rows[$k]['question'] ?></span>
                                        <div class="faq-item-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path d="M15 10L5 10" stroke="#E35C13" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path d="M15 10L10 10M10 10L5 10M10 10L10 15M10 10L10 5" stroke="#6A6A6A" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="content-faq"><?php echo $rows[$k]['answear']; ?></div>

                                </div>
                    <?php }
                        }
                    } ?>
                </div>

                <div class="faq-list-right">
                    <?php
                    $rows = get_field('list_fqa');
                    if ($rows) {
                        for ($k = 0; $k < count($rows); $k++) {
                            if ($k % 2 !== 0) {

                    ?>
                                <div class="faq-item">
                                    <div class="faq-item-visible">
                                        <span><?php echo $rows[$k]['question'] ?></span>
                                        <div class="faq-item-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path d="M15 10L5 10" stroke="#E35C13" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path d="M15 10L10 10M10 10L5 10M10 10L10 15M10 10L10 5" stroke="#6A6A6A" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="content-faq"><?php echo $rows[$k]['answear']; ?></div>
                                </div>
                    <?php }
                        }
                    } ?>
                </div>
            </div>
        </div>
    </div>
    <div class="best-vietname-mb box-container">
        <div>
            <h2 class="section-title-mobile"> Best Vietnam Motorbike Tour - Motorcycle Tour in Vietnam</h2>
            <img loading="lazy" data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" class="faq-main-picture-mobile" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/faqimg.png"><noscript><img loading="lazy" class="faq-main-picture-mobile" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/faqimg.png"></noscript>
        </div>
        <div class="best-content">
            <?php the_content() ?>
        </div>
        <button>
            SEE MORE
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                <path d="M3.83333 6L8.5 10.6667L13.1667 6" stroke="#262626" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </button>
        <button>
            COLLAPSE
            <svg style="transform: rotate(180deg)" xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                <path d="M3.83333 6L8.5 10.6667L13.1667 6" stroke="#262626" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </button>
    </div>

</main>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?php echo get_theme_file_uri() . '/assets/js/homepage.js'; ?>"> </script>
<?php get_footer(); ?>