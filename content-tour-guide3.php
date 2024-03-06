<div class="swiper-slide">
    <div class="tourList-slide-info">
        <div class="tourList-slide-info-img">
            <a href="<?php the_permalink() ?>">
                <?php the_post_thumbnail() ?>
            </a>
            <?php $tourTime = esc_html(get_field('time'));
            if($tourTime){ ?>
            <div class="tourList-slide-info-date">
                <div class="tourlist-date">
                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewBox="0 0 21 20" fill="none">
                        <path d="M3.83301 6.66602H17.1663M3.83301 6.66602V13.9995C3.83301 14.9329 3.83301 15.3994 4.01466 15.7559C4.17445 16.0695 4.42924 16.3248 4.74284 16.4845C5.09901 16.666 5.5655 16.666 6.4971 16.666H14.5023C15.4338 16.666 15.8997 16.666 16.2558 16.4845C16.5694 16.3248 16.8251 16.0695 16.9849 15.7559C17.1663 15.3997 17.1663 14.9339 17.1663 14.0023V6.66602M3.83301 6.66602V5.99951C3.83301 5.06609 3.83301 4.59903 4.01466 4.24251C4.17445 3.92891 4.42924 3.67413 4.74284 3.51434C5.09936 3.33268 5.56642 3.33268 6.49984 3.33268H7.16634M17.1663 6.66602V5.99677C17.1663 5.06518 17.1663 4.59868 16.9849 4.24251C16.8251 3.92891 16.5694 3.67413 16.2558 3.51434C15.8993 3.33268 15.4333 3.33268 14.4998 3.33268H13.833M13.833 1.66602V3.33268M13.833 3.33268H7.16634M7.16634 1.66602V3.33268" stroke="#262626" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <span><?php echo $tourTime ?></span>
                </div>
            </div>
            <?php }?>
        </div>
        <?php
        $rows = get_field('tour_price');
        ?>
        <div class="tour-item-price"> From <span> $<?php echo $rows ? $rows : '1000' ?> USD </span> </div>
        <h3 class="tour-item-title"> <a href="<?php the_permalink() ?>"> <?php the_title() ?> </a> </h3>
        <div class="tour-info-list">
            <div class="tour-info-detail-item">
                <img data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-1.svg"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-1.svg"></noscript>
                <span> Duration:&nbsp; </span>
                <span> <?php echo esc_html(get_field('duration')); ?> </span>
            </div>
            <div class="tour-info-detail-item">
                <img data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Component-147.svg"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Component-147.svg"></noscript>
                <span> Destinations:&nbsp; </span>
                <span>
                    <?php echo esc_html(get_field('short_destination')); ?>
                </span>
            </div>
            <div class="tour-info-detail-item">
                <img data-lazyloaded="1" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/ROAD.svg"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/ROAD.svg"></noscript>
                <span> Tour Level:&nbsp; </span>
                <?php $level = wp_get_object_terms($post->ID, 'tour_level', array('fields' => 'names')); ?>
                <span>
                    <?php echo ($level[0]) ?>
                </span>
            </div>
        </div>
        <div class="tourList-slide-info-img-hover-mb">
            <div class="tourList-slide-info-img-hover-mb-con">
                <div class="tourList-slide-info-img-hover-mb-sub-con">
                    <div class="info-img-hover-main">
                        <div class="info-img-hover-main-highlight">
                            <div>HIGHLIGHT</div>
                            <span>-Experienced English-speaking tour guides (+ mechanic)</span>
                            <span>-Quality Honda XR150L/CRF250L/CRF300L or other bikes with all
                                fuel</span>
                            <span>-All meals on tour (All breakfasts, lunches, and dinners with
                                local Vietnamese food)</span>
                            <span>-All accommodation on tour (twin share room in a hotel or stay at
                                a homestay as mentioned in itinerary)</span>
                            <span>-Boat rides on lakes or crossing rivers as mentioned in the
                                itinerary</span>
                        </div>
                        <div class="info-img-hover-main-destination">
                            <div>DESTINATIONS:</div>
                            <ol>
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
                </div>
            </div>
        </div>
    </div>
    <div class="tour-item-btn">
        <button class="btn-global">
            <a href="https://motorbiketourexpert.com/motorbike-tours-vietnam/northwest-loop-motorbike-tour-vietnam-6-days/">
                <?php echo esc_html(get_field('number_slot')); ?> SLOT LEFT
            </a>
        </button>
        <div>
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                <path d="M3.63845 12.5565C5.19545 14.1044 7.91084 16.2499 11.0002 16.2499C14.0895 16.2499 16.8043 14.1044 18.3614 12.5565C18.772 12.1482 18.978 11.9434 19.1088 11.5426C19.202 11.2566 19.202 10.7434 19.1088 10.4574C18.978 10.0566 18.772 9.85174 18.3613 9.44347C16.8043 7.89557 14.0895 5.75 11.0002 5.75C7.91084 5.75 5.19545 7.89557 3.63845 9.44347C3.2275 9.85202 3.022 10.0564 2.8912 10.4574C2.79791 10.7434 2.79791 11.2566 2.8912 11.5426C3.022 11.9436 3.22749 12.1479 3.63845 12.5565Z" stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M9.25 11C9.25 11.9665 10.0335 12.75 11 12.75C11.9665 12.75 12.75 11.9665 12.75 11C12.75 10.0335 11.9665 9.25 11 9.25C10.0335 9.25 9.25 10.0335 9.25 11Z" stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </div>
    </div>
</div>