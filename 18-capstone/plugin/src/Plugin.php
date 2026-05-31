<?php
/**
 * Plugin bootstrapper / lightweight service container.
 *
 * @package BookReviews
 */

declare( strict_types=1 );

namespace BookReviews;

use BookReviews\Admin\SettingsPage;
use BookReviews\Admin\ReviewMetaBox;
use BookReviews\Block\BookListBlock;
use BookReviews\PostType\BookReviewPostType;
use BookReviews\PostType\ReviewGenreTaxonomy;
use BookReviews\Rest\BookReviewsController;
use BookReviews\Support\Hookable;

/**
 * Wires every service into WordPress.
 *
 * WordPress ships no DI container, so this class plays the role of a tiny one:
 * it builds the services and calls `register_hooks()` on each. That keeps every
 * feature in its own class (single responsibility) instead of a soup of global
 * `add_action()` calls — the same separation you get from one Magento class per
 * concern wired through `di.xml`.
 */
final class Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var Plugin|null
	 */
	private static ?Plugin $instance = null;

	/**
	 * Registered hookable services.
	 *
	 * @var Hookable[]
	 */
	private array $services = array();

	/**
	 * Whether register() has already run, to guard against double-boot.
	 *
	 * @var bool
	 */
	private bool $booted = false;

	/**
	 * Private constructor: use instance().
	 */
	private function __construct() {}

	/**
	 * Get the shared instance.
	 *
	 * @return Plugin
	 */
	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Build the service list and register their hooks.
	 *
	 * @return void
	 */
	public function register(): void {
		if ( $this->booted ) {
			return;
		}

		$this->booted   = true;
		$this->services = $this->services();

		add_action( 'init', array( $this, 'load_textdomain' ) );

		foreach ( $this->services as $service ) {
			$service->register_hooks();
		}
	}

	/**
	 * Instantiate the services in load order.
	 *
	 * The post type and taxonomy come first because everything else (REST,
	 * block, meta box) depends on the 'book_review' type existing.
	 *
	 * @return Hookable[]
	 */
	private function services(): array {
		$post_type = new BookReviewPostType();

		return array(
			$post_type,
			new ReviewGenreTaxonomy(),
			new ReviewMetaBox(),
			new SettingsPage(),
			new BookReviewsController(),
			new BookListBlock(),
		);
	}

	/**
	 * Load the plugin translations.
	 *
	 * @return void
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain(
			TEXT_DOMAIN,
			false,
			dirname( plugin_basename( PLUGIN_FILE ) ) . '/languages'
		);
	}
}
