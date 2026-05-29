<?php
$tours = $args['tours'];
global $monthParam;
global $yearParam;
echo "<script>console.log('tours', " . json_encode($tours) . ");</script>";
?>
<div class="swiper tourToJoinSwiper swiper-initialized swiper-horizontal swiper-backface-hidde a">
    <div class="swiper-wrapper" aria-live="polite">
        <?php foreach ($tours as $tour) :
            global $post;
            $post = $tour;
            echo get_template_part('content-tour-guide3');
        endforeach; ?>
        <?php
        //         if (!$tours) {
        //             echo "<p>There is no Tour this month</p>";
        //         }
        ?>
    </div>
    <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide"
        aria-controls="swiper-wrapper-d2ad36fb3c968cbf" aria-disabled="false">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round"></path>
        </svg>
    </div>
    <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button" aria-label="Previous slide"
        aria-controls="swiper-wrapper-d2ad36fb3c968cbf" aria-disabled="true">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round"></path>
        </svg>
    </div>
    <div class="loader">
        <div class="loading"></div>
    </div>
</div>

<div class="tourList-swiper-info">
    <?php foreach ($tours as $tour) :
        global $post;
        $post = $tour;
        echo get_template_part('template-parts/item_hover');
    endforeach; ?>
</div>