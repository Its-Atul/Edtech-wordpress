<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package GyanXP
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<!-- top-notification-bar -->
	<div class="top-notification-bar">
		<div class="container">
			<div class="alert d-flex align-items-center px-0 mb-0 top-notification-content" role="alert">
				<div class="d-flex justify-content-between align-items-center w-100">
					<p class="m-0 text-center text-white notification-text">
						Get our mobile app on play store -
						<a href="javascript:void(0);" class="ps-2 text-decoration-none mb-0 text-decoration-underline">
							Download Now
						</a>
					</p>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			</div>
		</div>
	</div>


	<header class="sticky-top bg-white border-bottom">

		<nav class="navbar navbar-expand-md navbar-light">
			<div class="container position-relative flex-nowrap">
			<?php if (has_custom_logo()) : ?>
						<?php echo get_custom_logo(); ?>
					<?php else : ?>
						<span class="site-name"><?php echo esc_html(get_bloginfo('name')); ?></span>
					<?php endif; ?>
			   <div class="d-flex w-100 flex-row-reverse flex-xl-row gap-3 ">
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="<?php esc_attr_e('Primary Menu', 'gyanxp'); ?>">
					<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse bg-white menu-list" id="navbarSupportedContent">
					<?php
					// wp_nav_menu with Mega Menu Walker
					wp_nav_menu([
						'theme_location'  => 'primary',
						'container'        => 'div',
						'container_class'  => 'collapse navbar-collapse',
						'container_id'     => 'navbarSupportedContent',
						'menu_class'       => 'navbar-nav mx-auto mb-2 mb-lg-0 gap-4 mega-menu',
						'walker'           => new Bootstrap_5_Mega_Menu_Walker(),
						'depth'            => 3,  // Specify the number of levels you want to display
						'fallback_cb'      => '__return_empty_string',
					]);
					?>
				</div>

				<div class="d-flex align-items-center gap-4 download-app">
					<div class="">
						<div>
						<span class="d-flex align-items-center gap-2">
                                    <svg width="28" height="29" viewBox="0 0 28 29" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <rect y="0.5" width="28" height="28" fill="url(#pattern0_191_48)"></rect>
                                    <defs>
                                    <pattern id="pattern0_191_48" patternContentUnits="objectBoundingBox" width="1" height="1">
                                    <use xlink:href="#image0_191_48" transform="scale(0.01)"></use>
                                    </pattern>
                                    <image id="image0_191_48" width="100" height="100" xlink:href="data:image/png;base64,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"></image>
                                    </defs>
                                    </svg>
                                    <div class="d-none d-md-block">
                                       <span class="d-block text-black download-text">Download</span>
                                        <span class="d-block text-primary fw-bolder our-app-text">Our APP</span>
                                    </div>
                                </span>
					
						</div>
					</div>
					<div class="">
						<div class="dropdown">
							<button class="btn text-white bg-primary rounded-2 compiler-btn lh-1 d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
								<span class="fs-6 fw-bold me-1 d-none d-md-block">Compiler</span>
								<svg width="20" height="21" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
									<rect width="20" height="20" transform="matrix(-1 0 0 1 20 0.5)" fill="url(#pattern0_191_149)" />
									<defs>
										<pattern id="pattern0_191_149" patternContentUnits="objectBoundingBox" width="1" height="1">
											<use xlink:href="#image0_191_149" transform="scale(0.0104167)" />
										</pattern>
										<image id="image0_191_149" width="96" height="96" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGAAAABgCAYAAADimHc4AAAACXBIWXMAAAsTAAALEwEAmpwYAAACUUlEQVR4nO3by20UURCF4QljzIpHEpgFGDKyTS48IuGdhYEYjDfYlszuRy318rYly1Xd58D5Apg6npq6bqlv7XYRERERERERERF3ALwE3gM/gGvu73r+rHfA0b+WqwzwBPhKv8/AI/dcpYBnwAXr+QUcuuYqBTwEzlnfxfTrdsvV0YAvbOebW67qL/8V2ztyydXRgOmpYuQGOAb2BTUOgJP5M0feuuQqB/xcKH7cUOt0odZ3l1zlgKuF4vuGWvuFWpcuucotFGbreojmsi9MGpAGjGQCTCbTvjA5gtKAkUyAyWTaFyZHUBowkgkwmUz7wuQISgNGMgEmk2lfmBxBacBIJsBkMjsKX6744uPBQq3fLrnK3fLq76Sh1uuCV5Kb5io3X8sbuZlfWB8Uvfw+Bf4s1HrjkqvcfN9ya89dcnU14dOGf+QHt1wdDdjyCuBjt1xdTTicL6au5Rx46pqrxXQ1e6Wx/zj9ut1ztQFeTNfypsewWy5I3cUVcDY9VdznH5tqroiIiDKq24iI5iqjuo2IaK5SqtuIiOYqpbqNiGiujgZIbiMimqv6y5fcRkQ0V0cDJLcREc1VTnUbEdFc5VS3ERHNVU71+geiuewLkwakASOZAJPJtC9MjqA0YCQTYDKZ9oXJEZQGjGQCTCbTvjA5gtKAkUyAyWTaFyZHUBowkgkwmcyOwpLbiIjmKqe6jYhornKq24iI5iqnuo2IaK6uJkhuIyKaq6MBktuIiObqaoLkNiKiuVqobiMimquN6jYiorkiIiIiIiIiImL3X/oLbM+Mxg9F6dEAAAAASUVORK5CYII=" />
									</defs>
								</svg>
							</button>
							<ul class="dropdown-menu">
								<li><a class="dropdown-item" href="#">Action</a></li>
								<li><a class="dropdown-item" href="#">Another action</a></li>
								<li><a class="dropdown-item" href="#">Something else here</a></li>
							</ul>
						</div>
					</div>
				</div>
				</div>
			</div>
		</nav>

	</header>