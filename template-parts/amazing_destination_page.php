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
</div>
