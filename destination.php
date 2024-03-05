<?php

/**
 * Template Name: Destinations
 * Template Post Type: page
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */
wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
wp_enqueue_style('destinations', get_theme_file_uri() . '/assets/css/destinations.css');
get_header();
// $filter_destination = get_info_filter_destination();
?>

<style>
	.content-right > span:hover::after, .content-right > span:hover::before{
		display: flex;
		flex-shrink: 0;
	}
	
	
	.content-right > a:nth-child(2){
		top: 7%;
		left: -1%;
	}
	.content-right > a{
		border: 1px solid #CBCBCB;
		background: #FFF;
		padding: 0.26rem 0.79rem;
		color: #6A6A6A;
		font-size: 0.787rem;
		font-weight: 800;
		line-height: 120%;
		letter-spacing: 0.00394rem;
		display: flex;
		justify-content: center;
		align-items: center;
		width: fit-content;
		text-align: center;
		position: absolute;
		z-index: 11;
		cursor: pointer;
	}
	.content-right > a:nth-child(3){
		top: -1%;
		left: 0%;
	}
	 .content-right > a:nth-child(4) {
		top: -1%;
		left: 39%;
	}
	.content-right > a:nth-child(5) {
		top: 17%;
		left: -7%;
	}
	.content-right > a:nth-child(6) {
		top: 44%;
		left: 48%;
	}
	.content-right > a:nth-child(7) {
		top: 53%;
		left: 28%;
	}
	.content-right > a:nth-child(8) {
		top: 66%;
		left: 10%;
	}
	.content-right > a:nth-child(9) {
		bottom: 11%;
		left: 43%;
	}
	.content-right > a:nth-child(10) {
		bottom: 8%;
		left: -2%;
	}
	.content-right > a:nth-child(11) {
		top: 32%;
		left: 35%;
	}
	.content-right > a:hover{
		color: #b1480f !important;
		border: 3px solid #000 !important;
	}
		.content-right > a:nth-child(2)::after, .content-right > a:nth-child(3)::after, .content-right > a:nth-child(5)::after, .content-right > a:nth-child(7)::after, .content-right > a:nth-child(8)::after, .content-right > a:nth-child(10)::after {
		content: "";
		background: url(https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/Arrow_Left_MD.svg);
		width: 0.75rem;
		height: 0.75rem;
		background-size: cover;
		margin-left: 0.26rem;
		display: none;
	}
	.content-right > a:nth-child(4)::before, .content-right > a:nth-child(6)::before, .content-right > a:nth-child(9)::before, .content-right > a:nth-child(11)::before{
		content: "";
		rotate: 180deg;
		background: url(https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/Arrow_Left_MD.svg);
		width: 0.75rem;
		height: 0.75rem;
		background-size: cover;
		margin-right: 0.26rem;
		display: none;
	}
	.content-right > a:hover::after, .content-right > a:hover::before {
		display: flex;
		flex-shrink: 0;
	}
	.destinations-container-left > div {
		position: sticky;
		top: 6rem;
	}
	
	
.destinations-filter-item-box-text>div {
    display: flex;
    justify-content: center;
    align-items: center;
}
	.destinations-filter-item-box-text>div > svg {
		position: relative;
		top: 0.1rem;
	}
.destinations-filter-item-box-text>div>span {
    opacity: 0;
    visibility: hidden;
	font-size: 1.125rem;
    color: #828282;
	margin-right: 0.5rem;
}
@media screen and (max-width: 767px){
		.destinations-filter-item-box-text>div>span{
			font-size: 3.2rem;
		}	
}
	@media screen and (min-width: 768px){
		.position-btn-mb{
			display: none !important;
		}
	}
#content-amazing div.text-center {
    transform: translatex(50%);
    position: relative;
    margin-bottom: 0 !important;
    margin-top: 2rem !important;
}

#content-amazing .nav-pagination>li>.current,
#content-amazing .nav-pagination>li>a:hover,
#content-amazing .nav-pagination>li>span:hover {
    background: #222;
    border-radius: unset !important;
    border: none !important;
}

#content-amazing .nav-pagination>li>a {
    border-radius: unset !important;
    border: none !important;
}

#content-amazing .next.page-numbers,
#content-amazing .prev.page-numbers {
    display: none !important;
}

.fz-pagination {
    display: flex;
}

.fz-pagination .prev,
.fz-pagination .next {
    display: none !important;
}

.section-title {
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

.fz-pagination .page-numbers:hover,
.fz-pagination .page-numbers.current {
    background: #222;
    color: #fff;
}

.destinations-container {
    margin-top: 2rem;
}

.top-destinations-item-picture>a>img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 1;
    transition: all 300ms;
}

.swiper.topDestinationSwiper {
    /* 		pointer-events: none; */
}

.top-destinations-item-overlay {
    /* 		pointer-events: none; */
    /* 		z-index: -1; */
}

@media only screen and (max-width: 767px) {
    #content-amazing div.text-center {
        display: none;
    }
	.content-right > a{
		font-size: 2.21813rem;
		padding: 0.78rem 2.33rem;
	}
	.content-right > a:nth-child(5){
		left:0
	}
	.content-right > a:nth-child(3),
	.content-right > a:nth-child(4){
		top: 0;
	}
	.content-right > a:nth-child(8){
		left: 20%;
	}
	.content-right > a:nth-child(2)::after, .content-right > a:nth-child(3)::after, .content-right > a:nth-child(5)::after, .content-right > a:nth-child(7)::after, .content-right > a:nth-child(8)::after, .content-right > a:nth-child(10)::after,
	.content-right > a:nth-child(4)::before, .content-right > a:nth-child(6)::before, .content-right > a:nth-child(9)::before, .content-right > a:nth-child(11)::before{
		width: 2.75rem;
		height: 2.75rem;
	}
    .fz-pagination .page-numbers {
        width: 10.66667rem;
        min-height: 10.66667rem;
        font-size: 3.73333rem;
        letter-spacing: 0.03733rem;
    }

    .section-title {
        display: block;
    }

    .destinations-container {
        margin-top: 4rem;
    }
}
	
	@media screen and (min-width: 768px) and (max-width: 1023px){
		.bread-crumb-text,
		.bread-crumb-link,
		.destinations-filter-item-title,
		.destinations-filter-sort > div{
			font-size: 1.3rem;
		}
		
		.content-right > a,
		.map-content > span:nth-child(12),
		.map-content > span:nth-child(13){
			font-size: 0.85rem;
		}
	}
</style>
<div class="child-page-banner banner-trigger">
    <div class="child-page-banner-overlay">
    </div>
    <div class="child-page-banner-container">
        <h2 class="child-page-banner-title">
            Destinations
        </h2>
        <p class="child-page-banner-description">
            This is where you can find detailed answers to commonly asked questions about our products, services, and
            information related to our tours
        </p>
    </div>
</div>
<div class="breadcrumb">
    <div class="box-container">
        <span class="bread-crumb-text"><a href="/">Vietnam Motorbike Tour Expert</a></span>
        <span class="bread-crumb-link">/ Destinations</span>
    </div>
</div>
<?php echo do_shortcode('[ajax_filter_destination]');   ?>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?php echo get_theme_file_uri() . '/assets/js/destinations.js'; ?>"></script>

<?php
get_footer();
?>