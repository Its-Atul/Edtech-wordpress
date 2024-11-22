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


	<header id="masthead" class="site-header">
		<!-- <div class="site-branding">
			<?php
			the_custom_logo();
			if (is_front_page() && is_home()) :
			?>
				<h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></h1>
			<?php
			else :
			?>
				<p class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></p>
			<?php
			endif;
			$gyanxp_description = get_bloginfo('description', 'display');
			if ($gyanxp_description || is_customize_preview()) :
			?>
				<p class="site-description"><?php echo $gyanxp_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
											?></p>
			<?php endif; ?>
		</div> -->

		<nav class="navbar navbar-expand-md navbar-light bg-">
			<div class="container">
				<a class="navbar-brand" href="<?php echo esc_url(home_url('/')); ?>">
					<?php if (has_custom_logo()) : ?>
						<?php echo get_custom_logo(); ?>
					<?php else : ?>
						<span class="site-name"><?php echo esc_html(get_bloginfo('name')); ?></span>
					<?php endif; ?>
				</a>

				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="<?php esc_attr_e('Primary Menu', 'gyanxp'); ?>">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="collapse navbar-collapse position-relative" id="navbarSupportedContent">
					<?php
					// wp_nav_menu with Mega Menu Walker
					wp_nav_menu([
						'theme_location'  => 'primary',
						'container'        => 'div',
						'container_class'  => 'collapse navbar-collapse',
						'container_id'     => 'navbarSupportedContent',
						'menu_class'       => 'navbar-nav me-auto mb-2 mb-lg-0',
						'walker'           => new Bootstrap_5_Mega_Menu_Walker(),
						'depth'            => 3,  // Specify the number of levels you want to display
						'fallback_cb'      => '__return_empty_string',
					]);
					?>
				</div>
			</div>
		</nav>

	</header>