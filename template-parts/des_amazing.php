<?php
$lng = get_field('lng');
$lat = get_field('lat');
// $weater = get_weather_data($lat, $lng);
// $max_temp = $weater['temp_max'];
// $min_temp = $weater['temp_min'];

// $rain_max = $weater['rain'] ?? "0";
// 
?>
<div class="swiper-slide">
    <div class="top-destinations-item-picture">

        <img data-lazyloaded="1" src="<?php the_post_thumbnail_url() ?>" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Frame-3-scaled.jpg" alt="" class="top-destinations-item-main-picture entered litespeed-loaded" data-ll-status="loaded"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Frame-3-scaled.jpg" alt="" class="top-destinations-item-main-picture" /></noscript>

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
            <div>
                <img data-lazyloaded="1" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/degree.svg" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/degree.svg" data-ll-status="loaded" class="entered litespeed-loaded"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/degree.svg"></noscript>
                <!-- <span><?php echo $max_temp ?>-<?php echo $min_temp ?> degree</span> -->
            </div>
            <div>
                <img data-lazyloaded="1" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/cloud-2.svg" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/cloud-2.svg" data-ll-status="loaded" class="entered litespeed-loaded"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/cloud-2.svg"></noscript>
                <!-- <span><?php echo $rain_max ?> mm</span> -->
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
        <?php
        $item = get_field('gallery');
        if ($item) {
            foreach ($item as $image) {
        ?>
                <div>
                    <img data-lazyloaded="1" src="<?php echo $image; ?>" width="700" height="467" class="entered litespeed-loaded" alt="" decoding="async" data-sizes="(max-width: 700px) 100vw, 700px" data-ll-status="loaded" sizes="(max-width: 700px) 100vw, 700px">
                </div>
        <?php }
        } ?>

    </div>
    <div class="top-destinations-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
    </div>
</div>