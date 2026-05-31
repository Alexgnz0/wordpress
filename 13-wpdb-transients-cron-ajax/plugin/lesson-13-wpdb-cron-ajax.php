<?php
/**
 * Plugin Name:       Lesson 13 — WPDB, Transients, WP-Cron & AJAX
 * Plugin URI:        https://wordpress.test/
 * Description:       Demo plugin for lesson 13. Runs a raw $wpdb->prepare() query cached with the Transients API (cache-aside), schedules a custom-interval WP-Cron event that refreshes the cache, and exposes a nonce-protected admin-ajax endpoint that returns the cached stats as JSON.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            WordPress de 0 a experto
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lesson-13
 *
 * @package Lesson13
 */

declare( strict_types=1 );

namespace Lesson13;

// Block direct access (every plugin file should do this).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VERSION       = '1.0.0';
const TRANSIENT_KEY = 'lesson_13_post_stats';
const TRANSIENT_TTL = 15 * MINUTE_IN_SECONDS;
const CRON_HOOK     = 'lesson_13_refresh_stats';
const CRON_SCHEDULE = 'lesson_13_five_minutes';
const AJAX_ACTION   = 'lesson_13_get_stats';
const NONCE_ACTION  = 'lesson_13_stats';

/**
 * Run a raw aggregate query, counting published posts grouped by post type.
 *
 * `$wpdb` is the WordPress analogue of Magento's ResourceConnection: a thin
 * gateway to the raw SQL connection. Reach for it only when WP_Query / the
 * options API cannot express what you need (here, a GROUP BY aggregate).
 *
 * The non-negotiable rule: every dynamic value goes through `$wpdb->prepare()`,
 * which is the parameterized-query / bound-parameter mechanism. Concatenating
 * input into SQL is the classic SQL-injection hole. `$wpdb->posts` is the
 * prefixed table name ("wp_posts"); never hardcode the prefix.
 *
 * @return array<int, array<string, int|string>> Rows of { post_type, total }.
 */
function query_post_stats(): array {
	global $wpdb;

	$status = 'publish';

	// %s is bound safely by prepare(); table name comes from the trusted object.
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- intentional raw query for the lesson; cached below.
	$rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT post_type, COUNT(*) AS total
			 FROM {$wpdb->posts}
			 WHERE post_status = %s
			 GROUP BY post_type
			 ORDER BY total DESC",
			$status
		),
		ARRAY_A
	);

	return array_map(
		static function ( array $row ): array {
			return array(
				'post_type' => (string) $row['post_type'],
				'total'     => (int) $row['total'],
			);
		},
		$rows ?? array()
	);
}

/**
 * Cache-aside accessor: return the stats from the transient, or compute + store.
 *
 * The Transients API is WordPress' built-in expiring cache (≈ Redis SET ... EX).
 * `get_transient()` returns false on a miss OR on expiry, so the standard
 * pattern is: try the cache, and on false recompute and `set_transient()` with
 * a TTL. With a persistent object cache (Redis) transients live in memory;
 * otherwise they are stored in `wp_options`.
 *
 * @param bool $force When true, bypass the cache and recompute (used by cron).
 * @return array<int, array<string, int|string>>
 */
function get_post_stats( bool $force = false ): array {
	if ( ! $force ) {
		$cached = get_transient( TRANSIENT_KEY );
		if ( false !== $cached && is_array( $cached ) ) {
			return $cached;
		}
	}

	$stats = query_post_stats();
	set_transient( TRANSIENT_KEY, $stats, TRANSIENT_TTL );

	return $stats;
}

/**
 * Register a custom cron interval via the `cron_schedules` filter.
 *
 * WP-Cron ships with hourly/twicedaily/daily only. To get any other cadence you
 * add it through this filter (≈ defining your own <schedule> in Magento's
 * crontab.xml). The key here, CRON_SCHEDULE, is what `wp_schedule_event()` uses.
 *
 * @param array<string, array<string, int|string>> $schedules Existing schedules.
 * @return array<string, array<string, int|string>>
 */
function add_cron_schedule( array $schedules ): array {
	$schedules[ CRON_SCHEDULE ] = array(
		'interval' => 5 * MINUTE_IN_SECONDS,
		'display'  => __( 'Every five minutes (lesson 13)', 'lesson-13' ),
	);

	return $schedules;
}
add_filter( 'cron_schedules', __NAMESPACE__ . '\\add_cron_schedule' );

/**
 * The cron callback: force-refresh the cached stats.
 *
 * IMPORTANT WP-Cron caveat: it is "pseudo-cron". Events do not fire on a system
 * timer — they are checked on the next page load after the due time, so a
 * low-traffic site runs them late. In production you typically set
 * `define('DISABLE_WP_CRON', true);` and trigger wp-cron.php from a real system
 * crontab (e.g. * * * * * curl .../wp-cron.php?doing_wp_cron) for reliability.
 *
 * @return void
 */
function refresh_stats(): void {
	get_post_stats( true );
}
add_action( CRON_HOOK, __NAMESPACE__ . '\\refresh_stats' );

/**
 * Activation: schedule the recurring event if it is not already scheduled.
 *
 * `wp_next_scheduled()` guards against duplicate registrations (scheduling the
 * same hook twice creates two parallel events). This is the cron equivalent of
 * an idempotent Setup/Patch.
 *
 * @return void
 */
function on_activate(): void {
	if ( ! wp_next_scheduled( CRON_HOOK ) ) {
		wp_schedule_event( time(), CRON_SCHEDULE, CRON_HOOK );
	}
}
register_activation_hook( __FILE__, __NAMESPACE__ . '\\on_activate' );

/**
 * Deactivation: unschedule the event and drop the cache. Always clean up — an
 * orphaned cron event keeps firing a callback that no longer exists.
 *
 * @return void
 */
function on_deactivate(): void {
	$timestamp = wp_next_scheduled( CRON_HOOK );
	if ( false !== $timestamp ) {
		wp_unschedule_event( $timestamp, CRON_HOOK );
	}
	delete_transient( TRANSIENT_KEY );
}
register_deactivation_hook( __FILE__, __NAMESPACE__ . '\\on_deactivate' );

/**
 * Enqueue a tiny admin script and hand it the AJAX URL + a fresh nonce.
 *
 * `wp_localize_script()` injects a JS object so the front end knows where to
 * POST and carries a nonce — the CSRF token of WordPress. The nonce ties the
 * request to the current user + action, exactly like a Laravel @csrf field.
 *
 * @param string $hook_suffix Current admin page.
 * @return void
 */
function enqueue_admin_assets( string $hook_suffix ): void {
	if ( 'index.php' !== $hook_suffix ) {
		return; // Only on the Dashboard, to keep the demo focused.
	}

	wp_register_script( 'lesson-13-stats', '', array(), VERSION, true );
	wp_enqueue_script( 'lesson-13-stats' );

	wp_localize_script(
		'lesson-13-stats',
		'lesson13Ajax',
		array(
			'url'    => admin_url( 'admin-ajax.php' ),
			'action' => AJAX_ACTION,
			'nonce'  => wp_create_nonce( NONCE_ACTION ),
		)
	);
}
add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\\enqueue_admin_assets' );

/**
 * Admin-ajax handler: verify the nonce, then return the cached stats as JSON.
 *
 * `wp_ajax_{action}` fires for logged-in users; `wp_ajax_nopriv_{action}` would
 * cover logged-out ones (not used here). `check_ajax_referer()` validates the
 * nonce and dies with a 403 on failure — skipping it is the most common AJAX
 * security hole. Note: for new public APIs the REST API (lesson 12) is usually
 * the better tool; admin-ajax remains common in wp-admin and legacy code.
 *
 * @return void
 */
function handle_ajax_stats(): void {
	// Second arg is the request field carrying the nonce; third (true) makes a
	// failed check send a 403 and stop, instead of returning false.
	check_ajax_referer( NONCE_ACTION, 'nonce', true );

	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( array( 'message' => __( 'Forbidden.', 'lesson-13' ) ), 403 );
	}

	wp_send_json_success( array( 'stats' => get_post_stats() ) );
}
add_action( 'wp_ajax_' . AJAX_ACTION, __NAMESPACE__ . '\\handle_ajax_stats' );
