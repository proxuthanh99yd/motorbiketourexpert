<?php

/**
 * Template Name: Destinations
 * Template Post Type: page
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */
// wp_enqueue_style('destinations', get_theme_file_uri() . '/assets/css/destinations.css');

get_header();
// $filter_destination = get_info_filter_destination();
?>

<style>
@keyframes mulShdSpin{0%,to{box-shadow:0-2.6em 0 0#f90,1.8em -1.8em 0 0 rgba(255,153,0,.2),2.5em 0 0 0 rgba(255,153,0,.2),1.75em 1.75em 0 0 rgba(255,153,0,.2),0 2.5em 0 0 rgba(255,153,0,.2),-1.8em 1.8em 0 0 rgba(255,153,0,.2),-2.6em 0 0 0 rgba(255,153,0,.5),-1.8em -1.8em 0 0 rgba(255,153,0,.7)}12.5%{box-shadow:0-2.6em 0 0 rgba(255,153,0,.7),1.8em -1.8em 0 0#f90,2.5em 0 0 0 rgba(255,153,0,.2),1.75em 1.75em 0 0 rgba(255,153,0,.2),0 2.5em 0 0 rgba(255,153,0,.2),-1.8em 1.8em 0 0 rgba(255,153,0,.2),-2.6em 0 0 0 rgba(255,153,0,.2),-1.8em -1.8em 0 0 rgba(255,153,0,.5)}25%{box-shadow:0-2.6em 0 0 rgba(255,153,0,.5),1.8em -1.8em 0 0 rgba(255,153,0,.7),2.5em 0 0 0#f90,1.75em 1.75em 0 0 rgba(255,153,0,.2),0 2.5em 0 0 rgba(255,153,0,.2),-1.8em 1.8em 0 0 rgba(255,153,0,.2),-2.6em 0 0 0 rgba(255,153,0,.2),-1.8em -1.8em 0 0 rgba(255,153,0,.2)}37.5%{box-shadow:0-2.6em 0 0 rgba(255,153,0,.2),1.8em -1.8em 0 0 rgba(255,153,0,.5),2.5em 0 0 0 rgba(255,153,0,.7),1.75em 1.75em 0 0#f90,0 2.5em 0 0 rgba(255,153,0,.2),-1.8em 1.8em 0 0 rgba(255,153,0,.2),-2.6em 0 0 0 rgba(255,153,0,.2),-1.8em -1.8em 0 0 rgba(255,153,0,.2)}50%{box-shadow:0-2.6em 0 0 rgba(255,153,0,.2),1.8em -1.8em 0 0 rgba(255,153,0,.2),2.5em 0 0 0 rgba(255,153,0,.5),1.75em 1.75em 0 0 rgba(255,153,0,.7),0 2.5em 0 0#f90,-1.8em 1.8em 0 0 rgba(255,153,0,.2),-2.6em 0 0 0 rgba(255,153,0,.2),-1.8em -1.8em 0 0 rgba(255,153,0,.2)}}.loader{position:absolute;z-index:12;display:none;top:0;left:0;width:100%;height:100%;background-color:rgba(255,255,255,.6);backdrop-filter:blur(2px)}.loading{font-size:10px;width:1em;height:1em;border-radius:50%;position:absolute;text-indent:-9999em;animation:mulShdSpin 1.1s infinite ease;transform:translateZ(0);top:50%;left:50%}.content-right>span:hover::after,.content-right>span:hover::before{display:flex;flex-shrink:0}.content-right>a:nth-child(2){top:7%;left:-1%}.content-right>a{border:1px solid #cbcbcb;background:#fff;padding:.26rem .79rem;color:#6a6a6a;font-size:.787rem;font-weight:800;line-height:120%;letter-spacing:.00394rem;display:flex;justify-content:center;align-items:center;width:fit-content;text-align:center;position:absolute;z-index:11;cursor:pointer}.content-right>a:nth-child(3){top:-1%;left:0}.content-right>a:nth-child(4){top:-1%;left:39%}.content-right>a:nth-child(5){top:17%;left:-7%}.content-right>a:nth-child(6){top:44%;left:48%}.content-right>a:nth-child(7){top:53%;left:28%}.content-right>a:nth-child(8){top:66%;left:10%}.content-right>a:nth-child(9){bottom:11%;left:43%}.content-right>a:nth-child(10){bottom:8%;left:-2%}.content-right>a:nth-child(11){top:32%;left:35%}.content-right>a:hover{color:#b1480f!important;border:3px solid #000!important}.content-right>a:nth-child(10)::after,.content-right>a:nth-child(2)::after,.content-right>a:nth-child(3)::after,.content-right>a:nth-child(5)::after,.content-right>a:nth-child(7)::after,.content-right>a:nth-child(8)::after{content:"";background:url(/wp-content/uploads/2024/01/Arrow_Left_MD.svg);width:.75rem;height:.75rem;background-size:cover;margin-left:.26rem;display:none}.content-right>a:nth-child(11)::before,.content-right>a:nth-child(4)::before,.content-right>a:nth-child(6)::before,.content-right>a:nth-child(9)::before{content:"";rotate:180deg;background:url(/wp-content/uploads/2024/01/Arrow_Left_MD.svg);width:.75rem;height:.75rem;background-size:cover;margin-right:.26rem;display:none}.content-right>a:hover::after,.content-right>a:hover::before{display:flex;flex-shrink:0}.destinations-container-left>div{position:sticky;top:6rem}.destinations-filter-item-box-text>div{display:flex;justify-content:center;align-items:center}.destinations-filter-item-box-text>div>svg{position:relative;top:.1rem}.destinations-filter-item-box-text>div>span{opacity:0;visibility:hidden;font-size:1.125rem;color:#828282;margin-right:.5rem}@media screen and (max-width:767px){.destinations-filter-item-box-text>div>span{font-size:3.2rem}}@media screen and (min-width:768px){.position-btn-mb{display:none!important}}#content-amazing div.text-center{transform:translatex(50%);position:relative;margin-bottom:0!important;margin-top:2rem!important}#content-amazing .nav-pagination>li>.current,#content-amazing .nav-pagination>li>a:hover,#content-amazing .nav-pagination>li>span:hover{background:#222;border-radius:unset!important;border:0!important}#content-amazing .nav-pagination>li>a{border-radius:unset!important;border:0!important}#content-amazing .next.page-numbers,#content-amazing .prev.page-numbers,.fz-pagination .next,.fz-pagination .prev{display:none!important}.fz-pagination{display:flex}.section-title{display:none}.fz-pagination .page-numbers{background:#fff;min-width:2.5rem;height:2.5rem;color:#222;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:.875rem;font-style:normal;font-weight:500;line-height:120%;letter-spacing:.00875rem;transition:all 500ms}.fz-pagination .page-numbers.current,.fz-pagination .page-numbers:hover{background:#222;color:#fff}.destinations-container{margin-top:2rem}.swiper.topDestinationSwiper,.top-destinations{width:100%;height:100%}.top-destinations-item-picture>a>img{position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;opacity:1;transition:all 300ms}@media only screen and (max-width:767px){.topDestinationSwiper{justify-content:center;align-items:center;display:flex;font-size:3.73333rem}#content-amazing div.text-center{display:none}.content-right>a{font-size:2.21813rem;padding:.78rem 2.33rem}.content-right>a:nth-child(5){left:0}.content-right>a:nth-child(3),.content-right>a:nth-child(4){top:0}.content-right>a:nth-child(8){left:20%}.content-right>a:nth-child(10)::after,.content-right>a:nth-child(11)::before,.content-right>a:nth-child(2)::after,.content-right>a:nth-child(3)::after,.content-right>a:nth-child(4)::before,.content-right>a:nth-child(5)::after,.content-right>a:nth-child(6)::before,.content-right>a:nth-child(7)::after,.content-right>a:nth-child(8)::after,.content-right>a:nth-child(9)::before{width:2.75rem;height:2.75rem}.fz-pagination .page-numbers{width:10.66667rem;min-height:10.66667rem;font-size:3.73333rem;letter-spacing:.03733rem}.section-title{display:block}.destinations-container{margin-top:4rem}}@media screen and (min-width:768px) and (max-width:1023px){.bread-crumb-link,.bread-crumb-text,.destinations-filter-item-title,.destinations-filter-sort>div{font-size:1.3rem}.content-right>a,.map-content>span:nth-child(12),.map-content>span:nth-child(13){font-size:.85rem}}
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
<?php echo do_shortcode('[ajax_filter_destination]');   ?>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<!-- <script src="<?php // echo get_theme_file_uri() . '/assets/js/destinations.js'; ?>"></script> -->
<script><?php wp_enqueue_script('destinations-js', get_stylesheet_directory_uri() . '/assets/js/destinations.js', array(), '1.0.6', true); ?></script>

<?php
get_footer();
?>