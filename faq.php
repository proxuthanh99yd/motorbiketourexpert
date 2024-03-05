<?php
/**
* Template Name: FAQS
* Template Post Type: page
* 
* Displays the Home Template of the tourList-category-title section-title.
*/
wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
get_header();
?>

<style>
	
	@media screen and (min-width: 768px) and (max-width: 1023px){
		.bread-crumb-text,
		.bread-crumb-link,
		.faq-category-des,
		.faq-content{
			font-size: 1.3rem !important;
		}
		
		.tour-prices-left-item-text span,
		.popular-tour-item-right h3,
		.popular-tour-item-right span
		{
			font-size: 1.2rem !important;
		}
	}
	
	.child-page-banner-title{
		font-size: 9.375rem;
		letter-spacing: 0.09375rem;
	}
	.child-page-banner-description{
		max-width: 28.4375rem;
		margin-top: 0;
	}
	.child-page-banner{
		padding-bottom: 2.78rem;
	}
	.faq-container{
		display: flex;
		justify-content: space-between;
		margin-top: 3.75rem;
		margin-bottom: 3.75rem;
	}
	.tour-prices-left{
		width: 19.75rem;
	}
	.tour-prices-left-item:not(:first-child){
		margin-top: 2.5rem;
	}
	.tour-prices-left-item-title{
		width: 100%;
		background-position: center center;
		background-repeat: no-repeat;
		background-size: contain;
		position: relative;
		padding: 0.75rem 1rem;
	}
	.tour-prices-left-item-title.our-tour{
		background: url('https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/titleTourGuide.jpg');
	}
	.tour-prices-left-item-title.popular-tour{
		background: url('https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/ppt.jpg');
	}
	.tour-prices-left-item-title.top-destinations{
		background: url('https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/topdes.jpg');
	}
	.tour-prices-left-item-title::before{
		content: '';
		background: linear-gradient(90deg, rgba(0, 0, 0, 0.95) 32.21%, rgba(0, 0, 0, 0.05) 100%);
		position: absolute;
		width: 100%;
		height: 100%;
		top: 0;
		left: 0;
	}
	.tour-prices-left-item-title h3{
		color: #FFF;
		font-size: 1.25rem;
		font-style: normal;
		font-weight: 900;
		line-height: 120%; /* 1.5rem */
		letter-spacing: 0.05rem;
		position: relative;
		z-index: 2;
	}
	.tour-prices-left-item-text{
		display: flex;
		flex-direction: column ;
	}
	.tour-prices-left-item-text span{
		padding: 0.75rem 1rem;
		color: #262626;
		font-size: 0.875rem;
		font-style: normal;
		font-weight: 700;
		line-height: 120%; /* 1.05rem */
		letter-spacing: 0.00875rem;
		background: #F8F8F8;
		display: flex;
		transition: all 300ms;
	}
	.tour-prices-left-item-text>span a{
		width: 100%;
		display: flex;
		align-items: center;
		justify-content: space-between;
	}
	.tour-prices-left-item-text>span svg{
		visibility: hidden;
		opacity: 0;
		transition: all 300ms;
	}
	.tour-prices-left-item-text>span:hover{
		background: #E35C13;
		color: #fff;
	}
	.tour-prices-left-item-text>span:hover svg{
		visibility: visible;
		opacity: 1;
	}
	.tour-prices-left-item-text>span:hover svg path{
		stroke: #fff;
	}
	.popular-tour-item{
		display: flex;
		justify-content: space-between;
		background: #fff;
	}
	.popular-tour-item .popular-tour-item-left img{
		transition: all 300ms;
	}
	.popular-tour-item:hover .popular-tour-item-left img{
		transform: scale(1.1);
	}
	.popular-tour-list{
		padding: 1rem;
		background: #F0F0F0;
	}
	.popular-tour-item-left{
		width: 7.5625rem;
		height: 5.4375rem;
		border: 1px solid #C5C5C5;
		overflow: hidden;
	}
	.popular-tour-item-left img{
		width: 100%;
		height: 100%;
		object-fit: cover;
	}
	.popular-tour-item-right h3{
		color: #262626;
		font-size: 0.875rem;
		font-style: normal;
		font-weight: 700;
		line-height: 120%; /* 1.05rem */
		letter-spacing: 0.00875rem;
		overflow: hidden;
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		text-transform: capitalize;
	}
	.popular-tour-item-right>span{
		margin-top: 0.5rem;
	}
	.popular-tour-item-right{
		display: flex;
		flex-direction: column;
		padding-top: 0.5rem;
		width: 9.4375rem;
	}
	.popular-tour-item-right span{
		display: flex;
		align-items: center;
		color: #6A6A6A;
		font-size: 0.875rem;
		font-style: normal;
		font-weight: 500;
		line-height: 120%; /* 1.05rem */
		letter-spacing: 0.00875rem;
	}
	.popular-tour-item-right span img{
		margin-right: 0.25rem;
	}
	.top-des-list{
		padding: 1rem;
		background: #F0F0F0;
	}
	.top-des-item-left{
		width: 7.5625rem;
		height: 5.4375rem;
		border: 1px solid #C5C5C5;
	}
	.top-des-item-left img {
		width: 100%;
		height: 100%;
		object-fit: cover;
	}
	.top-des-item-right {
		width: 9.4375rem;
		padding-top: 0.5rem;
	}
	.top-des-item {
		display: flex;
		justify-content: space-between;
		background: #fff;
	}
	.top-des-item:not(:last-child){
		margin-bottom: 0.75rem;
	}
	.top-des-item-right h3 {
		color: #262626;
		font-size: 0.875rem;
		font-style: normal;
		font-weight: 700;
		line-height: 120%;
		letter-spacing: 0.00875rem;
		overflow: hidden;
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		text-transform: capitalize;
		margin-top: 0.5rem;
	}
	.top-des-item-right span svg{
		width: 0.875rem;
		height: auto;
		margin-right: 0.12rem;
	}
	.top-des-item-right span{
		color: #B1480F;
		font-size: 0.75rem;
		font-style: normal;
		font-weight: 700;
		line-height: 120%; /* 0.9rem */
		letter-spacing: 0.00375rem;
		display: flex;
		align-items: center;
	}
	.faq-container-right{
		width: 65.25rem;
	}
	.faq-category-list{
		display: flex;
	}
	.faq-category-item{
		color: #828282;
		font-size: 1.25rem;
		font-style: normal;
		font-weight: 700;
		line-height: 120%; /* 1.5rem */
		flex-grow: 1;
		padding: 0.75rem;
		display: flex;
		justify-content: center;
		text-transform: capitalize;
		cursor: pointer;
		border: 1px solid #C5C5C5;
		transition: all 300ms;
	}
	.popular-tour-item:not(:last-child){
		margin-bottom: 0.75rem;
	}
	.faq-category-list{
/* 		position: sticky;
		top: 0;
		right: 0; */
		background: #fff;
	}
	.faq-category-des{
		color: #454545;
		font-size: 0.875rem;
		font-style: normal;
		font-weight: 400;
		line-height: 150%; /* 1.3125rem */
		letter-spacing: 0.00219rem;
		margin-top: 1rem;
	}
	.faq-content{
		color: #454545;
		font-size: 0.875rem;
		font-style: normal;
		font-weight: 400;
		line-height: 150%; /* 1.3125rem */
		letter-spacing: 0.00219rem;
	}
	.faq-content h2{
		color: #262626;
		font-size: 1.25rem;
		font-style: normal;
		font-weight: 700;
		line-height: 120%; /* 1.5rem */
	}
	.faq-content p, .faq-content img{
		margin-top: 1rem;

	}
	.faq-content img{
		width: 31.56275rem;
		height: 18.30488rem;
	}
	.faq-content h2:not(:first-child){
		margin-top: 2rem;
	}
	.faq-content-list{
		margin-top: 2rem;
	}
	.faq-content{
		display: none;
	}
	.faq-content.active{
		display: block;
	}
	.faq-category-item.active, .faq-category-item:hover{
		background: #262626;
		color: #fff;
	}
	.mostPopularTour{
		display: none;
	}
	.amazing-destinations{
		display: none;
	}
	@media only screen and (max-width: 767px) {
		.child-page-banner-description{
			max-width: 91.466667rem;
			margin-top: 3.27rem;
		}
		.child-page-banner{
			padding-bottom: 4.27rem;
		}
		.tour-prices-left{
			display: none;
		}
		.faq-container-right{
			width: 100%;
		}
		.faq-content img{
			width: 100% !important;
			margin-top: 4.27rem;
			height: 56.26667rem;
		}
		.faq-category-item{
			font-size: 3.2rem;
			letter-spacing: 0.016rem;
			border: 0px;
		}
		.faq-category-list{
			width: 100vw;
			padding-left: 4.27rem;
			margin-left: -4.27rem;
			overflow-x: scroll;
			overflow-y: hidden;
			flex-wrap: nowrap;
			padding-top: 3.2rem;
			padding-bottom: 3.2rem;
			border-bottom: 1px solid #C5C5C5;
			position: sticky;
			top: 0rem;
			background: #fff;
		}
		.faq-category-item{
			flex-shrink: 0;
		}
		.faq-category-item:not(:last-child){
			margin-right: 5.33rem;
		}
		.faq-category-des{
			font-size: 3.73333rem;
			letter-spacing: 0.00933rem;
			margin-top: 4.27rem;
		}
		.faq-content{
			font-size: 3.73333rem;
			letter-spacing: 0.00933rem;
		}
		.faq-content h2{
			font-size: 4.26667rem;
			letter-spacing: 0.05333rem;
		}
		.faq-content h2:not(:first-child){
			margin-top: 9.33rem;
		}
		.faq-content-list{
			margin-top: 5.33rem;
		}
		.faq-category-item.active{
			background: transparent;
			color: #E35C13;
		}

		.allToursPopularTOurSwiper{
			width: 91.73333rem;
			padding: 0 0 7.26667rem 0 !important;
			margin-top: 5.33rem;
		}
		.all-tours .tour-item-price, .all-tours .tourList-slide-info .tour-item-title, .all-tours .tour-info-list {
			width: 85.33333rem;
		}
		.allToursPopularTOurSwiper::before, .allToursPopularTOurSwiper::after{
			display: none;
		}
		.allToursPopularTour .section-title{
			width: 91.73333rem;
			display: none;
		}
		.allToursPopularTour .swiper-pagination-bullet{
			width: 2.13333rem;
			height: 2.13333rem;
			background: #D9D9D9;
			border-radius: 0px;
		}
		.allToursPopularTour .swiper-pagination-bullet.swiper-pagination-bullet-active{
			background: #E35C13;
		}
		.allToursPopularTour .aboutTextInfinite{
			display: block;
		}
		.aboutTextInfinite .swiper-slide {
			color: #C5C5C5;
			font-size: 9.86667rem;
			font-style: normal;
			font-weight: 900;
			line-height: 100%;
			letter-spacing: 0.18rem;
		}
		.mostPopularTour{
			display: block;
			margin-top: 16rem;
		}
		.mostPopularTour .tour-item-price, .mostPopularTour .tourList-slide-info .tour-item-title, .mostPopularTour .tour-info-list {
			width: 85.33333rem;
		}
		.mostPopularTour .tour-info-detail-item>span {
			color: #1D1D1D;
		}
		.mostPopularTour .swiper-pagination-bullet.swiper-pagination-bullet-active {
			background: #E35C13;
		}
		.mostPopularTour .swiper-pagination-bullet {
			width: 2.13333rem;
			height: 2.13333rem;
			background: #D9D9D9;
			border-radius: 0px;
		}
		.mostPopularTour{
			position: relative;
		}
		.mostPopularTour .tourList-slide-info-img-hover {
			width: 91.73333rem;
			height: calc(100% - 35.5rem);
			bottom: 20rem;
			left: 4.27rem;
		}
		.amazing-destination-item-picture>img {
			position: absolute;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			object-fit: cover;
			opacity: 1;
			transition: all 300ms;
		}
		.amazingDestinationSwiper {
			margin-top: 5.33rem;
			height: 102.13333rem;
			padding-bottom: 7.5rem;
		}
		.amazing-destination-item-info-destination {
			right: auto;
			left: 4.27rem;
			bottom: auto;
			top: 6.4rem;
			padding: 1.6rem;
			display: flex;
			align-items: center;
			position: absolute;
			background: #fff;
		}
		.amazing-destination-item-info-destination span {
			font-size: 3.2rem;
			letter-spacing: 0.016rem;
			margin-left: 1.07rem;
			display: inline-block;
			color: #262626;
			font-style: normal;
			font-weight: 800;
			line-height: 120%;
		}
		.amazingDestinationSwiper .swiper-slide>div:nth-child(3){
			width: 100%;
			position: static;
			z-index: 2;
		}
		.amazingDestinationSwiper .swiper-slide {
			padding-bottom: 6.4rem;
			display: flex;
			align-items: end;
			overflow: hidden;
		}
		.amazing-destination-item-info-2 {
			display: flex;
			width: 91.36%;
			margin: 0 auto;
			margin-top: 3.2rem;
		}
		.amazing-destination-item-info h3 {
			font-size: 4.26667rem;
			letter-spacing: 0.05333rem;
			color: white;
		}
		.amazing-destination-item-info-2>div>span {
			font-size: 3.73333rem;
			letter-spacing: 0.03733rem;
			color: #C5C5C5;
			margin-left: 2.13rem;
			font-style: normal;
			font-weight: 700;
			line-height: 120%;
		}
		.amazing-destination-item-info-2>div {
			display: flex;
			align-items: center;
		}
		.amazing-destination-item-overlay {
			position: absolute;
			bottom: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background: linear-gradient(180deg, rgba(0, 0, 0, 0.00) 0%, rgba(0, 0, 0, 0.15) 36.12%, #000 100%);
			transition: all 300ms;
		}
		.amazing-destination-item-info{
			width: 91.36%;
			margin: 0 auto;
			padding-bottom: 0.5rem;
		}
		.amazing-destinations-title{
			padding-left: 4.27rem;
		}
		.amazing-destinations{
			margin-top: 16rem;
		}
		.amazing-destination-item-info-2>div:not(:first-child) {
			margin-left: 9.6rem;
		}
		.amazingDestinationSwiper .swiper-slide::before {
			content: '';
			width: 0.26667rem;
			height: 67.13333rem;
			position: absolute;
			top: 6.4rem;
			left: 4.27rem;
			background: rgba(255, 255, 255, 0.40);
			z-index: 3;
		}
		.amazing-destinations .btn-global{
			min-width: 37.06667rem;
			min-height: 11.73333rem;
			padding: 2.66667rem 5.33333rem;
			background: #F96515;
			border: 0px;
			color: #fff;
			margin: 0 auto;
			margin-top: 5.33rem;
		}
		.faq-container{
			margin-bottom: 0;
		}
		.amazing-destinations {
			display: block;
			margin-bottom: 16rem;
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
	}
	.faq-category-list.fixed{
		position: fixed;
		width: 100vw;
		top: 4.75vw;
		left: 0;
		visibility: hidden;
		opacity: 0;
		transition: all 300ms;
	}
	.faq-category-list.fixed.active{
		visibility: visible;
		opacity: 1;
	}
	
	@media only screen and (max-width: 767px){
		.faq-category-list.fixed{
			display: none;
		}
	}
/* 	.faq-container-right{
		transition: all 300ms;
	}
	.faq-container-right.active{
		padding-top: 3rem
	} */
</style>
<div class="child-page-banner banner-trigger">
	<?php 
	$banner = get_field('banner');
	?>
	<div class="child-page-banner-overlay">
	</div>
	<div class="child-page-banner-container">
		<h1 class="child-page-banner-title">
			<?php echo $banner["heading"] ?>
		</h1>
		<p class="child-page-banner-description">
			<?php echo $banner["description"] ?>
		</p>
	</div>
</div>
<div class="breadcrumb">
	<div class="box-container">
		<span class="bread-crumb-text"><a href="/">Vietnam Motorbike Tour Expert</a></span>
		<span class="bread-crumb-link">/ FAQS</span>
	</div>
</div>
<div class="faq-container box-container">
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
							<img src="<?php the_post_thumbnail_url() ?>" alt="">
						</a>  
					</div>
					<div class="popular-tour-item-right">
						<h3> <a href="<?php the_permalink() ?>"> <?php the_title() ?> </a> </h3>
						<span>
							<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-1.svg" alt="">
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
						<a href="<?php the_permalink() ?>"> <img src="<?php the_post_thumbnail_url() ?>" alt=""> </a>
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
	<div class="faq-container-right">
		<?php 
		$category_content = get_field('category_content');
		?>
		<div class="faq-category-list main-faq">
			<?php 
			foreach($category_content["category_name"] as $category_name){
			?>
			<span class="faq-category-item"><?php echo $category_name["name"] ?></span>
			<?php }?>
		</div>
		<p class="faq-category-des"> <?php echo $category_content["subtitle"] ?></p>
		<div class="faq-content-list">
			<?php 
	foreach($category_content["content_description"] as $content_description){
			?>
			<div class="faq-content">
				<?php echo $content_description["text"] ?>
			</div>
			<?php }?>
		</div>
	</div>
</div>
<?php 
	$category_content = get_field('category_content');
	?>
	<div class="faq-category-list fixed">
		<?php 
		foreach($category_content["category_name"] as $category_name){
		?>
		<span class="faq-category-item"><?php echo $category_name["name"] ?></span>
		<?php }?>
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
		<div class="swiper-wrapper">
			<?php foreach (get_list_popular_tour() as $tour) : ?>
			<div class="swiper-slide all-tours-item">
				<div class="tourList-slide-info">
					<div class="tourList-slide-info-img">
						<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/Frame-12.png" alt="">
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
					<button class="book-tour-btn-g btn-global">
						<a href="/" target="_blank">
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
					<img src="<?php the_post_thumbnail_url() ?>" alt="">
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
						<div>
							<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/degree.svg">
							<span>27-32 degree</span>
						</div>   
						<div>
							<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/cloud-2.svg">
							<span>65 - 80 mm</span>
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
	<button class="btn-global">VIEW ALL</button>
</div>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/ScrollTrigger.min.js"></script>
<script>
	gsap.registerPlugin(ScrollTrigger);
	
	const faqCateList = document.querySelectorAll('.faq-category-list.main-faq .faq-category-item')
	const faqCateListFixed = document.querySelectorAll('.faq-category-list.fixed .faq-category-item')
	if(faqCateList[0]){
		faqCateList[0].classList.add('active')
		faqCateListFixed[0].classList.add('active')
	}
	const faqContentList = document.querySelectorAll('.faq-content')
	if(faqContentList[0]){
		faqContentList[0].classList.add('active')
	}
	faqCateList.forEach((item, index) => {
		item.addEventListener('click', () => {
			item.classList.add('active')
			faqCateListFixed[index].classList.add('active')
			faqContentList[index].classList.add('active')
			for(let i=0; i<faqContentList.length; i++){
				if(i!=index){
					faqContentList[i].classList.remove('active')
					faqCateList[i].classList.remove('active')
					faqCateListFixed[i].classList.remove('active')
				}
			}
		})
	})
	faqCateListFixed.forEach((item, index) => {
		item.addEventListener('click', () => {
			item.classList.add('active')
			faqCateList[index].classList.add('active')
			faqContentList[index].classList.add('active')
			for(let i=0; i<faqContentList.length; i++){
				if(i!=index){
					faqContentList[i].classList.remove('active')
					faqCateList[i].classList.remove('active')
					faqCateListFixed[i].classList.remove('active')
				}
			}
		})
	})

	var allTourPopularTourSwiper = new Swiper('.allToursPopularTOurSwiper', {
		navigation: {
			nextEl: ".swiper-button-next",
			prevEl: ".swiper-button-prev",
		},
		breakpoints: {
			240: {
				slidesPerView: 1,
				spaceBetween: 16,
				pagination: {
					el: ".swiper-pagination",
					clickable: true,
				},
			},
			768: {
				slidesPerView: 4,
				spaceBetween: 24,
			}
		}
	})

	var aboutTextInfinite = new Swiper(".aboutTextInfinite", {
		loop: true,
		allowTouchMove: false,
		speed: 12000,
		autoplay: {
			delay: 0,
		},
		breakpoints: {
			240: {
				slidesPerView: 0.7,
			},
			768: {
				slidesPerView: 1.2,
			}
		}
	});

	const tourItemBtn = document.querySelectorAll('.tour-item-btn>div')
	const tourItemHover = document.querySelectorAll('.tourList-slide-info-img-hover')
	const popularTourSlide = document.querySelectorAll('.all-tours-item')


	function myViewFunction(x) {
		if (x.matches) { // If media query matches
			let viewed = []
			tourItemBtn.forEach((item, index) => {
				viewed[index] = false
				item.addEventListener('click', () => {
					if(!viewed[index]){
						tourItemHover[index].style.visibility = 'visible'
						tourItemHover[index].style.opacity = '1'
						viewed[index] = true
					}
					else{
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
					popularTourSlide[index].style.zIndex = '2'
				})
				item.addEventListener('mouseleave', () => {
					tourItemHover[index].style.visibility = 'hidden'
					tourItemHover[index].style.opacity = '0'
					popularTourSlide[index].style.zIndex = '1'
				})
			})
			ScrollTrigger.create({
			  trigger: '.faq-category-list',
			  start: `start-=${window.innerWidth * 0.0475}vw`,
			  onEnter: (self) => {
				document.querySelector('.faq-category-list.fixed').classList.add('active')
			  },
			  onLeaveBack: (self) => {
				document.querySelector('.faq-category-list.fixed').classList.remove('active')
			  }
			}) 
		}
	}

	// Create a MediaQueryList object
	var x = window.matchMedia("(max-width: 767px)")

	// Call listener function at run time
	myViewFunction(x);

	// Attach listener function on state changes
	x.addEventListener("change", function() {
		myViewFunction(x);
	});

	var aDestinationSwiper = new Swiper(".amazingDestinationSwiper", {
		navigation: {
			nextEl: ".swiper-button-next",
			prevEl: ".swiper-button-prev",
		},
		pagination: {
			el: ".swiper-pagination",
			clickable: true,
		},
		breakpoints: {
			240: {
				slidesPerView: 1.1,
				spaceBetween: 16
			},
			768: {
				slidesPerView: 3,
				spaceBetween: 24
			}
		}
	});
</script>
<?php
get_footer();
?>