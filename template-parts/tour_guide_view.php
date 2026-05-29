<div class="tour-guide-person-left-item">
	<img class="tour-guide-person-left-item-picture" src="<?php the_post_thumbnail_url() ?>" alt="">
	<div class="tour-guide-person-left-item-info">
		<span><?php the_title() ?></span>
		<div class="tour-guide-person-left-item-experience">
			<span>Experience:</span>
			<span><?php echo esc_html(get_field('exprience')); ?> years</span>
		</div>
	</div>
</div>