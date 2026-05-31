# Lesson 11 — theme.json, block themes y FSE

Un *block theme* (Full Site Editing) mínimo y funcional. El diseño se centraliza
en `theme.json` (design tokens: color, typography, spacing, layout) y las
plantillas son archivos `.html` con block markup en vez de `.phtml`/PHP.

## Qué hace

- Declara la paleta, tipografías, tamaños de fuente y spacing como *presets* en
  `theme.json` (v3). WordPress los convierte en CSS custom properties
  (`--wp--preset--color--primary`, etc.) y en controles del Site Editor.
- Define `styles` globales (colores base, link hover, headings) sin escribir CSS
  a mano: es un *design system* centralizado.
- Aporta plantillas HTML: `templates/index.html` (home/blog con un Query Loop) y
  `templates/single.html` (entrada individual con comentarios).
- Aporta *template parts*: `parts/header.html` (site title + navigation) y
  `parts/footer.html`.

## Estructura

```
11-theme-json-y-fse/
├── style.css              # SOLO el header del theme (Theme Name, Version, ...)
├── theme.json             # settings (tokens) + styles (design system)
├── templates/
│   ├── index.html         # plantilla home/blog (Query Loop)
│   └── single.html        # plantilla de entrada individual
└── parts/
    ├── header.html        # template part: cabecera
    └── footer.html        # template part: pie
```

Un block theme necesita como mínimo `style.css`, `templates/index.html` y
`theme.json`. El resto son mejoras.

## Enlazar y activar

A diferencia de un plugin, un theme se enlaza dentro de `wp-content/themes/`:

```bash
# desde la raíz del proyecto WordPress
ln -s "../../11-theme-json-y-fse" wp-content/themes/lesson-11
ddev wp theme activate lesson-11
```

No hay paso de build: un block theme no requiere `npm`/`@wordpress/scripts`
(eso era para los bloques de las lecciones 09 y 10). Las plantillas HTML y
`theme.json` se sirven tal cual.

## Probarlo

1. Visita `https://wordpress.test` y comprueba que la home usa `index.html`.
2. Abre el **Site Editor** (`Appearance → Editor`): verás `templates/` y `parts/`
   editables visualmente y los *presets* de `theme.json` en los controles.
3. Inspecciona el HTML del frontend: WordPress habrá emitido las CSS custom
   properties (`--wp--preset--color--primary: #0073aa;`) desde `theme.json`.

## Lint

El theme no tiene PHP, así que `phpcs` no aplica (solo validaría `style.css`).
Para validar `theme.json` contra el esquema, abre el Site Editor o usa:

```bash
ddev wp theme list          # confirma que aparece y se activa sin warnings
```

Si añades PHP (por ejemplo un `functions.php`), entonces sí:

```bash
ddev exec vendor/bin/phpcs 11-theme-json-y-fse/
```
