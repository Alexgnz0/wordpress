<?php
/**
 * Lesson 06 theme bootstrap.
 *
 * Adds, on top of the lesson 05 basics, the three pillars of a presentational
 * classic theme: correct asset loading, navigation menus and widget areas.
 *
 * @package Lesson06
 */

declare( strict_types=1 );

namespace Lesson06;

// Block direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VERSION = '1.0.0';

/**
 * Register core theme features and a navigation menu location.
 *
 * @return void
 */
function setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'caption', 'style', 'script' )
	);

	// Register a menu LOCATION (a slot). The actual menu is assigned in wp-admin.
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'lesson-06' ),
		)
	);

	load_theme_textdomain( 'lesson-06', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\\setup' );

/**
 * Enqueue front-end styles and scripts the WordPress way.
 *
 * Never hardcode <link> or <script> tags in the templates: enqueueing lets
 * WordPress and plugins manage dependencies, versioning (cache busting) and load
 * order. The version string busts the browser cache when VERSION changes.
 *
 * @return void
 */
function enqueue_assets(): void {
	// get_stylesheet_uri() resolves to this theme's style.css (the manifest).
	wp_enqueue_style(
		'lesson-06-style',
		get_stylesheet_uri(),
		array(),
		VERSION
	);

	// The real CSS, declared as the dependant of the manifest handle.
	wp_enqueue_style(
		'lesson-06-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'lesson-06-style' ),
		VERSION
	);

	// A small script, loaded in the footer (last arg = true).
	wp_enqueue_script(
		'lesson-06-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_assets' );

/**
 * Register a widgetised sidebar area.
 *
 * The register_sidebar() call declares WHERE widgets can go; dynamic_sidebar() in the
 * template renders whatever the admin dropped into it. Since WP 5.8 these areas
 * use the block-based widgets screen by default.
 *
 * @return void
 */
function register_widget_areas(): void {
	register_sidebar(
		array(
			'name'          => __( 'Main Sidebar', 'lesson-06' ),
			'id'            => 'sidebar-main',
			'description'   => __( 'Widgets shown beside the content.', 'lesson-06' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', __NAMESPACE__ . '\\register_widget_areas' );
