<?php
/**
 * The "review_genre" taxonomy.
 *
 * @package BookReviews
 */

declare( strict_types=1 );

namespace BookReviews\PostType;

use BookReviews\Support\Hookable;

/**
 * Registers a hierarchical "review_genre" taxonomy bound to book_review.
 *
 * Hierarchical (category-like) so editors get a checkbox tree of genres, the
 * closer analogue to a Magento category tree than a flat tag list.
 */
final class ReviewGenreTaxonomy implements Hookable {

	public const TAXONOMY  = 'review_genre';
	public const REST_BASE = 'review-genres';

	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		add_action( 'init', array( $this, 'register_taxonomy' ) );
	}

	/**
	 * Register the taxonomy.
	 *
	 * @return void
	 */
	public function register_taxonomy(): void {
		$labels = array(
			'name'          => _x( 'Genres', 'Taxonomy general name', 'lesson-18' ),
			'singular_name' => _x( 'Genre', 'Taxonomy singular name', 'lesson-18' ),
			'search_items'  => __( 'Search Genres', 'lesson-18' ),
			'all_items'     => __( 'All Genres', 'lesson-18' ),
			'edit_item'     => __( 'Edit Genre', 'lesson-18' ),
			'add_new_item'  => __( 'Add New Genre', 'lesson-18' ),
			'menu_name'     => __( 'Genres', 'lesson-18' ),
		);

		register_taxonomy(
			self::TAXONOMY,
			array( BookReviewPostType::POST_TYPE ),
			array(
				'labels'            => $labels,
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rest_base'         => self::REST_BASE,
				'rewrite'           => array(
					'slug'       => 'review-genre',
					'with_front' => false,
				),
			)
		);
	}
}
