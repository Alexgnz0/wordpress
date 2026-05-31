# Lección 13 — WPDB, transients, WP-Cron y AJAX/nonces

Material de apoyo de la lección 13. El manual está en
[`notes/leccion-13-wpdb-transients-cron-ajax.html`](notes/leccion-13-wpdb-transients-cron-ajax.html).

## Qué hace el plugin

`plugin/lesson-13-wpdb-cron-ajax.php` es un plugin de demo (WPCS, PHP 8.x,
text-domain `lesson-13`) que junta los cuatro mecanismos de la lección:

- **`$wpdb` + `prepare()`**: `query_post_stats()` ejecuta una query cruda con
  `GROUP BY` (cuenta posts publicados por `post_type`). Todo valor dinámico pasa
  por `$wpdb->prepare()` (anti-SQLi) y la tabla se referencia como
  `$wpdb->posts` (nunca se hardcodea el prefijo).
- **Transients (cache-aside)**: `get_post_stats()` lee de `get_transient()`; en
  miss/expiry recalcula y `set_transient()` con TTL de 15 min.
- **WP-Cron**: registra un intervalo custom `lesson_13_five_minutes` con el
  filtro `cron_schedules`, agenda un evento recurrente en la activación con
  `wp_schedule_event()` (guardado con `wp_next_scheduled()` para no duplicar) y
  su callback fuerza el refresco del transient. Lo limpia en la desactivación.
- **admin-ajax + nonce**: encola un script en el Dashboard, le pasa URL + nonce
  con `wp_localize_script()`, y el handler `wp_ajax_lesson_13_get_stats` valida
  con `check_ajax_referer()` y `current_user_can()` antes de devolver JSON con
  `wp_send_json_success()`.

Incluye la mención de que para APIs nuevas la REST API (lección 12) suele ser
mejor opción que admin-ajax, y la nota de `DISABLE_WP_CRON` + cron de sistema.

## Cómo enlazarlo y activarlo

Desde la raíz del proyecto (symlink a `wp-content/plugins`):

```bash
ln -s "../../13-wpdb-transients-cron-ajax/plugin" wp-content/plugins/lesson-13
ddev wp plugin activate lesson-13
```

Verifícalo:

```bash
# El evento de cron quedó agendado con el intervalo custom:
ddev wp cron event list | grep lesson_13
ddev wp cron schedule list | grep lesson_13

# Dispara el evento manualmente y comprueba que el transient existe:
ddev wp cron event run lesson_13_refresh_stats
ddev wp transient get lesson_13_post_stats --format=json

# Endpoint admin-ajax: sin nonce válido devuelve -1 / 403 (es lo correcto).
# Pruébalo desde el Dashboard (consola del navegador):
#   fetch(lesson13Ajax.url, {method:'POST', body:new URLSearchParams(
#     {action:lesson13Ajax.action, nonce:lesson13Ajax.nonce})})
#     .then(r=>r.json()).then(console.log)
```

Desactivar y limpiar (desagenda el cron y borra el transient):

```bash
ddev wp plugin deactivate lesson-13
rm wp-content/plugins/lesson-13
```

## Lint (WordPress Coding Standards)

```bash
ddev exec vendor/bin/phpcs 13-wpdb-transients-cron-ajax/
# Autofix de lo mecánico:
ddev exec vendor/bin/phpcbf 13-wpdb-transients-cron-ajax/
```
