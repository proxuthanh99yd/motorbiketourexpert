<?php
/**
 * Template Name: dtination
 * Template Post Type: page
 * 
 * 
 */
wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
wp_enqueue_style('destinations', get_theme_file_uri() . '/assets/css/destinations.css');
get_header();
?>

<style>
	.fz-pagination{
		display: flex;
	}
	.fz-pagination .prev, .fz-pagination .next{
		display: none !important;
	}
	.section-title{
		display: none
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
	.fz-pagination .page-numbers:hover, .fz-pagination .page-numbers.current {
		background: #222;
		color: #fff;
	}
	.destinations-container{
		margin-top: 2rem;
	}
	@media only screen and (max-width: 767px) {
		.fz-pagination .page-numbers{
			width: 10.66667rem;
			min-height: 10.66667rem;
			font-size: 3.73333rem;
			letter-spacing: 0.03733rem;
		}
		.section-title{
			display: block;
		}
		.destinations-container {
			margin-top: 4rem;
		}
	}

</style>
<?php 
$banner = get_field('banner');
?>
<?= var_dump($banner);die();?>

<div class="child-page-banner banner-trigger">
	<div class="child-page-banner-overlay">
	</div>
	<div class="child-page-banner-container">
		<h2 class="child-page-banner-title">
			<?php echo($banner['title_heading']);?>
		</h2>
		<p class="child-page-banner-description">
			<?php echo($banner['sub_heading']);?>
		</p>
	</div>
</div>

<div class="breadcrumb">
	<?php 
	$breadcrumb = get_field('breadcrumb');
	?>
	<div class="box-container">
		<span class="bread-crumb-text"><?php echo($breadcrumb['breadcrumb_page']);?></span>
		<span class="bread-crumb-link"><?php echo($breadcrumb['breadcrumb_current_page']);?></span>
	</div>
</div>
<div class="destinations-container box-container">
	<h2 class="destinations-title section-title">AMAZING DESTINATIONS</h2>
	<div class="destinations-filter-sort"> 
		<div>
			Sort by:
			<span class="destinations-sorted"></span>
			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
				<path d="M8.00323 8.6955L4.88183 5.72614C4.72339 5.57527 4.52961 5.5 4.30052 5.5C4.07144 5.5 3.87776 5.57529 3.71934 5.72614L3.23758 6.18431C3.07921 6.33495 3 6.51932 3 6.73718C3 6.95504 3.07921 7.13932 3.23758 7.29019L7.4187 11.2739C7.57714 11.4246 7.77089 11.5 8.00001 11.5C8.22913 11.5 8.42273 11.4246 8.58123 11.2739L12.7624 7.29021C12.9208 7.13934 13 6.95508 13 6.7372C13 6.51932 12.9208 6.33497 12.7624 6.18433L12.2807 5.72616C12.1223 5.57529 11.9297 5.50002 11.7026 5.50002C11.4757 5.50002 11.2809 5.57531 11.1182 5.72616L8.00323 8.6955Z" fill="#C5C5C5"/>
			</svg> 
			<ul>
				<li>Relevance</li>
				<li>Most viewed</li>
			</ul>
		</div>
	</div>
	<div class="destinations-container-left">
		<div class="destinations-filter-list">
			<div class="destinations-filter-item">
				<span class="destinations-filter-item-title">DISCOVER</span>
				<div class="destinations-filter-item-box">
					<div class="destinations-filter-item-box-text">
						<span class="destinations-selected">40% - 65% offroad</span>
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
							<path d="M12.6654 6L7.9987 10.6667L3.33203 6" stroke="#828282" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					<ul class="destinations-filter-item-box-select">
						<li>40% - 65% offroad</li>
						<li>65% - 80% offroad</li>
					</ul>
				</div>
			</div>
			<div class="destinations-filter-item">
				<span class="destinations-filter-item-title">TRAILS IN</span>
				<div class="destinations-filter-item-box">
					<div class="destinations-filter-item-box-text">
						<span class="destinations-selected">Northern Vietnam Motorbike Tours</span>
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
							<path d="M12.6654 6L7.9987 10.6667L3.33203 6" stroke="#828282" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					<ul class="destinations-filter-item-box-select">
						<li>Northern Vietnam Motorbike Tours</li>
						<li>Northern Vietnam Motorbike Tours</li>
					</ul>
				</div>
			</div>
			<div class="destinations-filter-item">
				<span class="destinations-filter-item-title">FOR RIDER</span>
				<div class="destinations-filter-item-box">
					<div class="destinations-filter-item-box-text">
						<span class="destinations-selected">5 years experience</span>
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
							<path d="M12.6654 6L7.9987 10.6667L3.33203 6" stroke="#828282" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					<ul class="destinations-filter-item-box-select">
						<li>5 years experience </li>
						<li>6 years experience </li>
						<li>7 years experience </li>
					</ul>
				</div>
			</div>
		</div>
		<div class="map-content">
			<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/Property-1Group-1000004112.svg">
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
	</div>
	<div class="destinations-container-right">
	<div class="top-destinations">
		<div class="swiper topDestinationSwiper">
			<div class="swiper-wrapper">
				<div class="swiper-slide">
					<div class="top-destinations-item-picture">
						<img data-lazyloaded="1" src="<?php the_post_thumbnail_url() ?>" alt="" class="top-destinations-item-main-picture entered litespeed-loaded" data-ll-status="loaded">
					</div>
					<div class="top-destinations-item-overlay"></div>
					<div>
						<div class="top-destinations-item-info">
							<p> <a href="<?php the_permalink() ?>" target="_blank"> <?php the_title() ?> </a> </p>
							<div class="top-destinations-item-info-destination">
								<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
									<path d="M2.91666 5.78833C2.91666 8.61856 5.3926 10.959 6.48852 11.8564C6.64536 11.9848 6.72472 12.0498 6.84174 12.0827C6.93285 12.1084 7.06695 12.1084 7.15807 12.0827C7.27531 12.0497 7.35411 11.9854 7.51155 11.8565C8.60746 10.9591 11.0833 8.61882 11.0833 5.78859C11.0833 4.71752 10.6531 3.6902 9.88732 2.93284C9.12155 2.17548 8.083 1.75 7.00004 1.75C5.91707 1.75 4.87841 2.17554 4.11264 2.9329C3.34686 3.69026 2.91666 4.71726 2.91666 5.78833Z" stroke="#262626" stroke-linecap="round" stroke-linejoin="round"></path>
									<path d="M5.83332 5.25C5.83332 5.89433 6.35566 6.41667 6.99999 6.41667C7.64432 6.41667 8.16666 5.89433 8.16666 5.25C8.16666 4.60567 7.64432 4.08333 6.99999 4.08333C6.35566 4.08333 5.83332 4.60567 5.83332 5.25Z" stroke="#262626" stroke-linecap="round" stroke-linejoin="round"></path>
								</svg>
								<span><?php echo esc_html(get_field('address')); ?></span>
							</div>
						</div>
						<div class="top-destinations-item-info-2">
						    <?php
						        $lng = get_field('lng');
                                $lat = get_field('lat');
                                $weater = get_weather_data($lat, $lng);
                                $max_temp = $weater['temp_max'];
                                $min_temp = $weater['temp_min'];
                                
                                $rain_max = $weater['rain'] ?? "0";
						    ?>
							<div>
								<img data-lazyloaded="1" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/degree.svg" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/degree.svg" data-ll-status="loaded" class="entered litespeed-loaded"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/degree.svg"></noscript>
								<span><?php echo $max_temp ?>-<?php echo $min_temp ?> degree</span>

							</div>
							<div>
								<img data-lazyloaded="1" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/cloud-2.svg" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/cloud-2.svg" data-ll-status="loaded" class="entered litespeed-loaded"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/cloud-2.svg"></noscript>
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
					<div class="tour-info-thumbs">
						<div>
							<img data-lazyloaded="1" src="<?php echo $image; ?>" width="700" height="467" class="entered litespeed-loaded" alt="" decoding="async" data-sizes="(max-width: 700px) 100vw, 700px" data-ll-status="loaded" sizes="(max-width: 700px) 100vw, 700px">
						</div>
					</div>
					<div class="top-destinations-btn">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
							<path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
						</svg>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script src="<?php echo get_theme_file_uri() . '/assets/js/destinations.js'; ?>"> </script>
<?php
get_footer();
?>