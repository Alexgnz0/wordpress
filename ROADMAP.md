# ROADMAP — WordPress de 0 a experto

Ruta completa **0 → experto** orientada a **desarrollo** (themes, plugins, blocks, APIs).
Cada lección es una subcarpeta `NN-nombre/` con su código y su manual HTML en
`NN-nombre/notes/leccion-NN-titulo.html`. Sigue la metodología de [`CLAUDE.md`](CLAUDE.md).

- **Enfoque:** ruta completa (themes clásicos + FSE, plugins, Gutenberg, REST/datos, seguridad, performance, headless opcional).
- **Entorno:** DDEV + WordPress 7.0 en `https://wordpress.test` (PHP 8.3 · MariaDB 10.11 · nginx-fpm).
- **Ritmo:** flexible. Las lecciones son autocontenidas; retómalas cuando quieras.
- **Idioma:** español + código/términos en inglés.

---

## Tabla «Rosetta» — PHP / Laravel / Magento 2 → WordPress

Tu modelo mental de Laravel/Magento mapeado a WordPress. Es la columna vertebral del curso.

| Concepto que ya dominas | Equivalente / matiz en WordPress |
|---|---|
| Eventos / Observers (Magento `events.xml`) | **Action hooks** — `do_action('hook')` dispara, `add_action('hook', cb)` escucha |
| Plugins `around`/pipeline que transforman un valor | **Filter hooks** — `apply_filters('hook', $value)` + `add_filter('hook', cb)` |
| Service providers / `bootstrap` | Carga de plugins (`plugins_loaded`), `init`, `wp_loaded`, `after_setup_theme` |
| Eloquent / `CollectionFactory` | **`WP_Query`** (+ `get_posts`, `WP_Term_Query`, `WP_User_Query`) |
| `foreach` sobre una colección | **The Loop** — `while ( have_posts() ) { the_post(); ... }` |
| Migrations / `Setup\Patch` | Hooks de activación (`register_activation_hook`), `dbDelta()` |
| Módulos de Magento | **Plugins** (carpeta en `wp-content/plugins`, header de plugin) |
| Capa `view/frontend`, layout XML, `.phtml` | **Themes** + **template hierarchy** + `template parts` |
| `core_config_data` | Tabla **`wp_options`** + Options/Settings API; transients = cache con TTL |
| EAV / `*_entity_*` attributes | **Post meta** (`wp_postmeta`), term meta, user meta (clave/valor) |
| Entidades (product, category, customer) | **Post types** (post, page, CPT), **taxonomies**, users |
| ACL / roles & resources | **Capabilities & roles** (`current_user_can`, `map_meta_cap`) |
| CSRF token | **Nonces** (`wp_nonce_field`, `wp_verify_nonce`, `check_admin_referer`) |
| `\Magento\Framework\App\ResourceConnection` (SQL crudo) | **`$wpdb`** (con `prepare()` siempre) |
| DI container / `di.xml` | No hay DI nativo: hooks + funciones globales + singletons; DI lo traes tú |
| Composer (Packagist) | Composer también, **+** `wp-cli`, `wp.org` SVN, plugin/theme repos |
| Blade / Knockout / UI Components | **Gutenberg blocks** (React + `@wordpress/*`), `block.json`, `theme.json` (FSE) |
| Cron de Magento (`crontab.xml`) | **WP-Cron** (`wp_schedule_event`) — disparado por tráfico, no por sistema |
| Cache (Redis, FPC) | Transients, **object cache** (drop-in), page cache |
| REST de Magento (`webapi.xml`) | **WP REST API** (`register_rest_route`, `/wp-json/...`) |
| PSR-12 + `phpcs` | **WordPress Coding Standards** (WPCS) + `phpcs` |
| PHPUnit + fixtures | PHPUnit + **WordPress test suite** (`WP_UnitTestCase`, factories) |

---

## Temario y lecciones

Estado: `[ ]` pendiente · `[~]` en curso · `[x]` hecha. (El progreso real interactivo está en `index.html`.)

### Fase 0 — Setup + cómo piensa WordPress
- [ ] **00 · `00-entorno-y-wp-cli`** — Entorno DDEV, WP-CLI y anatomía de una request (request lifecycle).
- [ ] **01 · `01-base-de-datos-y-options`** — La base de datos: `wp_posts`, `wp_postmeta`, `wp_options`.
- [ ] **02 · `02-wp-query-y-the-loop`** — `WP_Query` y The Loop (≈ query builder + iterar colección).

### Fase 1 — Hooks (el corazón de WordPress)
- [ ] **03 · `03-actions-y-filters`** — Actions & filters a fondo (≈ observers + pipelines).
- [ ] **04 · `04-orden-de-carga`** — Orden de carga, prioridades/`accepted_args`, plugin vs theme.

### Fase 2 — Temas clásicos
- [ ] **05 · `05-classic-theme-basico`** — Classic theme desde cero: template hierarchy.
- [ ] **06 · `06-loop-assets-menus-widgets`** — The Loop en plantillas, `enqueue` de assets, menús y widgets.

### Fase 3 — Contenido y administración
- [ ] **07 · `07-custom-post-types-taxonomies`** — Custom Post Types y taxonomías.
- [ ] **08 · `08-meta-boxes-y-settings-api`** — Meta boxes, post meta y Settings/Options API.

### Fase 4 — Gutenberg / Block editor
- [ ] **09 · `09-bloque-estatico-wp-scripts`** — Primer bloque: `@wordpress/scripts` + `block.json`.
- [ ] **10 · `10-dynamic-block-render-php`** — Dynamic blocks con render PHP.
- [ ] **11 · `11-theme-json-y-fse`** — `theme.json`, block themes y FSE.

### Fase 5 — Datos y APIs
- [ ] **12 · `12-rest-api-endpoints`** — REST API: consumir y crear endpoints custom.
- [ ] **13 · `13-wpdb-transients-cron-ajax`** — `$wpdb`, transients/caching, WP-Cron y AJAX/nonces.

### Fase 6 — Seguridad y calidad
- [ ] **14 · `14-seguridad-nonces-escaping-caps`** — Nonces, sanitization/escaping, capabilities/roles, anti-SQLi.
- [ ] **15 · `15-phpcs-testing-i18n`** — WPCS/PHPCS, PHPUnit + WP test suite, i18n.

### Fase 7 — Performance, deploy y release
- [ ] **16 · `16-performance-y-caching`** — Object cache, optimización de queries y assets.
- [ ] **17 · `17-composer-deploy-headless`** — Composer-based WP, deploy y headless (REST/GraphQL) — opcional.

### Fase 8 — Capstone
- [ ] **18 · `18-capstone`** — Proyecto final con calidad de producción.

---

## Estado / progreso

- **Lecciones totales:** 19 (00–18).
- **Generadas:** todas, con manual HTML completo y código de ejemplo.
- **Siguiente sugerida:** `00-entorno-y-wp-cli`.
- El progreso marcado por el estudiante se guarda en `localStorage` desde `index.html`
  (clave `wpCourse:done:<N>`) y las notas en `wpCourse:note:<N>`.
