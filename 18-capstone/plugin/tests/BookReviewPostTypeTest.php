<?php
/**
 * Tests for the book_review post type and its meta.
 *
 * @package BookReviews
 */

declare( strict_types=1 );

namespace BookReviews\Tests;

use BookReviews\PostType\BookReviewPostType;
use WP_UnitTestCase;

/**
 * Example WP_UnitTestCase: proves the type registers and rating is clamped.
 *
 * WP_UnitTestCase wraps each test in a DB transaction and gives you factories,
 * the same ergonomics as Laravel's RefreshDatabase + model factories.
 */
final class BookReviewPostTypeTest extends WP_UnitTestCase {

	/**
	 * The post type should be registered and REST-enabled.
	 *
	 * @return void
	 */
	public function test_post_type_is_registered(): void {
		$this->assertTrue(
			post_type_exists( BookReviewPostType::POST_TYPE ),
			'The book_review post type should be registered on init.'
		);

		$object = get_post_type_object( BookReviewPostType::POST_TYPE );

		$this->assertNotNull( $object );
		$this->assertTrue( $object->show_in_rest, 'The CPT must be exposed to the REST API.' );
	}

	/**
	 * Ratings above 5 are clamped to 5 by the registered sanitizer.
	 *
	 * @return void
	 */
	public function test_rating_meta_is_clamped(): void {
		$post_id = self::factory()->post->create(
			array( 'post_type' => BookReviewPostType::POST_TYPE )
		);

		update_post_meta( $post_id, BookReviewPostType::META_RATING, 99 );

		$this->assertSame(
			5,
			(int) get_post_meta( $post_id, BookReviewPostType::META_RATING, true ),
			'A rating of 99 should be clamped to the maximum of 5.'
		);
	}

	/**
	 * Negative ratings collapse to 0 (unset).
	 *
	 * @return void
	 */
	public function test_negative_rating_becomes_zero(): void {
		$sut = new BookReviewPostType();

		$this->assertSame( 0, $sut->sanitize_rating( -3 ) );
		$this->assertSame( 4, $sut->sanitize_rating( 4 ) );
	}
}
