<?php
/**
 * Plugin Name:       Lesson 09 — Static Block (@wordpress/scripts)
 * Description:       A first static Gutenberg block built with @wordpress/scripts and block.json.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            WordPress guided course
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lesson-09
 *
 * @package Lesson09
 */

namespace Lesson09;

defined( 'ABSPATH' ) || exit;

/**
 * Register the block from its compiled metadata.
 *
 * The register_block_type() call receives the build/ directory, where wp-scripts copies
 * the processed block.json. block.json is the single source of truth, so name,
 * attributes, supports and assets all come from there.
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
