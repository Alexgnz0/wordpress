<?php
/**
 * Plugin Name:       Lesson 03 — Actions & Filters
 * Plugin URI:        https://wordpress.test/
 * Description:       Demo plugin for lesson 03. Hooks an action on init/wp_footer and a filter on the_content, and fires its own custom action and filter.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            WordPress de 0 a experto
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lesson-03
 *
 * @package Lesson03
 */

declare( strict_types=1 );

namespace Lesson03;

// Block direct access (every plugin file should do this).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VERSION = '1.0.0';

/**
 * ACTION example: do something at `init` (no return value).
 *
 * `init` runs on every request after WordPress is fully loaded but before
 * the response is built. It is the canonical place to register CPTs,
 * taxonomies, shortcodes, etc. Here we only log to prove the wiring works.
 *
 * @return void
 */
function on_init(): void {
	// Actions DO NOT return; they perform side effects.
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		error_log( '[lesson-03] action: init fired' );
	}
}
add_action( 'init', __NAMESPACE__ . '\\on_init' );

/**
 * ACTION example: print a tiny marker in the footer of the front end.
 *
 * `wp_footer` is fired by the theme via `do_action( 'wp_footer' )` near the
 * closing body tag. Echoing here is correct because the hook's job is to emit
 * output, not to transform a value.
 *
 * @return void
 */
function render_footer_badge(): void {
	if ( is_admin() ) {
		return;
	}

	printf(
		'<!-- lesson-03 was here: %s -->' . "\n",
		esc_html( current_action() )
	);
}
add_action( 'wp_footer', __NAMESPACE__ . '\\render_footer_badge' );

/**
 * FILTER example: append a reading-time note to the post content.
 *
 * A filter ALWAYS receives a value and MUST return a (possibly modified) value.
 * Forgetting the `return` here would blank out every post body on the site.
 *
 * @param string $content The post content HTML.
 * @return string The filtered content.
 */
function append_reading_time( string $content ): string {
	// Only touch the main content of a single post on the front end.
	if ( is_admin() || ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$words   = str_word_count( wp_strip_all_tags( $content ) );
	$minutes = max( 1, (int) ceil( $words / 200 ) );

	/**
	 * Custom FILTER: let other code change the words-per-minute basis or the
	 * final label. This is how you expose extension points in your own plugin,
	 * exactly like emitting an event other modules can transform.
	 */
	$label = apply_filters(
		'lesson_03_reading_time_label',
		sprintf(
			/* translators: %d: estimated reading time in minutes. */
			_n( 'Estimated reading time: %d minute.', 'Estimated reading time: %d minutes.', $minutes, 'lesson-03' ),
			$minutes
		),
		$minutes,
		$words
	);

	$note = '<p class="lesson-03-reading-time"><em>' . esc_html( $label ) . '</em></p>';

	return $content . $note;
}
add_filter( 'the_content', __NAMESPACE__ . '\\append_reading_time' );

/**
 * Custom ACTION: fire our own event so other plugins can hook in.
 *
 * `do_action()` is the WordPress equivalent of dispatching a Magento event:
 * we name the hook, pass context, and anyone may listen with `add_action()`.
 *
 * @param \WP_Post $post The post being rendered.
 * @return void
 */
function fire_after_render( \WP_Post $post ): void {
	/**
	 * Fires after lesson 03 has rendered a singular post.
	 *
	 * @param \WP_Post $post The current post object.
	 */
	do_action( 'lesson_03_after_render', $post );
}

/**
 * Example listener for our own custom action.
 *
 * @param \WP_Post $post The current post object.
 * @return void
 */
function log_after_render( \WP_Post $post ): void {
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		error_log( sprintf( '[lesson-03] custom action lesson_03_after_render for post #%d', $post->ID ) );
	}
}
add_action( 'lesson_03_after_render', __NAMESPACE__ . '\\log_after_render' );

/**
 * Wire the custom action into the real render pipeline via `the_post`.
 *
 * `the_post` is fired by The Loop (`the_post()`), giving us a clean place to
 * emit our own event with the current post as context.
 *
 * @param \WP_Post $post The post just set up by the loop.
 * @return void
 */
function on_the_post( \WP_Post $post ): void {
	if ( is_singular() && is_main_query() ) {
		fire_after_render( $post );
	}
}
add_action( 'the_post', __NAMESPACE__ . '\\on_the_post' );
