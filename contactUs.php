<?php

/**
 * Template Name: Contact us
 * Template Post Type: page
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */
wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
wp_enqueue_style('contact', get_theme_file_uri() . '/assets/css/contact.css');
get_header();
?>
<style>
	
	@media screen and (min-width: 768px) and (max-width: 1023px){
		.bread-crumb-text,
		.bread-crumb-link{
			font-size: 1.3rem
		}
		.contact-us-info-item-des{
			font-size: 1.4rem;
		}
		.contact-us-container input::placeholder,
		.contact-us-container input{
			font-size: 1.4rem;
		}
	}
	.contact-us-container input {
		height: 100%;
	}

	.contact-us-container .wpcf7-response-output {
		position: relative !important;
		width: 100%;
		left: 0;
		margin: 0 !important;
	}

	.motor-contact-form input[type="submit"] {
		height: 2.75rem !important;
	}

	.motor-contact-form input::placeholder,
	.motor-contact-form select::placeholder,
	.motor-contact-form textarea::placeholder {
		color: #A9A9A9;
		font-size: 0.875rem;
	}

	.motor-contact-form span[data-name='contactFullname'],
	.motor-contact-form span[data-name='contactTelephone'],
	.motor-contact-form span[data-name='contactEmail'],
	.motor-contact-form span[data-name='contactCountry'],
	.motor-contact-form span[data-name='contactSubject'] {
		height: fit-content;
	}

	.contact-us-container input {
		height: 2.5rem !important;
	}

	.contact-form-main {
		background-size: cover;
		background-repeat: no-repeat;
		background-position: center;
		display: flex;
		align-items: center;
	}

	.contact-form {
		min-height: 40rem;
	}

	@media screen and (min-width: 768px) {

		.wpcf7-response-output {
			color: #fff;
		}

		.contact-us-info-item-des br {
			display: none;
		}
	}

	@media(max-width: 767px) {
		.contact-us-container .wpcf7-response-output {
			margin-top: 2rem !important;
		}

		.motor-contact-form input::placeholder,
		.motor-contact-form select::placeholder,
		.motor-contact-form textarea::placeholder {
			font-size: 3.73333rem;
		}

		.contact-us-container input {
			height: 10.66667rem !important;
		}

		.contact-us-container input {
			font-size: 3.73333rem;
		}

		.motor-contact-form span[data-name='contactFullname'] {
			order: 1;
		}

		.motor-contact-form span[data-name='contactEmail'] {
			order: 2;
		}

		.motor-contact-form span[data-name='contactCountry'] select {
			padding-right: 7rem;
		}

		.motor-contact-form input[type="submit"] {
			height: 11.73333rem !important;
		}

		.contact-us-info-item-des {
			width: 100%;
		}

		.wpcf7-response-output {
			top: 50%;
			left: 50%;
			/* 			transform: translate(-50%, -50%);
			width: 93%; */
		}
	}
</style>

<?php
$banner = get_field('banner');
?>
<div class="child-page-banner banner-trigger" style="background-image: url(<?php echo ($banner['bg_img']); ?>)">
	<div class="child-page-banner-overlay">
	</div>
	<div class="child-page-banner-container">
		<h2 class="child-page-banner-title">
			<?php echo ($banner['title_heading']); ?>
		</h2>
		<p class="child-page-banner-description">
			<?php echo ($banner['sub_heading']); ?>
		</p>
	</div>
</div>
<div class="breadcrumb">
	<?php
	$breadcrumb = get_field('breadcrumb');
	?>
	<div class="box-container">
		<span class="bread-crumb-text"><a href="/"><?php echo ($breadcrumb['breadcrumb_page']); ?></a></span>
		<span class="bread-crumb-link"><?php echo ($breadcrumb['breadcrumb_current_page']); ?></span>
	</div>
</div>
<div class="contact-us-container">
	<?php
	$contact_details = get_field('contact_details');
	?>
	<div class="contact-us-info-list box-container">
		<?php
		foreach ($contact_details["content"] as $content) {
		?>
			<div class="contact-us-info-item">
				<img class="contact-us-info-item-icon" src="<?php echo esc_url($content['icon_image']); ?>">
				<span class="contact-us-info-item-title"><?php echo $content["heading"]; ?></span>
				<span class="contact-us-info-item-des"><?php echo $content["box_content"]; ?></span>
			</div>

		<?php } ?>
	</div>
	<div class="contact-form">
		<?php
		$form_contact = get_field('form_contact');
		?>
		<h3 class="contact-row-title"><?php echo ($form_contact['heading']); ?></h3>
		<div class="contact-form-main" style="background-image: url(<?php echo ($form_contact['bg_form']); ?>)">
			<div class="contact-form-overlay"></div>
			<?php echo do_shortcode('[contact-form-7 id="53dd96c" title="Contact form"]'); ?>
		</div>
	</div>
	<div class="contact-map">

		<?php
		$map_contact = get_field('map_contact');
		?>
		<h3 class="contact-row-title"><?php echo ($map_contact['heading']); ?></h3>
		<?php echo ($map_contact['iframe_map']); ?>
	</div>
</div>


<?php
get_footer();
?>