# Lesson 10 — Dynamic block con render PHP

Un *dynamic block* de Gutenberg: `save` devuelve `null` y el HTML lo genera PHP
en cada request vía `render` (`render.php`). En el editor se previsualiza con
`ServerSideRender`.

## Qué hace

- Registra el bloque `lesson-10/latest-books` y un CPT mínimo `book` (para tener datos).
- Renderiza en servidor una `WP_Query` de las últimas entradas *book*.
- Atributos: `numberOfBooks` (RangeControl) y `showDate` (ToggleControl).
- Toda la salida de `render.php` va escapada (`esc_html`, `esc_url`, `esc_attr`)
  y el wrapper usa `get_block_wrapper_attributes()`.

## Estructura

```
10-dynamic-block-render-php/
├── lesson-10.php          # registra el CPT book + register_block_type( build/ )
├── package.json           # @wordpress/scripts
├── src/
│   ├── block.json         # "render": "file:./render.php"
│   ├── index.js           # registerBlockType( ..., { edit, save: () => null } )
│   ├── edit.js            # ServerSideRender + InspectorControls
│   └── render.php         # WP_Query server-side, salida escapada
└── build/                 # generado por `npm run build`
```

## Build (dentro del plugin)

```bash
npm install
npm run build
# o en modo watch:
npm run start
```

## Enlazar y activar

```bash
ln -s "../../10-dynamic-block-render-php" wp-content/plugins/lesson-10
ddev wp plugin activate lesson-10
```

Crea algunas entradas *Book* (menú **Books** en wp-admin) y luego inserta el
bloque **Latest Books** en una página. Ajusta el número y el toggle de fecha:
`ServerSideRender` repinta con la salida real del servidor.

## Lint

```bash
ddev exec vendor/bin/phpcs 10-dynamic-block-render-php/
npm run lint:js
```

## Verificar que es server-side

```bash
ddev wp post get <ID> --field=content
# verás solo: <!-- wp:lesson-10/latest-books {"numberOfBooks":5} /-->
# (comentario autocontenido, sin HTML guardado: el markup lo produce render.php)
```
