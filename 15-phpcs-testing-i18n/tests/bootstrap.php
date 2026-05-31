<?php
/**
 * PHPUnit bootstrap for the lesson 15 test suite.
 *
 * Loads the WordPress test library (the "WP test suite") and then our plugin,
 * so tests run against a real, throwaway WordPress install. This is the WP
 * analogue of Laravel's `tests/bootstrap.php` + `RefreshDatabase`: each test
 * runs inside a DB transaction that is rolled back afterwards.
 *
 * Install the test library once with WP-CLI's scaffolder, e.g.:
 *   ddev exec bin/install-wp-tests.sh wordpress_test root '' db latest
 * which sets WP_TESTS_DIR. We honour that env var (falling back to /tmp).
 *
 * @package Lesson15
 */

declare( strict_types=1 );

// Where the WordPress PHPUnit test library lives.
$_tests_dir = getenv( 'WP_TESTS_DIR' );

if ( ! $_tests_dir ) {
	$_tests_dir = rtrim( sys_get_temp_dir(), '/\\' ) . '/wordpress-tests-lib';
}

$_functions = $_tests_dir . '/includes/functions.php';

if ( ! file_exists( $_functions ) ) {
	echo "Could not find the WordPress test suite at {$_tests_dir}." . PHP_EOL; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CLI test bootstrap diagnostic, no user input.
	echo 'Set WP_TESTS_DIR or run install-wp-tests.sh first.' . PHP_EOL;
	exit( 1 );
}

// Give access to tests_add_filter().
require_once $_functions;

/**
 * Manually load the plugin under test before WordPress finishes booting.
 *
 * @return void
 */
function _lesson15_manually_load_plugin(): void {
	require dirname( __DIR__ ) . '/plugin/lesson-15-greeter.php';
}
tests_add_filter( 'muplugins_loaded', '_lesson15_manually_load_plugin' );

// Start up the WP testing environment.
require $_tests_dir . '/includes/bootstrap.php';
