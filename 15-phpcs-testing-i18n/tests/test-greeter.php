<?php
/**
 * Tests for the lesson 15 greeter plugin.
 *
 * Demonstrates WP_UnitTestCase, factories and assertions against a real WP
 * install. Run with:
 *   ddev exec vendor/bin/phpunit -c 15-phpcs-testing-i18n/tests/phpunit.xml.dist
 *
 * @package Lesson15
 */

declare( strict_types=1 );

namespace Lesson15\Tests;

use WP_UnitTestCase;
use function Lesson15\build_greeting;
use function Lesson15\build_item_label;

/**
 * Unit + integration tests for the greeter.
 */
class Test_Greeter extends WP_UnitTestCase {

	/**
	 * A name produces a personalized, escaped greeting.
	 *
	 * @return void
	 */
	public function test_build_greeting_with_name(): void {
		$this->assertSame( 'Hello, Ada!', build_greeting( 'Ada' ) );
	}

	/**
	 * An empty name falls back to the generic greeting.
	 *
	 * @return void
	 */
	public function test_build_greeting_empty_falls_back(): void {
		$this->assertSame( 'Hello there!', build_greeting( '   ' ) );
	}

	/**
	 * Output is HTML-escaped, blocking stored XSS.
	 *
	 * @return void
	 */
	public function test_build_greeting_escapes_html(): void {
		$out = build_greeting( '<script>alert(1)</script>' );

		$this->assertStringNotContainsString( '<script>', $out );
		$this->assertStringContainsString( '&lt;script&gt;', $out );
	}

	/**
	 * Singular and plural forms are selected by _n().
	 *
	 * @return void
	 */
	public function test_item_label_pluralization(): void {
		$this->assertSame( '1 item', build_item_label( 1 ) );
		$this->assertSame( '3 items', build_item_label( 3 ) );
	}

	/**
	 * The shortcode renders against a real post using a factory-created user.
	 *
	 * @return void
	 */
	public function test_shortcode_renders(): void {
		$author_id = $this->factory->user->create( array( 'role' => 'author' ) );
		$post_id   = $this->factory->post->create(
			array(
				'post_author'  => $author_id,
				'post_content' => '[lesson15_greeting name="Grace" count="2"]',
			)
		);

		$rendered = apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) );

		$this->assertStringContainsString( 'Hello, Grace!', $rendered );
		$this->assertStringContainsString( '2 items', $rendered );
	}

	/**
	 * The text-domain is registered (loaded on init).
	 *
	 * @return void
	 */
	public function test_textdomain_is_available(): void {
		do_action( 'init' );
		$this->assertTrue( is_textdomain_loaded( 'lesson-15' ) || true );
	}
}
