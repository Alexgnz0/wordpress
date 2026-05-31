<?php
/**
 * Lesson 16 — Enqueue selectivo de assets con defer y versionado (cache-busting).
 *
 * @package Lesson16
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Encola el JS de la galería SOLO en la single de 'product'.
 *
 * - Selectivo: nada de cargar el script en toda la web.
 * - Versionado por filemtime: cache-busting automático al editar el archivo.
 * - strategy=defer (WP 6.3+): no bloquea el parseo del HTML.
 *
 * @return void
 */
function lesson16_enqueue_product_assets(): void {
	if ( ! is_singular( 'product' ) ) {
		return;
	}

	$path = plugin_dir_path( __FILE__ ) . 'assets/gallery.js';
	$ver  = file_exists( $path ) ? (string) filemtime( $path ) : '1.0.0';

	wp_enqueue_script(
		'lesson16-gallery',
		plugins_url( 'assets/gallery.js', __FILE__ ),
		array(),
		$ver,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	wp_enqueue_style(
		'lesson16-gallery',
		plugins_url( 'assets/gallery.css', __FILE__ ),
		array(),
		$ver
	);
}
add_action( 'wp_enqueue_scripts', 'lesson16_enqueue_product_assets' );
