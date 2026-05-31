<?php
/**
 * Plugin Name:       Lesson 10 — Dynamic Block (render PHP)
 * Description:       A dynamic Gutenberg block (Latest Books) rendered server-side via render.php.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            WordPress guided course
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lesson-10
 *
 * @package Lesson10
 */

namespace Lesson10;

defined( 'ABSPATH' ) || exit;

/**
 * Register a minimal "book" custom post type so the block has data to render.
 *
 * @return void
 */
function register_book_cpt(): void {
	register_post_type(
		'book',
		array(
			'label'        => __( 'Books', 'lesson-10' ),
			'public'       => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-book',
			'supports'     => array( 'title', 'editor', 'thumbnail' ),
			'has_archive'  => true,
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\\register_book_cpt' );

/**
 * Register the dynamic block from its compiled metadata.
 *
 * The register_block_type() call points at build/, where wp-scripts copies the processed
 * block.json. The "render": "file:./render.php" entry wires the server-side
 * markup; save returns null on the JS side.
 *
 * @return void
 */
function register_block(): void {
	$build_dir = __DIR__ . '/build';

	if ( ! file_exists( $build_dir . '/block.json' ) ) {
		return;
	}

	register_block_type( $build_dir );
}
add_action( 'init', __NAMESPACE__ . '\\register_block' );
