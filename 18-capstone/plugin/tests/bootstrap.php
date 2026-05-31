<?php
/**
 * PHPUnit bootstrap for the Book Reviews plugin.
 *
 * Loads the WordPress test suite and the plugin. Set up the test suite once with:
 *   ddev exec bin/install-wp-tests.sh wordpress_test root '' db latest
 * or point WP_TESTS_DIR at an existing checkout of the WP develop test library.
 *
 * @package BookReviews
 */

declare( strict_types=1 );

$book_reviews_tests_dir = getenv( 'WP_TESTS_DIR' );

if ( false === $book_reviews_tests_dir ) {
	$book_reviews_tests_dir = rtrim( sys_get_temp_dir(), '/\\' ) . '/wordpress-tests-lib';
}

$book_reviews_functions = $book_reviews_tests_dir . '/includes/functions.php';

if ( ! is_readable( $book_reviews_functions ) ) {
	echo 'Could not find the WordPress test suite at ' . esc_html( $book_reviews_tests_dir ) . PHP_EOL;
	echo 'Run the install-wp-tests helper or set WP_TESTS_DIR first.' . PHP_EOL;
	exit( 1 );
}

require_once $book_reviews_functions;

/**
 * Load the plugin under test before WordPress finishes booting.
 */
tests_add_filter(
	'muplugins_loaded',
	static function (): void {
		require dirname( __DIR__ ) . '/book-reviews.php';
	}
);

require $book_reviews_tests_dir . '/includes/bootstrap.php';
