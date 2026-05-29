<?php
$destinations = $args['destinations'];
?>

<div class="swiper amazingDestinationSwiper">
    <?php if (!empty($destinations)) : ?>
    <div class="swiper-wrapper">
        <?php foreach ($destinations as $destination) : ?>
            <?php
            global $post;
            $post = $destination;
            setup_postdata($post); // Make sure to call setup_postdata() to set up the post data
            get_template_part('content-amazing-destination'); 
            wp_reset_postdata(); // Reset post data after each post
            ?>
        <?php endforeach; ?>
    </div>
	<?php else : ?>
		<p><?php _e('There are no posts yet', 'flatsome'); ?></p>
	<?php endif; ?>

    <div class="swiper-button-next">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
    </div>
    <div class="swiper-button-prev">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
    </div>
    <div class="swiper-pagination">
    </div>
	<div class="loader">
        <div class="loading"></div>
	</div>
</div>