<?php
/**
* Template Name: Tour Guide
* Template Post Type: page
* 
* Displays the Home Template of the tourList-category-title section-title.
*/
// wp_enqueue_style('global', get_stylesheet_directory_uri() . '/assets/css/global.css', array(), '1.0.13', 'all');
// wp_enqueue_style('tourGuide', get_theme_file_uri() . '/assets/css/tourGuide.css');
get_header();
?>

<style>
	.tour-guide-description{
		width: 100%;	
	}
	.amazingDestinationSwiper .position-btn-mb {
		flex-shrink: 0;
		width: 11.73333rem;
		height: 11.73333rem;
		margin-top: 0;
		background: #fff;
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
		margin-left: 0;
		position: absolute;
		right: 6.4rem;
		bottom: 6.4rem;
	}
	.tour-guide-item{
		display: flex;
		flex-direction: column;
		align-items:center;
	}
	.tour-guide-right-content p img {
		width: 33rem;
        height: 19rem;
		object-fit: cover;
	}
	@media screen and (max-width: 767px){
		.tour-guide-right-content p img{
			width: 100%;
			height: 50rem;
		}
		.info-img-hover-main .info-img-hover-main-highlight p {
			font-size: 3.7333rem;
			color: #262626;
		}
		.tour-item-btn > button{
			color: #fff;
		}
		.tour-item-btn > button span,
		.tour-item-btn > button a svg{
			display: none;
		}
		.tour-item-btn > button:nth-last-child(2){
			background: #f96515;
		}
	}
	@media screen and (min-width : 768px){
		.vietnam-motor-slide > p > img {
			width: 32.56275rem;
			height: 18.30488rem;
		}
		.vietnam-motor-slide > p > img:first-child{
/* 			margin-right: 0.12rem; */
		}
	}
	@media screen and (min-width : 768px) and (max-width: 1023px){
		.bread-crumb-text,
		.bread-crumb-link,
		.tour-guide-right-content{
			font-size: 1.3rem;
		}
		
		.tour-guide-left-item-text span,
		.tour-guide-person-left-item-info>span,
		.tour-guide-person-left-item-experience>span:nth-child(1),
		.tour-guide-right-content .spotlight{
			font-size: 1.2rem;
		}
		.top-des-item-right span,
		.top-des-item-right h3{
			font-size: 1rem;
		}
	}
</style>
<div class="child-page-banner banner-trigger" style="background-image: url(<?php the_field('bg_img'); ?>)">
	<div class="child-page-banner-overlay">
	</div>
	<div class="child-page-banner-container">
		<h1 class="child-page-banner-title">
			Tour guide
		</h1>
		<p class="child-page-banner-description">
			<?php the_field('sub_heading'); ?>
		</p>
	</div>
</div>
<div class="breadcrumb">
	<div class="box-container">
		<span class="bread-crumb-text"><a href="/">Vietnam Motorbike Tours</a></span>
		<span class="bread-crumb-link">/ Tour guide</span>
	</div>
</div>
<div class="tour-guide-container box-container">
	<div class="tour-guide-left">
		<div class="tour-guide-left-item">
			<div class="tour-guide-left-item-title our-tour">
				<h3> OUR TOUR </h3>
			</div>
			<div class="tour-guide-left-item-text">
				<?php
				$categories = get_terms([
					'taxonomy' => 'our-tour',
					'hide_empty' => false,
					'meta_query' => array(
						array(
							'key'   => 'show_menu',
							'value' => '1',
							'compare' => '==',
						)
					),
				]);

				foreach ($categories as $cat) {
			?>
    <span>
        <a href="/<?php echo htmlspecialchars($cat->slug, ENT_QUOTES, 'UTF-8'); ?>"> 
            <?php echo htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8'); ?>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M6.66797 5.33366L9.33464 8.00033L6.66797 10.667" stroke="#262626" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a> 
    </span>
    <?php
}
?>
			</div>
		</div>
		<div class="tour-guide-left-item">
			<div class="tour-guide-left-item-title popular-tour">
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
					'tax_query'      => array(
						'relation' => 'AND', 
						array(
							'taxonomy' => 'popular',
							'terms'    => 'yes',
							'field'    => 'slug',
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
							<img loading="lazy" src="/wp-content/uploads/2024/05/Group-1.svg" alt="">
							<?php echo esc_html(get_field('duration')); ?>
						</span>
					</div>
				</div>

				<?php
				endwhile;
				wp_reset_postdata(); ?>
				<?php else : ?>
				<p><?php _e('There are no tours available', 'flatsome'); ?></p>
				<?php endif;
				?>
			</div>
		</div>
		<div class="tour-guide-left-item">
			<div class="tour-guide-left-item-title top-destinations">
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
		<div class="tour-guide-person-left-list">
			<div class="overview">
				Overview
			</div>
			<?php echo do_shortcode("[agentview]"); ?>
		</div>
	</div>
	<div class="tour-guide-right">
		<div class="tour-guide"></div>
		<div class="tour-guide-right-title">
			Tour Guide Overview
		</div>
		<div class="tour-guide-right-content">
			<div class="overview-content">
				<?php the_field('overview'); ?>
			</div>
			<div class="vietnam-motor-slide">
				<div class="vietnam-motor-slide-title">Vietnam Motorbike Tour Expert’s Tour Guide</div>
				<?php the_field('tour_guide_people_introduction'); ?>
			</div>
			<div class="tour-guide-list">
				<?php echo do_shortcode("[agentcontent]"); ?>
			</div>
			<div class="bottom-line">
				<span class="bottom-line-title"><?php the_field('heading_bottom'); ?></span>
				<div class="bottom-line-description">
					<p><?php the_field('details_bottom'); ?>
					</p>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="mostPopularTour">
	<div class="swiper aboutTextInfinite">
		<div class="swiper-wrapper">
			<div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
			<div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
			<div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
			<div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
		</div>
	</div>
	<div class="swiper allToursPopularTOurSwiper">
		<div class="swiper-pagination"></div>
		<div class="swiper-wrapper">
			<?php echo do_shortcode("[the_most_popular_tour]"); ?>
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
		
	</div>
	<div class="slide-item-hover">
		<?php echo do_shortcode("[the_most_popular_tour_hover]"); ?>
	</div>
</div>
<div class="amazing-destinations">
	<h2 class="amazing-destinations-title section-title"> TOP DESTINATIONS </h2>
	<div class="swiper amazingDestinationSwiper">
		<div class="swiper-wrapper">

			<?php
			ob_start();
			$arr = array(
				'post_type'  => 'amazing-destination',
				'post_status' => 'publish',
				'posts_per_page' => 2,
				'orderby' => 'date',
				'order' => 'DESC',
			);

			$my_query = new wp_query($arr);
			if ($my_query->have_posts()) : 
			while ($my_query->have_posts()) :
			$my_query->the_post();
			?>

			<div class="swiper-slide">
				<div class="amazing-destination-item-picture">
					<img loading="lazy" src="<?php the_post_thumbnail_url() ?>" alt="">
				</div>
				<div class="amazing-destination-item-overlay"></div>
				<div>
					<div class="amazing-destination-item-info">
						<h3> <a href="<?php the_permalink() ?>"> <?php the_title() ?>  </a> </h3>
						<div class="amazing-destination-item-info-destination">
							<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
								<path d="M2.91666 5.78833C2.91666 8.61856 5.3926 10.959 6.48852 11.8564C6.64536 11.9848 6.72472 12.0498 6.84174 12.0827C6.93285 12.1084 7.06695 12.1084 7.15807 12.0827C7.27531 12.0497 7.35411 11.9854 7.51155 11.8565C8.60746 10.9591 11.0833 8.61882 11.0833 5.78859C11.0833 4.71752 10.6531 3.6902 9.88732 2.93284C9.12155 2.17548 8.083 1.75 7.00004 1.75C5.91707 1.75 4.87841 2.17554 4.11264 2.9329C3.34686 3.69026 2.91666 4.71726 2.91666 5.78833Z" stroke="#262626" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M5.83332 5.25C5.83332 5.89433 6.35566 6.41667 6.99999 6.41667C7.64432 6.41667 8.16666 5.89433 8.16666 5.25C8.16666 4.60567 7.64432 4.08333 6.99999 4.08333C6.35566 4.08333 5.83332 4.60567 5.83332 5.25Z" stroke="#262626" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
							<span><?php echo esc_html(get_field('address')); ?></span>
						</div>
					</div>
					<div class="amazing-destination-item-info-2">
					    <?php
						        $lng = get_field('lng');
                                $lat = get_field('lat');
                                $weater = get_weather_data($lat, $lng);
                                $max_temp = $weater['temp_max']?? "0";
                                $min_temp = $weater['temp_min']?? "0";
                                
                                $rain_max = $weater['rain'] ?? "0";
						    ?>
						<div>
							<img loading="lazy" src="/wp-content/uploads/2023/11/degree.svg">
							<span><?php echo $max_temp ?>-<?php echo $min_temp ?> degree</span>
						</div>   
						<div>
							<img loading="lazy" src="/wp-content/uploads/2023/11/cloud-2.svg">
							<span><?php echo $rain_max ?> mm</span>
						</div>  
						<div class="position-btn-mb">
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="18" viewBox="0 0 16 18" fill="none">
								<circle cx="8.05205" cy="5.55498" r="4.32549" fill="#1A1A1A" />
								<path d="M9.4569 13.8594C12.7497 14.0488 15.2318 14.8951 15.2318 15.9101C15.2318 17.0637 12.0189 18.0001 8.05341 18.0001C4.08911 18.0001 0.875 17.0637 0.875 15.9101C0.875 14.9068 3.29998 14.0694 6.53476 13.8659L9.4569 13.8594Z" fill="#1A1A1A" />
								<path d="M7.98939 0C11.096 0 13.6147 2.51865 13.6147 5.6261C13.6147 7.37995 11.2444 11.0434 9.45654 13.8593C9.26927 14.1543 9.08836 14.44 8.91724 14.7132C8.50043 15.3788 7.47825 15.3788 7.06374 14.7118C6.89608 14.442 6.71852 14.1589 6.5344 13.8657C4.75582 11.0357 2.36328 7.2733 2.36328 5.6261C2.36328 2.51865 4.88193 0 7.98939 0ZM10.5028 5.41402C10.5028 4.02878 9.37381 2.89943 7.98939 2.89943C6.60415 2.89943 5.4752 4.02878 5.4752 5.41402C5.4752 6.79845 6.60415 7.9274 7.98939 7.9274C9.37381 7.9274 10.5028 6.79845 10.5028 5.41402Z" fill="#F96515" />
							</svg>
						</div>
					</div>
				</div>
				<div class="amazing-destination-btn">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
						<path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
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
	<button class="btn-global">SEE MORE</button>
</div>
<!-- <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/ScrollTrigger.min.js"></script>
<script src="<?php echo get_theme_file_uri() . '/assets/js/tourGuide.js?v=1.0'; ?>"> </script>

<?php
get_footer();
?>