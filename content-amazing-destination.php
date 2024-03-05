<?php
$lng = get_field('lng');
$lat = get_field('lat');
// $weater = get_weather_data($lat, $lng);
// // $max_temp = $weater['temp_max'];
// $min_temp = $weater['temp_min'];

// $rain_max = $weater['rain'] ?? "0";
?>

<div class="swiper-slide">
    <div class="amazing-destination-item-picture">
        <a href="<?php the_permalink() ?>">
            <img loading="lazy" data-lazyloaded="1" src="<?php the_post_thumbnail_url(); ?>" alt="" class="amazing-destination-item-main-picture">
        </a>
    </div>
    <div class="amazing-destination-item-overlay">
        <a href="<?php the_permalink() ?>">
        </a>
    </div>
    <div>
        <div class="amazing-destination-item-info">
            <p> <a href="<?php the_permalink() ?>" target="_blank"> <?php the_title() ?> </a> </p>
            <div class="amazing-destination-item-info-destination">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <path d="M2.91666 5.78833C2.91666 8.61856 5.3926 10.959 6.48852 11.8564C6.64536 11.9848 6.72472 12.0498 6.84174 12.0827C6.93285 12.1084 7.06695 12.1084 7.15807 12.0827C7.27531 12.0497 7.35411 11.9854 7.51155 11.8565C8.60746 10.9591 11.0833 8.61882 11.0833 5.78859C11.0833 4.71752 10.6531 3.6902 9.88732 2.93284C9.12155 2.17548 8.083 1.75 7.00004 1.75C5.91707 1.75 4.87841 2.17554 4.11264 2.9329C3.34686 3.69026 2.91666 4.71726 2.91666 5.78833Z" stroke="#262626" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M5.83332 5.25C5.83332 5.89433 6.35566 6.41667 6.99999 6.41667C7.64432 6.41667 8.16666 5.89433 8.16666 5.25C8.16666 4.60567 7.64432 4.08333 6.99999 4.08333C6.35566 4.08333 5.83332 4.60567 5.83332 5.25Z" stroke="#262626" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <span><?php echo esc_html(get_field('address')); ?></span>
            </div>
        </div>
        <div class="amazing-destination-item-info-2">
            <div>
                <img loading="lazy" data-lazyloaded="1" alt="icon" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="/wp-content/uploads/2023/11/degree.svg">
<!--                 <span><?php echo $max_temp ?>-<?php echo $min_temp ?> degree</span> -->
                </div>
            <div>
                <img loading="lazy" data-lazyloaded="1" alt="icon" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="/wp-content/uploads/2023/11/cloud-2.svg">
<!-- 				<span><?php echo $rain_max ?> mm</span> -->
            </div>
        </div>
    </div>
    <div class="tour-info-thumbs">
        <?php
        $item = get_field('gallery');
        if ($item) {
            foreach ($item as $image) {
        ?>
                <div>
                    <img loading="lazy" data-lazyloaded="1" src="<?php echo $image; ?>" width="700" height="467" class="entered litespeed-loaded" alt="" decoding="async" data-sizes="(max-width: 700px) 100vw, 700px" data-ll-status="loaded" sizes="(max-width: 700px) 100vw, 700px">
                </div>
        <?php }
        } ?>
    </div>
    <div class="amazing-destination-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
    </div>
</div>