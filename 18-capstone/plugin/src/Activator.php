<?php
/**
 * Activation / deactivation lifecycle.
 *
 * @package BookReviews
 */

declare( strict_types=1 );

namespace BookReviews;

use BookReviews\Admin\SettingsPage;
use BookReviews\PostType\BookReviewPostType;
use BookReviews\PostType\ReviewGenreTaxonomy;

/**
 * Runs once on activation/deactivation.
 *
 * These are WordPress's migrations hook: the analogue of a Magento
 * `Setup\Patch\Data` / `Schema` run on `setup:upgrade`. We register the types
 * first so their rewrite rules exist, then flush the rewrite cache once.
 */
final class Activator {

	/**
	 * Activation callback.
	 *
	 * @return void
	 */
	public static function activate(): void {
		( new BookReviewPostType() )->register_post_type();
		( new ReviewGenreTaxonomy() )->register_taxonomy();

		// Seed default options so the Settings API screen has known values.
		add_option(
			SettingsPage::OPTION_NAME,
			array(
				'reviews_per_page' => 10,
				'show_rating'      => 1,
			)
		);

		flush_rewrite_rules();
	}

	/**
	 * Deactivation callback.
	 *
	 * Flush again so the custom rewrite rules are removed cleanly. We do NOT
	 * delete data here: destructive cleanup belongs in uninstall.php, gated by
	 * an explicit user uninstall, never on a simple deactivate.
	 *
	 * @return void
	 */
	public static function deactivate(): void {
		flush_rewrite_rules();
	}
}
