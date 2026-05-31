<?php
/**
 * Plugin Name:       Lesson 15 — Quality: WPCS, PHPUnit & i18n
 * Plugin URI:        https://wordpress.test/
 * Description:       Demo plugin for lesson 15. A small, fully internationalized greeter ([lesson15_greeting] shortcode) used to practice WPCS/PHPCS, PHPUnit on the WordPress test suite, and i18n with a .pot file.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            WordPress de 0 a experto
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lesson-15
 * Domain Path:       /languages
 *
 * @package Lesson15
 */

declare( strict_types=1 );

namespace Lesson15;

// Block direct access (every plugin file should do this).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VERSION = '1.0.0';

/**
 * Load the plugin's translations.
 *
 * `load_plugin_textdomain` tells WordPress where to find the compiled `.mo`
 * files for our text-domain. Since WP 4.6 core also auto-loads translations
 * hosted on translate.wordpress.org, but bundling our own `/languages` folder
 * keeps the plugin self-contained — the analogue of shipping `lang/` files with
 * a Laravel package.
 *
 * @return void
 */
function load_textdomain(): void {
	load_plugin_textdomain(
		'lesson-15',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);
}
add_action( 'init', __NAMESPACE__ . '\\load_textdomain' );

/**
 * Build a localized greeting for a given name.
 *
 * Pure function (no echo, no superglobals) so it is trivial to unit-test. It
 * shows the three core i18n helpers:
 *   - `__()`            : translate a string, return it.
 *   - placeholders      : never concatenate translatable fragments; use printf
 *                         style `%s` so translators can reorder.
 *   - `esc_html__()`    : translate AND escape in one call, for output.
 *
 * @param string $name Display name to greet (already trusted/sanitized).
 * @return string Escaped, translated greeting safe to print as HTML.
 */
function build_greeting( string $name ): string {
	if ( '' === trim( $name ) ) {
		return esc_html__( 'Hello there!', 'lesson-15' );
	}

	// translators: %s is the visitor's name.
	$template = __( 'Hello, %s!', 'lesson-15' );

	return esc_html( sprintf( $template, $name ) );
}

/**
 * Build a pluralized "items" label using `_n()`.
 *
 * `_n()` picks the singular or plural form according to $count and the locale's
 * plural rules — the WP analogue of Laravel's `trans_choice()`.
 *
 * @param int $count Number of items.
 * @return string Escaped, translated, pluralized label.
 */
function build_item_label( int $count ): string {
	$label = sprintf(
		/* translators: %s is a formatted item count. */
		_n( '%s item', '%s items', $count, 'lesson-15' ),
		number_format_i18n( $count )
	);

	return esc_html( $label );
}

/**
 * Render the [lesson15_greeting name="..."] shortcode.
 *
 * @param array<string, string>|string $atts Shortcode attributes.
 * @return string HTML output.
 */
function render_greeting_shortcode( $atts ): string {
	$atts = shortcode_atts(
		array(
			'name'  => '',
			'count' => '0',
		),
		$atts,
		'lesson15_greeting'
	);

	$name  = sanitize_text_field( (string) $atts['name'] );
	$count = absint( $atts['count'] );

	return sprintf(
		'<p class="lesson-15-greeting">%1$s <span class="lesson-15-count">%2$s</span></p>',
		build_greeting( $name ),
		build_item_label( $count )
	);
}
add_shortcode( 'lesson15_greeting', __NAMESPACE__ . '\\render_greeting_shortcode' );
