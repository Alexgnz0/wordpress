<?php
/**
 * Lifecycle tracer for WordPress requests.
 *
 * Hooks the main bootstrap actions and logs a timestamp for each one to the
 * PHP error log, so you can observe the order in which WordPress boots.
 *
 * Two ways to use it:
 *
 *   1. As a mu-plugin (works for real web requests AND wp-cli):
 *        ln -s "$(pwd)/00-entorno-y-wp-cli/trace-request.php" \
 *              wp-content/mu-plugins/lesson-00-trace.php
 *      Then load https://wordpress.test and tail the log:
 *        ddev logs -f
 *      Remove the symlink when done.
 *
 *   2. One-off, inside the WP-CLI bootstrap (no template_redirect there):
 *        ddev wp eval-file 00-entorno-y-wp-cli/trace-request.php
 *
 * @package lesson-00
 */

declare( strict_types = 1 );

namespace Lesson00\Trace;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers a logger on every relevant lifecycle hook.
 *
 * Hooks fire in this order during a normal front-end request:
 * muplugins_loaded -> plugins_loaded -> after_setup_theme -> init ->
 * wp_loaded -> wp -> template_redirect.
 *
 * In a WP-CLI run, the request stops at wp_loaded, so `wp` and
 * `template_redirect` never fire. That is the lesson: same bootstrap,
 * different tail.
 *
 * @return void
 */
function register_tracers(): void {
	$start = defined( 'WP_START_TIMESTAMP' ) ? WP_START_TIMESTAMP : microtime( true );

	$hooks = array(
		'muplugins_loaded',
		'plugins_loaded',
		'after_setup_theme',
		'init',
		'wp_loaded',
		'wp',
		'template_redirect',
	);

	foreach ( $hooks as $hook ) {
		add_action(
			$hook,
			static function () use ( $hook, $start ): void {
				$elapsed = ( microtime( true ) - (float) $start ) * 1000;
				// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
				error_log( sprintf( '[lesson-00][lifecycle] %-18s @ %7.2f ms', $hook, $elapsed ) );
			},
			0
		);
	}
}

register_tracers();
