 <div class="swiper-slide swiper-slide-active" style="width: 501px; margin-right: 24px;" role="group" aria-label="1 / 3">
     <div class="our-motobike-slide-left">
         <div class="our-motobike-slide-title">
             <img data-lazyloaded="1" alt="logo" src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" data-src="/wp-content/uploads/2023/11/ourmtblogo.svg"><noscript><img alt="logo" src="/wp-content/uploads/2023/11/ourmtblogo.svg"></noscript>
             <h3><a href="<?php the_permalink() ?>"> <?php the_title() ?> </a></h3>
         </div>
         <div class="our-motobike-slide-picture">
				 <?php
					$image = get_field('image');
					$image2 = get_field('image_hover');
					?>
             <a href="<?php the_permalink() ?>"> 
				 <img data-lazyloaded="1" src="<?php echo esc_url($image); ?>" alt=""> 
             	<img data-lazyloaded="1" src="<?php echo esc_url($image2); ?>" class="our-motobike-slide-picture-hover" alt="">
			</a>
         </div>
     </div>
     <div class="our-motobike-slide-right">
         <ul>
             <?php $row = get_field('vehicle_infor_item'); ?>
             <li>
                 <font>Engine Type: </font>
                 <font><?php echo ($row["engine_type"]); ?></font>
             </li>
             <li>
                 <font>Capicity: </font>
                 <font><?php echo ($row["capicity"]); ?></font>
             </li>
             <li>
                 <font>Max Power: </font>
                 <font><?php echo ($row["max_power"]); ?></font>
             </li>
             <li>
                 <font>Front suspension: </font>
                 <font><?php echo ($row["front_suspension"]); ?></font>
             </li>
             <li>
                 <font>Rear suspension: </font>
                 <font><?php echo ($row["rear_suspension"]); ?></font>
             </li>
             <li>
                 <font>Kerb weight: </font>
                 <font><?php echo ($row["kerb_weight"]); ?></font>
             </li>
             <li>
                 <font>Seat height: </font>
                 <font><?php echo ($row["seat_height"]); ?></font>
             </li>
         </ul>
         <div class="our-motobike-btn">
             <a href="https://api.whatsapp.com/send?phone=84979884588" target="_blank" rel="nofollow" class="contact-btn btn-global">
                 <span>Contact now</span>
                 <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                     <path d="M7.08497 2.83815C6.88249 2.33193 6.39221 2 5.84701 2H4.01316C3.31554 2 2.75 2.5654 2.75 3.26302C2.75 9.19281 7.55719 14 13.487 14C14.1846 14 14.75 13.4344 14.75 12.7368L14.7503 10.9026C14.7503 10.3574 14.4185 9.86724 13.9122 9.66475L12.1546 8.96196C11.6999 8.78007 11.1822 8.86193 10.806 9.17546L10.3523 9.55378C9.82258 9.99526 9.04309 9.96015 8.55546 9.47252L7.27815 8.19404C6.79052 7.70641 6.75449 6.92756 7.19596 6.39779L7.57422 5.9442C7.88774 5.56797 7.97033 5.05011 7.78844 4.59539L7.08497 2.83815Z" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                 </svg>
             </a>
             <button class="detail-btn btn-global">
                 <a href="<?php the_permalink() ?>">
                     Details
                     <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                         <path d="M3.33331 8H12.6666M12.6666 8L8.66665 4M12.6666 8L8.66665 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                     </svg>
                 </a>
             </button>
         </div>
     </div>
 </div>