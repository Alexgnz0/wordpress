# Lección 06 — The Loop en plantillas, assets, menús y widgets

Material de apoyo de la lección 06. El manual está en
[`notes/leccion-06-loop-assets-menus-widgets.html`](notes/leccion-06-loop-assets-menus-widgets.html).

## Qué hace el theme

`theme/` amplía el classic theme de la lección 05 (WPCS, PHP 8.x, text-domain
`lesson-06`) con:

- **The Loop con conditional tags** (`index.php`): `is_home()`,
  `is_front_page()`, `is_search()`, `is_singular()` para ramificar el markup
  según el contexto.
- **Enqueue correcto de assets** (`functions.php` en `wp_enqueue_scripts`):
  `wp_enqueue_style()` / `wp_enqueue_script()` con `deps`, `version` (cache
  busting) y `get_stylesheet_uri()` / `get_template_directory_uri()`. Nunca un
  `<link>`/`<script>` hardcodeado.
- **Nav menu**: `register_nav_menus()` en `after_setup_theme` + `wp_nav_menu()`
  en `header.php`.
- **Sidebar/widgets**: `register_sidebar()` en `widgets_init` +
  `dynamic_sidebar()` en `sidebar.php` (renderizado solo si tiene widgets).
  Desde WP 5.8 estas áreas usan la pantalla de block widgets.

## Cómo enlazarlo y activarlo

Desde la raíz del proyecto (symlink a `wp-content/themes`):

```bash
ln -s "../../06-loop-assets-menus-widgets/theme" wp-content/themes/lesson-06
ddev wp theme activate lesson-06
```

Asigna un menú a la location `primary` y añade widgets a `sidebar-main`:

```bash
# Crear un menú y asignarlo a la location 'primary'.
ddev wp menu create "Primary"
ddev wp menu location assign primary primary
ddev wp menu item add-custom primary "Home" https://wordpress.test/
```

Verifícalo:

```bash
# El tema está activo.
ddev wp theme list --status=active
# El asset se carga con versión (cache busting), no hardcodeado:
ddev wp eval 'wp_enqueue_scripts; do_action("wp_enqueue_scripts"); echo wp_styles()->query("lesson-06-main") ? "enqueued\n" : "missing\n";'
# En el navegador: el <html> recibe la clase lesson-06-js si el script del footer corrió.
```

Desactivar y limpiar:

```bash
ddev wp theme activate twentytwentyfive
rm wp-content/themes/lesson-06
```

## Lint (WordPress Coding Standards)

```bash
ddev exec vendor/bin/phpcs 06-loop-assets-menus-widgets/
# Autofix de lo mecánico:
ddev exec vendor/bin/phpcbf 06-loop-assets-menus-widgets/
```
