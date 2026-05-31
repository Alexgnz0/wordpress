<?php
/**
 * Hookable service contract.
 *
 * @package BookReviews
 */

declare( strict_types=1 );

namespace BookReviews\Support;

/**
 * A service that wires itself into WordPress.
 *
 * Implementing one interface keeps the container dumb: it only needs to call
 * `register_hooks()` and the service owns its own `add_action()`/`add_filter()`
 * calls. This is the contract you would express with an interface + `di.xml`
 * preference in Magento.
 */
interface Hookable {

	/**
	 * Register the service's hooks with WordPress.
	 *
	 * @return void
	 */
	public function register_hooks(): void;
}
