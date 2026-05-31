# Lección 15 — Calidad: WPCS/PHPCS, PHPUnit + WP test suite, i18n

Material de apoyo de la lección 15. El manual está en
[`notes/leccion-15-phpcs-testing-i18n.html`](notes/leccion-15-phpcs-testing-i18n.html).

## Qué hace el plugin

`plugin/lesson-15-greeter.php` es un plugin pequeño y totalmente
internacionalizado (WPCS, PHP 8.x, text-domain `lesson-15`) pensado para
practicar las tres patas de la calidad:

- **i18n**: carga sus traducciones con `load_plugin_textdomain` (con
  `Domain Path: /languages`), y usa `__()`, `esc_html__()` y `_n()` con
  placeholders `%s` y comentarios `translators:`. El shortcode
  `[lesson15_greeting name="..." count="..."]` muestra un saludo localizado y
  un contador pluralizado.
- **Funciones puras y testeables**: `build_greeting()` y `build_item_label()`
  no hacen `echo` ni leen superglobales, así que se testean sin montar HTTP.
- **Plantilla `.pot`**: `plugin/languages/lesson-15.pot` es el catálogo de
  cadenas a traducir (equivalente al `lang/` de un paquete Laravel).

## Cómo enlazarlo y activarlo

Desde la raíz del proyecto (symlink a `wp-content/plugins`):

```bash
ln -s "../../15-phpcs-testing-i18n/plugin" wp-content/plugins/lesson-15
ddev wp plugin activate lesson-15
# Crea una entrada con el shortcode y míralo renderizar:
# [lesson15_greeting name="Grace" count="2"]
```

Desactivar y limpiar:

```bash
ddev wp plugin deactivate lesson-15
rm wp-content/plugins/lesson-15
```

## Lint (WordPress Coding Standards)

El ruleset `phpcs.xml.dist` del repo ya está configurado (WordPress + WPCS +
PHPCompatibilityWP, PHP 8.1+, WP 6.5+).

```bash
ddev exec vendor/bin/phpcs 15-phpcs-testing-i18n/
# Autofix de lo mecánico (espaciado, alineación, etc.):
ddev exec vendor/bin/phpcbf 15-phpcs-testing-i18n/
```

## i18n: regenerar el .pot

```bash
# Genera/actualiza el catálogo a partir de las cadenas del plugin:
ddev wp i18n make-pot 15-phpcs-testing-i18n/plugin \
  15-phpcs-testing-i18n/plugin/languages/lesson-15.pot --domain=lesson-15

# Un traductor crea lesson-15-es_ES.po a partir del .pot y luego:
ddev wp i18n make-mo 15-phpcs-testing-i18n/plugin/languages
```

## Tests (PHPUnit + WordPress test suite)

Los tests usan `WP_UnitTestCase` y las factories de la WP test suite
(`$this->factory->post->create()`, `->user->create()`), el análogo de los
fixtures de Laravel/Magento. La estructura:

- `tests/bootstrap.php` — carga la WP test library y el plugin antes de arrancar.
- `tests/phpunit.xml.dist` — config de PHPUnit (testsuite, sufijo `test.php`).
- `tests/test-greeter.php` — los tests de ejemplo.

Instalar la WP test suite una sola vez (script estándar de WP) y correr:

```bash
# Instala la librería de tests (DB throwaway "wordpress_test"):
ddev exec bin/install-wp-tests.sh wordpress_test root '' db latest

# Corre la suite de la lección:
ddev exec vendor/bin/phpunit -c 15-phpcs-testing-i18n/tests/phpunit.xml.dist
```

> Nota: no ejecutamos builds de ddev aquí; estos comandos son la referencia
> para correr la suite en tu entorno local.
