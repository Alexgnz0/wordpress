<?php
/**
 * Seed / cleanup script for lesson 02 (WP_Query & The Loop).
 *
 * Ensures a 'news' category exists, creates a few demo posts in it, marks some
 * as featured with a numeric priority, so the [lesson02_featured] shortcode has
 * something to render.
 *
 * Run inside the WP-CLI bootstrap:
 *
 *   ddev wp eval-file 02-wp-query-y-the-loop/seed.php
 *   ddev wp eval-file 02-wp-query-y-the-loop/seed.php --cleanup
 *
 * @package lesson-02
 */

declare( strict_types = 1 );

namespace Lesson02\Seed;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const PRIORITY_META = 'lesson02_priority';
const FEATURED_META = 'lesson02_featured';
const CATEGORY_SLUG = 'news';
const POST_PREFIX   = 'Lesson 02 featured';

/**
 * Detects the --cleanup flag.
 *
 * @return bool
 */
function wants_cleanup(): bool {
	$argv = isset( $GLOBALS['argv'] ) && is_array( $GLOBALS['argv'] ) ? $GLOBALS['argv'] : array();
	return in_array( '--cleanup', $argv, true );
}

/**
 * Ensures the demo category exists and returns its term ID.
 *
 * @return int
 */
function ensure_category(): int {
	$term = term_exists( CATEGORY_SLUG, 'category' );
	if ( $term && isset( $term['term_id'] ) ) {
		return (int) $term['term_id'];
	}

	$created = wp_insert_term( 'News', 'category', array( 'slug' => CATEGORY_SLUG ) );
	if ( is_wp_error( $created ) ) {
		\WP_CLI::error( $created->get_error_message() );
	}

	return (int) $created['term_id'];
}

/**
 * Removes seeded posts (and leaves the category in place).
 *
 * @return void
 */
function cleanup(): void {
	$posts = get_posts(
		array(
			'post_type'     => 'post',
			'post_status'   => 'any',
			'numberposts'   => -1,
			'fields'        => 'ids',
			's'             => POST_PREFIX,
			'no_found_rows' => true,
		)
	);

	foreach ( $posts as $post_id ) {
		wp_delete_post( (int) $post_id, true );
	}

	\WP_CLI::success( sprintf( 'Removed %d lesson 02 demo posts.', count( $posts ) ) );
}

/**
 * Creates demo posts with featured flag + priority.
 *
 * @return void
 */
function seed(): void {
	$category_id = ensure_category();

	$specs = array(
		array(
			'priority' => 30,
			'featured' => true,
		),
		array(
			'priority' => 20,
			'featured' => true,
		),
		array(
			'priority' => 10,
			'featured' => true,
		),
		array(
			'priority' => 5,
			'featured' => false,
		),
	);

	$created = 0;
	foreach ( $specs as $i => $spec ) {
		$post_id = wp_insert_post(
			array(
				'post_title'    => sprintf( '%s #%d', POST_PREFIX, $i + 1 ),
				'post_content'  => 'Demo content for lesson 02 WP_Query practice.',
				'post_status'   => 'publish',
				'post_type'     => 'post',
				'post_category' => array( $category_id ),
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			\WP_CLI::warning( $post_id->get_error_message() );
			continue;
		}

		update_post_meta( $post_id, PRIORITY_META, (int) $spec['priority'] );
		if ( $spec['featured'] ) {
			update_post_meta( $post_id, FEATURED_META, '1' );
		}
		++$created;
	}

	\WP_CLI::success(
		sprintf(
			"Seeded %d posts in category '%s'. Try: [lesson02_featured category=\"%s\"]",
			$created,
			CATEGORY_SLUG,
			CATEGORY_SLUG
		)
	);
}

if ( wants_cleanup() ) {
	cleanup();
} else {
	seed();
}
