<?php
/**
 * Plugin Name:       Lesson 04 — Load Order & Priorities
 * Plugin URI:        https://wordpress.test/
 * Description:       Demo plugin for lesson 04. Shows hook priority and accepted_args with several callbacks on one filter, and logs the boot sequence (plugins_loaded, after_setup_theme, init, wp_loaded).
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            WordPress de 0 a experto
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lesson-04
 *
 * @package Lesson04
 */

declare( strict_types=1 );

namespace Lesson04;

// Block direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VERSION = '1.0.0';

/**
 * Our own filter: build a price-like value transformed by an ordered pipeline.
 *
 * Several callbacks are attached at different priorities. Lower priority runs
 * first, so the output of priority 10 becomes the input of priority 20, and so
 * on — exactly like sortOrder chaining Magento `around` plugins.
 *
 * @return string The fully transformed label.
 */
function build_demo_label(): string {
	$base = 100.0;

	/**
	 * Filters the demo base amount through an ordered callback pipeline.
	 *
	 * @param float  $base     The starting amount.
	 * @param string $currency The currency code used for context.
	 */
	$result = apply_filters( 'lesson_04_amount', $base, 'EUR' );

	return is_string( $result ) ? $result : (string) $result;
}

/**
 * Priority 10 (default): apply a discount. Receives only the amount.
 *
 * Note accepted_args is 1 here, so the second argument ($currency) is NOT
 * passed to this callback even though the hook provides it.
 *
 * @param float $amount The incoming amount.
 * @return float The discounted amount.
 */
function apply_discount( float $amount ): float {
	return $amount * 0.9; // 10% off.
}
add_filter( 'lesson_04_amount', __NAMESPACE__ . '\\apply_discount', 10, 1 );

/**
 * Priority 20: add tax. Runs AFTER the discount because 20 > 10.
 *
 * @param float $amount The amount after earlier callbacks.
 * @return float The taxed amount.
 */
function add_tax( float $amount ): float {
	return $amount * 1.21; // 21% VAT.
}
add_filter( 'lesson_04_amount', __NAMESPACE__ . '\\add_tax', 20, 1 );

/**
 * Priority 30: format with currency. Needs the 2nd argument, so accepted_args = 2.
 *
 * If we registered this with accepted_args = 1, $currency would arrive as null
 * and the formatting would break — the classic accepted_args bug.
 *
 * @param float  $amount   The amount after earlier callbacks.
 * @param string $currency The currency code passed by apply_filters().
 * @return string The formatted, final string.
 */
function format_currency( float $amount, string $currency ): string {
	return sprintf( '%s %.2f', $currency, $amount );
}
add_filter( 'lesson_04_amount', __NAMESPACE__ . '\\format_currency', 30, 2 );

/**
 * Expose the computed label as a shortcode so the order is visible in a page.
 *
 * Registering shortcodes belongs on `init`, not earlier: by `init` the whole
 * plugin/theme stack is loaded and the hook system is fully primed.
 *
 * @return void
 */
function register_shortcode(): void {
	add_shortcode(
		'lesson_04_amount',
		static fn(): string => esc_html( build_demo_label() )
	);
}
add_action( 'init', __NAMESPACE__ . '\\register_shortcode' );

/**
 * Log the boot sequence so the load order is observable in the error log.
 *
 * The same callback is reused across hooks; current_action() tells us which
 * hook is firing right now, in order: plugins_loaded -> after_setup_theme ->
 * init -> wp_loaded.
 *
 * @return void
 */
function trace_boot(): void {
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		error_log( sprintf( '[lesson-04] boot: %s', current_action() ) );
	}
}
add_action( 'plugins_loaded', __NAMESPACE__ . '\\trace_boot' );
add_action( 'after_setup_theme', __NAMESPACE__ . '\\trace_boot' );
add_action( 'init', __NAMESPACE__ . '\\trace_boot' );
add_action( 'wp_loaded', __NAMESPACE__ . '\\trace_boot' );
