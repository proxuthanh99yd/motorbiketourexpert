<?php

/**
 * Template Name: Gallery
 * Template Post Type: page
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */
// wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
// wp_enqueue_style('gallery', get_theme_file_uri() . '/assets/css/gallery.css');
get_header();
?>
<style>
	.letRideSwiper .tour-info-detail-item>span:nth-last-child(2){color:#454545;font-weight:400}.galleryDestinationSwiper .swiper-wrapper{flex-wrap:wrap}.galleryDestinationSwiper .swiper-slide{width:33%;height:calc(56% - 1px);cursor:pointer}.tour-item-btn>.book-tour-btn-g,.tour-item-btn>.book-tour-btn-g span,.tour-item-btn>button a>span{color:#fff}.galleryDestinationSwiperPopUp .swiper-pagination{font-size:1.4rem;color:#fff}.galleryDestinationSwiperPopUp{width:100vw;height:100vh}.galleryDestinationSwiperPopUp .swiper-slide img{width:100%;height:100%;object-fit:contain;background:#000}.galleryDestinationSwiperPopUp .swiper-button-next.btn-swiper-global{right:1rem}.galleryDestinationSwiperPopUp .swiper-button-prev.btn-swiper-global{left:1rem}.gallery-filter input{font-size:.875rem;height:3rem;outline:0;color:#a9a9a9}.gallery-filter>img{position:absolute;right:1.02rem;top:30%;width:1.25rem;height:1.25rem}datalist,option{background-color:#fff}.gallery-filter input,datalist{border:1px solid #c5c5c5;width:19.75rem;padding:.88rem}datalist{position:absolute;border-top:none;max-height:10rem;overflow-y:auto}option{color:#222;margin-bottom:1px;font-size:.875rem}#desGallery{min-width:19rem;padding:.8rem}.active,option:hover{background-color:#c5c5c5}.gallery-filter-list>li,option{cursor:pointer}.info-img-hover-main-highlight p{color:#f1f1f1;font-size:.875rem;font-weight:400;line-height:150%;letter-spacing:.00219rem;margin-bottom:.25rem}.gallery-filter-lists>input{outline:0;padding:.48rem .88rem}.gallery-filter-lists>input:hover{box-shadow:none}#popup-image-desItem,.closePopup{display:flex;justify-content:center;align-items:center}#popup-image-desItem{position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);width:100%;height:100vh;z-index:-1;visibility:hidden;background-color:rgba(0,0,0,.5);transition:all .5s;opacity:0}#popup-image-desItem.active{visibility:visible;z-index:99;opacity:1}#popup-image-desItem>img{width:70vw;height:75vh;transition:all .5s;object-fit:cover}.closePopup{width:4rem;background:#fff;height:4rem;cursor:pointer;position:absolute;top:0;right:0;z-index:1;border-bottom-left-radius:2rem;transition:all .3s}.closePopup:hover{background:#f96515}.closePopup:hover svg path{stroke:#fff}.closePopup svg{width:1.5rem;height:1.5rem}@media screen and (max-width:767px){.closePopup,.tour-item-btn>button a svg,.tour-item-btn>button a>span,.tour-item-btn>button span{display:none}#desGallery,.gallery-filter input{padding:3.73rem;height:13rem;font-size:3.73333rem}.gallery-filter>img{width:5.33333rem;height:5.33333rem;right:3.73rem}.gallery-filter input{width:100%;height:12.8rem}.let-ride-with-us .tour-item-btn>button:nth-child(2){background:#e35c13}.tour-item-btn>button a,option{font-size:3.73333rem}.info-img-hover-main-highlight p{font-size:3.7333rem;color:#262626}datalist{max-height:30rem;width:100%}.galleryDestinationSwiper{padding-bottom:8.5rem!important}.galleryDestinationSwiper .swiper-button-next,.galleryDestinationSwiper .swiper-button-prev{display:flex!important;width:5.8rem;height:5.8rem;top:100%}.swiper-button-next.btn-swiper-global svg,.swiper-button-prev.btn-swiper-global svg{width:2.5rem}.galleryDestinationSwiper .swiper-button-prev{left:38%}.galleryDestinationSwiper .swiper-button-next{right:38%}}
</style>
<div id="popup-image-desItem">
<!--     <img src="" alt="image"> -->
	<div class="swiper galleryDestinationSwiperPopUp">
            <div class="swiper-wrapper">
                <?php
				$rows = get_field('pictures');
				if ($rows) {
					foreach ($rows as $row) {
						foreach ($row['gallery_img'] as $picture) {
				?>
                <div class="swiper-slide" data-destination="<?php echo $row['picture_destination']; ?>">
                    <img src="<?php echo $picture ?>" alt="">
                    <div class="destination-name">
                        <a href="<?php echo $row['map_url']; ?>" target="_blank" rel="nofollow">
                            <img src="/wp-content/uploads/2024/01/ggmapDes-1.svg">
                            <span> <?php echo $row['picture_destination']; ?> </span>
                        </a>
                    </div>
                </div>
                <?php }
					}
				} ?>
            </div>
            <div class="swiper-button-next btn-swiper-global">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <div class="swiper-button-prev btn-swiper-global">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <div class="swiper-pagination swiper-pagination-fraction swiper-pagination-horizontal"></div>
		<div class='closePopup'>
		<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"> <path d="M21 21L12 12M12 12L3 3M12 12L21.0001 3M12 12L3 21.0001" stroke="#222" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </svg>
	</div>
        </div>
	
</div>
<div class="child-page-banner banner-trigger">

    <div class="child-page-banner-overlay">
    </div>
    <div class="child-page-banner-container">
        <h1 class="child-page-banner-title">
            Gallery
        </h1>
        <?php
		$rows = get_field('description');
		?>
        <p class="child-page-banner-description">
            <?php echo $rows ?>
        </p>
    </div>
</div>
<div class="breadcrumb">
    <div class="box-container">
        <span class="bread-crumb-text"><a href="/">Vietnam Motorbike Tour Expert</a></span>
        <span class="bread-crumb-link">/ Gallery</span>
    </div>
</div>
<div class="gallery-container">
    <div class="gallery-top box-container">
        <div class="galley-top-left">
            <img class="galley-top-left-icon"
                src="/wp-content/uploads/2024/05/bikeicon.svg">
            <span class="galley-top-left-title">Vietnam Motorbike Tour Photos</span>
            <div class="gallery-filter">
<!--                 <img src="/wp-content/uploads/2024/02/Chevron_Down.svg" /> -->
<!--                 <input type="text" autocomplete="off" role="combobox" list="desGallery" id="input" name="browsers"
                    placeholder="Choose a destination">
                <datalist id="desGallery" role="listbox">
						<?php
						$rows = get_field('pictures');
						if ($rows) {
							foreach ($rows as $row) {
						?>
						<option value="<?php echo $row['picture_destination'] ?>"><?php echo $row['picture_destination'] ?>
						</option>
						<?php }
						} ?>
                </datalist> -->
				
				<select id="desGallery" placeholder="Choose a destination">
					<option value="">Choose an option</option>
					<?php
						$rows = get_field('pictures');
						if ($rows) {
							foreach ($rows as $row) {
						?>
						<option value="<?php echo $row['picture_destination'] ?>"><?php echo $row['picture_destination'] ?>
						</option>
						<?php }
						} ?>
				  </select>
            </div>
        </div>
        <div class="gallery-top-right">
            <span class="gallery-top-right-title">See more photos and videos about Vietnam motorcycle Tours</span>
            <div class="gallery-social-list">
                <div class="gallery-social-item">
                    <a href="https://www.facebook.com/Motorbiketourexpert" target="_blank" rel="nofollow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="22" viewBox="0 0 13 22" fill="none">
                            <path
                                d="M3.74213 21.5H8.35938V12.647H12.5196L12.9766 8.24764H8.35938V6.02632C8.35938 5.4159 8.87615 4.92105 9.51367 4.92105H12.9766V0.5H9.51367C6.32608 0.5 3.74213 2.97422 3.74213 6.02632V8.24764H1.43354L0.976562 12.647H3.74213V21.5Z"
                                fill="white" />
                        </svg>
                    </a>
                </div>
                <div class="gallery-social-item">
                    <a href="https://www.youtube.com/channel/UCxGrzn9AyddodBeHfHDFuWw/videos" target="_blank"
                        rel="nofollow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="29" height="28" viewBox="0 0 29 28" fill="none">
                            <path
                                d="M14.9876 21.988H14.9643C14.892 21.988 7.65514 21.974 5.8293 21.4781C4.8253 21.2077 4.04121 20.4231 3.7713 19.419C3.44298 17.5668 3.28444 15.6883 3.29764 13.8073C3.28915 11.9231 3.452 10.0421 3.78414 8.18746C4.06146 7.18239 4.8421 6.39423 5.84447 6.10729C7.62014 5.64063 14.6575 5.64062 14.9561 5.64062H14.9806C15.0541 5.64062 22.3096 5.65462 24.1168 6.15046C25.1187 6.4223 25.9012 7.20524 26.1725 8.20729C26.5113 10.0664 26.6703 11.9538 26.6473 13.8435C26.6555 15.7253 26.4923 17.604 26.1596 19.4563C25.8863 20.4592 25.1017 21.242 24.0981 21.5131C22.3248 21.9833 15.2863 21.988 14.9876 21.988ZM12.6543 10.3131L12.6485 17.3131L18.7291 13.8131L12.6543 10.3131Z"
                                fill="white" />
                        </svg>
                    </a>
                </div>
                <div class="gallery-social-item">
                    <a href="https://www.instagram.com/accounts/login/?next=https%3A%2F%2Fwww.instagram.com%2Fmotorbike_tour_expert%2F"
                        target="_blank" rel="nofollow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="29" height="28" viewBox="0 0 29 28" fill="none">
                            <g clip-path="url(#clip0_2353_33916)">
                                <path
                                    d="M19.6406 4.47461H10.3073C7.72996 4.47461 5.64062 6.56395 5.64062 9.14128V18.4746C5.64062 21.0519 7.72996 23.1413 10.3073 23.1413H19.6406C22.218 23.1413 24.3073 21.0519 24.3073 18.4746V9.14128C24.3073 6.56395 22.218 4.47461 19.6406 4.47461Z"
                                    stroke="white" stroke-width="2.15385" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path
                                    d="M14.9766 17.3066C16.9096 17.3066 18.4766 15.7396 18.4766 13.8066C18.4766 11.8736 16.9096 10.3066 14.9766 10.3066C13.0436 10.3066 11.4766 11.8736 11.4766 13.8066C11.4766 15.7396 13.0436 17.3066 14.9766 17.3066Z"
                                    stroke="white" stroke-width="2.15385" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path d="M20.2266 8.55664V8.55764" stroke="white" stroke-width="2.15385"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                                <clipPath id="clip0_2353_33916">
                                    <rect width="28" height="28" fill="white" transform="translate(0.976562)" />
                                </clipPath>
                            </defs>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="gallery-bottom-slide">
        <div class="swiper galleryDestinationSwiper">
            <div class="swiper-wrapper">
                <?php
				$rows = get_field('pictures');
				if ($rows) {
					foreach ($rows as $row) {
						foreach ($row['gallery_img'] as $picture) {
				?>
                <div class="swiper-slide" data-destination="<?php echo $row['picture_destination']; ?>">
                    <img class="nolazy"  src="<?php echo $picture ?>" alt="">
                    <div class="destination-name">
                        <a href="<?php echo $row['map_url']; ?>" target="_blank" rel="nofollow">
                            <img src="/wp-content/uploads/2024/01/ggmapDes-1.svg">
                            <span> <?php echo $row['picture_destination']; ?> </span>
                        </a>
                    </div>
                </div>
                <?php }
					}
				} ?>
            </div>
            <div class="swiper-button-next btn-swiper-global">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <div class="swiper-button-prev btn-swiper-global">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <div class="swiper-pagination"></div>
        </div>
        <div class="gallery-slide-hidden">
            <?php
			$rows = get_field('pictures');
			if ($rows) {
				foreach ($rows as $row) {
					foreach ($row['gallery_img'] as $picture) {
			?>
            <div class="swiper-slide" data-destination="<?php echo $row['picture_destination']; ?>">
                <img class="nolazy" src="<?php echo $picture ?>" alt="">
                <div class="destination-name">
                    <a href="<?php echo $row['map_url']; ?>" target="_blank" rel="nofollow">
                        <img src="/wp-content/uploads/2024/01/ggmapDes-1.svg">
                        <span> <?php echo $row['picture_destination']; ?> </span>
                    </a>
                </div>
            </div>
            <?php }
				}
			} ?>
        </div>
    </div>
</div>
<div class="let-ride-with-us">
    <h2 class="section-title box-container"> LET'S RIDE WITH US </h2>
    <div class="let-ride-with-us-slide">
        <div class="swiper letRideSwiper">
            <div class="swiper-wrapper">
                <?php echo do_shortcode("[let_ride_with_us_tour]"); ?>
            </div>
            <div class="swiper-button-next btn-swiper-global">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <div class="swiper-button-prev btn-swiper-global">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <div class="swiper-pagination"></div>
        </div>
        <div class="slide-item-hover">
            <?php echo do_shortcode("[let_ride_with_us_tour_hover]"); ?>
        </div>
    </div>
</div>
<!-- <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/ScrollTrigger.min.js"></script>
<script>

</script>
<?php
get_footer();
?>