<?php
/**
 * Plugin Name:       Lesson 12 — REST API Custom Endpoints
 * Plugin URI:        https://wordpress.test/
 * Description:       Demo plugin for lesson 12. Registers a custom REST namespace "lesson-12/v1" with a list endpoint and a single-item endpoint backed by a "book" custom post type, each with a permission_callback and validated/sanitized arguments.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            WordPress de 0 a experto
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lesson-12
 *
 * @package Lesson12
 */

declare( strict_types=1 );

namespace Lesson12;

// Block direct access (every plugin file should do this).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VERSION = '1.0.0';

/**
 * REST namespace for this plugin's endpoints.
 *
 * A namespace is the "vendor/version" prefix of your routes: every URL here
 * starts at /wp-json/lesson-12/v1/. Versioning the namespace (v1, v2, ...) lets
 * you ship breaking changes without breaking existing consumers, exactly like
 * keeping /V1 and /V2 routes in a Magento webapi.xml.
 */
const REST_NAMESPACE = 'lesson-12/v1';

/**
 * Register a self-contained "book" custom post type to have real data to serve.
 *
 * In a real project the CPT would live in its own module (see lesson 07); it is
 * duplicated here only so this plugin is independently activatable.
 *
 * @return void
 */
function register_book_post_type(): void {
	register_post_type(
		'book',
		array(
			'labels'       => array(
				'name'          => __( 'Books', 'lesson-12' ),
				'singular_name' => __( 'Book', 'lesson-12' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'rest_base'    => 'books',
			'supports'     => array( 'title', 'editor', 'excerpt', 'author' ),
			'has_archive'  => true,
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\\register_book_post_type' );

/**
 * Register the custom REST routes.
 *
 * `register_rest_route()` is the WordPress analogue of declaring a route in
 * Laravel's routes/api.php or a service in Magento's webapi.xml: you bind a
 * URL + HTTP method to a controller callback. The crucial difference from a
 * plain "add this route" call is that WordPress forces you to think about
 * authorization (`permission_callback`) and input contracts (`args`) up front.
 *
 * Must run on `rest_api_init`. Registering earlier means the REST server does
 * not exist yet; registering on `init` "works" but also fires on every normal
 * page load, wasting cycles. `rest_api_init` only runs for REST requests.
 *
 * @return void
 */
function register_routes(): void {
	// GET /wp-json/lesson-12/v1/books  -> list, with optional paging/search.
	register_rest_route(
		REST_NAMESPACE,
		'/books',
		array(
			'methods'             => \WP_REST_Server::READABLE, // 'GET'.
			'callback'            => __NAMESPACE__ . '\\get_books',
			// NEVER omit this. Returning true means "public"; omitting it throws
			// a _doing_it_wrong() notice and, on modern WP, blocks the route.
			'permission_callback' => '__return_true',
			'args'                => array(
				'per_page' => array(
					'description'       => __( 'Maximum number of books to return.', 'lesson-12' ),
					'type'              => 'integer',
					'default'           => 10,
					'minimum'           => 1,
					'maximum'           => 50,
					'sanitize_callback' => 'absint',
					'validate_callback' => 'rest_validate_request_arg',
				),
				'search'   => array(
					'description'       => __( 'Free-text search on the book title.', 'lesson-12' ),
					'type'              => 'string',
					'required'          => false,
					'sanitize_callback' => 'sanitize_text_field',
					'validate_callback' => 'rest_validate_request_arg',
				),
			),
		)
	);

	// GET /wp-json/lesson-12/v1/books/123  -> single book by id.
	register_rest_route(
		REST_NAMESPACE,
		// (?P<id>[\d]+) captures a numeric path segment into $request['id'].
		'/books/(?P<id>[\d]+)',
		array(
			'methods'             => \WP_REST_Server::READABLE,
			'callback'            => __NAMESPACE__ . '\\get_book',
			'permission_callback' => __NAMESPACE__ . '\\can_read_book',
			'args'                => array(
				'id' => array(
					'description'       => __( 'Unique identifier of the book.', 'lesson-12' ),
					'type'              => 'integer',
					'required'          => true,
					'sanitize_callback' => 'absint',
					// A custom validator: reject anything that is not a positive int.
					'validate_callback' => static function ( $value ): bool {
						return is_numeric( $value ) && (int) $value > 0;
					},
				),
			),
		)
	);
}
add_action( 'rest_api_init', __NAMESPACE__ . '\\register_routes' );

/**
 * Permission callback for the single-book route.
 *
 * This is the REST equivalent of a Laravel middleware or a Magento ACL
 * resource: it runs before the controller and decides whether the request is
 * allowed. Return true/false, or a WP_Error for a custom status + message.
 *
 * Here we allow reading any published book, but require the `read` capability
 * (so we can later restrict drafts to logged-in users). Returning a WP_Error
 * lets us send a precise 403 instead of a generic denial.
 *
 * @param \WP_REST_Request $request Current request.
 * @return bool|\WP_Error
 */
function can_read_book( \WP_REST_Request $request ) {
	$id   = (int) $request['id'];
	$post = get_post( $id );

	if ( ! $post || 'book' !== $post->post_type ) {
		return new \WP_Error(
			'lesson_12_not_found',
			__( 'No book matches that id.', 'lesson-12' ),
			array( 'status' => 404 )
		);
	}

	// Published books are public; anything else needs an authenticated reader.
	if ( 'publish' !== $post->post_status && ! current_user_can( 'read_post', $id ) ) {
		return new \WP_Error(
			'lesson_12_forbidden',
			__( 'You are not allowed to read this book.', 'lesson-12' ),
			array( 'status' => rest_authorization_required_code() )
		);
	}

	return true;
}

/**
 * Callback for GET /books — returns a list of books as a REST response.
 *
 * `$request` is a WP_REST_Request (array-accessible bag of validated params).
 * We build a WP_Query, map each post to a plain array, and wrap the result with
 * `rest_ensure_response()` so we can attach headers (here, the total count, the
 * same convention core uses with X-WP-Total).
 *
 * @param \WP_REST_Request $request Current request.
 * @return \WP_REST_Response
 */
function get_books( \WP_REST_Request $request ): \WP_REST_Response {
	$query = new \WP_Query(
		array(
			'post_type'      => 'book',
			'post_status'    => 'publish',
			'posts_per_page' => (int) $request['per_page'],
			's'              => (string) $request['search'],
			'no_found_rows'  => false,
		)
	);

	$data = array_map( __NAMESPACE__ . '\\prepare_book', $query->posts );

	$response = rest_ensure_response( $data );
	$response->header( 'X-WP-Total', (string) (int) $query->found_posts );

	return $response;
}

/**
 * Callback for GET /books/{id} — returns a single book.
 *
 * Existence/permission were already enforced in `can_read_book`, so here we can
 * assume the post is valid and simply shape the response.
 *
 * @param \WP_REST_Request $request Current request.
 * @return \WP_REST_Response
 */
function get_book( \WP_REST_Request $request ): \WP_REST_Response {
	$post = get_post( (int) $request['id'] );

	return rest_ensure_response( prepare_book( $post ) );
}

/**
 * Map a WP_Post into the public shape we want to expose.
 *
 * Keeping a dedicated "prepare" function (instead of returning the raw object)
 * is the same discipline as a Laravel API Resource / Magento Data\Interface:
 * the transport contract is explicit and decoupled from the storage model.
 *
 * @param \WP_Post $post Book post object.
 * @return array<string, mixed>
 */
function prepare_book( \WP_Post $post ): array {
	return array(
		'id'        => $post->ID,
		'title'     => get_the_title( $post ),
		'excerpt'   => wp_strip_all_tags( get_the_excerpt( $post ) ),
		'author'    => (int) $post->post_author,
		'link'      => get_permalink( $post ),
		'published' => mysql_to_rfc3339( $post->post_date_gmt ),
	);
}
