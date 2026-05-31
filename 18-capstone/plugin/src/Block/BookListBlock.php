<?php
/**
 * Dynamic "Book List" block.
 *
 * @package BookReviews
 */

declare( strict_types=1 );

namespace BookReviews\Block;

use BookReviews\Admin\SettingsPage;
use BookReviews\PostType\BookReviewPostType;
use BookReviews\Support\Hookable;

/**
 * Registers a server-rendered block that lists recent reviews.
 *
 * A dynamic block stores only its attributes in post content; the HTML is
 * produced by `render_callback` on every request — the WordPress analogue of a
 * `.phtml` block rendered from a server-side view model. Output is escaped at
 * the boundary, and the query result is cached in a transient.
 */
final class BookListBlock implements Hookable {

	private const BLOCK_NAME = 'book-reviews/book-list';
	private const CACHE_KEY  = 'book_reviews_recent';
	private const CACHE_TTL  = 5 * MINUTE_IN_SECONDS;

	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		add_action( 'init', array( $this, 'register_block' ) );
	}

	/**
	 * Register the block from its block.json metadata.
	 *
	 * @return void
	 */
	public function register_block(): void {
		register_block_type(
			\BookReviews\PLUGIN_DIR . 'blocks/book-list',
			array(
				'render_callback' => array( $this, 'render' ),
			)
		);
	}

	/**
	 * Render the block on the server.
	 *
	 * @param array<string,mixed> $attributes Block attributes.
	 * @return string Escaped HTML.
	 */
	public function render( array $attributes ): string {
		$settings = SettingsPage::get();
		$count    = isset( $attributes['count'] ) ? absint( $attributes['count'] ) : 0;

		if ( $count < 1 ) {
			$count = $settings['reviews_per_page'];
		}

		$count       = min( $count, 50 );
		$show_rating = ! empty( $settings['show_rating'] );
		$cache_key   = self::CACHE_KEY . '_block_' . $count;
		$items       = get_transient( $cache_key );

		if ( false === $items ) {
			$query = new \WP_Query(
				array(
					'post_type'      => BookReviewPostType::POST_TYPE,
					'post_status'    => 'publish',
					'posts_per_page' => $count,
					'no_found_rows'  => true,
				)
			);

			$items = array();
			foreach ( $query->posts as $post ) {
				$items[] = array(
					'title'  => get_the_title( $post ),
					'url'    => (string) get_permalink( $post ),
					'rating' => (int) get_post_meta( $post->ID, BookReviewPostType::META_RATING, true ),
				);
			}

			set_transient( $cache_key, $items, self::CACHE_TTL );
		}

		if ( empty( $items ) ) {
			return sprintf(
				'<p class="book-reviews-empty">%s</p>',
				esc_html__( 'No book reviews yet.', 'lesson-18' )
			);
		}

		$wrapper = function_exists( 'get_block_wrapper_attributes' )
			? get_block_wrapper_attributes()
			: 'class="wp-block-book-reviews-book-list"';

		$html = '<ul ' . $wrapper . '>';
		foreach ( $items as $item ) {
			$html .= '<li>';
			$html .= '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['title'] ) . '</a>';

			if ( $show_rating && $item['rating'] > 0 ) {
				$html .= ' <span class="book-reviews-rating">'
					. esc_html( str_repeat( '★', $item['rating'] ) )
					. '</span>';
			}

			$html .= '</li>';
		}
		$html .= '</ul>';

		return $html;
	}
}
