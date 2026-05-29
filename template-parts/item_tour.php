<div class="all-tours-item">
    <div class="tourList-slide-info">
        <div class="tourList-slide-info-img">
            <a href="<?php the_permalink() ?>">
                <img src="<?php the_post_thumbnail_url() ?>" alt="">
            </a>
        </div>
        <?php
        $rows = get_field('tour_price');
        ?>
        <div class="tour-item-price"> From <span> USD </span> </div>
        <h3 class="tour-item-title"> <a href="<?php the_permalink() ?>"> <?php the_title() ?></a> </h3>
        <div class="tour-info-list">
            <div class="tour-info-detail-item">
                <img src="/wp-content/uploads/2024/05/Group-1.svg">
                <span> Duration: </span>
                <span> <?php if (get_field('duration')) {
                            echo esc_html(get_field('duration'));
                        } ?></span>
            </div>
            <div class="tour-info-detail-item">
                <img src="/wp-content/uploads/2024/05/Component-147.svg">

                <span> Destinations: </span>
                <span>

                    <?php echo esc_html(get_field('short_destination')); ?>
                </span>
            </div>
            <div class="tour-info-detail-item">
                <img src="/wp-content/uploads/2024/05/ROAD.svg">
                <span> Tour Level:&nbsp; </span>
                <?php $level = wp_get_object_terms($post->ID, 'tour_level', array('fields' => 'names')); ?>
                <span>
                    <?php echo ($level[0]) ?>
                </span>
            </div>
        </div>

    </div>
    <div class="tour-item-btn">
        <button class="book-tour-btn-g btn-global book-tour-by-item" data-slug="<?php echo $post->ID; ?>">
            <a href="javascript:void(0)">
                Book now
            </a>
        </button>
        <button class="details-btn btn-global">
            <a href="/tour/<?= $tour->post_name; ?>">
                Details
            </a>
        </button>

        <div>
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                <path d="M3.63845 12.5565C5.19545 14.1044 7.91084 16.2499 11.0002 16.2499C14.0895 16.2499 16.8043 14.1044 18.3614 12.5565C18.772 12.1482 18.978 11.9434 19.1088 11.5426C19.202 11.2566 19.202 10.7434 19.1088 10.4574C18.978 10.0566 18.772 9.85174 18.3613 9.44347C16.8043 7.89557 14.0895 5.75 11.0002 5.75C7.91084 5.75 5.19545 7.89557 3.63845 9.44347C3.2275 9.85202 3.022 10.0564 2.8912 10.4574C2.79791 10.7434 2.79791 11.2566 2.8912 11.5426C3.022 11.9436 3.22749 12.1479 3.63845 12.5565Z" stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M9.25 11C9.25 11.9665 10.0335 12.75 11 12.75C11.9665 12.75 12.75 11.9665 12.75 11C12.75 10.0335 11.9665 9.25 11 9.25C10.0335 9.25 9.25 10.0335 9.25 11Z" stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
    </div>
    <div class="tourList-slide-info-img-hover">
        <img data-src="/wp-content/uploads/2024/05/bg.webp" alt="" class="info-img-hover-bg"><noscript><img src="/wp-content/uploads/2024/05/bg.webp" alt="" class="info-img-hover-bg" /></noscript>
        <div class="info-img-hover-header">
            <p class="info-img-hover-header-title">
                <?= $tour->post_title  ?> </p>
            <div class="info-img-hover-header-price">
                <span>From</span>
                <span> USD</span>
            </div>
        </div>
        <div class="info-img-hover-sub">
            <div class="info-img-hover-sub-item">
                <img src="/wp-content/uploads/2024/05/Group-12.svg" alt="">
                <span>Duration:</span>
                <span> Nights </span>
            </div>
            <div class="info-img-hover-sub-item">
                <img src="/wp-content/uploads/2024/05/ROAD-1.svg" alt="">
                <span>Tour level:</span>
                <span><?php if($level){echo ($level[0]);}else{echo("Chill Level Tours");} ?></span>
            </div>
        </div>
        <div class="info-img-hover-main">
            <div class="info-img-hover-main-highlight">
                <div>HIGHLIGHT</div>
            <?php
            $highlights = get_field('highlight');
            if ($highlights) {
                foreach ($highlights as $tour) {
            ?>
                    <p>
                        <?php echo ($tour['content']); ?>
                    </p>
                <?php }
            } else {
                ?>
                <p>- Off the beaten track</p>
                <p>- Motobike tour with local driver</p>
                <p>- Meeting more friend long life</p>
                <p>- Try Vietnam cuisine</p>
                <p>- Meditation/ swimming on waterfall</p>
                <p>- Family Dinner and more</p>
            <?php
            } ?>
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