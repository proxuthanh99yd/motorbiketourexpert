<section class="detail-cate-item">
            <div class="detail-content-left">
                <div class="swiper detail_item_slide">
                    <div class="swiper-wrapper">
						<?php 
							$rows = get_field('gallery');
							if($rows){
								foreach($rows as $image){ ?>
									<div class="swiper-slide">
                            <img src="<?php echo $image; ?>" alt="image">
                        </div>
						<?php		}
							}
						?>
                        
                        
                    </div>
                    <div class="btn-next-detail-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M17.5 9.99967L13.3333 5.83301M17.5 9.99967L13.3333 14.1663M17.5 9.99967H2.5" stroke="#262626" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="btn-prev-detail-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M2.5 9.99967L6.66667 5.83301M2.5 9.99967L6.66667 14.1663M2.5 9.99967H17.5" stroke="#262626" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>
                <div class="thumb-right">
                    <div class="slide-thumbs swiper">
                        <div class="swiper-wrapper ">
							<?php 
							$rows = get_field('gallery');
							if($rows){
								foreach($rows as $image){ ?>
									<div class="swiper-slide swiper-no-swiping">
                            <img src="<?php echo $image; ?>" alt="image">
                        </div>
						<?php		}
							}
						?>
                   
                        </div>
                    </div>
                    <div class="default">
                        <img src="<?php the_post_thumbnail_url() ?>" alt="image">
                        <div>
                            <span>+12 </span>
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M3.00005 17.9991C3 17.9345 3 17.8679 3 17.7992V6.19922C3 5.07911 3 4.51864 3.21799 4.09082C3.40973 3.7145 3.71547 3.40876 4.0918 3.21701C4.51962 2.99902 5.08009 2.99902 6.2002 2.99902H17.8002C18.9203 2.99902 19.4801 2.99902 19.9079 3.21701C20.2842 3.40876 20.5905 3.7145 20.7822 4.09082C21 4.51823 21 5.07802 21 6.19593V17.8021C21 18.2871 21 18.6669 20.9822 18.9764M3.00005 17.9991C3.00082 18.9874 3.01337 19.5048 3.21799 19.9064C3.40973 20.2827 3.71547 20.5895 4.0918 20.7812C4.5192 20.999 5.07899 20.999 6.19691 20.999H17.8036C18.9215 20.999 19.4805 20.999 19.9079 20.7812C20.2842 20.5895 20.5905 20.2827 20.7822 19.9064C20.9055 19.6644 20.959 19.3803 20.9822 18.9764M3.00005 17.9991L7.76798 12.4365L7.76939 12.435C8.19227 11.9416 8.40406 11.6945 8.65527 11.6055C8.87594 11.5272 9.11686 11.5291 9.33643 11.6104C9.58664 11.703 9.79506 11.9529 10.2119 12.4531L12.8831 15.6585C13.269 16.1216 13.463 16.3544 13.6986 16.4479C13.9065 16.5303 14.1357 16.5396 14.3501 16.4763C14.5942 16.4043 14.8091 16.1895 15.2388 15.7598L15.7358 15.2627C16.1733 14.8252 16.3921 14.6066 16.6397 14.5352C16.8571 14.4724 17.0896 14.4859 17.2988 14.5723C17.537 14.6706 17.7302 14.9114 18.1167 15.3945L20.9822 18.9764M20.9822 18.9764L21 18.9986M15 8.99902C14.4477 8.99902 14 8.55131 14 7.99902C14 7.44674 14.4477 6.99902 15 6.99902C15.5523 6.99902 16 7.44674 16 7.99902C16 8.55131 15.5523 8.99902 15 8.99902Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="overlay"></div>
                    </div>
                </div>
            </div>
            <div class="detail-content-right">
                <h3>
					<?php the_title() ?>
                    
                </h3>
                <span><?php echo esc_html(get_field('price')); ?></span>

                <p><span class="material-title-mb">Description:&nbsp;</span><?php the_content() ?></p>

                <div class="infomation">
                    <div class="material">
                        <span><strong>Material:</strong><?php echo esc_html(get_field('material')); ?></span>
                    </div>
                    <div class="style">
                        <span><strong>Style:</strong><?php echo esc_html(get_field('style')); ?></span>
                    </div>
                    <div class="color">
						<span><strong>Color:</strong></span>
                        <?php
				$rows = get_field('color');
		 		if($rows){
					 foreach($rows as $row){ ?>
						<div class="<?php echo $row['name'];?>">
                			<div style="background: <?php echo $row['name'];?>"></div>
							<span><?php echo $row['name'];?></span>
						</div>
				<?php } } ?>
                    </div>
                    <div class="material">
                        <span><strong>Design:</strong>Motorbike Tour Expert Logo at front and back</span>
                    </div>
                    <div class="size">
                        <span><strong>Style:</strong></span>
                        <?php
					$rows = get_field('size');
					if($rows){
						 foreach($rows as $row){ ?>
							 <span><?php echo $row['name'];?></span>
					<?php } } ?>
                        <span>
                            Size chart
                            <div class="popup_size">
                                <div class="title-top">
                                    <span>Size</span>
                                    <span>Height (m)</span>
                                    <span>Weight (m)</span>
                                </div>
                                <div class="info-bot">
           
                                    <?php
										$rows = get_field('size_chart');
										if($rows){
											 foreach($rows as $row){ ?>
												 <div>
                                      <span><?php echo $row['size'];?></span>
												<span><?php echo $row['height'];?></span>
												<span><?php echo $row['weight'];?></span>
                                    </div>
										<?php } } ?>
                                </div>
                            </div>
                        </span>
                    </div>
                    <div class="popup_size_box"></div>

                    <div class="box-btn">
                        <button>
                            <a href="/contact-us">CONTACT US</a>
                        </button>
                        <div class="size-chart-mb">
                            <span>SIZE CHART
                                <div class="popup_size_mb">
                                    <div class="title-top">
                                        <span>Size</span>
                                        <span>Height (m)</span>
                                        <span>Weight (m)</span>
                                    </div>
                                    <div class="info-bot">
										<?php
										$rows = get_field('size_chart');
										if($rows){
											 foreach($rows as $row){ ?>
												 <div>
                                      				<span><?php echo $row['size'];?></span>
													<span><?php echo $row['height'];?></span>
													<span><?php echo $row['weight'];?></span>
                                    			</div>
										<?php } } ?>
<!--                                         <div>
                                            <span>M</span>
                                            <span>1m50 -1m70</span>
                                            <span> &lt;60kg </span>
                                        </div>
                                        <div>
                                            <span>L</span>
                                            <span>1m70 -1m75</span>
                                            <span> 60-70kg </span>
                                        </div>
                                        <div>
                                            <span>M</span>
                                            <span>1m75 -1m85</span>
                                            <span> 70-80kg </span>
                                        </div> -->
                                    </div>
                                </div>
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </section>