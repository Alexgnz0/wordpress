<?php
/**
 * Uninstall handler for Book Reviews.
 *
 * Runs ONLY when the user deletes the plugin from the admin — never on a simple
 * deactivate. This is the right place for destructive cleanup, the analogue of
 * a Magento module's uninstall routine.
 *
 * @package BookReviews
 */

declare( strict_types=1 );

// If uninstall is not called from WordPress, bail.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'book_reviews_settings' );

// Remove cached lists (transients are not auto-cleaned).
// TODO (exercise): also delete the per-page transient variants
// (book_reviews_recent_*, book_reviews_recent_block_*) with a $wpdb LIKE
// query, and decide whether to delete the book_review posts + meta.
delete_transient( 'book_reviews_recent' );
