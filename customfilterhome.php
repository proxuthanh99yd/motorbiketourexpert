<?php
/**
 * Template name: Page - Custom Filter
 *
 * @package          Flatsome\Templates
 * @flatsome-version 3.18.0
 */

get_header(); 
$data = tour_filtered_information();
$filtered_tours  = $data['tours'];
$list_start_point = $data['start_list'];
$list_our_tour = $data['tour_list'];
$list_tour_level = $data['level_list'];
$list_number_day = $data['number_day_list'];
// $filter_destination = get_info_filter_destination();
$year = intval(date("Y"));
?>

<?php do_action( 'flatsome_before_page' ); ?>

<div id="content" role="main" class="content-area">
	<div class="row">
		<form action="<?php bloginfo('url'); ?>/tour" method="get">
		<div class="col span3">
			<div class="banner-search-tour-input our-tour">
		        <div class="banner-search-tour-input-title">
					<img src="/wp-content/uploads/2024/01/Component-148.svg" />
					<img
					src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/bikeicon.svg"
					/>
					<span> Our Tour </span>
		        </div>
		        <div class="banner-search-tour-input-label">
		          <span>Choose Our Tour</span>
		        </div>
		        <select class="banner-search-tour-input-choose" name="tour_name_tour">
		          	<?php foreach ($list_our_tour as $our_tour_name) : ?>
		            	<option value="<?php echo $our_tour_name ?>"><?php echo $our_tour_name ?></option>
		          	<?php endforeach; ?>
		        </select>
		    </div>
		</div>
		<div class="col span3">
			<div class="banner-search-tour-input start">
		        <div class="banner-search-tour-input-title">
		          <span> Start City </span>
		        </div>
		        <select class="banner-search-tour-input-choose" name="tour_start">
		          <?php foreach ($list_start_point as $point) : ?>

		          		<option value="<?php echo $point ?>"><?php echo $point ?></option>

		          <?php endforeach; ?>
		        </select>
		    </div>
		</div>
		<div class="col span3">
			<div class="banner-search-tour-input number-day">
		        <div class="banner-search-tour-input-title">
		          <span> Number of Days </span>
		        </div>
		        
		        <select class="banner-search-tour-input-choose" name="tour_day">
		          <option min="1" max="3" value="1-3">1-3</option>
		          <option min="4" max="7" value="4-7">4-7</option>
		          <option min="8" max="12" value="8-12">8-12</option>
		          <option min="13" value="13">>12</option>
		        </select>
		    </div>
		</div>
		<div class="col span3">
			<div class="banner-search-tour-input level">
				<div class="banner-search-tour-input-title">
				  <span> Tour Level </span>
				</div>
				<select class="banner-search-tour-input-choose" name="tour_level">
				      <?php foreach ($list_tour_level as $l) : ?>
				      	<option value="<?php echo $l ?>"><?php echo $l ?></option>
				      <?php endforeach; ?>
				</select>
			</div>
		</div>
		<input class="btn btn-button btn-primary" id="button-search-banner-tour" type="submit" value="SEARCH TOUR">
		</form>
	</div>
		<?php while ( have_posts() ) : the_post(); ?>

			<?php the_content(); ?>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>

		<?php endwhile; // end of the loop. ?>

</div>

<?php do_action( 'flatsome_after_page' ); ?>

<?php get_footer(); ?>
