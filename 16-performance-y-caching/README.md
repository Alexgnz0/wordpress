# 16 · Performance: object cache, queries y assets

Fase 7 — Performance, deploy y release · ~75 min · Nivel: Fase 7

Manual de la lección: [`notes/leccion-16-performance-y-caching.html`](notes/leccion-16-performance-y-caching.html)
(autocontenido, ábrelo en el navegador; imprime a PDF con `Ctrl+P`).

## De qué va

Las tres capas de caching de WordPress y cómo atacar el cuello de botella real
(queries y assets), con el mismo instinto con el que perfilas un Magento 2 lento.

- **Page cache** ≈ FPC (Varnish) de Magento: cachea el HTML final, evita ejecutar PHP.
- **Object cache** persistente vía drop-in `object-cache.php` (Redis/Memcached)
  ≈ caché en Redis de Magento: evita repetir trabajo dentro de PHP entre requests.
- **Transients** ≈ caché con TTL de Magento / `Cache::remember()` de Laravel.
- Optimización de `WP_Query`: nunca `posts_per_page=-1`; usa `no_found_rows`,
  `fields=ids`, y controla `update_post_meta_cache` / `update_post_term_cache`.
- **Problema N+1** ≈ `Collection` sin `addAttributeToSelect()` / `foreach` de Eloquent
  sin `with()`. Se evita con eager loading: `update_meta_cache()`.
- Profiling con **Query Monitor** y `SAVEQUERIES`.
- Assets: enqueue selectivo, `defer`/`async` (WP 6.3+), versionado para cache-busting.

## Archivos de ejemplo (`examples/`)

| Archivo | Qué muestra |
|---|---|
| `cache-aside.php` | Cache-aside con `wp_cache_get/set/delete` + invalidación en `save_post`. |
| `optimized-wp-query.php` | `WP_Query` optimizada (`fields=ids`, `no_found_rows`) y eager loading con `update_meta_cache()` para matar el N+1. |
| `lesson16-query-meter.php` | Mu-plugin que mide queries y tiempo por request (`SAVEQUERIES` + `shutdown`). |
| `object-cache-redis-snippet.php` | Snippet **ilustrativo** de cómo un drop-in `object-cache.php` implementa la API contra Redis. No es producción. |
| `enqueue-assets.php` | Enqueue selectivo con `strategy=defer` y versionado por `filemtime`. |

> El código asume un CPT `product`. Los snippets son ejemplos didácticos:
> escríbelos tú primero (metodología del curso) y luego compáralos.

## Cómo probarlo en el WP local (DDEV)

```bash
# 1. Instrumentación: copia el mu-plugin (se carga sin activación).
cp 16-performance-y-caching/examples/lesson16-query-meter.php wp-content/mu-plugins/

# 2. Activa el log de debug en wp-config.php (WP_DEBUG y WP_DEBUG_LOG = true),
#    luego observa las métricas:
ddev exec tail -f wp-content/debug.log

# 3. Profiling visual con Query Monitor:
ddev wp plugin install query-monitor --activate

# 4. (Opcional) Object cache persistente con Redis:
ddev wp plugin install redis-cache --activate
ddev wp redis enable     # copia su object-cache.php a wp-content/

# 5. Linter WPCS:
ddev exec vendor/bin/phpcs 16-performance-y-caching/
```

## Ejercicios

1. `lesson16_count_published_products()` con cache-aside + invalidación.
2. Detecta y arregla un N+1 con `update_meta_cache()`; mide antes/después.
3. **Reto:** cabeceras `X-Lesson16-Queries` / `Server-Timing` desde el mu-plugin.

Detalle completo en el manual HTML.
