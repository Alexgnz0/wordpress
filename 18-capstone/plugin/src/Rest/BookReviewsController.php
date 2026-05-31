<?php
/**
 * Custom REST endpoint for book reviews.
 *
 * @package BookReviews
 */

declare( strict_types=1 );

namespace BookReviews\Rest;

use BookReviews\Admin\SettingsPage;
use BookReviews\PostType\BookReviewPostType;
use BookReviews\Support\Hookable;
use WP_Error;
use WP_Post;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

/**
 * Registers /book-reviews/v1/recent — a read endpoint with caching.
 *
 * This is the WordPress analogue of a `webapi.xml` route + a service class.
 * The two non-negotiables of a custom route are the `permission_callback`
 * (NEVER `__return_true` in production for anything sensitive) and validated
 * `args`. The result is cached in a transient so repeated hits skip WP_Query.
 */
final class BookReviewsController implements Hookable {

	private const NAMESPACE = 'book-reviews/v1';
	private const ROUTE     = '/recent';
	private const CACHE_KEY = 'book_reviews_recent';
	private const CACHE_TTL = 5 * MINUTE_IN_SECONDS;

	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Register the REST routes.
	 *
	 * @return void
	 */
	public function register_routes(): void {
		register_rest_route(
			self::NAMESPACE,
			self::ROUTE,
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'get_recent' ),
				'permission_callback' => array( $this, 'can_read' ),
				'args'                => array(
					'per_page' => array(
						'type'              => 'integer',
						'default'           => 0,
						'minimum'           => 0,
						'maximum'           => 50,
						'sanitize_callback' => 'absint',
						'validate_callback' => static function ( $value ): bool {
							return is_numeric( $value );
						},
					),
				),
			)
		);
	}

	/**
	 * Permission gate for the endpoint.
	 *
	 * The book_review posts are public, so this endpoint is readable by anyone, but
	 * we still route through an explicit callback (not a bare `__return_true`)
	 * so the policy lives in one auditable place and is trivial to tighten —
	 * e.g. return `current_user_can( 'read' )` to require an authenticated user.
	 *
	 * TODO (exercise): add a second route POST /book-reviews/v1/rate that DOES
	 *   require `current_user_can( 'edit_posts' )` and a nonce, to contrast a
	 *   public read with a privileged write.
	 *
	 * @return bool
	 */
	public function can_read(): bool {
		return true;
	}

	/**
	 * Return the most recent reviews, cached in a transient.
	 *
	 * @param WP_REST_Request $request Incoming request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_recent( WP_REST_Request $request ) {
		$settings = SettingsPage::get();
		$per_page = (int) $request->get_param( 'per_page' );

		if ( $per_page < 1 ) {
			$per_page = $settings['reviews_per_page'];
		}

		$cache_key = self::CACHE_KEY . '_' . $per_page;
		$cached    = get_transient( $cache_key );

		if ( false !== $cached ) {
			$response = rest_ensure_response( $cached );
			$response->header( 'X-Book-Reviews-Cache', 'HIT' );

			return $response;
		}

		$query = new \WP_Query(
			array(
				'post_type'              => BookReviewPostType::POST_TYPE,
				'post_status'            => 'publish',
				'posts_per_page'         => $per_page,
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
			)
		);

		$items = array_map( array( $this, 'prepare_item' ), $query->posts );

		set_transient( $cache_key, $items, self::CACHE_TTL );

		$response = rest_ensure_response( $items );
		$response->header( 'X-Book-Reviews-Cache', 'MISS' );

		return $response;
	}

	/**
	 * Shape a single post into the public response payload.
	 *
	 * @param WP_Post $post Review post.
	 * @return array<string,mixed>
	 */
	private function prepare_item( WP_Post $post ): array {
		return array(
			'id'     => $post->ID,
			'title'  => get_the_title( $post ),
			'url'    => get_permalink( $post ),
			'author' => (string) get_post_meta( $post->ID, BookReviewPostType::META_AUTHOR, true ),
			'rating' => (int) get_post_meta( $post->ID, BookReviewPostType::META_RATING, true ),
		);
	}
}
