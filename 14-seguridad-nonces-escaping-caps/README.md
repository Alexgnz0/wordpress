# Lección 14 — Seguridad: nonces, sanitization, escaping y capabilities

Material de apoyo de la lección 14. El manual está en
[`notes/leccion-14-seguridad-nonces-escaping-caps.html`](notes/leccion-14-seguridad-nonces-escaping-caps.html).

## Qué hace el plugin

`plugin/lesson-14-security.php` es un plugin de demo (WPCS, PHP 8.x, text-domain
`lesson-14`) que reúne las cuatro defensas básicas de WordPress:

- **Capabilities & roles**: en la activación crea un rol `lesson_14_manager` con
  la capability custom `manage_lesson_14` (y se la añade al `administrator`). Es
  el análogo de declarar un resource/role en el `acl.xml` de Magento o un
  Gate/Policy de Laravel. La página de admin se registra con esa capability como
  primer filtro.
- **Nonces (≈ CSRF token)**: el formulario imprime un nonce con
  `wp_nonce_field` y el handler lo valida con `check_admin_referer` antes de
  tocar nada.
- **Sanitize on input**: `sanitize_text_field`, `sanitize_email`, `absint` y
  `wp_kses_post` limpian cada campo ANTES de guardarlo.
- **Escape on output**: al re-pintar el formulario todo valor dinámico se escapa
  en el punto de impresión (`esc_attr`, `esc_html`, `esc_url`, `esc_textarea`).
- **Anti-SQLi**: `search_posts_by_title()` construye la query con
  `$wpdb->prepare()` y `$wpdb->esc_like()`, el equivalente a un prepared
  statement con parámetros tipados (`%s`, `%d`).

El mantra es **"sanitize on input, escape on output"**: limpia al recibir,
escapa al imprimir, y no confíes en ninguna de las dos por separado.

## Cómo enlazarlo y activarlo

Desde la raíz del proyecto (symlink a `wp-content/plugins`):

```bash
ln -s "../../14-seguridad-nonces-escaping-caps/plugin" wp-content/plugins/lesson-14
ddev wp plugin activate lesson-14
```

Verifícalo:

```bash
# La capability custom existe y el admin la tiene:
ddev wp cap list administrator | grep manage_lesson_14
# El menú "Lesson 14" aparece en wp-admin con el icono de escudo.
# Guarda el formulario y lee el option resultante:
ddev wp option get lesson_14_contact --format=json
```

Desactivar y limpiar (la desactivación elimina el rol y la capability):

```bash
ddev wp plugin deactivate lesson-14
rm wp-content/plugins/lesson-14
```

## Lint (WordPress Coding Standards)

```bash
ddev exec vendor/bin/phpcs 14-seguridad-nonces-escaping-caps/
# Autofix de lo mecánico:
ddev exec vendor/bin/phpcbf 14-seguridad-nonces-escaping-caps/
```

## Tests

Los tests de `tests/test-search.php` usan `WP_UnitTestCase` y las factories de
la WordPress test suite. La infraestructura completa (bootstrap, `phpunit.xml.dist`,
instalación de la test lib) se monta en la **lección 15**; reutiliza ese
bootstrap apuntándolo a esta carpeta:

```bash
# Una vez instalada la WP test suite (ver lección 15):
ddev exec vendor/bin/phpunit \
  --bootstrap 15-phpcs-testing-i18n/tests/bootstrap.php \
  14-seguridad-nonces-escaping-caps/tests/test-search.php
```
