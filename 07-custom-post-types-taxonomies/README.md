# Lección 07 — Custom Post Types y taxonomías

Material de apoyo de la lección 07. El manual está en
[`notes/leccion-07-custom-post-types-taxonomies.html`](notes/leccion-07-custom-post-types-taxonomies.html).

## Qué hace el plugin

`plugin/lesson-07-cpt-taxonomies.php` es un plugin de demo (WPCS, PHP 8.x,
text-domain `lesson-07`) que:

- Registra un **custom post type** `book` en el hook `init` con `labels`,
  `public => true`, `show_in_rest => true` (editor de bloques + REST),
  `supports`, `has_archive`, `rewrite` y `menu_icon`.
- Registra una **taxonomy jerárquica** `genre` (tipo `category`) atada al CPT
  `book`, también con `show_in_rest => true` y `show_admin_column => true`.
- En `register_activation_hook` registra los tipos y hace
  `flush_rewrite_rules()` una sola vez, para que los permalinks `/book/...`
  y `/genre/...` funcionen sin tener que re-guardar los enlaces permanentes.

## Cómo enlazarlo y activarlo

Desde la raíz del proyecto (symlink a `wp-content/plugins`):

```bash
ln -s "../../07-custom-post-types-taxonomies/plugin" wp-content/plugins/lesson-07
ddev wp plugin activate lesson-07
```

Verifícalo:

```bash
# El CPT y la taxonomy aparecen registrados:
ddev wp post-type list --field=name | grep book
ddev wp taxonomy list --field=name | grep genre
# Expuestos a REST (deben responder 200):
ddev wp eval 'echo get_post_type_object("book")->show_in_rest ? "rest ok\n" : "no\n";'
# Crea un libro de prueba con un género:
ddev wp post create --post_type=book --post_title="Dune" --post_status=publish
```

Desactivar y limpiar:

```bash
ddev wp plugin deactivate lesson-07
rm wp-content/plugins/lesson-07
```

## Lint (WordPress Coding Standards)

```bash
ddev exec vendor/bin/phpcs 07-custom-post-types-taxonomies/
# Autofix de lo mecánico:
ddev exec vendor/bin/phpcbf 07-custom-post-types-taxonomies/
```
