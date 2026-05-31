# Lección 03 — Hooks a fondo: actions & filters

Material de apoyo de la lección 03. El manual está en
[`notes/leccion-03-actions-y-filters.html`](notes/leccion-03-actions-y-filters.html).

## Qué hace el plugin

`plugin/lesson-03-actions-filters.php` es un plugin de demo (WPCS, PHP 8.x,
text-domain `lesson-03`) que muestra los dos tipos de hook:

- **Actions** (efecto colateral, no devuelven):
  - `init` → escribe una línea en el error log.
  - `wp_footer` → imprime un comentario HTML `<!-- lesson-03 was here -->`
    al pie del front end.
- **Filter** (transforma y SIEMPRE devuelve el valor):
  - `the_content` → añade una nota de "reading time" al final del cuerpo del
    post en vistas singulares.
- **Hooks propios** (extension points):
  - `apply_filters( 'lesson_03_reading_time_label', ... )` para que otro código
    cambie la etiqueta del reading time.
  - `do_action( 'lesson_03_after_render', $post )` disparado desde `the_post`,
    con un listener de ejemplo que loguea el ID del post.

## Cómo enlazarlo y activarlo

Desde la raíz del proyecto (symlink a `wp-content/plugins`):

```bash
ln -s "../../03-actions-y-filters/plugin" wp-content/plugins/lesson-03
ddev wp plugin activate lesson-03
```

Verifícalo:

```bash
# Abre cualquier entrada y mira el HTML: aparece la nota de reading time
# y, al final del documento, el comentario <!-- lesson-03 was here -->.
ddev wp eval 'echo has_filter("the_content", "Lesson03\\\\append_reading_time") ? "ok\n" : "no\n";'
# Logs de las actions (init / custom action):
ddev logs | grep lesson-03
```

Desactivar y limpiar:

```bash
ddev wp plugin deactivate lesson-03
rm wp-content/plugins/lesson-03
```

## Lint (WordPress Coding Standards)

```bash
ddev exec vendor/bin/phpcs 03-actions-y-filters/
# Autofix de lo mecánico:
ddev exec vendor/bin/phpcbf 03-actions-y-filters/
```
