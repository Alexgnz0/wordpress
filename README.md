# WordPress de 0 a experto — curso de desarrollo

Entorno de aprendizaje guiado para aprender **desarrollo WordPress** (no solo uso), de 0 a
experto, pensado para desarrolladores backend que vienen de **PHP / Laravel / Magento**.
Explicaciones en español; código y términos técnicos en inglés.

> Este repositorio contiene **solo el material del curso**. WordPress core y el entorno
> DDEV **no** están versionados (ver `.gitignore`): se instalan aparte y las lecciones se
> enlazan al WordPress local.

## Empezar

Abre **[`index.html`](index.html)** en el navegador: índice navegable de las 9 fases / 19
lecciones, con barra de progreso y bloc de notas (se guardan en `localStorage`).

- **[`CLAUDE.md`](CLAUDE.md)** — metodología de enseñanza.
- **[`ROADMAP.md`](ROADMAP.md)** — temario completo + tabla «Rosetta» PHP/Laravel/Magento → WordPress.
- **`NN-nombre/`** — una lección por carpeta: código de ejemplo + manual HTML imprimible en
  `NN-nombre/notes/leccion-NN-*.html`.
- **`templates/`** — plantilla y estilos de los manuales.
- **`phpcs.xml.dist` / `composer.json`** — WordPress Coding Standards (PHPCS) para lintar las lecciones.

## Entorno local sugerido

DDEV + WordPress, PHP 8.3, MariaDB. Para correr el código de una lección, enlázalo al WordPress
local con un symlink **relativo** y actívalo con WP-CLI (ver el `README.md` de cada lección),
por ejemplo:

```bash
ln -s ../../07-custom-post-types-taxonomies/plugin wp-content/plugins/lesson-07
ddev wp plugin activate lesson-07
ddev exec vendor/bin/phpcs 07-custom-post-types-taxonomies/
```

## Temario

Fase 0 · Setup + cómo piensa WordPress → 1 · Hooks → 2 · Classic themes → 3 · CPT/meta/admin →
4 · Gutenberg/FSE → 5 · Datos y APIs → 6 · Seguridad y calidad → 7 · Performance/deploy/headless →
8 · Capstone.
