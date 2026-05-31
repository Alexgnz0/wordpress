# Lección 04 — Orden de carga, prioridades y plugin vs theme

Material de apoyo de la lección 04. El manual está en
[`notes/leccion-04-orden-de-carga.html`](notes/leccion-04-orden-de-carga.html).

## Qué hace el plugin

`plugin/lesson-04-load-order.php` es un plugin de demo (WPCS, PHP 8.x,
text-domain `lesson-04`) que demuestra **prioridad** y **accepted_args**:

- Un filter propio `lesson_04_amount` con **tres callbacks encadenados** por
  prioridad:
  - `apply_discount` (prioridad 10) — aplica un 10% de descuento.
  - `add_tax` (prioridad 20) — añade 21% de IVA. Corre DESPUÉS porque 20 &gt; 10.
  - `format_currency` (prioridad 30, **accepted_args = 2**) — formatea con la
    divisa. Necesita el segundo argumento que pasa `apply_filters`.
- Un shortcode `[lesson_04_amount]` (registrado en `init`) que imprime el
  resultado final del pipeline (`EUR 108.90`).
- Un trazador de **secuencia de carga** que reusa el mismo callback en
  `plugins_loaded`, `after_setup_theme`, `init` y `wp_loaded` y loguea
  `current_action()` para ver el orden real de arranque.

## Cómo enlazarlo y activarlo

Desde la raíz del proyecto (symlink a `wp-content/plugins`):

```bash
ln -s "../../04-orden-de-carga/plugin" wp-content/plugins/lesson-04
ddev wp plugin activate lesson-04
```

Verifícalo:

```bash
# El pipeline ordenado: 100 -> -10% -> +21% -> formato => "EUR 108.90".
ddev wp eval 'echo do_shortcode("[lesson_04_amount]") . "\n";'
# La secuencia de arranque, en orden:
ddev logs | grep "lesson-04 boot"
```

Desactivar y limpiar:

```bash
ddev wp plugin deactivate lesson-04
rm wp-content/plugins/lesson-04
```

## Lint (WordPress Coding Standards)

```bash
ddev exec vendor/bin/phpcs 04-orden-de-carga/
# Autofix de lo mecánico:
ddev exec vendor/bin/phpcbf 04-orden-de-carga/
```
