<?php
$destinations = $args['destinations'];
?>

<div class="swiper topDestinationSwiper ">
    <div class="swiper-wrapper">
        <?php foreach ($destinations as $destination) : ?>
            <?php
            global $post;
            $post = $destination;
                get_template_part('template-parts/content-amazing-destination_page'); ?>
        <?php endforeach; ?>
    </div>
    
<!--     <div class="swiper-pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal">
        <span class="swiper-pagination-bullet swiper-pagination-bullet-active" tabindex="0" role="button" aria-label="Go to slide 1" aria-current="true"></span><span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 2"></span><span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 3"></span><span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 4"></span>
    </div> -->
<!--     <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span> -->
</div>



<!-- <div class="swiper amazingDestinationSwiper swiper-initialized swiper-horizontal swiper-backface-hidden"> -->


<!-- </div> -->