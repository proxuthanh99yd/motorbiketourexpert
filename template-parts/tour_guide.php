<div class="swiper-slide">
    <div class="tour-guide-picture">

        <img data-lazyloaded="1" src="<?php the_post_thumbnail_url() ?>" width="700" height="414" class="" alt="" decoding="async" data-sizes="(max-width: 700px) 100vw, 700px">
        <div class="tour-guide-popup">
            <p class="tour-guide-popup-header"> The hightlights </p>
            <p> <?php echo esc_html(get_field('description')); ?> </p>
        </div>
    </div>
    <div class="tour-guide-name"><a href="/our-tour-guide/">
            <p><?php the_title() ?></p>
        </a></div>
    <div class="tour-guide-year-experience">
        <img data-lazyloaded="1" alt="icon" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="/wp-content/uploads/2023/11/freedomicon.svg"><noscript><img alt="icon" src="/wp-content/uploads/2023/11/freedomicon.svg"></noscript>
        <span>Experience</span>
        <span><?php echo esc_html(get_field('exprience')); ?> years</span>
    </div>
</div>