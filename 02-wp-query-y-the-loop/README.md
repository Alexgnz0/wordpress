# Lección 02 — WP_Query y The Loop

Material de apoyo de la lección 02. El manual está en
[`notes/leccion-02-wp-query-y-the-loop.html`](notes/leccion-02-wp-query-y-the-loop.html).

## Qué hay aquí

- **`plugin/lesson-02.php`** — Plugin de demo. Registra el shortcode
  `[lesson02_featured]`, que ejecuta una secondary `WP_Query` (con `tax_query`
  y `meta_query`), la recorre con The Loop y cierra con `wp_reset_postdata()`.
- **`seed.php`** — Crea la category `news` y posts de demo marcados como
  featured con prioridad numérica, para que el shortcode tenga datos.
  Idempotente; soporta `--cleanup`.

## Cómo enlazarlo a WordPress (plugin)

Symlink a `wp-content/plugins` y activación con WP-CLI (desde la raíz):

```bash
ln -s "../../02-wp-query-y-the-loop/plugin" wp-content/plugins/lesson-02
ddev wp plugin activate lesson-02
```

Sembrar datos de demo:

```bash
ddev wp eval-file 02-wp-query-y-the-loop/seed.php
```

Probar el shortcode: crea una página con `[lesson02_featured category="news"]`
y ábrela en `https://wordpress.test`. Debe listar los posts featured ordenados
por `lesson02_priority` descendente.

Limpieza:

```bash
ddev wp eval-file 02-wp-query-y-the-loop/seed.php --cleanup
ddev wp plugin deactivate lesson-02
rm wp-content/plugins/lesson-02
```

## Lint (WordPress Coding Standards)

```bash
ddev exec vendor/bin/phpcs 02-wp-query-y-the-loop/
ddev exec vendor/bin/phpcbf 02-wp-query-y-the-loop/
```
