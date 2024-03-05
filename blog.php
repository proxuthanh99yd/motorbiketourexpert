<?php

/**
 * Template Name: Blog
 * Template Post Type: page
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */
wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
wp_enqueue_style('allTours', get_theme_file_uri() . '/assets/css/allBlog.css');
get_header();
?>
<style>
	
	@media screen and (min-width: 768px) and (max-width: 1023px){
		.bread-crumb-text,
		.bread-crumb-link,
		.maybe-ydk-category-item,
		.nav-pagination>li>a, .nav-pagination>li>span{
			font-size: 1.3rem;
		}
		
		
	}
	@media screen and (max-width:767px){
		.nav-pagination>li>a, .nav-pagination>li>span{
			font-size: 3.73333rem;
		}
		#blog-post .text-center{
			width: 100% !important;
		}
	}
	.swiper-pagination-bullet:only-child{
		display: block !important;
	}
	.swiper-pagination-lock{
		display: flex !important;
		justify-content: center;
	}
	.overlay-blogItem {
		position: absolute;
		z-index: 4;
		width: 100%;
		height: 100%;
		left: 0;
		bottom: 0;
	}

	.maybe-ydk {
		margin-top: 2.5rem;
	}

	.maybe-ydk-item {
		justify-content: space-between !important;
	}

	.child-page-banner {
		background-image: url('/wp-content/uploads/2024/01/bg_page_contact.jpg');
	}

	#blog-post .text-center {
		width: 88vw;
	}

	#blog-post .text-center li>span,
	#blog-post .text-center li>a {
		border-radius: unset !important;
	}

	#blog-post .nav-pagination>li>.current,
	.nav-pagination>li>a:hover,
	.nav-pagination>li>span:hover {
		background-color: #222 !important;
		border-color: #222 !important;
	}

	#blog-post .nav-pagination>li>a,
	#blog-post .nav-pagination>li>span {
		border: unset !important;
	}

	#blog-post .next.page-numbers,
	#blog-post .prev.page-numbers {
		display: none;
	}

	.fz-pagination {
		display: flex;
	}

	.fz-pagination .prev,
	.fz-pagination .next {
		display: none !important;
	}

	.fz-pagination .page-numbers {
		background: #fff;
		min-width: 2.5rem;
		height: 2.5rem;
		color: #222;
		display: flex;
		align-items: center;
		justify-content: center;
		cursor: pointer;
		font-size: 0.875rem;
		font-style: normal;
		font-weight: 500;
		line-height: 120%;
		letter-spacing: 0.00875rem;
		transition: all 500ms;
	}

	.fz-pagination .page-numbers:hover,
	.fz-pagination .page-numbers.current {
		background: #222;
		color: #fff;
	}

	.maybe-ydk-category-item.active a,
	.maybe-ydk-category-item:hover a {
		color: inherit;
	}

	.maybe-ydk-category-item {
		padding: 0;
	}

	.maybe-ydk-category-item>a {
		padding: 0.5rem 0.75rem;
		display: block;
		width: 100%;
		height: 100%;
	}

	/* 	.maybe-ydk {
	margin-top: 2.5rem;
	} */
	@media only screen and (max-width: 767px) {
		.maybe-ydk-category-item>a {
			padding: 2.13rem;
		}

		.fz-pagination .page-numbers {
			width: 10.66667rem;
			min-height: 10.66667rem;
			font-size: 3.73333rem;
			letter-spacing: 0.03733rem;
		}

		.letRideSwiper .tour-info-detail-item>span {
			color: #1D1D1D;
		}

		.tourList-slide-info .tour-info-detail-item span:nth-child(4) {
			font-weight: 700;
		}

		.tourList-slide-info .tour-info-detail-item span:nth-child(3) {
/* 			font-weight: 400 !important; */
			margin-right: 2.13rem;
			margin-left: 0;
		}

		.letRideSwiper .tourList-slide-info .tour-info-detail-item>span:nth-child(3),
		.letRideSwiper .tourList-slide-info .tour-info-detail-item span {
			white-space: nowrap;
		}

		.maybe-ydk {
			width: 100%;
			margin-top: 4.27rem;
		}

		.tour-item-btn .btn-global a {
			color: #fff;
		}
	}
</style>
<?php
$banner = get_field('banner');
?>
<div class="child-page-banner banner-trigger" style="background-image: url(<?php echo ($banner['bg_img']); ?>)">
	<div class="child-page-banner-overlay">
	</div>
	<div class="child-page-banner-container">
		<h1 class="child-page-banner-title">
			<?php echo ($banner['title_heading']); ?>
		</h1>
		<p class="child-page-banner-description">
			<?php echo ($banner['sub_heading']); ?>
		</p>
	</div>
</div>
<div class="breadcrumb">
	<?php
	$breadcrumb = get_field('breadcrumb');
	?>
	<div class="box-container">
		<span class="bread-crumb-text"><a href="/"><?php echo ($breadcrumb['breadcrumb_page']); ?></a></span>
		<span class="bread-crumb-link"><?php echo ($breadcrumb['breadcrumb_current_page']); ?></span>
	</div>
</div>
<?php echo do_shortcode('[ajax_filter_posts]');   ?>
<div class="top-destinations">
	<div class="top-destinations-heading">
		<h2 class="section-title"> Top destinations</h2>
		<button class="btn-global"> <a href="/destination">View all</a> </button>
	</div>
	<div class="swiper topDestinationSwiper">
		<div class="swiper-wrapper">
			<?php echo do_shortcode("[amazing_destination_all]"); ?>
			<div class="swiper-pagination"></div>

		</div>
<!-- 		<div class="swiper-button-next btn-swiper-global">
			<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
				<path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
			</svg>
		</div>
		<div class="swiper-button-prev btn-swiper-global">
			<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
				<path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
			</svg>
		</div> -->
	</div>
</div>
<div class="let-ride-with-us">
	<h2 class="section-title box-container"> LET’S RIDE WITH US </h2>
	<div class="let-ride-with-us-slide">
		<div class="swiper letRideSwiper">
			<div class="swiper-wrapper">
				<?php foreach (get_list_popular_tour() as $tour) : ?>
					<?php $image = get_the_post_thumbnail_url($tour->ID);
					?>
					<div class="swiper-slide all-tours-item">
						<div class="tourList-slide-info">
							<div class="tourList-slide-info-img">
								<a href="/tour/<?= $tour->post_name; ?>">
									<img src="<?php echo $image; ?>" alt="">
								</a>
							</div>
							<div class="tour-item-price"> From <span> <?= min_price_tour($tour) ?> USD/Day </span> </div>
							<h3 class="tour-item-title"> <a href="/" target="_blank"> <?= $tour->post_title ?> </a> </h3>
							<div class="tour-info-list">
								<div class="tour-info-detail-item">
									<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-1.svg">
									<span> Duration: </span>
									<span> <?= $tour->number_day ?> days / <?= $tour->number_day - 1 ?> nights </span>
								</div>
								<div class="tour-info-detail-item">
									<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Component-147.svg">

									<span> Destinations: </span>
									<span>

										<?=
										get_short_destination($tour)
										?>
									</span>
								</div>
								<div class="tour-info-detail-item">
									<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/ROAD.svg">
									<span> Tour Level: </span>
									<span> <?= get_tour_level($tour) ?> </span>
								</div>
							</div>

						</div>
						<div class="tour-item-btn">
							<button class="book-tour-btn-g btn-global book-tour-by-item" data-slug="<?php echo $tour->ID; ?>">
								<a href="javascript:void(0)">
									Book now
								</a>
							</button>
							<button class="details-btn btn-global">
								<a href="/" target="_blank">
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
				<?php endforeach; ?>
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
				<div class="tourList-slide-info-img-hover">
					<img data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/bg.jpg" alt="" class="info-img-hover-bg"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/bg.jpg" alt="" class="info-img-hover-bg" /></noscript>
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
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script src="<?php echo get_theme_file_uri() . '/assets/js/allBlog.js'; ?>"> </script>

<?php
get_footer();
?>