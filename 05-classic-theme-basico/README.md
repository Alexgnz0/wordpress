# Lección 05 — Un classic theme desde cero: template hierarchy

Material de apoyo de la lección 05. El manual está en
[`notes/leccion-05-classic-theme-basico.html`](notes/leccion-05-classic-theme-basico.html).

## Qué hace el theme

`theme/` es un **classic theme** mínimo pero funcional (WPCS, PHP 8.x,
text-domain `lesson-05`) que demuestra la **template hierarchy**:

- `style.css` — el manifiesto del tema (header con `Theme Name`, obligatorio).
- `index.php` — plantilla fallback obligatoria; The Loop sobre la query actual.
- `header.php` / `footer.php` — partials cargados con `get_header()` /
  `get_footer()`; incluyen `wp_head()` y `wp_footer()`.
- `functions.php` — bootstrap del tema: `after_setup_theme` + `add_theme_support`
  (`title-tag`, `post-thumbnails`, `html5`) y `load_theme_textdomain`.
- `single.php` — vista de un post individual (más específica que `index.php`).
- `page.php` — vista de una page (sin metadatos de fecha).
- `404.php` — ruta de error cuando la request no resuelve a ningún post.

La resolución de plantillas funciona como los **handles de layout de Magento** o
las **vistas de Laravel**: WordPress busca de lo más específico a lo más general
y `index.php` es el catch-all.

## Cómo enlazarlo y activarlo

Desde la raíz del proyecto (symlink a `wp-content/themes`):

```bash
ln -s "../../05-classic-theme-basico/theme" wp-content/themes/lesson-05
ddev wp theme activate lesson-05
```

Verifícalo:

```bash
# El tema aparece activo.
ddev wp theme list --status=active
# Abre el front-end y comprueba que single/page/404 usan su plantilla:
#   https://wordpress.test/?p=1          -> single.php
#   https://wordpress.test/?page_id=2    -> page.php
#   https://wordpress.test/no-existe     -> 404.php
```

Desactivar (volviendo a un tema por defecto) y limpiar:

```bash
ddev wp theme activate twentytwentyfive
rm wp-content/themes/lesson-05
```

## Lint (WordPress Coding Standards)

```bash
ddev exec vendor/bin/phpcs 05-classic-theme-basico/
# Autofix de lo mecánico:
ddev exec vendor/bin/phpcbf 05-classic-theme-basico/
```
