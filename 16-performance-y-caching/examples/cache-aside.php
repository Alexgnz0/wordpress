<?php
/**
 * Plugin Name: Lesson 16 Cache Aside
 * Description: Ejemplo de cache-aside con el object cache de WordPress (wp_cache_*).
 * Version:     1.0.0
 * Requires PHP: 8.1
 * Text Domain: lesson-16
 *
 * @package Lesson16
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

const LESSON16_CACHE_GROUP = 'lesson16';

/**
 * Devuelve los posts destacados usando cache-aside sobre el object cache.
 *
 * Patrón: leer del cache; en miss, calcular una sola vez y guardar.
 * Equivale a Cache::remember() de Laravel.
 *
 * @return array<int, WP_Post> Lista de posts destacados.
 */
function lesson16_get_featured_posts(): array {
	$cache_key = 'featured_posts';

	$found = false;
	$posts = wp_cache_get( $cache_key, LESSON16_CACHE_GROUP, false, $found );

	if ( false !== $found && is_array( $posts ) ) {
		return $posts; // Cache HIT.
	}

	// Cache MISS: trabajo costoso una sola vez.
	$query = new WP_Query(
		array(
			'post_type'              => 'post',
			'posts_per_page'         => 5,
			'meta_key'               => 'is_featured', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'             => '1',           // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);

	$posts = $query->posts;

	wp_cache_set( $cache_key, $posts, LESSON16_CACHE_GROUP, 10 * MINUTE_IN_SECONDS );

	return $posts;
}

/**
 * Invalida la entrada cacheada cuando cambie cualquier post.
 *
 * @return void
 */
function lesson16_flush_featured_cache(): void {
	wp_cache_delete( 'featured_posts', LESSON16_CACHE_GROUP );
}
add_action( 'save_post', 'lesson16_flush_featured_cache' );
add_action( 'deleted_post', 'lesson16_flush_featured_cache' );
