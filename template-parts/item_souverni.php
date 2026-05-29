<div class="swiper-slide">
    <img src="<?php the_post_thumbnail_url() ?>" alt="shirt">
	<img class="img-souvernir-hover" src="<?php echo esc_html(get_field('image_hover')); ?>" alt="shirt">
    <div class="info_item">
        <span><?php the_title() ?></span>
        <span><?php echo esc_html(get_field('price')); ?></span>
    </div>
    <div>
        <div class="size">
			<?php
				$rows = get_field('size');
		 		if($rows){
					 foreach($rows as $row){ ?>
						 <span><?php echo $row['name'];?></span>
				<?php } } ?>
		</div>
        <div class="color">
			<?php
				$rows = get_field('color');
		 		if($rows){
					 foreach($rows as $row){ ?>
						 <div class="<?php echo $row['name'] ?>">
                			<div style="background: <?php echo $row['name'] ?>"></div>
                		<span><?php echo $row['name'] ?></span>
            </div>
			<?php } } ?>
        </div>
    </div>
</div>