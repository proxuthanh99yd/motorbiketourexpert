<div class="tourList-slide-info-img-hover">
    <img data-src="<?php the_post_thumbnail_url() ?>" alt="" class="info-img-hover-bg">
    <div class="info-img-hover-header">
        <p class="info-img-hover-header-title">
            <?php the_title() ?>
        <div class="info-img-hover-header-price">
            <span>From</span>
            <?php
            $rows = get_field('tour_price');
            ?>
            <span> $<?php echo $rows ? $rows : '1000'; ?> USD </span>
        </div>
    </div>
    <div class="info-img-hover-sub">
        <div class="info-img-hover-sub-item">
            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-12.svg" alt="">
            <span>Duration:</span>
            <span> <?php if (get_field('duration')) {
                        echo esc_html(get_field('duration'));
                    } ?> </span>
        </div>
        <div class="info-img-hover-sub-item">
            <img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/ROAD-1.svg" alt="">
            <span> Tour Level:&nbsp; </span>
            <?php $level = wp_get_object_terms($post->ID, 'tour_level', array('fields' => 'names')); ?>
            <span>
                <?php echo ($level[0]) ?>
            </span>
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