<?php
/**
 * Header template, pulled in by get_header().
 *
 * Opens the document and the .site-container that footer.php closes. Because we
 * declared add_theme_support('title-tag'), we do NOT print a <title> here:
 * wp_head() does it for us.
 *
 * @package Lesson05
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
		<?php
		$lesson_05_description = get_bloginfo( 'description', 'display' );
		if ( $lesson_05_description ) :
			?>
			<p class="site-description"><?php echo esc_html( $lesson_05_description ); ?></p>
		<?php endif; ?>
	</header>

	<main id="content" class="site-content">
