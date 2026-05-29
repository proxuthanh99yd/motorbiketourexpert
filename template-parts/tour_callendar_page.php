<?php
    $tours = $args['tours'];
?>

<div class="event-tours-list">
				
				<?php 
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
						$mon=$month['term'];
                        $shortcode_result = do_shortcode("[tour_month time=$mon year='']");
                        $shortcode_hover = do_shortcode("[tour_month_hover time=$mon year='']");
						
                ?>     
						<div class="event-tour-item">
                            <div class="event-tour-time"> 
                                <span class="event-tour-month"> <?php echo $month['name']; ?> </span> 
                                <span class="event-tour-year"> 2023 </span>
                            </div>
                            <div class="eventTourSlide">
                                <div class="swiper eventTourSwiper">
                                    <div class="swiper-wrapper">
										<?php foreach ($tours as $tour):
											global $post;
											$post = $tour;            
											echo get_template_part('content-tour-guide3');
										endforeach; ?>
										<?php
											if (!$tours) {
												echo "No have any tour";
											}
										?>
                                    </div>
                                    <div class="swiper-button-next btn-swiper-global">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    <div class="swiper-button-prev btn-swiper-global">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    <div class="swiper-pagination"></div>
                                </div>
                                <div class="slide-item-hover">
									<?php foreach ($tours as $tour):
										global $post;
										$post = $tour;            
										echo get_template_part('template-parts/item_hover');
								   endforeach; ?>  
                                </div>
                            </div>
                        </div>
                  <?php  } ?>
            </div>