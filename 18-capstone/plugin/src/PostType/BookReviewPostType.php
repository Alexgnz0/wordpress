<?php
/**
 * The "book_review" custom post type.
 *
 * @package BookReviews
 */

declare( strict_types=1 );

namespace BookReviews\PostType;

use BookReviews\Support\Hookable;

/**
 * Registers the book_review CPT and its custom meta.
 *
 * One post type lives in `wp_posts` keyed by the `post_type` column — there is
 * no dedicated table the way a Magento entity has one. The rating/author meta
 * is registered through `register_post_meta()` so it is sanitized centrally and
 * exposed to the REST API and the block editor.
 */
final class BookReviewPostType implements Hookable {

	public const POST_TYPE = 'book_review';
	public const REST_BASE = 'book-reviews';

	/**
	 * Meta key holding the star rating (1–5).
	 */
	public const META_RATING = '_book_review_rating';

	/**
	 * Meta key holding the book's author name.
	 */
	public const META_AUTHOR = '_book_review_author';

	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'init', array( $this, 'register_meta' ) );
	}

	/**
	 * Register the custom post type.
	 *
	 * @return void
	 */
	public function register_post_type(): void {
		$labels = array(
			'name'               => _x( 'Book Reviews', 'Post type general name', 'lesson-18' ),
			'singular_name'      => _x( 'Book Review', 'Post type singular name', 'lesson-18' ),
			'menu_name'          => _x( 'Book Reviews', 'Admin Menu text', 'lesson-18' ),
			'add_new_item'       => __( 'Add New Book Review', 'lesson-18' ),
			'edit_item'          => __( 'Edit Book Review', 'lesson-18' ),
			'new_item'           => __( 'New Book Review', 'lesson-18' ),
			'view_item'          => __( 'View Book Review', 'lesson-18' ),
			'search_items'       => __( 'Search Book Reviews', 'lesson-18' ),
			'not_found'          => __( 'No book reviews found.', 'lesson-18' ),
			'not_found_in_trash' => __( 'No book reviews found in Trash.', 'lesson-18' ),
			'all_items'          => __( 'All Book Reviews', 'lesson-18' ),
		);

		register_post_type(
			self::POST_TYPE,
			array(
				'labels'          => $labels,
				'public'          => true,
				'show_in_rest'    => true,
				'rest_base'       => self::REST_BASE,
				'menu_icon'       => 'dashicons-book',
				'menu_position'   => 20,
				'supports'        => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt' ),
				'has_archive'     => true,
				'rewrite'         => array(
					'slug'       => 'book-review',
					'with_front' => false,
				),
				'capability_type' => 'post',
				'map_meta_cap'    => true,
			)
		);
	}

	/**
	 * Register the post meta with sanitization and REST exposure.
	 *
	 * `register_post_meta()` is where you declare the type, the sanitizer and
	 * the `auth_callback` (who may write it) in ONE place, instead of scattering
	 * `sanitize_*` calls across save handlers. This is the closest WordPress
	 * gets to a typed attribute definition.
	 *
	 * @return void
	 */
	public function register_meta(): void {
		register_post_meta(
			self::POST_TYPE,
			self::META_RATING,
			array(
				'type'              => 'integer',
				'single'            => true,
				'show_in_rest'      => true,
				'default'           => 0,
				'sanitize_callback' => array( $this, 'sanitize_rating' ),
				'auth_callback'     => static function (): bool {
					return current_user_can( 'edit_posts' );
				},
			)
		);

		register_post_meta(
			self::POST_TYPE,
			self::META_AUTHOR,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => static function (): bool {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}

	/**
	 * Clamp the rating to the valid 1–5 range (0 = unset).
	 *
	 * @param mixed $value Raw meta value.
	 * @return int Clamped rating.
	 */
	public function sanitize_rating( $value ): int {
		$rating = (int) $value;

		if ( $rating < 0 ) {
			return 0;
		}

		return min( $rating, 5 );
	}
}
