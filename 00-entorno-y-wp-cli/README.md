# Lección 00 — Entorno DDEV, WP-CLI y anatomía de una request

Material de apoyo de la lección 00. El manual está en
[`notes/leccion-00-entorno-y-wp-cli.html`](notes/leccion-00-entorno-y-wp-cli.html).

## Qué hay aquí

- **`explore-env.sh`** — Tour de solo lectura del entorno (versiones, opciones,
  plugins, themes, usuarios, tablas) usando `ddev wp`. No muta nada.
- **`trace-request.php`** — Traza el request lifecycle: engancha
  `muplugins_loaded`, `plugins_loaded`, `after_setup_theme`, `init`,
  `wp_loaded`, `wp` y `template_redirect`, y escribe un timestamp por hook en
  el error log. Sirve para ver el orden de arranque y comprobar que `wp` y
  `template_redirect` NO se disparan bajo WP-CLI.

## Cómo usarlo

Tour del entorno (desde la raíz del proyecto):

```bash
bash 00-entorno-y-wp-cli/explore-env.sh
```

Traza one-off dentro del bootstrap de WP-CLI (no hay `template_redirect` ahí):

```bash
ddev wp eval-file 00-entorno-y-wp-cli/trace-request.php
ddev logs | grep lifecycle
```

Traza en requests web reales: enlázalo como **mu-plugin** y recarga la home:

```bash
ln -s "../../00-entorno-y-wp-cli/trace-request.php" \
      wp-content/mu-plugins/lesson-00-trace.php
# Abre https://wordpress.test y mira los logs:
ddev logs -f
# Limpieza:
rm wp-content/mu-plugins/lesson-00-trace.php
```

## Lint (WordPress Coding Standards)

```bash
ddev exec vendor/bin/phpcs 00-entorno-y-wp-cli/
# Autofix de lo mecánico:
ddev exec vendor/bin/phpcbf 00-entorno-y-wp-cli/
```

> `explore-env.sh` es Bash, no PHP, así que phpcs (con `extensions=php`) solo
> analiza `trace-request.php`.
