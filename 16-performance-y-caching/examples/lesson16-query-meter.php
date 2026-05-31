<?php
/**
 * Plugin Name: Lesson 16 Query Meter
 * Description: Cuenta queries y tiempo por request (solo si WP_DEBUG). Mu-plugin.
 * Version:     1.0.0
 * Requires PHP: 8.1
 * Text Domain: lesson-16
 *
 * Copia este archivo a wp-content/mu-plugins/ para activarlo automáticamente.
 *
 * @package Lesson16
 */

declare( strict_types=1 );

if ( ! defined( 'SAVEQUERIES' ) ) {
	// Hace que $wpdb registre cada SQL en $wpdb->queries. Tiene coste: solo en dev.
	define( 'SAVEQUERIES', true );
}

/**
 * Al final de la request, loguea número de queries y tiempo total.
 *
 * @return void
 */
function lesson16_log_query_metrics(): void {
	if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
		return;
	}

	global $wpdb;

	$num_queries = is_array( $wpdb->queries ) ? count( $wpdb->queries ) : 0;
	$start       = isset( $_SERVER['REQUEST_TIME_FLOAT'] ) ? (float) $_SERVER['REQUEST_TIME_FLOAT'] : microtime( true );
	$time_ms     = (int) round( ( microtime( true ) - $start ) * 1000 );
	$uri         = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : 'cli';

	error_log( // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		sprintf( '[lesson16] %s | queries=%d | time=%dms', $uri, $num_queries, $time_ms )
	);
}
add_action( 'shutdown', 'lesson16_log_query_metrics' );
