<?php
/**
 * Plugin Name:       Lesson 07 — Custom Post Types & Taxonomies
 * Plugin URI:        https://wordpress.test/
 * Description:       Demo plugin for lesson 07. Registers a "book" custom post type and a hierarchical "genre" taxonomy, both exposed to the REST API / block editor, and flushes rewrite rules on activation.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            WordPress de 0 a experto
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lesson-07
 *
 * @package Lesson07
 */

declare( strict_types=1 );

namespace Lesson07;

// Block direct access (every plugin file should do this).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VERSION = '1.0.0';

/**
 * Register the "book" custom post type.
 *
 * A CPT is the WordPress analogue of declaring your own entity in a Magento
 * module: you give it a machine name (slug), labels for the admin UI, and a
 * set of features (`supports`). Unlike Magento there is no separate table —
 * every post type lives in `wp_posts`, distinguished by the `post_type` column.
 *
 * Must run on `init`: post types are not persisted, they are re-registered on
 * every request, so registering earlier (or later) means the type does not
 * exist when WordPress needs it.
 *
 * @return void
 */
function register_book_post_type(): void {
	$labels = array(
		'name'                  => _x( 'Books', 'Post type general name', 'lesson-07' ),
		'singular_name'         => _x( 'Book', 'Post type singular name', 'lesson-07' ),
		'menu_name'             => _x( 'Books', 'Admin Menu text', 'lesson-07' ),
		'add_new'               => __( 'Add New', 'lesson-07' ),
		'add_new_item'          => __( 'Add New Book', 'lesson-07' ),
		'edit_item'             => __( 'Edit Book', 'lesson-07' ),
		'new_item'              => __( 'New Book', 'lesson-07' ),
		'view_item'             => __( 'View Book', 'lesson-07' ),
		'view_items'            => __( 'View Books', 'lesson-07' ),
		'search_items'          => __( 'Search Books', 'lesson-07' ),
		'not_found'             => __( 'No books found.', 'lesson-07' ),
		'not_found_in_trash'    => __( 'No books found in Trash.', 'lesson-07' ),
		'all_items'             => __( 'All Books', 'lesson-07' ),
		'archives'              => __( 'Book Archives', 'lesson-07' ),
		'attributes'            => __( 'Book Attributes', 'lesson-07' ),
		'featured_image'        => __( 'Cover', 'lesson-07' ),
		'set_featured_image'    => __( 'Set cover', 'lesson-07' ),
		'remove_featured_image' => __( 'Remove cover', 'lesson-07' ),
		'item_published'        => __( 'Book published.', 'lesson-07' ),
		'item_updated'          => __( 'Book updated.', 'lesson-07' ),
	);

	$args = array(
		'labels'             => $labels,
		// Public-facing: queryable on the front end and shown in the UI.
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		// Expose to the REST API so the block editor (Gutenberg) can edit it.
		// Without this the CPT falls back to the classic editor and is absent
		// from /wp-json — it is the single most-forgotten flag for a CPT.
		'show_in_rest'       => true,
		'rest_base'          => 'books',
		'menu_position'      => 20,
		'menu_icon'          => 'dashicons-book-alt',
		// Features the editor exposes for this type.
		'supports'           => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'custom-fields' ),
		// Give the type its own /books/ archive page.
		'has_archive'        => true,
		// Pretty permalinks: /book/the-name/. `with_front` => false keeps it off
		// any global permalink prefix.
		'rewrite'            => array(
			'slug'       => 'book',
			'with_front' => false,
		),
		'hierarchical'       => false,
		'capability_type'    => 'post',
	);

	register_post_type( 'book', $args );
}
add_action( 'init', __NAMESPACE__ . '\\register_book_post_type' );

/**
 * Register the hierarchical "genre" taxonomy and attach it to "book".
 *
 * A taxonomy is a way to classify posts. `hierarchical => true` makes it behave
 * like the built-in `category` (parent/child terms, checkbox UI), which is the
 * closer analogue to Magento category trees. Set it to false for a flat,
 * tag-like taxonomy.
 *
 * @return void
 */
function register_genre_taxonomy(): void {
	$labels = array(
		'name'              => _x( 'Genres', 'Taxonomy general name', 'lesson-07' ),
		'singular_name'     => _x( 'Genre', 'Taxonomy singular name', 'lesson-07' ),
		'search_items'      => __( 'Search Genres', 'lesson-07' ),
		'all_items'         => __( 'All Genres', 'lesson-07' ),
		'parent_item'       => __( 'Parent Genre', 'lesson-07' ),
		'parent_item_colon' => __( 'Parent Genre:', 'lesson-07' ),
		'edit_item'         => __( 'Edit Genre', 'lesson-07' ),
		'update_item'       => __( 'Update Genre', 'lesson-07' ),
		'add_new_item'      => __( 'Add New Genre', 'lesson-07' ),
		'new_item_name'     => __( 'New Genre Name', 'lesson-07' ),
		'menu_name'         => __( 'Genres', 'lesson-07' ),
	);

	$args = array(
		'labels'            => $labels,
		// Hierarchical (category-like) vs flat (tag-like).
		'hierarchical'      => true,
		'public'            => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		// Same reasoning as the CPT: required for the block editor panel and REST.
		'show_in_rest'      => true,
		'rest_base'         => 'genres',
		'rewrite'           => array(
			'slug'       => 'genre',
			'with_front' => false,
		),
	);

	// The taxonomy is bound to the 'book' object type. You can pass an array
	// of post types to share one taxonomy across several entities.
	register_taxonomy( 'genre', array( 'book' ), $args );
}
add_action( 'init', __NAMESPACE__ . '\\register_genre_taxonomy' );

/**
 * Activation hook: register the types, then flush rewrite rules ONCE.
 *
 * Rewrite rules (the regex map that turns /book/foo/ into a query) are cached
 * in the database. A freshly registered CPT/taxonomy adds new rules, but they
 * only take effect after the cache is rebuilt. Flushing here — on activation,
 * not on every request — is the correct, performant place to do it.
 *
 * IMPORTANT: the types must be registered *before* flushing, otherwise their
 * rules are not in the rewrite set yet, so we call our registrars first.
 *
 * @return void
 */
function on_activate(): void {
	register_book_post_type();
	register_genre_taxonomy();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, __NAMESPACE__ . '\\on_activate' );

/**
 * Deactivation hook: flush again so the /book/ rules are removed cleanly.
 *
 * @return void
 */
function on_deactivate(): void {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, __NAMESPACE__ . '\\on_deactivate' );
