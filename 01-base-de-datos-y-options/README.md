# Lección 01 — La base de datos: wp_posts, meta y wp_options

Material de apoyo de la lección 01. El manual está en
[`notes/leccion-01-base-de-datos-y-options.html`](notes/leccion-01-base-de-datos-y-options.html).

## Qué hay aquí

- **`inspect-schema.sh`** — Tour de solo lectura del esquema core (tablas,
  `wp_posts` por tipo/estado, options con autoload, joins de taxonomía) vía
  `ddev wp db query` y `ddev wp option/post`.
- **`seed.php`** — Crea un post de demo con meta escalar (`lesson01_subtitle`)
  y meta array serializada (`lesson01_specs`), más una option
  (`lesson01_settings`). Idempotente; soporta `--cleanup`.

## Cómo usarlo

Sembrar datos de demo (corre dentro del bootstrap de WP-CLI):

```bash
ddev wp eval-file 01-base-de-datos-y-options/seed.php
```

Inspeccionar el esquema:

```bash
bash 01-base-de-datos-y-options/inspect-schema.sh
# o comandos sueltos:
ddev wp post meta list <ID>
ddev wp option get lesson01_settings
```

Limpiar la demo:

```bash
ddev wp eval-file 01-base-de-datos-y-options/seed.php --cleanup
```

> `seed.php` se ejecuta con `eval-file`, así que NO necesita symlink a
> `wp-content`. Usa la API de WordPress (`wp_insert_post`, `update_post_meta`,
> `update_option`), nunca SQL crudo para escribir.

## Lint (WordPress Coding Standards)

```bash
ddev exec vendor/bin/phpcs 01-base-de-datos-y-options/
ddev exec vendor/bin/phpcbf 01-base-de-datos-y-options/
```
