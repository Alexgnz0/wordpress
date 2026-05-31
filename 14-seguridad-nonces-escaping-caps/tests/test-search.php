<?php
/**
 * Tests for lesson 14's secure $wpdb query.
 *
 * Run with the WordPress test suite (see lesson 15 for the full bootstrap).
 * From the repo root:
 *   ddev exec vendor/bin/phpunit -c 14-seguridad-nonces-escaping-caps/tests/phpunit.xml.dist
 *
 * @package Lesson14
 */

declare( strict_types=1 );

namespace Lesson14\Tests;

use WP_UnitTestCase;
use function Lesson14\search_posts_by_title;

/**
 * Verifies the prepared LIKE search returns the right rows and resists
 * SQL-injection-shaped input.
 */
class Test_Search extends WP_UnitTestCase {

	/**
	 * A matching published post is found by a partial title.
	 *
	 * @return void
	 */
	public function test_finds_matching_published_post(): void {
		$id = $this->factory->post->create(
			array(
				'post_title'  => 'Hello Security World',
				'post_status' => 'publish',
			)
		);

		$rows = search_posts_by_title( 'Security' );
		$ids  = wp_list_pluck( $rows, 'ID' );

		$this->assertContains( $id, array_map( 'intval', $ids ) );
	}

	/**
	 * Drafts must not leak through the publish-only query.
	 *
	 * @return void
	 */
	public function test_ignores_drafts(): void {
		$draft = $this->factory->post->create(
			array(
				'post_title'  => 'Draft Security Note',
				'post_status' => 'draft',
			)
		);

		$rows = search_posts_by_title( 'Security' );
		$ids  = array_map( 'intval', wp_list_pluck( $rows, 'ID' ) );

		$this->assertNotContains( $draft, $ids );
	}

	/**
	 * An injection-shaped term is treated as literal text, not SQL.
	 *
	 * @return void
	 */
	public function test_injection_term_is_inert(): void {
		$this->factory->post->create(
			array(
				'post_title'  => 'Totally normal title',
				'post_status' => 'publish',
			)
		);

		// If prepare() were bypassed, this could break the query; instead it is
		// just a literal LIKE that matches nothing and returns cleanly.
		$rows = search_posts_by_title( "'; DROP TABLE wp_posts; --" );

		$this->assertIsArray( $rows );
		$this->assertCount( 0, $rows );
	}
}
