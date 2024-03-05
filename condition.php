<?php

/**
 * Template Name: Term & Conditions
 * Template Post Type: page
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */
wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
wp_enqueue_style('term', get_theme_file_uri() . '/assets/css/term.css');
get_header();
?>

<?php 
	$banner = get_field('banner');
	?>
<div class="child-page-banner banner-trigger" style="background-image: url(<?php echo($banner['bg_img']);?>)">
	
    <div class="child-page-banner-overlay">
    </div>
    <div class="child-page-banner-container">
        <h1 class="child-page-banner-title">
            <?php echo($banner['title_heading']);?>
        </h1>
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
		<span class="bread-crumb-text"><a href="/"><?php echo($breadcrumb['breadcrumb_page']);?></a></span>
        <span class="bread-crumb-link"><?php echo($breadcrumb['breadcrumb_current_page']);?></span>
    </div>
</div>
<div class="term-conditions-container">
	<?php 
	$terms_conditions = get_field('terms_conditions');
	?>
	<?php 
	foreach($terms_conditions["content"] as $content){
	?>
	<div class="term-conditions-item">
		<div class="term-conditions-item-title">
			<img src="<?php echo esc_url($content['icon_image']); ?>" alt="">
			<h3><?php echo $content["heading"]; ?></h3>
		</div>
		<div class="term-conditions-item-content">
			<div class="term-conditions-item-content-column1">
				<?php echo $content["box_content_1"]; ?>
			</div>
			<div class="term-conditions-item-content-column2">
				<?php echo $content["box_content_2"]; ?>
			</div>
		</div>
	</div>
	<?php }?>
	
</div>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/ScrollTrigger.min.js"></script>
<?php
get_footer();
?>