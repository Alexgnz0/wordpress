<?php
/**
 * Header template with the registered primary menu.
 *
 * @package Lesson06
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="site-container">
	<header class="site-header">
		<p class="site-title">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php bloginfo( 'name' ); ?>
			</a>
		</p>

		<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'lesson-06' ); ?>">
			<?php
			// Render the menu assigned to the 'primary' location in wp-admin.
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav-menu',
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>
	</header>

	<div class="site-columns">
		<main id="content" class="site-content">
