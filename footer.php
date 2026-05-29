<!-- <link rel="stylesheet" id="ti-widget-css-tripadvisor-css" href="https://motor.okhub-tech.com/wp-content/uploads/trustindex-tripadvisor-widget.css?ver=1717747393" media="all"> -->

<style>
	@media screen and (min-width: 768px) and (max-width: 1023px) {
		.footer-info-ul {
			font-size: 1.2rem;
		}

		.footer-info-title,
		footer .copyright {
			font-size: 1.3rem;
		}
	}

	@media (max-width:768px) {
		#tabFixedForm {
			position: sticky;
			top: 0;
			left: 0;
			z-index: 7;
			width: 100%;
		}

		.popupErrorMb {
			z-index: 9;
		}

		.popup-booktour-with-tour .btn-close-error {
			z-index: 10;
		}
	}
</style>

<footer>
	<script>
		window.ajaxUrl = `<?= admin_url('admin-ajax.php') ?>`;
	</script>
	<!--     <script src="<?php // echo get_theme_file_uri() . '/assets/js/appv08.js?v=1.51'; 
							?>"> </script>     -->
	<div class="footer-overlay"></div>
	<div class="box-container">
		<div class="footer-sec1">
			<div class="footer-sec1-left">
				<div id="labelInfoDropdown" onclick="showDropdownFooter()" class="footer-row-title">
					<span class="footer-info-title">More Information:</span>
					<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
						<path d="M12.6666 6L7.99998 10.6667L3.33331 6" stroke="#F1F1F1" stroke-width="1.33333"
							stroke-linecap="round" stroke-linejoin="round"></path>
					</svg>
				</div>
				<nav id="inforFooterDropdown">
					<ul id="dropdownInfoFooter" class="footer-info-ul footer-more-info">
						<li> <a href="/">Home</a> </li>
						<li> <a href="/destination" rel="nofollow">Destinations</a></li>
						<li> <a href="/useful-blog">Blog</a></li>
						<li> <a href="/our-motorcycles-in-vietnam" rel="nofollow">Our
								Bike</a></li>
						<li> <a href="/contact-us">Contact us</a></li>
						<li> <a href="/vietnam-motorbike-tour-expert">About us</a>
						</li>
						<li> <a href="/motorbike-accessories" rel="nofollow">Souvenir Shop</a></li>
					</ul>
				</nav>
			</div>
			<div class="footer-sec1-right">
				<div>
					<span class="footer-info-title">Head Office:</span>
					<ul class="footer-info-ul">
						<li> <a href="https://www.google.com/maps/place/Vietnam+Motorbike+Tour+Expert/@20.9872821,105.796845,15z/data=!4m6!3m5!1s0x3135ad7eb53babc9:0xc469b56e868d3b27!8m2!3d20.9872821!4d105.796845!16s%2Fg%2F11fjxg8kyb?entry=tts&g_ep=EgoyMDI0MDkyMy4wKgBIAVAD"
								rel="nofollow" target="_blank">264 Nguyen Trai str, Hanoi</a></li>
					</ul>
				</div>
				<div>
					<span class="footer-info-title">Bike Shop:</span>
					<ul class="footer-info-ul">
						<li>
							<div>290 Nguyen Trai str, Hanoi</div>
						</li>
					</ul>
				</div>
				<div>
					<span class="footer-info-title">Tel/WhatsApp:</span>
					<ul class="footer-info-ul">
						<li> +84.979884588 </li>
					</ul>
				</div>
			</div>
		</div>
		<div class="footer-sec2">
			<div onclick="showDropdownTourFooter()" class="footer-row-title">
				<span class="footer-info-title">Vietnam Motorbike Tours:</span>
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
					<path d="M12.6666 6L7.99998 10.6667L3.33331 6" stroke="#F1F1F1" stroke-width="1.33333"
						stroke-linecap="round" stroke-linejoin="round"></path>
				</svg>
			</div>
			<nav id="labelTourDropdownFooter">
				<ul id="dropdownTourFooter" class="footer-info-ul footer-tour">
					<li> <a href="/northern-vietnam-motorcycle-tours">Northern
							Vietnam Motorbike Tours</a> </li>
					<li><a href="/south-vietnam-motorbike-tours">South Vietnam
							Motorbike Tours</a></li>
					<li><a href="/ho-chi-minh-trail-motorbike-tours">Ho Chi Minh
							trail motorbike tours</a></li>
					<li><a href="/hanoi-motorbike-tours">Hanoi Motorbike Tours</a>
					</li>
					<li><a href="/ha-giang-motorbike-tours">Ha Giang Motorbike
							Tours</a></li>
					<li><a href="/cao-bang-motorbike-tours">Cao Bang Motorbike Tours</a></li>

					<li> <a href="/north-east-motorbike-tours">Northeast Vietnam Motorbike Tour</a> </li>
					<li><a href="/north-west-motorbike-tours">Northwest Vietnam Motorbike Tour</a></li>
					<li><a href="/ta-xua-mountain-motorbike-tours">Ta Xua Mountain Motorcycle Tours</a></li>
					<li><a href="/ninh-binh-motorbike-tours">Ninh Binh Motorbike Tours</a>
					</li>
					<li><a href="/hoi-an-motorbike-tours">Hoi An Motorbike Tours</a></li>
					<li><a href="/hue-motorbike-tours">Hue Motorbike Tours</a></li>
				</ul>



			</nav>
		</div>
		<div class="footer-sec3">
			<span> MOTORBIKE TOUR EXPERT </span>
		</div>
		<div class="footer-sec4">
			<div class="footer-sec4-left">
				<a href="https://www.facebook.com/Motorbiketourexpert/" rel="nofollow" target="_blank">
					<div class="footer-social-icon">
						<svg xmlns="http://www.w3.org/2000/svg" width="12" height="21" viewBox="0 0 12 21" fill="none">
							<path
								d="M2.76557 21H7.38281V12.147H11.543L12 7.74764H7.38281V5.52632C7.38281 4.9159 7.89959 4.42105 8.53711 4.42105H12V0H8.53711C5.34952 0 2.76557 2.47422 2.76557 5.52632V7.74764H0.456974L0 12.147H2.76557V21Z"
								fill="#262626"></path>
						</svg>
					</div>
					<div class="footer-social-text">
						<span> Like us on </span>
						<span> Facebook </span>
					</div>
				</a>
				<a href="https://www.instagram.com/motorbike_tour_expert/" rel="nofollow" target="_blank">
					<div class="footer-social-icon">
						<svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27" fill="none">
							<g clip-path="url(#clip0_1404_16013)">
								<path
									d="M17.333 4.6543H8.66634C6.27311 4.6543 4.33301 6.5944 4.33301 8.98763V17.6543C4.33301 20.0475 6.27311 21.9876 8.66634 21.9876H17.333C19.7262 21.9876 21.6663 20.0475 21.6663 17.6543V8.98763C21.6663 6.5944 19.7262 4.6543 17.333 4.6543Z"
									stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								</path>
								<path
									d="M13 16.5703C14.7949 16.5703 16.25 15.1152 16.25 13.3203C16.25 11.5254 14.7949 10.0703 13 10.0703C11.2051 10.0703 9.75 11.5254 9.75 13.3203C9.75 15.1152 11.2051 16.5703 13 16.5703Z"
									stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								</path>
								<path d="M17.875 8.44531V8.44631" stroke="#262626" stroke-width="2"
									stroke-linecap="round" stroke-linejoin="round"></path>
							</g>
							<defs>
								<clipPath id="clip0_1404_16013">
									<rect width="26" height="26" fill="white" transform="translate(0 0.5)"></rect>
								</clipPath>
							</defs>
						</svg>
					</div>
					<div class="footer-social-text">
						<span> Follow us on </span>
						<span> INSTAGRAM </span>
					</div>
				</a>
				<a href="https://www.youtube.com/channel/UCxGrzn9AyddodBeHfHDFuWw/videos" rel="nofollow"
					target="_blank">
					<div class="footer-social-icon">
						<svg xmlns="http://www.w3.org/2000/svg" width="28" height="29" viewBox="0 0 28 29" fill="none">
							<path
								d="M14.0072 22.488H13.9838C13.9115 22.488 6.67467 22.474 4.84883 21.9781C3.84484 21.7077 3.06074 20.9231 2.79083 19.919C2.46251 18.0668 2.30397 16.1883 2.31717 14.3073C2.30869 12.4231 2.47153 10.5421 2.80367 8.68746C3.081 7.68239 3.86164 6.89423 4.864 6.60729C6.63967 6.14063 13.677 6.14062 13.9757 6.14062H14.0002C14.0737 6.14062 21.3292 6.15462 23.1363 6.65046C24.1383 6.9223 24.9207 7.70524 25.192 8.70729C25.5308 10.5664 25.6898 12.4538 25.6668 14.3435C25.675 16.2253 25.5118 18.104 25.1792 19.9563C24.9058 20.9592 24.1212 21.742 23.1177 22.0131C21.3443 22.4833 14.3058 22.488 14.0072 22.488ZM11.6738 10.8131L11.668 17.8131L17.7487 14.3131L11.6738 10.8131Z"
								fill="#262626"></path>
						</svg>
					</div>
					<div class="footer-social-text">
						<span> Watch us on </span>
						<span> Youtube </span>
					</div>
				</a>
				<a href="https://twitter.com/VietnamBikers" rel="nofollow" target="_blank">
					<div class="footer-social-icon">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
							<g clip-path="url(#clip0_1404_16030)">
								<path
									d="M22.1623 5.99089C21.3989 6.32858 20.5893 6.55036 19.7603 6.64889C20.634 6.12632 21.288 5.3039 21.6003 4.33489C20.7803 4.82289 19.8813 5.16489 18.9443 5.34989C18.3149 4.67647 17.4807 4.22985 16.5713 4.07947C15.6618 3.92909 14.7282 4.08338 13.9156 4.51834C13.1029 4.9533 12.4567 5.64457 12.0774 6.48468C11.6981 7.32479 11.607 8.26667 11.8183 9.16389C10.1554 9.08054 8.52863 8.64841 7.04358 7.89555C5.55854 7.14269 4.24842 6.08594 3.1983 4.79389C2.82659 5.43234 2.63125 6.15811 2.6323 6.89689C2.6323 8.34689 3.3703 9.62789 4.4923 10.3779C3.82831 10.357 3.17893 10.1777 2.5983 9.85489V9.90689C2.5985 10.8726 2.93267 11.8085 3.54414 12.5559C4.15562 13.3034 5.00678 13.8164 5.9533 14.0079C5.33691 14.1749 4.6906 14.1995 4.0633 14.0799C4.33016 14.9111 4.8503 15.6381 5.55089 16.159C6.25147 16.6799 7.09742 16.9687 7.9703 16.9849C7.10278 17.6662 6.10947 18.1699 5.04718 18.4671C3.98488 18.7642 2.87442 18.8491 1.7793 18.7169C3.69099 19.9463 5.91639 20.599 8.1893 20.5969C15.8823 20.5969 20.0893 14.2239 20.0893 8.69689C20.0893 8.51689 20.0843 8.33489 20.0763 8.15689C20.8952 7.56506 21.6019 6.83191 22.1633 5.99189L22.1623 5.99089Z"
									fill="#262626"></path>
							</g>
							<defs>
								<clipPath id="clip0_1404_16030">
									<rect width="24" height="24" fill="white" transform="translate(0 0.5)"></rect>
								</clipPath>
							</defs>
						</svg>
					</div>
					<div class="footer-social-text">
						<span> Follow us on </span>
						<span> Twitter </span>
					</div>
				</a>
			</div>
			<div class="footer-contact">
				<div>
					<div class="footer-title-address">
						<span class="footer-info-title">Head Office:</span>
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
							<path
								d="M4.16669 8.26904C4.16669 12.3122 7.70375 15.6558 9.26934 16.9377C9.49341 17.1211 9.60678 17.214 9.77394 17.261C9.90411 17.2977 10.0957 17.2977 10.2259 17.261C10.3933 17.2139 10.5059 17.122 10.7308 16.9378C12.2964 15.6559 15.8333 12.3126 15.8333 8.26941C15.8333 6.73932 15.2187 5.27171 14.1248 4.18977C13.0308 3.10783 11.5472 2.5 10.0001 2.5C8.45299 2.5 6.96919 3.10792 5.87523 4.18986C4.78127 5.2718 4.16669 6.73895 4.16669 8.26904Z"
								stroke="#A9A9A9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							</path>
							<path
								d="M8.33335 7.5C8.33335 8.42047 9.07955 9.16667 10 9.16667C10.9205 9.16667 11.6667 8.42047 11.6667 7.5C11.6667 6.57953 10.9205 5.83333 10 5.83333C9.07955 5.83333 8.33335 6.57953 8.33335 7.5Z"
								stroke="#A9A9A9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							</path>
						</svg>
					</div>
					<ul class="footer-info-ul">
						<li> <a href="https://www.google.com/maps/place/Vietnam+Motorbike+Tour+Expert/@20.9872821,105.796845,15z/data=!4m6!3m5!1s0x3135ad7eb53babc9:0xc469b56e868d3b27!8m2!3d20.9872821!4d105.796845!16s%2Fg%2F11fjxg8kyb?entry=tts&g_ep=EgoyMDI0MDkyMy4wKgBIAVAD"
								rel="nofollow" target="_blank">264 Nguyen Trai str, Hanoi</a> </li>
					</ul>
				</div>
				<div>
					<div class="footer-title-address">
						<span class="footer-info-title">Bike Shop:</span>
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
							<path
								d="M4.16669 8.26904C4.16669 12.3122 7.70375 15.6558 9.26934 16.9377C9.49341 17.1211 9.60678 17.214 9.77394 17.261C9.90411 17.2977 10.0957 17.2977 10.2259 17.261C10.3933 17.2139 10.5059 17.122 10.7308 16.9378C12.2964 15.6559 15.8333 12.3126 15.8333 8.26941C15.8333 6.73932 15.2187 5.27171 14.1248 4.18977C13.0308 3.10783 11.5472 2.5 10.0001 2.5C8.45299 2.5 6.96919 3.10792 5.87523 4.18986C4.78127 5.2718 4.16669 6.73895 4.16669 8.26904Z"
								stroke="#A9A9A9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							</path>
							<path
								d="M8.33335 7.5C8.33335 8.42047 9.07955 9.16667 10 9.16667C10.9205 9.16667 11.6667 8.42047 11.6667 7.5C11.6667 6.57953 10.9205 5.83333 10 5.83333C9.07955 5.83333 8.33335 6.57953 8.33335 7.5Z"
								stroke="#A9A9A9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							</path>
						</svg>
					</div>
					<ul class="footer-info-ul">
						<li> <a href="https://www.google.com/maps/place/Vietnam+Motorbike+Tour+Expert/@20.9872821,105.796845,15z/data=!4m6!3m5!1s0x3135ad7eb53babc9:0xc469b56e868d3b27!8m2!3d20.9872821!4d105.796845!16s%2Fg%2F11fjxg8kyb?entry=tts&g_ep=EgoyMDI0MDkyMy4wKgBIAVAD"
								rel="nofollow" target="_blank">264 Nguyen Trai str, Hanoi</a> </li>
					</ul>
				</div>
				<div>
					<div class="footer-title-address">
						<span class="footer-info-title">Tel/WhatsApp:</span>
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
							<path
								d="M7.91872 3.54768C7.66561 2.91492 7.05276 2.5 6.37126 2.5H4.07895C3.20692 2.5 2.5 3.20675 2.5 4.07878C2.5 11.491 8.50898 17.5 15.9212 17.5C16.7933 17.5 17.5 16.793 17.5 15.921L17.5004 13.6283C17.5004 12.9468 17.0856 12.334 16.4528 12.0809L14.2558 11.2024C13.6874 10.9751 13.0402 11.0774 12.57 11.4693L12.0029 11.9422C11.3407 12.4941 10.3664 12.4502 9.75683 11.8407L8.16018 10.2425C7.55066 9.63302 7.50561 8.65945 8.05745 7.99724L8.53027 7.43025C8.92218 6.95996 9.02541 6.31263 8.79805 5.74424L7.91872 3.54768Z"
								stroke="#A9A9A9" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round">
							</path>
						</svg>
					</div>
					<ul class="footer-info-ul">
						<li> +84.979884588 </li>
					</ul>
				</div>
			</div>
			<div class="copyright-mobile">
				© <?php echo date('Y'); ?> Motorbike Tour Expert All Rights Reserved
			</div>
			<?php
			$footer_option_data = null;
			$acf_option_post_ids = array('site-setting', 'option', 'options');

			if (function_exists('get_field')) {
				foreach ($acf_option_post_ids as $acf_post_id) {
					$footer_direct = get_field('footer', $acf_post_id);
					if (is_array($footer_direct) && !empty($footer_direct)) {
						$footer_option_data = $footer_direct;
						break;
					}

					$acf_group = get_field('acf', $acf_post_id);
					if (is_array($acf_group) && isset($acf_group['footer']) && is_array($acf_group['footer']) && !empty($acf_group['footer'])) {
						$footer_option_data = $acf_group['footer'];
						break;
					}
				}
			}

			if (!is_array($footer_option_data)) {
				$footer_option_data = array();
			}
			if (function_exists('error_log')) {
				error_log('[footer.php] acf.footer=' . wp_json_encode($footer_option_data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
			}

			$tripad_link = is_array($footer_option_data['tripad']['link'] ?? null) ? $footer_option_data['tripad']['link'] : null;
			$tripad_image = is_array($footer_option_data['tripad']['image'] ?? null) ? $footer_option_data['tripad']['image'] : null;
			$dmca_link = is_array($footer_option_data['dmca']['link'] ?? null) ? $footer_option_data['dmca']['link'] : null;
			$dmca_image = is_array($footer_option_data['dmca']['image'] ?? null) ? $footer_option_data['dmca']['image'] : null;
			?>
			<div class="footer-sec4-right">
				<?php if (!empty($tripad_link['url']) && !empty($tripad_image['url'])) : ?>
					<a href="<?php echo esc_url($tripad_link['url']); ?>"
						target="<?php echo esc_attr($tripad_link['target'] ?: '_self'); ?>" rel="nofollow">
						<img alt="<?php echo esc_attr($tripad_image['alt'] ?: 'logo'); ?>"
							src="<?php echo esc_url($tripad_image['url']); ?>">
					</a>
				<?php endif; ?>

				<?php if (!empty($dmca_link['url']) && !empty($dmca_image['url'])) : ?>
					<a target="<?php echo esc_attr($dmca_link['target'] ?: '_self'); ?>" rel="nofollow"
						href="<?php echo esc_url($dmca_link['url']); ?>">
						<img alt="<?php echo esc_attr($dmca_image['alt'] ?: 'dmca'); ?>"
							src="<?php echo esc_url($dmca_image['url']); ?>">
					</a>
				<?php endif; ?>
			</div>
		</div>
		<div class="copyright">
			© <?php echo date('Y'); ?> Motorbike Tour Expert All Rights Reserved
		</div>
	</div>
	<div id="scroll-end">
	</div>
	<?php wp_footer(); ?>
</footer>
<script src="<?php echo get_theme_file_uri() . '/assets/js/home.js?v=1.77'; ?>"> </script>
<script>
	// 	function initializeEventListenersFooter() {
	const tabFixed = document.getElementById("tabFixedForm")

	let isOpenDropdownInfo = false;
	let isOpenDropdownTour = false;

	function showDropdownFooter() {
		let labelInfoDropdown = document.getElementById("inforFooterDropdown");
		let dropdownInfor = document.getElementById("dropdownInfoFooter");

		if (isOpenDropdownInfo) {
			isOpenDropdownInfo = false;
			labelInfoDropdown.style.paddingBottom = "0px";
		} else {
			isOpenDropdownInfo = true;
			labelInfoDropdown.style.paddingBottom = `${dropdownInfor.offsetHeight}px`;
		}
	}

	function showDropdownTourFooter() {
		let labelInfoDropdown = document.getElementById("labelTourDropdownFooter");
		let dropdownInfor = document.getElementById("dropdownTourFooter");

		if (isOpenDropdownTour) {
			isOpenDropdownTour = false;
			labelInfoDropdown.style.paddingBottom = "0px";
		} else {
			isOpenDropdownTour = true;
			labelInfoDropdown.style.paddingBottom = `${dropdownInfor.offsetHeight}px`;
		}
	}



	let isOpenDropdownTourMenu = false;
	let isOpenDropdownAboutUsMenu = false;
	let isOpenDropdownJoinAGroupMenu = false;


	function toggleTabDropdown(labelInfoMenu, dropdownMenu, icon, isOpen) {
		if (!labelInfoMenu || !dropdownMenu || !icon) {
			return isOpen;
		}

		const nextIsOpen = !isOpen;
		icon.style.transform = `rotate(${nextIsOpen ? '180deg' : '0deg'})`;
		labelInfoMenu.style.paddingBottom = nextIsOpen ? `${dropdownMenu.offsetHeight + 15}px` : "0px";

		return nextIsOpen;
	}


	function showDropdownTourMenu() {
		let labelInfoMenu = document.getElementById("list-tour-tab-menu");
		let dropdownMenu = document.getElementById("tour-tab-menu-ul");
		let icon = document.getElementById('icon-arrow-tour-tab-menu');

		isOpenDropdownTourMenu = toggleTabDropdown(labelInfoMenu, dropdownMenu, icon, isOpenDropdownTourMenu);
	}


	function showDropdownAboutUsMenu() {
		let labelInfoMenu = document.getElementById("list-about-us-tab-menu");
		let dropdownMenu = document.getElementById("about-us-tab-menu-ul");
		let icon = document.getElementById('icon-arrow-about-tab-menu');

		isOpenDropdownAboutUsMenu = toggleTabDropdown(labelInfoMenu, dropdownMenu, icon, isOpenDropdownAboutUsMenu);
	}

	function showDropdownJoinAGroupMenu() {
		let labelInfoMenu = document.getElementById("list-join-a-group-tab-menu");
		let dropdownMenu = document.getElementById("join-a-group-tab-menu-ul");
		let icon = document.getElementById('icon-arrow-join-a-group-tab-menu');

		isOpenDropdownJoinAGroupMenu = toggleTabDropdown(labelInfoMenu, dropdownMenu, icon, isOpenDropdownJoinAGroupMenu);
	}

	// dropdown tab tour menu
	const tourTabMenu = document.querySelector("#tour-tab-menu")
	const aboutTabMenu = document.querySelector("#about-us-tab-menu")
	const joinAGroupTabMenu = document.querySelector("#join-a-group-tab-menu")
	if (tourTabMenu) {
		tourTabMenu.addEventListener('click', () => {
			showDropdownTourMenu()
		})
	}
	if (aboutTabMenu) {
		aboutTabMenu.addEventListener('click', () => {
			showDropdownAboutUsMenu()
		})
	}
	if (joinAGroupTabMenu) {
		joinAGroupTabMenu.addEventListener('click', () => {
			showDropdownJoinAGroupMenu()
		})
	}


	document.querySelectorAll(".menu-trigger").forEach((item) => {
		item.addEventListener("click", () => {
			document.querySelector(".tab-menu").style.transform = "translateX(0)";
		});

	})

	// handle navbar scroll
	const ElementMenuTrigger = document.getElementsByClassName('menu-trigger')[0];
	const contentElement = document.getElementById('navbar-header');
	const contentElementBanner = document.getElementById('id-homepage-banner');

	var chieuRongManHinh = window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth;

	const vectorId = document.getElementById('Vector')
	const vector_group_Id = document.getElementById('Vector-group')
	const vector_path_Id = document.getElementById('vector-path')
	const vector_group_path_Id = document.getElementById('vector-group-path')
	if (vectorId && vector_group_Id && vector_path_Id && vector_group_path_Id) {
		vectorId.style.stroke = "white";
		vector_group_Id.style.stroke = "white";
		vector_path_Id.style.fill = "white";
		vector_group_path_Id.style.fill = "white";
	}
	window.addEventListener('scroll', function() {
		const tabBarHeader = document.getElementsByClassName('tab-navbar-header');
		var scrollPosition = window.scrollY;
		var heightChangeClassBanner;
		if (chieuRongManHinh <= 766) {
			heightChangeClassBanner = window.innerHeight;

		} else {
			heightChangeClassBanner = window.innerHeight - 50;
		}

		const bannerTriggerr = document.querySelector('.banner-trigger')
		if (bannerTriggerr) {
			if (scrollPosition >= bannerTriggerr.offsetHeight) {
				contentElement.classList.add('background-color-change');


				if (chieuRongManHinh <= 767) {
					ElementMenuTrigger.style.display = "none";
				}

				if (vectorId && vector_group_Id && vector_path_Id && vector_group_path_Id) {
					vectorId.style.stroke = "black";
					vector_group_Id.style.stroke = "black";
					vector_path_Id.style.fill = "black";
					vector_group_path_Id.style.fill = "black";
				}
				for (var i = 0; i < tabBarHeader.length; i++) {
					tabBarHeader[i].classList.add('color-tab-header');
				}
			} else {
				contentElement.classList.remove('background-color-change');


				if (chieuRongManHinh <= 766) {
					ElementMenuTrigger.style.display = "block";
				}
				if (vectorId && vector_group_Id && vector_path_Id && vector_group_path_Id) {
					vectorId.style.stroke = "white";
					vector_group_Id.style.stroke = "white";
					vector_path_Id.style.fill = "white";
					vector_group_path_Id.style.fill = "white";
				}
				contentElement.classList.remove('background-color-change');
				for (var i = 0; i < tabBarHeader.length; i++) {
					tabBarHeader[i].classList.remove('color-tab-header');
				}
			}
		}

	});

	// handle close sidebar menu mobile

	const btnClose = document.querySelector(".close-btn-bar")
	const tabMenu = document.querySelector('.tab-menu')
	if (btnClose) {
		btnClose.addEventListener('click', () => {
			tabMenu.style.transform = 'translateX(-100%)'
		})
	}

	// 			
	const bookTour = document.querySelectorAll(".book-tour");
	const bookTourPopup = document.querySelector(".popup-booktour")
	bookTour.forEach((item, index) => {
		item.addEventListener('click', () => {
			bookTourPopup.style.visibility = 'visible'
			bookTourPopup.style.opacity = '1'
		})
	})
	const bookTourClose = document.querySelector(".popup-booktour .book-tour-form-close")
	if (bookTourClose) {
		bookTourClose.addEventListener('click', () => {
			bookTourPopup.style.visibility = 'hidden'
			bookTourPopup.style.opacity = '0'
		})
	}

	const bookTourWithTour = document.querySelectorAll(".book-with-tour");
	const bookTourPopupWithTour = document.querySelector(".popup-booktour-with-tour")
	bookTourWithTour.forEach((item, index) => {
		item.addEventListener('click', () => {
			bookTourPopupWithTour.style.visibility = 'visible'
			bookTourPopupWithTour.style.opacity = '1'
		})
	})
	const bookTourCloseWithTour = document.querySelector(".popup-booktour-with-tour .book-tour-form-close")
	if (bookTourCloseWithTour) {
		bookTourCloseWithTour.addEventListener('click', () => {
			bookTourPopupWithTour.style.visibility = 'hidden'
			bookTourPopupWithTour.style.opacity = '0'
		})

	}
	const detail_my_info_book = document.querySelector(".popup-booktour-with-tour .detail-my-info-book")
	if (detail_my_info_book) {
		detail_my_info_book.addEventListener('click', () => {
			detail_my_info_book.classList.add('active')
			document.querySelector(".popup-booktour-with-tour .my-info-book").classList.remove('active')
			document.querySelector(".popup-booktour-with-tour .contact-in-detail").style.display = 'flex'
			document.querySelector(".popup-booktour-with-tour .book-form-with-tour").style.display = 'none'
			document.querySelector(".popup-booktour-with-tour .contact-with-tour").style.display = 'none'
			document.querySelector('.popup-booktour-with-tour .book-tour-infomation-check').style.display = 'none'
		})
	}
	const my_info_book = document.querySelector(".popup-booktour-with-tour .my-info-book")
	if (my_info_book) {
		my_info_book.addEventListener('click', () => {
			document.querySelector(".popup-booktour-with-tour .detail-my-info-book").classList.remove('active')
			document.querySelector(".popup-booktour-with-tour .my-info-book").classList.add('active')
			document.querySelector(".popup-booktour-with-tour .contact-in-detail").style.display = 'none'
			document.querySelector(".popup-booktour-with-tour .book-form-with-tour").style.display = 'block'
			document.querySelector(".popup-booktour-with-tour .contact-with-tour").style.display = 'block'
			if (window.innerWidth <= 767) {
				document.querySelector('.popup-booktour-with-tour .book-tour-infomation-check').style.display =
					'flex'
			}
		})
	}
	const my_info_book_tab1 = document.querySelector(".my-info-book-tab1")
	if (my_info_book_tab1) {
		my_info_book_tab1.addEventListener('click', () => {
			my_info_book_tab1.classList.add('active')
			document.querySelector(".detail-my-info-book-tab2").classList.remove('active')
			document.querySelector(".popup-booktour-with-tour .book-tour-form-type").style.transform =
				'translateX(0)';
			document.querySelector(".popup-booktour-with-tour .book-tour-form-type").style.height = 'fit-content';
			document.querySelector(".popup-booktour-with-tour .book-form-tour-confirm").style.transform =
				'translateX(100%)';
			const popup = document.querySelector(".popup-booktour-with-tour")
			popup.scrollTo({
				top: 0,
				behavior: 'smooth',
			});
		})
	}

	function validateFormWithTour() {
		const bookFormFullNameWithTour = document.querySelector(
			".popup-booktour-with-tour .book-tour-form-type input[name='fullname']").value;
		const bookFormTelWithTour = document.querySelector(
			".popup-booktour-with-tour .book-tour-form-type input[name='book-tel']").value;
		const bookFormEmailWithTour = document.querySelector(
			".popup-booktour-with-tour .book-tour-form-type input[name='book-email']").value;
		//     const bookFormCountryWithTour = document.querySelector(".popup-booktour-with-tour .book-tour-form-type select[name='country-of-residence']").value;
		const bookFormDepartureDateWithTour = document.querySelector(
			".popup-booktour-with-tour .book-tour-form-type input[name='departure-date']").value;
		const bookFormEndDateWithTour = document.querySelector(
			".popup-booktour-with-tour .book-tour-form-type input[name='end-date']").value;
		const bookFormRiderWithTour = document.querySelector(
			".popup-booktour-with-tour .book-tour-form-type input[name='group-riders1']").value;
		const bookFormRider2WithTour = document.querySelector(
			".popup-booktour-with-tour .book-tour-form-type input[name='group-riders2']").value;
		const bookFormRider3WithTour = document.querySelector(
			".popup-booktour-with-tour .book-tour-form-type input[name='group-riders3']").value;
		const bookFormMessageWithTour = document.querySelector(
			".popup-booktour-with-tour .book-tour-form-type textarea[name='book-message']").value;
		const btn_close_errorWithTour = document.querySelector(".popup-booktour-with-tour .btn-close-error");

		return (bookFormRiderWithTour || bookFormRider2WithTour || bookFormRider3WithTour) && bookFormFullNameWithTour &&
			bookFormTelWithTour && bookFormEmailWithTour && bookFormDepartureDateWithTour && bookFormEndDateWithTour &&
			bookFormMessageWithTour;
	}
	var popupHidden = document.querySelector('.popupErrorMb');
	var btn_close_errorWithTourHidden = document.querySelector(".popup-booktour-with-tour .btn-close-error");
	if (popupHidden) {
		document.body.addEventListener('click', function(event) {
			if (!popupHidden.contains(event.target) &&
				!document.querySelector(".detail-my-info-book-tab2").contains(event.target) &&
				!document.querySelector(".popup-booktour-with-tour .next-step-form").contains(event.target)) {
				popupHidden.style.display = 'none';
				btn_close_errorWithTourHidden.style.display = 'none';
			}
		});
	}



	const my_info_book_tab2 = document.querySelector(".detail-my-info-book-tab2")
	if (my_info_book_tab2) {
		document.querySelector(".detail-my-info-book-tab2").addEventListener('click', () => {
			if (validateFormWithTour()) {
				document.querySelector(".my-info-book-tab1").classList.remove('active');
				document.querySelector(".detail-my-info-book-tab2").classList.add('active');
				document.querySelector(".popup-booktour-with-tour .book-tour-form-type").style.transform =
					'translateX(-100%)';
				document.querySelector(".popup-booktour-with-tour .book-tour-form-type").style.height = '100rem';
				document.querySelector(".popup-booktour-with-tour .book-form-tour-confirm").style.transform =
					'translateX(0)';
				const popup = document.querySelector(".popup-booktour-with-tour")
				popup.scrollTo({
					top: 0,
					behavior: 'smooth',
				});
			} else {
				document.querySelector('.popupErrorMb').style.display = 'block';
				document.querySelector('#wpcf7-f2468-o2 .overlay_error').style.opacity = '1';
				document.querySelector('#wpcf7-f2468-o2 .overlay_error').style.visibility = 'visible';
				btn_close_errorWithTour.style.display = 'block';

			}
		});
	}
	const next_steep_form = document.querySelector(".popup-booktour-with-tour .next-step-form")
	if (next_steep_form) {
		next_steep_form.addEventListener('click', () => {
			if (validateFormWithTour()) {
				document.querySelector(".my-info-book-tab1").classList.remove('active');
				document.querySelector(".detail-my-info-book-tab2").classList.add('active');
				document.querySelector(".popup-booktour-with-tour .book-tour-form-type").style.transform =
					'translateX(-100%)';
				document.querySelector(".popup-booktour-with-tour .book-tour-form-type").style.height = '100rem';
				document.querySelector(".popup-booktour-with-tour .book-form-tour-confirm").style.transform =
					'translateX(0)';
				const popup = document.querySelector(".popup-booktour-with-tour")
				popup.scrollTo({
					top: 0,
					behavior: 'smooth',
				});
			} else {
				document.querySelector('.popupErrorMb').style.display = 'block';
				btn_close_errorWithTour.style.display = 'block';
				document.querySelector('#wpcf7-f2468-o2 .overlay_error').style.opacity = '1';
				document.querySelector('#wpcf7-f2468-o2 .overlay_error').style.visibility = 'visible';
			}
		});
	}

	const back_steep_form = document.querySelector(".popup-booktour-with-tour .back-step-form")
	if (back_steep_form) {
		back_steep_form.addEventListener('click', () => {
			document.querySelector(".my-info-book-tab1").classList.add('active')
			document.querySelector(".detail-my-info-book-tab2").classList.remove('active')
			document.querySelector(".popup-booktour-with-tour .book-tour-form-type").style.transform =
				'translateX(0)';
			document.querySelector(".popup-booktour-with-tour .book-tour-form-type").style.height = 'fit-content';
			document.querySelector(".popup-booktour-with-tour .book-form-tour-confirm").style.transform =
				'translateX(100%)';
			const popup = document.querySelector(".popup-booktour-with-tour")
			popup.scrollTo({
				top: 0,
				behavior: 'smooth',
			});
		})
	}


	// 			handle scroll icon fixed
	const scrollToTop = document.querySelector(".scroll-circle")
	if (scrollToTop) {
		scrollToTop.addEventListener("click", function() {
			window.scrollTo({
				top: 0,
				behavior: 'smooth'
			});
		})
	}

	// 			handle open icon

	const bannerHeight = window.innerHeight;
	window.addEventListener('scroll', () => {
		if (window.scrollY > bannerHeight / 2) {
			if (document.querySelector(".list-contact-banner")) {
				document.querySelector(".list-contact-banner").style.transform = 'translateX(0)'
			}
		} else {
			if (document.querySelector(".list-contact-banner")) {
				document.querySelector(".list-contact-banner").style.transform = 'translateX(200%)'
			}
		}
	})

	// handle change image navbar

	const img_tour = document.querySelectorAll(".img-tour img")
	const list_tour = document.querySelectorAll(".hover-popup-tour > div:first-child > li")
	list_tour.forEach((item, index) => {
		item.addEventListener('mouseover', () => {
			img_tour.forEach(img => {
				img.style.display = 'none';
			});
			img_tour[index].style.display = 'block';
		})
	})

	const img_about_us = document.querySelectorAll(".img-about-us img")
	const list_about_us = document.querySelectorAll(".hover-popup-about-us > div:nth-child(1) > li")
	list_about_us.forEach((item, index) => {
		item.addEventListener('mouseover', () => {
			img_about_us.forEach(img => {
				img.style.display = 'none';
			});
			img_about_us[index].style.display = 'block';
		})
	})


	// handle change image navbar blog

	const img_blog = document.querySelectorAll(".img-blog img")
	const list_blog = document.querySelectorAll(".hover-popup-blog > div:first-child > li")
	list_blog.forEach((item, index) => {
		item.addEventListener('mouseover', () => {
			img_blog.forEach(img => {
				img.style.display = 'none';
			});
			img_blog[index].style.display = 'block';
		})
	})


	// handle change image navbar join a group

	const img_join_group = document.querySelectorAll(".img-join-group img")
	const list_join_group = document.querySelectorAll(".hover-popup-join-group > div:first-child > li")
	list_join_group.forEach((item, index) => {
		item.addEventListener('mouseover', () => {
			img_join_group.forEach(img => {
				img.style.display = 'none';
			});
			if (img_join_group[index]) {
				img_join_group[index].style.display = 'block';
			}
		})
	})


	if (window.innerWidth > 767) {
		let triangle = document.getElementById("triangle");
		if (triangle) {
			let length = triangle.getTotalLength();

			triangle.style.strokeDasharray = length;

			triangle.style.strokeDashoffset = length;

			window.addEventListener("scroll", myFunction);

			function myFunction() {
				let scrollpercent = (document.body.scrollTop + document.documentElement.scrollTop) / (document
					.documentElement.scrollHeight - document.documentElement.clientHeight);
				let draw = length * scrollpercent;
				triangle.style.strokeDashoffset = length - draw;
			}

		}
	}
	// 	}

	// Check window width and load scripts accordingly
	// 	if (window.innerWidth > 767) {
	// 		initializeEventListenersFooter();
	// 	} else {
	// 		// Load Swiper script for mobile and initialize on user interaction
	// 		const mobileRunScriptFooter = () => {
	// 			initializeEventListenersFooter();
	// 			window.removeEventListener('click', mobileRunScriptFooter);
	// 			window.removeEventListener('keydown', mobileRunScriptFooter);
	// 			window.removeEventListener('mousemove', mobileRunScriptFooter);
	// 			window.removeEventListener('scroll', mobileRunScriptFooter);
	// 		};

	// 		window.addEventListener('click', mobileRunScriptFooter);
	// 		window.addEventListener('keydown', mobileRunScriptFooter);
	// 		window.addEventListener('mousemove', mobileRunScriptFooter);
	// 		window.addEventListener('scroll', mobileRunScriptFooter);
	// 	}
</script>
</body>

</html>
