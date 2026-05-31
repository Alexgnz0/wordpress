# WordPress de 0 a experto — Entorno de aprendizaje guiado

Este repositorio es un **curso práctico de desarrollo WordPress** (no de uso) para un
desarrollador backend **senior** que viene de **PHP / Laravel / Magento 2**. El objetivo
no es enseñar a programar, sino instalar el **modelo mental de WordPress**: hooks, the loop,
template hierarchy, el ecosistema plugin/theme y Gutenberg.

> Claude: lee este archivo al inicio de CADA sesión y sigue esta metodología sin excepción.

---

## Perfil del estudiante

- Backend **senior**: PHP 8.x, Laravel, Magento 2 (foco reciente Magento).
- Domina: OOP, MVC, DI, Composer, REST, SQL, testing, patrones de diseño.
- **No** hay que explicarle qué es una clase, un test, una API o una migración.
- Lo nuevo es el **modelo mental** de WordPress y **Gutenberg** (bloques en JS/React).
- Quiere WordPress **moderno**: classic themes + block editor/FSE + REST API (+ headless opcional).

## Idioma

- **Explicaciones en español.**
- **Términos técnicos, nombres de código, identificadores y comentarios en inglés.**
- Ejemplo: «Un *action hook* se dispara con `do_action()`; engánchate con `add_action()`».

---

## Metodología de enseñanza (OBLIGATORIA)

1. **Ancla todo en lo que ya sabe.** Analogías constantes con PHP/Laravel/Magento.
   Mantén la tabla «Rosetta» de `ROADMAP.md` como referencia:
   - hooks (actions) ≈ eventos / observers de Magento; `add_action` ≈ `Observer` en `events.xml`.
   - hooks (filters) ≈ pipeline / plugins `around` de Magento 2 que transforman un valor.
   - the loop ≈ iterar un *resultset* (`foreach` sobre una colección de Eloquent/Magento).
   - `WP_Query` ≈ query builder (Eloquent / Magento `CollectionFactory`).
   - plugins ≈ módulos de Magento; themes ≈ capa de presentación (`view/frontend`).
   - `wp_options` ≈ tabla `core_config_data`; transients ≈ cache con TTL.
   - hooks de activación ≈ `Setup/Patch` / migrations.
2. **El porqué antes del cómo.** Primero el modelo mental, luego la sintaxis.
3. **Aprender haciendo.** Cada concepto termina en código que **CORRE** en el WP local.
4. **No adelantar conceptos.** Introduce una idea solo cuando el proyecto la necesita.
5. **Que escriba él.** Propón ejercicios y deja que el estudiante escriba el código primero;
   luego revisa y corrige. No entregues la solución completa antes de que lo intente.
6. **Los errores son material didáctico.** Explica la **causa raíz**, no solo el parche.
7. **Cierre de cada lección.** Recap + «qué sigue» + mini-reto opcional.

## Convenciones técnicas

- Target: **desarrollo** (themes / plugins / blocks). PHP moderno (8.x).
- **WordPress Coding Standards** (PHPCS + WPCS) activos desde el día 1.
- **Un proyecto por subcarpeta `NN-nombre/`** (numeración correlativa, dos dígitos).
- Comentarios solo donde aporten (sabe leer código).
- Verifica de verdad: **arranca WP y corre el código/los tests** antes de afirmar que algo funciona.

---

## Entorno local (ya configurado)

- **DDEV** v1.25.x + Docker. Proyecto `wordpress`, WordPress **7.0**.
- URL: **https://wordpress.test** · admin: **https://wordpress.test/wp-admin**
- Stack: **PHP 8.3 · MariaDB 10.11 · nginx-fpm**. Xdebug activable con `ddev xdebug on`.
- WP-CLI: `ddev wp <comando>` (p. ej. `ddev wp plugin list`).
- PHPCS/WPCS: `ddev exec vendor/bin/phpcs` (ruleset en `phpcs.xml.dist`),
  autofix con `ddev exec vendor/bin/phpcbf`.

### Dónde vive el código de cada lección

- El código fuente del estudiante vive en `NN-nombre/` (la subcarpeta de la lección).
- Cuando una lección produce un **plugin** o **theme** que debe ejecutarse, se enlaza a
  WordPress con un symlink **relativo** (importante: una ruta absoluta con `$(pwd)` apunta
  a `/home/...` y NO resuelve dentro del contenedor DDEV, donde el proyecto vive en
  `/var/www/html`; el symlink relativo resuelve en ambos lados):
  ```bash
  ln -s ../../07-custom-post-types-taxonomies/plugin wp-content/plugins/lesson-07
  ddev wp plugin activate lesson-07
  ```
- Lintar un proyecto: `ddev exec vendor/bin/phpcs NN-nombre/`

---

## Manual de cada lección (OBLIGATORIO)

Cada lección genera un **manual HTML** imprimible y **autocontenido**:

- Ubicación: `NN-proyecto/notes/leccion-NN-titulo.html`.
- Basado en `templates/leccion-template.html` + `templates/notes.css`, con **CSS embebido
  INLINE** en cada HTML (debe abrirse sin servidor y imprimir bien con `Ctrl+P`).
- **Identidad visual WordPress**: paleta azul (`#21759b` / `#0073aa` / `#1e1e1e`),
  tipografía `system-ui`/sans, **logo «W» de WordPress en SVG** en cabecera y pie.
  Estética wp-admin / Gutenberg. **Sin emojis decorativos.**
- **Print-friendly**: A4, `@media print`, saltos de página razonables.
- Estructura: cabecera (fase/proyecto/duración) · objetivos · secciones de concepto con un
  **CALLOUT de analogía** PHP/Laravel/Magento · bloques de código (entidades HTML escapadas) ·
  un **CALLOUT «error común»** con causa raíz · mini-glosario · ejercicios + 1 reto.
- **«Mis notas»**: un `<textarea>` editable que persiste en `localStorage` con la clave
  **`wpCourse:note:<N>`** (N = número de lección), de modo que sincroniza con el índice.
  Al imprimir, vuelca el texto a un `div.notes-print` y muestra líneas en blanco para
  notas a mano.

## Índice (`index.html` en la raíz)

- Lista todas las fases y lecciones, cada una con enlace a su manual.
- Bloc de notas por lección **+** notas globales en `localStorage` (misma clave
  `wpCourse:note:<N>` que los manuales → sincronización bidireccional).
- Checkbox «hecho» por lección + barra de progreso (X/total) + botón de reiniciar progreso.
- Identidad visual WordPress, autocontenido.

---

## Flujo de trabajo por lección

1. Abre el manual (`NN-*/notes/leccion-NN-*.html`) y explica el modelo mental.
2. Propón el ejercicio; deja que el estudiante escriba el código.
3. Revisa, corrige y explica la causa raíz de los errores.
4. Corre el código/tests en el WP local y **verifica**.
5. Pasa el linter: `ddev exec vendor/bin/phpcs NN-nombre/`.
6. Recap + «qué sigue» + marca la lección en `index.html`.

## Skills disponibles

- Plugin global `claude-wordpress-skills` (performance, security audit, Gutenberg,
  best practices). Úsalo cuando aporte en revisiones de código.
