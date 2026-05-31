# Lección 08 — Meta boxes, post meta y Settings/Options API

Material de apoyo de la lección 08. El manual está en
[`notes/leccion-08-meta-boxes-y-settings-api.html`](notes/leccion-08-meta-boxes-y-settings-api.html).

## Qué hace el plugin

`plugin/lesson-08-meta-settings.php` es un plugin de demo (WPCS, PHP 8.x,
text-domain `lesson-08`) que cubre tres APIs:

- **Post meta**: `register_post_meta` declara la clave `_lesson_08_isbn`
  (typed, con `sanitize_callback`, `auth_callback` y `show_in_rest => true`),
  el análogo de un atributo EAV expuesto a REST.
- **Meta box clásico**: `add_meta_box` añade un campo ISBN al editor de `post`;
  el guardado vive en `save_post` con nonce (`wp_nonce_field` +
  `wp_verify_nonce`), checks de autosave/revisión y de permiso
  (`current_user_can('edit_post', $id)`), más sanitización.
- **Settings/Options API**: `register_setting` + `add_settings_section` +
  `add_settings_field`, y una página bajo Ajustes con `add_options_page` que
  usa `settings_fields` / `do_settings_sections`. Es el equivalente a
  `system.xml` + `core_config_data` de Magento.

Por defecto se engancha al post type `post` para que funcione sin depender de
la lección 07; cambia `TARGET_POST_TYPE` a `book` si el plugin de la 07 está
activo.

## Cómo enlazarlo y activarlo

Desde la raíz del proyecto (symlink a `wp-content/plugins`):

```bash
ln -s "../../08-meta-boxes-y-settings-api/plugin" wp-content/plugins/lesson-08
ddev wp plugin activate lesson-08
```

Verifícalo:

```bash
# Edita cualquier entrada: aparece el meta box "Book details (Lesson 08)".
# Comprueba la meta guardada por línea de comandos:
ddev wp post meta get <POST_ID> _lesson_08_isbn
# La página de ajustes está en wp-admin > Ajustes > Lesson 08.
ddev wp option get lesson_08_settings --format=json
```

Desactivar y limpiar:

```bash
ddev wp plugin deactivate lesson-08
rm wp-content/plugins/lesson-08
```

## Lint (WordPress Coding Standards)

```bash
ddev exec vendor/bin/phpcs 08-meta-boxes-y-settings-api/
# Autofix de lo mecánico:
ddev exec vendor/bin/phpcbf 08-meta-boxes-y-settings-api/
```
