<?php
/**
 * Lesson 16 — Snippet ILUSTRATIVO de un drop-in object-cache.php (Redis).
 *
 * IMPORTANTE: esto NO es un drop-in completo ni listo para producción.
 * Sirve para entender qué hace un object-cache.php: implementar la API
 * wp_cache_*() contra un backend persistente (aquí, Redis).
 *
 * En la práctica NO escribes esto a mano: instala el plugin
 * "Redis Object Cache" (rhubarbgroup/redis-cache) y ejecuta:
 *
 *     ddev wp plugin install redis-cache --activate
 *     ddev wp redis enable
 *
 * eso copia su propio object-cache.php a wp-content/.
 *
 * @package Lesson16
 */

declare( strict_types=1 );

// Un drop-in real define estas funciones globales sin namespace, porque
// reemplazan las del core. WordPress las detecta por la presencia del archivo
// wp-content/object-cache.php (no requiere activación).

if ( ! function_exists( 'wp_cache_get' ) ) {

	/**
	 * Backend mínimo basado en Redis para ilustrar la idea.
	 */
	final class Lesson16_Redis_Cache {

		private \Redis $redis;

		private string $prefix;

		public function __construct() {
			$this->redis = new \Redis();
			$this->redis->connect( '127.0.0.1', 6379 );
			$this->prefix = (string) ( defined( 'WP_CACHE_KEY_SALT' ) ? WP_CACHE_KEY_SALT : 'wp:' );
		}

		private function key( string $key, string $group ): string {
			return $this->prefix . ( $group ?: 'default' ) . ':' . $key;
		}

		public function get( string $key, string $group ): mixed {
			$raw = $this->redis->get( $this->key( $key, $group ) );

			return false === $raw ? false : unserialize( $raw ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.serialize_unserialize
		}

		public function set( string $key, mixed $data, string $group, int $ttl ): bool {
			$payload = serialize( $data ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.serialize_serialize
			$full    = $this->key( $key, $group );

			return $ttl > 0
				? (bool) $this->redis->setex( $full, $ttl, $payload )
				: (bool) $this->redis->set( $full, $payload );
		}

		public function delete( string $key, string $group ): bool {
			return (bool) $this->redis->del( $this->key( $key, $group ) );
		}
	}

	$GLOBALS['lesson16_object_cache'] = new Lesson16_Redis_Cache();

	/**
	 * @param int|string $key   Clave.
	 * @param string     $group Grupo de cache.
	 * @return mixed False en miss.
	 */
	function wp_cache_get( $key, string $group = '', bool $force = false, &$found = null ): mixed {
		$value = $GLOBALS['lesson16_object_cache']->get( (string) $key, $group );
		$found = false !== $value;

		return $value;
	}

	function wp_cache_set( $key, $data, string $group = '', int $expire = 0 ): bool {
		return $GLOBALS['lesson16_object_cache']->set( (string) $key, $data, $group, $expire );
	}

	function wp_cache_delete( $key, string $group = '' ): bool {
		return $GLOBALS['lesson16_object_cache']->delete( (string) $key, $group );
	}

	// Un drop-in real implementa además: wp_cache_add, wp_cache_replace,
	// wp_cache_incr/decr, wp_cache_flush, wp_cache_add_global_groups,
	// wp_cache_add_non_persistent_groups, wp_cache_init, etc.
}
