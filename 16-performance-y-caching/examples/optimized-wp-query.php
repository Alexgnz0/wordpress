<?php
/**
 * Lesson 16 — WP_Query optimizada y eager loading de meta para evitar N+1.
 *
 * @package Lesson16
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve los IDs de los productos publicados, de forma eficiente.
 *
 * Flags clave:
 *  - fields=ids            : no hidrata objetos WP_Post completos.
 *  - no_found_rows=true    : evita SQL_CALC_FOUND_ROWS (no paginamos).
 *  - update_post_meta_cache=false / update_post_term_cache=false:
 *    no precarga meta ni terms que no vamos a usar aquí.
 *
 * @param int $limit Límite de resultados (acota SIEMPRE; nunca -1).
 * @return array<int, int> IDs de productos.
 */
function lesson16_get_product_ids( int $limit = 100 ): array {
	$query = new WP_Query(
		array(
			'post_type'              => 'product',
			'post_status'            => 'publish',
			'posts_per_page'         => $limit,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	/** @var array<int, int> $ids */
	$ids = $query->posts;

	return $ids;
}

/**
 * Imprime el precio de cada producto SIN incurrir en N+1.
 *
 * update_meta_cache() hace UNA sola query que precarga todo el postmeta
 * de los IDs dados (≈ ->with('meta') de Eloquent). Después, cada
 * get_post_meta() lee del object cache en vez de hacer una query por post.
 *
 * @return void
 */
function lesson16_render_product_prices(): void {
	$ids = lesson16_get_product_ids( 100 );

	if ( empty( $ids ) ) {
		return;
	}

	// Eager load: una query para todo el postmeta de estos IDs.
	update_meta_cache( 'post', $ids );

	echo '<ul class="lesson16-prices">';
	foreach ( $ids as $product_id ) {
		// Ya NO hace query: sirve del object cache poblado arriba.
		$price = get_post_meta( $product_id, 'price', true );
		printf( '<li>%s</li>', esc_html( (string) $price ) );
	}
	echo '</ul>';
}
