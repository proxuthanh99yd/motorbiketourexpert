<?php
/**
* Template Name: Tour Prices
* Template Post Type: page
* 
* Displays the Home Template of the tourList-category-title section-title.
*/

wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
wp_enqueue_style('tourPrices', get_theme_file_uri() . '/assets/css/tourPrices.css');
get_header();
?>

<style>
	
	.bikes-specifications li::before{
		display: flex;
		flex-shrink: 0;
		background-image:url(https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Circle_Check-1.svg);
		background-repeat: no-repeat;
		position: relative;
		top: 10%;
		margin-right: 0.1rem;
	}
	
/* 	.tour-prices-bikes-table-title strong{
		color : #262626;
	} */
	.tour-prices-left-item-title.our-tour{
		background-image: url(https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/titleTourGuide-1.jpg);
		background-repeat: no-repeat;
		background-position: center;
    	background-size: cover;
	}
	.tour-prices-left-item-title.popular-tour{
   		background-image: url(https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/ppt-1.jpg);
		background-repeat: no-repeat;
		background-position: center;
    	background-size: cover;
	}
	.tour-prices-left-item-title.top-destinations{
		background-image: url(https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/topdes-1.jpg);
		background-repeat: no-repeat;
		background-position: center;
    	background-size: cover;
	}
	.bikes-specifications li{
		align-items: start;
	}
	.item-top-name button{
		border-top: 0;
		border-right: 0;
	}
/* 	@media screen and (min-width: 768px){
		.tour-prices-info-item{
			position: sticky;
			top: 3rem;
		}
	} */
	
	@media screen and (max-width: 767px){
		.bikes-specifications li::before {
		margin-right: 2.13rem;
		}
		.tour-prices-content-top img, .tour-prices-content-bottom img{
			margin-left:0
		}	
		.tour-prices-bikes-table-title > p {
			display: flex;
			flex-direction: column;
			font-size: 3.73333rem;
		}
		.tour-prices-info-list{
			margin-top: 8rem;
		}
		.tour-prices-info-item:not(:first-child){
			margin-top: 16rem;
		}
		.tour-prices-info-item:not(:first-child){
			padding-bottom: 4.8rem;
		}
		.why-we-are-item:nth-child(n+3){
			padding-top: 6.4rem !important;
		}
		.why-we-are-list{
			margin-top: 8.53rem;
		}
		.why-we-are-item-title{
			margin-bottom: 4rem;
		}
	}
	@media screen and (min-width: 768px){
	.why-we-are-title.section-title{
		width: 36.375rem;
		margin: 0 auto;
		font-size: 2rem;
		line-height: 120%;
		letter-spacing: 0.005rem;
	}
	.why-we-are-item-img{
		margin-top: 2rem;
	}
	.we-guarantee-content p strong{
		font-size: 1.25rem;
		font-weight: 800;
	}
	.tour-prices-content-top p img {
		height: 36.6875rem;
		width: 100%;
	}
		
	.tour-prices-container.box-container{
		margin-top: 2.5rem;
	}	
	.popular-tour-item{
		margin-bottom: 0.75rem;
	}
	.popular-tour-item:last-child{
		margin-bottom:0;
	}
}
	
	@media screen and (min-width: 768px) and (max-width: 1023px){
		.bread-crumb-text,
		.bread-crumb-link,
		.tour-prices-left-item-text span,
		.popular-tour-item-right h3,
		.top-des-item-right h3,
		.top-des-item-right span,
		.popular-tour-item-right span,
		.tour-prices-content-top p, .tour-prices-content-bottom p,
		.tour-prices-bikes-table-title > p,
		.item-top-name span,
		.item-bottom span,
		.tour-prices-info-item-content,
		.we-guarantee-content p strong,
		.we-guarantee-content
		{
			font-size: 1.3rem;
			line-height: 1.5;
		}
		.why-we-are-item-title{
			font-size: 1.3rem;
		}
		.why-we-are-item-description{
			font-size: 1.1rem;
			line-height: 1.4;
		}
	}
	
	.youtube-video{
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
		transform: translate(-50%,-50%);
		cursor: pointer;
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
                    <?php echo($banner['heading']);?>
                </h1>
                <p class="child-page-banner-description">
                    <?php echo($banner['description']);?>
                </p>
            </div>
        </div>
        <div class="breadcrumb">
            <div class="box-container">
                <span class="bread-crumb-text"><a href="/">Vietnam Motorbike Tour Expert</a></span>
                <span class="bread-crumb-link">/ Tour prices</span>
            </div>
        </div>
        <div class="tour-prices-container box-container">
            <div class="tour-prices-left">
                <div class="tour-prices-left-item">
                    <div class="tour-prices-left-item-title our-tour">
                        <h3> OUR TOUR </h3>
                    </div>
                    <div class="tour-prices-left-item-text">
						<?php
                            $categories = get_terms([
                                'taxonomy' => 'our-tour',
                                'hide_empty' => false
                            ]);
                            foreach ($categories as $cat) {
                        ?>
                        <span>
                            <a href=""> 
                                <?php echo $cat->name;?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M6.66797 5.33366L9.33464 8.00033L6.66797 10.667" stroke="#262626" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a> 
                        </span>
                       <?php } ?>
                    </div>
                </div>
                
                <div class="tour-prices-left-item">
			<div class="tour-prices-left-item-title popular-tour">
				<h3> POPULAR TOUR </h3>
			</div>
			<div class="popular-tour-list">
				<?php
				$args_my_query = array(
					"post_type"    =>    "tour-guide",
					'post_status' => 'publish',
					'posts_per_page' => 3,
					'orderby' => 'date',
					'order' => 'DESC',
					'tax_query' => array(
						array(
							'taxonomy' => 'tour_level',
							'terms' => 'popular',
							'field' => 'slug',
						)
					),
				);
				$my_query_tour = new WP_Query($args_my_query);
				if ($my_query_tour->have_posts()) : ?>
				<?php while ($my_query_tour->have_posts()) :
				$my_query_tour->the_post();
				?>

				<div class="popular-tour-item">
					<div class="popular-tour-item-left"> 
						<a href="<?php the_permalink() ?>">
							<img loading="lazy" src="<?php the_post_thumbnail_url() ?>" alt="">
						</a>  
					</div>
					<div class="popular-tour-item-right">
						<h3> <a href="<?php the_permalink() ?>"> <?php the_title() ?> </a> </h3>
						<span>
							<img loading="lazy" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-1.svg" alt="">
							<?php echo esc_html(get_field('duration')); ?>
						</span>
					</div>
				</div>

				<?php
				endwhile;
				wp_reset_postdata(); ?>
				<?php else : ?>
				<p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
				<?php endif;
				?>
			</div>
		</div>
		<div class="tour-prices-left-item">
			<div class="tour-prices-left-item-title top-destinations">
				<h3> TOP DESTINATIONS </h3>
			</div>
			<div class="top-des-list">
				<?php
				$args_my_query = array(
					"post_type"    =>    "amazing-destination",
					'post_status' => 'publish',
					'posts_per_page' => 3,
					'orderby' => 'date',
					'order' => 'DESC',
				);
				$my_query_destination = new WP_Query($args_my_query);
				if ($my_query_destination->have_posts()) : ?>
				<?php while ($my_query_destination->have_posts()) :
				$my_query_destination->the_post();
				?>
				<div class="top-des-item">
					<div class="top-des-item-left"> 
						<a href="<?php the_permalink() ?>"> <img loading="lazy" src="<?php the_post_thumbnail_url() ?>" alt=""> </a>
					</div>
					<div class="top-des-item-right">
						<span>
							<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
								<path d="M2.91797 5.78833C2.91797 8.61856 5.39391 10.959 6.48983 11.8564C6.64667 11.9848 6.72603 12.0498 6.84305 12.0827C6.93416 12.1084 7.06827 12.1084 7.15938 12.0827C7.27662 12.0497 7.35542 11.9854 7.51286 11.8565C8.60878 10.9591 11.0846 8.61882 11.0846 5.78859C11.0846 4.71752 10.6544 3.6902 9.88863 2.93284C9.12286 2.17548 8.08432 1.75 7.00135 1.75C5.91838 1.75 4.87972 2.17554 4.11395 2.9329C3.34818 3.69026 2.91797 4.71726 2.91797 5.78833Z" stroke="#B1480F" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M5.83464 5.25C5.83464 5.89433 6.35697 6.41667 7.0013 6.41667C7.64563 6.41667 8.16797 5.89433 8.16797 5.25C8.16797 4.60567 7.64563 4.08333 7.0013 4.08333C6.35697 4.08333 5.83464 4.60567 5.83464 5.25Z" stroke="#B1480F" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
							<?php echo esc_html(get_field('address')); ?>
						</span>
						<h3><a href="<?php the_permalink() ?>"> <?php the_title() ?> </a> </h3>
					</div>
				</div>
				<?php
	endwhile;
							   wp_reset_postdata(); ?>
				<?php else : ?>
				<p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
				<?php endif;
				?>
			</div>
		</div>
            </div>
            <div class="tour-prices-right">
				<?php 
					$content = get_field('content');
				?>
                <h2 class="tour-prices-right-title"><?php echo $content["title"] ?></h2>
                <div class="tour-prices-content-top">
                    <?php echo $content["detail_content"] ?>
                </div>
                <div class="tour-prices-bikes-table">
					
                    <div class="tour-prices-bikes-table-title">
<!--                         <span>Check our motorbike tour price in the table below:</span>
                        <span>All-Inclusive Guided Motorbike Tours (USD/day/rider)</span> -->
						
						<?php echo the_field("title_table"); ?>
                    </div>
                    <div class="tour-prices-bikes-table-list">
                        <div class="tour-prices-bikes-table-heading">
                            <div class="heading-table-top">
                                <span>Our bikes</span>
                                <span>Group size
                                    (USD/day/rider)</span>
                            </div>
                            <div class="heading-table-bottom">
                                <span>1 rider</span>
                                <span>2 rider</span>
                                <span>3 rider</span>
                                <span>>3 rider</span>
                            </div>
                        </div>
						<?php
							$args_my_query = array(
								"post_type" => "motor",
								'post_status' => 'publish',
								'posts_per_page' => 3,
								'orderby' => 'date',
								'order' => 'DESC',
							);
							$my_query_bike = new WP_Query($args_my_query);
							if ($my_query_bike->have_posts()) : ?>
							<?php while ($my_query_bike->have_posts()) :
							$my_query_bike->the_post();
							$capacity = get_field('capicity');
							$price = get_field('price');
    						
							
						?>
						<div class="tour-prices-bikes-table-item">
                            <div class="item-top">
                                <div class="item-top-name">
                                    <span><?php the_title() ?></span>
                                    <button>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                                            <path d="M3.13753 12.0565C4.69454 13.6044 7.40992 15.7499 10.4992 15.7499C13.5886 15.7499 16.3034 13.6044 17.8604 12.0565C18.2711 11.6482 18.4771 11.4434 18.6078 11.0426C18.7011 10.7566 18.7011 10.2434 18.6078 9.95741C18.4771 9.55658 18.2711 9.35174 17.8604 8.94347C16.3034 7.39557 13.5886 5.25 10.4992 5.25C7.40992 5.25 4.69454 7.39557 3.13753 8.94347C2.72658 9.35202 2.52108 9.55644 2.39028 9.95741C2.29699 10.2434 2.29699 10.7566 2.39028 11.0426C2.52108 11.4436 2.72658 11.6479 3.13753 12.0565Z" stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8.74908 10.5C8.74908 11.4665 9.53259 12.25 10.4991 12.25C11.4656 12.25 12.2491 11.4665 12.2491 10.5C12.2491 9.5335 11.4656 8.75 10.4991 8.75C9.53259 8.75 8.74908 9.5335 8.74908 10.5Z" stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="item-top-img">
                                    <img loading="lazy" src="<?php the_post_thumbnail_url() ?>" alt="">
                                </div>
                                <div class="item-hover-details">
                                    Details
                                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="24" viewBox="0 0 25 24" fill="none">
                                        <path d="M21.5 12L16.5 7M21.5 12L16.5 17M21.5 12H3.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="item-bottom">
                                <div class="group-size-detail">
                                    <span> 1 rider </span>
                                    <span>$<?php echo $price['one_rider']; ?>/Day</span>
                                </div>
                                <div class="group-size-detail">
                                    <span> 2 rider </span>
                                    <span>$<?php echo $price['two_rider']; ?>/Day</span>
                                </div>
                                <div class="group-size-detail">
                                    <span> 3 rider </span>
                                    <span>$<?php echo $price['three_rider']; ?>/Day</span>
                                </div>
                                <div class="group-size-detail">
                                    <span> > 3 rider </span>
                                    <span>$<?php echo $price['more_than_three_rider']; ?>/Day</span>
                                </div>
                            </div>
                        </div>
                            
                       <?php
							endwhile;
							wp_reset_postdata(); ?>
						<?php else : ?>
						<p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
						<?php endif;
						?>
                        <div class="bike-popup">
                            <div class="bike-popup-overlay"></div>
                           <?php
							$args_my_query = array(
								"post_type" => "motor",
								'post_status' => 'publish',
								'posts_per_page' => 3,
								'orderby' => 'date',
								'order' => 'DESC',
							);
							$my_query_bike = new WP_Query($args_my_query);
							if ($my_query_bike->have_posts()) : ?>
							<?php while ($my_query_bike->have_posts()) :
							$my_query_bike->the_post();
							$vehicle = get_field('vehicle_infor_item');
							$price = get_field('price');
						?>
						
						<div class="bike-info">
                                <div class="bike-popup-close">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                        <path d="M19.25 19.25L11 11M11 11L2.75 2.75M11 11L19.25 2.75M11 11L2.75 19.25" stroke="white" stroke-width="1.83333" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <h2 class="section-title"> <?php the_title() ?> </h2>
                                <div class="bike-info-gallery">
                                    <div class="bike-info-gallery-vid">
<!--                                         <iframe width="560" height="315" src="<?php echo get_field('link'); ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen=""></iframe> -->
										<div class="youtube-video" data-video-id="<?php echo get_field('link'); ?>" data-src="https://www.youtube.com/embed/<?php echo get_field('link'); ?>?autoplay=1&loop=1&playlist=<?php echo get_field('link'); ?>">
							  <!-- Placeholder content or thumbnail image -->
							  <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Rectangle-34625053.png" alt="Video Thumbnail">
							                            <svg xmlns="http://www.w3.org/2000/svg" width="61" height="43" viewBox="0 0 61 43" fill="none">
                                <rect x="19.4062" y="11.2148" width="21.5991" height="21.5991" fill="white"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M50.844 42.4282H9.69809C4.42 42.4282 0.101562 38.0925 0.101562 32.7932V10.3352C0.101562 5.03594 4.42 0.700195 9.69809 0.700195H50.844C56.1221 0.700195 60.4405 5.03594 60.4405 10.3352V32.7932C60.4405 38.0925 56.1221 42.4282 50.844 42.4282ZM23.388 13.3537V31.1748L38.9864 22.1146L23.388 13.3537Z" fill="#E43535"/>
                            </svg>
							</div>
                                    </div>
                                    <div class="bike-info-gallery-pictures">
                                        <div class="swiper bikeGallerySwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                                            <div class="swiper-wrapper" id="swiper-wrapper-712f3e2ca74dbdac" aria-live="polite">
                                                <?php 
                                                    $rows = get_field('gallery');
                                                    if($rows){
                                                        foreach($rows as $row){ ?>
                                                        <div class="swiper-slide swiper-slide-active" role="group" aria-label="1 / 10" style="width: 348px; margin-right: 10px;">
                                                            <img loading="lazy" src="<?php echo $row; ?>">
                                                        </div>
                                                     <?php   }
                                                    }
                                                ?>
                                                
                                            
                                            </div>
                                            <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-712f3e2ca74dbdac" aria-disabled="false">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </div>
                                            <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-712f3e2ca74dbdac" aria-disabled="true">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </div>
                                        <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
                                        <div class="bike-thumb-container">
                                                <div class="swiper bikeThumbSwiper swiper-initialized swiper-horizontal swiper-free-mode swiper-watch-progress swiper-backface-hidden swiper-thumbs">
                                                    <div class="swiper-wrapper" id="swiper-wrapper-4fa7cd6cdf4c55bf" aria-live="polite" style="transform: translate3d(0px, 0px, 0px);">
                                                        <?php 
                                                    $rows = get_field('gallery');
                                                    if($rows){
                                                        foreach($rows as $row){ ?>
                                                        <div class="swiper-slide swiper-slide-active" role="group" aria-label="1 / 10" style="width: 348px; margin-right: 10px;">
                                                            <img loading="lazy" src="<?php echo $row; ?>">
                                                        </div>
                                                     <?php   }
                                                            }
                                                        ?>
                                                    </div>
                                                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
                                            </div>
                                    </div>
                                    <div class="bikes-specifications">
                                        <h3 class="bikes-specifications-title">HIGHLIGHT:</h3>
                                        <ul>
                                            <li> 
                                                <div>
                                                    <span> Capicity: </span> 
                                                    <span> <?php echo $vehicle['capicity']; ?> </span>
                                                </div>
                                            </li>
                                            <li> 
                                                <div>
                                                    <span> Engine Type: </span> 
                                                    <span> <?php echo $vehicle['engine_type']; ?> </span>
                                                </div>
                                            </li>
                                            <li> 
                                                <div>
                                                    <span> Max Power: </span> 
                                                    <span> <?php echo $vehicle['max_power']; ?> </span>
                                                </div>
                                            </li>
                                            <li> 
                                                <div>
                                                    <span> Front suspension: </span> 
                                                    <span> <?php echo $vehicle['front_suspension']; ?> </span>
                                                </div>
                                            </li>
                                            <li> 
                                                <div>
                                                    <span> Kerb weight: </span> 
                                                    <span> <?php echo $vehicle['kerb_weight']; ?> </span>
                                                </div>
                                            </li>
                                            <li> 
                                                <div>
                                                    <span> Rear suspension: </span> 
                                                    <span> <?php echo $vehicle['rear_suspension']; ?> </span>
                                                </div>
                                            </li>
                                            <li> 
                                                <div>
                                                    <span> Seat height: </span> 
                                                    <span> <?php echo $vehicle['seat_height']; ?> </span>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                    <button class="contact-bike btn-global">
                                        <a href="/contact-us">
                                            Contact us
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path d="M7.91872 3.54768C7.66561 2.91492 7.05276 2.5 6.37126 2.5H4.07895C3.20692 2.5 2.5 3.20675 2.5 4.07878C2.5 11.491 8.50898 17.5 15.9212 17.5C16.7933 17.5 17.5 16.793 17.5 15.921L17.5004 13.6283C17.5004 12.9468 17.0856 12.334 16.4528 12.0809L14.2558 11.2024C13.6874 10.9751 13.0402 11.0774 12.57 11.4693L12.0029 11.9422C11.3407 12.4941 10.3664 12.4502 9.75683 11.8407L8.16018 10.2425C7.55065 9.63302 7.50561 8.65945 8.05745 7.99724L8.53027 7.43025C8.92218 6.95996 9.02541 6.31263 8.79805 5.74424L7.91872 3.54768Z" fill="white"></path>
                                            </svg>
                                        </a>
                                    </button>
                                </div>
                            </div>
                            
                       <?php
							endwhile;
							wp_reset_postdata(); ?>
						<?php else : ?>
						<p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
						<?php endif;
						?>
                           
                        </div>
                    </div>
                </div>
                <div class="tour-prices-content-bottom">
                    <p><?php echo the_field("sub_content"); ?></p>
<!--                     <p>Read more about our motorbike <a href="">here.</a></p> -->
                </div>
            </div>
        </div>
        <div class="tour-prices-info-list">
			<?php 
				$tour_price_info_list = get_field('tour_price_info_list');
				foreach($tour_price_info_list as $list){
			?>
				<div class="tour-prices-info-item">
					<div class="tour-prices-info-item-title">
						<img loading="lazy" src="<?php echo esc_url($list['icon']); ?>" alt="">
						<h3><?php echo $list["title"] ?></h3>
					</div>
					<div class="tour-prices-info-item-content">
						<ul>
						<?php 
							$list_text = $list['list_detail'];
							foreach($list_text as $list_text){
						?>
							<li><?php echo $list_text["text"] ?></li>
						<?php }?>
						</ul>
						
					</div>
				</div>
			<?php }?>
        </div>
        <div class="why-we-are">
			<?php 
				$why_should_tour = get_field('why_should_tour');
			?>
            <div class="box-container">
            <h2 class="why-we-are-title section-title"><?php echo $why_should_tour["title"] ?></h2>
				
            <div class="why-we-are-list">
				<?php 
					foreach($why_should_tour["list_reason"] as $list_reason){
				?>
					<div class="why-we-are-item"> 
						<h3 class="why-we-are-item-title"><?php echo $list_reason["title"] ?></h3>
						<img loading="lazy" class="why-we-are-item-img" src="<?php echo esc_url($list_reason['_icon']); ?>">
						<div class="why-we-are-item-line"></div>
						<p class="why-we-are-item-description"><?php echo $list_reason["description"] ?></p>
					</div>
				<?php }?>
            </div>
            </div>
        </div>
        <div class="we-guarantee">
			<?php 
				$why_should_tour = get_field('why_should_tour');
			?>
            <div class="we-guarantee-content">
				<?php echo $why_should_tour["sub_content"] ?>
            </div>
        </div>
        
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script src="<?php echo get_theme_file_uri() . '/assets/js/tourPrices.js'; ?>"> </script>
        <script>

            document.addEventListener("DOMContentLoaded", function() {
                let iconViewBike = document.querySelectorAll(".item-top-name button")
                let item_table = document.querySelectorAll(".tour-prices-bikes-table-item")
                iconViewBike.forEach((item,index) => {
                    item.addEventListener("click",() => {
                        let bikeName = item_table[index].getAttribute("data-name")
                    })
                })
				
				var youtubeVideos = document.querySelectorAll('.youtube-video');
				const btnPlayIf = document.querySelectorAll('.youtube-video svg')
				youtubeVideos.forEach(function (video,index) {
					if(btnPlayIf[index]){
						btnPlayIf[index].addEventListener('click', function () {
						var videoId = video.dataset.videoId;
						var iframe = createYouTubePlayer(videoId);

						video.innerHTML = ''; // Remove placeholder content
						video.appendChild(iframe);
					  });
					}
				});

			  function createYouTubePlayer(videoId) {
				var iframe = document.createElement('iframe');
				iframe.setAttribute('src', 'https://www.youtube.com/embed/' + videoId + '?autoplay=1&loop=1&playlist=' + videoId);
				iframe.setAttribute('frameborder', '0');
				iframe.setAttribute('allow', 'autoplay; encrypted-media');
				iframe.setAttribute('allowfullscreen', '');

				return iframe;
			  }

			  // Asynchronously load the YouTube Player API script
			  var tag = document.createElement('script');
			  tag.src = 'https://www.youtube.com/iframe_api';
			  var firstScriptTag = document.getElementsByTagName('script')[0];
			  firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
            })
			
				const gr_content_a = document.querySelector('.we-guarantee-content a');

				if (gr_content_a) {
				  gr_content_a.setAttribute('target', '_blank');
				  gr_content_a.setAttribute('rel', 'nofollow');
				}


        </script>
<?php
get_footer();
?>