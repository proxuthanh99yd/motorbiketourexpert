<div class="swiper-slide">
    <div id="hiddenElement" class="hover-most-popular">
        <p class="description-most-popular"> <?php echo esc_html(get_field('short_description')); ?> </p>
        <p class="title-most-popular"> Highlight: </p>
        <ul class="list-detail-most-popular">
			<?php
                            $highlights = get_field('highlight');
                            if ($highlights) {
                                foreach ($highlights as $tour) {
                            ?>
                            <span>
                                <?php echo ($tour['content']); ?>
                            </span>
                            <?php }
                            } else {
                                ?>
            <span>-Interact with diverse ethnic communities</span>
            <span>-Experience an exhilarating mix of on-road and off-road tracks with scenic
                view</span>
            <span>-Exploring the Majestic Ha Giang loop, a beautiful land rich in ethnic
                diversity</span>
            <span>-Discover some of the most beautiful and dangerous mountain passes in
                Vietnam</span>
            <span>-Experience the most beautiful and largest natural lake in Vietnam _ Ba Be
                lake</span>
			<?php
                            } ?>
        </ul>
        <p class="title-most-popular"> DESTINATIONS: </p>
        <div class="list-destination">
            <ol class="list-detail-most-popular">
                <?php
                $rows = get_field('destination');
                if ($rows) {
                    foreach ($rows as $row) { ?>
                <li><?php echo ($row['title']); ?> </li>
                <?php   }
                } ?>
            </ol>
        </div>
    </div>
    <div class="main-picture">

        <a href="<?php the_permalink(); ?>">
            <img loading="lazy" class="main-pic-img" src="<?php the_post_thumbnail_url() ?>" alt="">
        </a>
    </div>
    <div class="tour-info-description">
        <p>
            <?php echo esc_html(get_field('short_description')); ?>
        </p>
    </div>
    <div class="tour-info">
        <div class="tour-info-thumbs">
            <?php
            $images = get_field('gallery');
            if ($images) :
                foreach ($images as $image) :
            ?>
            <div>
                <img loading="lazy" data-lazyloaded="1" src="<?php echo $image; ?>" width="1600" height="757" class=""
                    alt="" decoding="async">
            </div>
            <?php endforeach;
            endif; ?>
        </div>
        <p class="tour-info-title"><a href="<?php the_permalink() ?>" target="_blank"><?php the_title() ?> </a></p>

        <?php
        $rows = get_field('tour_price');
        ?>
        <div class="tour-info-price"> From <span> $<?php if ($rows) {
                                                        echo $rows;
                                                    } else {
                                                        echo "1000";
                                                    } ?> USD </span> </div>
        <div class="tour-info-detail">
            <div class="tour-info-detail-item">
                <img loading="lazy" alt="icon"
                    src="/wp-content/uploads/2023/12/calendar_white.svg">
                <span> Duration:&nbsp; </span>
                <span> <?php echo esc_html(get_field('duration')); ?> </span>
            </div>
            <div class="tour-info-detail-item">
                <img loading="lazy" alt="icon"
                    src="/wp-content/uploads/2023/12/ROAD_white.svg">
                <span> Tour Level:&nbsp; </span>
                <span><?php echo esc_html(get_field('tour_level')); ?> </span>
            </div>
            <div class="tour-info-detail-item">
                <img loading="lazy" data-lazyloaded="1" alt="icon"
                    src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                    data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/location_white.svg"><noscript><img
                        loading="lazy"
                        src="/wp-content/uploads/2023/12/location_white.svg"></noscript>
                <span class="destinations"> Destinations:&nbsp;</span>
                <span class="destinations-content">
                    <?php echo esc_html(get_field('short_destination')); ?>
                </span>
                <button aria-label="View Destination" class="btn-open-destination">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M3.5868 13.7788C5.36623 15.5478 8.46953 17.9999 12.0002 17.9999C15.5308 17.9999 18.6335 15.5478 20.413 13.7788C20.8823 13.3123 21.1177 13.0782 21.2671 12.6201C21.3738 12.2933 21.3738 11.7067 21.2671 11.3799C21.1177 10.9218 20.8823 10.6877 20.413 10.2211C18.6335 8.45208 15.5308 6 12.0002 6C8.46953 6 5.36623 8.45208 3.5868 10.2211C3.11714 10.688 2.88229 10.9216 2.7328 11.3799C2.62618 11.7067 2.62618 12.2933 2.7328 12.6201C2.88229 13.0784 3.11714 13.3119 3.5868 13.7788Z"
                            stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path
                            d="M10 12C10 13.1046 10.8954 14 12 14C13.1046 14 14 13.1046 14 12C14 10.8954 13.1046 10 12 10C10.8954 10 10 10.8954 10 12Z"
                            stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </button>
                <div class="tour-destination-popup">
                    <p> Destinations </p>
<!--                     <img loading="lazy" data-lazyloaded="1"
                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                        data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-1000004094.svg"
                        alt=""><noscript><img loading="lazy"
                            src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-1000004094.svg"
                            alt="" /></noscript> -->
                    <ol>
                        <?php
                        $rows = get_field('destination');
                        if ($rows) {
                            foreach ($rows as $row) {
                        ?>
                        <li> <?php echo ($row['title']); ?> </li>
                        <?php }
                        } ?>
                    </ol>
                </div>
            </div>
        </div>
        <div class="tour-info-description pc">
            <p>
                <?php echo esc_html(get_field('short_description')); ?>
            </p>
        </div>
        <div class="tour-info-btn">
            <button 
                class="tour-btn-primary btn-global book-tour-by-item" data-slug="<?php echo $post->ID; ?>"> Book now </button>
            <a class="tour-btn-secondary btn-global" href="https://wa.me/0979884588" target="_blank" rel="nofollow">
                Call us
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                    <path
                        d="M6.83497 2.83815C6.63249 2.33193 6.14221 2 5.59701 2H3.76316C3.06554 2 2.5 2.5654 2.5 3.26302C2.5 9.19281 7.30719 14 13.237 14C13.9346 14 14.5 13.4344 14.5 12.7368L14.5003 10.9026C14.5003 10.3574 14.1685 9.86724 13.6622 9.66475L11.9046 8.96196C11.4499 8.78007 10.9322 8.86193 10.556 9.17546L10.1023 9.55378C9.57258 9.99526 8.79309 9.96015 8.30546 9.47252L7.02815 8.19404C6.54052 7.70641 6.50449 6.92756 6.94596 6.39779L7.32422 5.9442C7.63774 5.56797 7.72033 5.05011 7.53844 4.59539L6.83497 2.83815Z"
                        stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </a>
            <button class="button-detail-most-tour tour-btn-secondary btn-global">
                <a href="<?php the_permalink(); ?>">
                    Details
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M3.33331 8H12.6666M12.6666 8L8.66665 4M12.6666 8L8.66665 12" stroke="white"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </a>
            </button>
            <button type="button" class="tour-button-eye-mobile">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                    <path
                        d="M3.63845 12.7352C5.19545 14.2831 7.91084 16.4286 11.0002 16.4286C14.0895 16.4286 16.8043 14.2831 18.3614 12.7352C18.772 12.3269 18.978 12.1221 19.1088 11.7213C19.202 11.4353 19.202 10.9221 19.1088 10.6361C18.978 10.2353 18.772 10.0304 18.3613 9.62218C16.8043 8.07428 14.0895 5.92871 11.0002 5.92871C7.91084 5.92871 5.19545 8.07428 3.63845 9.62218C3.2275 10.0307 3.022 10.2352 2.8912 10.6361C2.79791 10.9221 2.79791 11.4353 2.8912 11.7213C3.022 12.1223 3.22749 12.3266 3.63845 12.7352Z"
                        stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path
                        d="M9.25 11.1787C9.25 12.1452 10.0335 12.9287 11 12.9287C11.9665 12.9287 12.75 12.1452 12.75 11.1787C12.75 10.2122 11.9665 9.42871 11 9.42871C10.0335 9.42871 9.25 10.2122 9.25 11.1787Z"
                        stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </button>
        </div>
    </div>
</div>