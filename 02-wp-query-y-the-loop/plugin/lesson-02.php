<?php
/**
 * Plugin Name:       Lesson 02 — WP_Query & The Loop
 * Description:        Demo plugin: a [lesson02_featured] shortcode that runs a secondary WP_Query (tax_query + meta_query) and renders the result with The Loop.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            WordPress de 0 a experto
 * Text Domain:       lesson-02
 *
 * @package lesson-02
 */

declare( strict_types = 1 );

namespace Lesson02;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const PRIORITY_META = 'lesson02_priority';
const FEATURED_META = 'lesson02_featured';

/**
 * Registers the demo shortcode.
 *
 * @return void
 */
function bootstrap(): void {
	add_shortcode( 'lesson02_featured', __NAMESPACE__ . '\\render_featured' );
}
add_action( 'init', __NAMESPACE__ . '\\bootstrap' );

/**
 * Builds the secondary query for featured posts.
 *
 * Featured posts in a given category, ordered by a numeric priority meta.
 *
 * @param string $category_slug Category slug to filter by.
 * @param int    $limit         Max number of posts to return.
 * @return \WP_Query The query object (caller must reset post data).
 */
function get_featured_query( string $category_slug = 'news', int $limit = 5 ): \WP_Query {
	return new \WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $limit,
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
			'orderby'             => 'meta_value_num',
			'meta_key'            => PRIORITY_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'order'               => 'DESC',
			'tax_query'           => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'category',
					'field'    => 'slug',
					'terms'    => array( $category_slug ),
				),
			),
			'meta_query'          => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => FEATURED_META,
					'value'   => '1',
					'compare' => '=',
				),
			),
		)
	);
}

/**
 * Shortcode callback: renders the featured posts list.
 *
 * Usage: [lesson02_featured category="news" limit="5"]
 *
 * @param array<string,string>|string $atts Shortcode attributes.
 * @return string HTML markup (escaped).
 */
function render_featured( $atts ): string {
	$atts = shortcode_atts(
		array(
			'category' => 'news',
			'limit'    => '5',
		),
		$atts,
		'lesson02_featured'
	);

	$query = get_featured_query( (string) $atts['category'], (int) $atts['limit'] );

	if ( ! $query->have_posts() ) {
		wp_reset_postdata();
		return '<p>' . esc_html__( 'No featured posts found.', 'lesson-02' ) . '</p>';
	}

	$out = '<ul class="lesson02-featured">';
	while ( $query->have_posts() ) {
		$query->the_post();
		$out .= sprintf(
			'<li><a href="%1$s">%2$s</a></li>',
			esc_url( (string) get_permalink() ),
			esc_html( get_the_title() )
		);
	}
	$out .= '</ul>';

	// CRITICAL: restore the global $post of the main query.
	wp_reset_postdata();

	return $out;
}
