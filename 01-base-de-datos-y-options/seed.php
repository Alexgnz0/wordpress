<?php
/**
 * Seed / cleanup script for lesson 01 (database & options).
 *
 * Creates a demo post with one scalar meta and one array (serialized) meta,
 * plus a site option, so you have real EAV-style data to inspect.
 *
 * Run it inside the WP-CLI bootstrap:
 *
 *   ddev wp eval-file 01-base-de-datos-y-options/seed.php
 *   ddev wp eval-file 01-base-de-datos-y-options/seed.php --cleanup
 *
 * Then explore:
 *
 *   ddev wp post list --post_type=post --fields=ID,post_title
 *   ddev wp post meta list <ID>
 *   ddev wp option get lesson01_settings
 *
 * @package lesson-01
 */

declare( strict_types = 1 );

namespace Lesson01\Seed;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const POST_SLUG  = 'lesson-01-demo';
const OPTION_KEY = 'lesson01_settings';

/**
 * Detects the --cleanup flag from the WP-CLI argv.
 *
 * @return bool True when the script should remove the seeded data.
 */
function wants_cleanup(): bool {
	$argv = isset( $GLOBALS['argv'] ) && is_array( $GLOBALS['argv'] ) ? $GLOBALS['argv'] : array();
	return in_array( '--cleanup', $argv, true );
}

/**
 * Finds the demo post by slug, if it exists.
 *
 * @return int Post ID, or 0 when not found.
 */
function find_demo_post(): int {
	$existing = get_posts(
		array(
			'name'          => POST_SLUG,
			'post_type'     => 'post',
			'post_status'   => 'any',
			'numberposts'   => 1,
			'fields'        => 'ids',
			'no_found_rows' => true,
		)
	);

	return $existing ? (int) $existing[0] : 0;
}

/**
 * Removes the seeded post and option.
 *
 * @return void
 */
function cleanup(): void {
	$post_id = find_demo_post();
	if ( $post_id ) {
		wp_delete_post( $post_id, true );
		\WP_CLI::log( "Deleted demo post {$post_id}." );
	}
	delete_option( OPTION_KEY );
	\WP_CLI::success( 'Lesson 01 demo data removed.' );
}

/**
 * Creates the demo post, its meta and the site option (idempotent).
 *
 * @return void
 */
function seed(): void {
	$post_id = find_demo_post();

	if ( ! $post_id ) {
		$post_id = wp_insert_post(
			array(
				'post_title'   => 'Lesson 01 demo',
				'post_name'    => POST_SLUG,
				'post_content' => 'Demo content created by lesson 01 to inspect wp_posts / wp_postmeta.',
				'post_status'  => 'publish',
				'post_type'    => 'post',
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			\WP_CLI::error( $post_id->get_error_message() );
		}
	}

	// Scalar meta.
	update_post_meta( $post_id, 'lesson01_subtitle', 'EAV in WordPress, by example' );

	// Array meta: WordPress serializes this into the text meta_value column.
	update_post_meta(
		$post_id,
		'lesson01_specs',
		array(
			'difficulty' => 'intro',
			'minutes'    => 50,
			'tags'       => array( 'database', 'options', 'meta' ),
		)
	);

	// Site option (≈ core_config_data). autoload defaults to 'yes' here.
	update_option(
		OPTION_KEY,
		array(
			'version'    => '1.0.0',
			'show_specs' => true,
		),
		false // autoload = no: this value is only read on demand.
	);

	\WP_CLI::success( "Seeded demo post {$post_id} with meta + option '" . OPTION_KEY . "'." );
}

if ( wants_cleanup() ) {
	cleanup();
} else {
	seed();
}
