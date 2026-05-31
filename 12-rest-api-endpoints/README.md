# Lección 12 — REST API: consumir y crear endpoints custom

Material de apoyo de la lección 12. El manual está en
[`notes/leccion-12-rest-api-endpoints.html`](notes/leccion-12-rest-api-endpoints.html).

## Qué hace el plugin

`plugin/lesson-12-rest-endpoints.php` es un plugin de demo (WPCS, PHP 8.x,
text-domain `lesson-12`) que:

- Registra un **custom post type** `book` (autocontenido) para tener datos reales
  que servir vía REST.
- En el hook `rest_api_init` registra un **namespace propio** `lesson-12/v1` con
  `register_rest_route()` y dos endpoints:
  - `GET /wp-json/lesson-12/v1/books` — lista, con `args` `per_page` (validado
    con `minimum`/`maximum` y saneado con `absint`) y `search`
    (`sanitize_text_field`). `permission_callback => '__return_true'` (público).
  - `GET /wp-json/lesson-12/v1/books/{id}` — un libro por id, con el parámetro
    `id` capturado de la ruta `(?P<id>[\d]+)`, validado y saneado, y un
    `permission_callback` real (`can_read_book`) que devuelve `WP_Error`
    con códigos 404 / 403 según corresponda.
- Devuelve respuestas con `rest_ensure_response()` y añade la cabecera
  `X-WP-Total`. Cada post se transforma con una función `prepare_book()`
  (contrato de transporte explícito, ≈ Laravel API Resource).

## Cómo enlazarlo y activarlo

Desde la raíz del proyecto (symlink a `wp-content/plugins`):

```bash
ln -s "../../12-rest-api-endpoints/plugin" wp-content/plugins/lesson-12
ddev wp plugin activate lesson-12
```

Verifícalo:

```bash
# Crea un par de libros de prueba:
ddev wp post create --post_type=book --post_title="Dune" --post_status=publish
ddev wp post create --post_type=book --post_title="Hyperion" --post_status=publish

# La ruta aparece registrada:
ddev wp eval 'print_r( array_keys( rest_get_server()->get_routes( "lesson-12/v1" ) ) );'

# Listado (200) + un id concreto:
curl -s https://wordpress.test/wp-json/lesson-12/v1/books | jq
curl -s "https://wordpress.test/wp-json/lesson-12/v1/books?per_page=1&search=Dune" | jq
curl -s https://wordpress.test/wp-json/lesson-12/v1/books/1 | jq
# Un id inexistente devuelve 404 con el code lesson_12_not_found:
curl -s -o /dev/null -w "%{http_code}\n" https://wordpress.test/wp-json/lesson-12/v1/books/999999
```

Desactivar y limpiar:

```bash
ddev wp plugin deactivate lesson-12
rm wp-content/plugins/lesson-12
```

## Lint (WordPress Coding Standards)

```bash
ddev exec vendor/bin/phpcs 12-rest-api-endpoints/
# Autofix de lo mecánico:
ddev exec vendor/bin/phpcbf 12-rest-api-endpoints/
```
