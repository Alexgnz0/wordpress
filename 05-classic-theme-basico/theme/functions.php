<?php
/**
 * Lesson 05 theme bootstrap.
 *
 * The functions.php file is the theme's entry point — loaded on every request, it is the
 * closest WordPress has to a service provider / module bootstrap. Here we only
 * declare theme support; lesson 06 adds asset enqueueing, menus and widgets.
 *
 * @package Lesson05
 */

declare( strict_types=1 );

namespace Lesson05;

// Block direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VERSION = '1.0.0';

/**
 * Register core theme features.
 *
 * `after_setup_theme` is the canonical hook for add_theme_support(): it runs
 * once the theme is loaded but before the main query, so WordPress knows which
 * features to wire up for the rest of the request.
 *
 * @return void
 */
function setup(): void {
	// Let WordPress emit the <title> tag (do not hardcode it in header.php).
	add_theme_support( 'title-tag' );

	// Enable featured images (post thumbnails) for posts and pages.
	add_theme_support( 'post-thumbnails' );

	// Output valid HTML5 markup for these core elements instead of XHTML.
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'caption', 'style', 'script' )
	);

	// Load translations from the theme's /languages folder.
	load_theme_textdomain( 'lesson-05', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\\setup' );
