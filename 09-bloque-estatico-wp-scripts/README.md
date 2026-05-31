# Lesson 09 — Static block con @wordpress/scripts y block.json

Un *static block* de Gutenberg construido con el toolchain oficial. El `edit` es
un componente React (editor) y el `save` serializa HTML estático en
`post_content`. La metadata vive en `block.json` (`apiVersion 3`).

## Qué hace

- Registra el bloque `lesson-09/notice` (categoría *text*).
- Campo editable inline con `RichText` y un selector de *Tone*
  (info / warning / success) en `InspectorControls`.
- Activa `supports` nativos: color (background/text) y spacing (padding).
- `save.js` devuelve el markup estático que se guarda y se sirve en el frontend.

## Estructura

```
09-bloque-estatico-wp-scripts/
├── lesson-09.php          # plugin: register_block_type( build/ )
├── package.json           # @wordpress/scripts (build/start)
├── src/
│   ├── block.json         # apiVersion 3, attributes, supports, assets
│   ├── index.js           # registerBlockType( metadata.name, { edit, save } )
│   ├── edit.js            # componente del editor
│   ├── save.js            # markup serializado en post_content
│   ├── style.scss         # estilos frontend + editor
│   └── editor.scss        # estilos solo del editor
└── build/                 # generado por `npm run build` (no versionar)
```

## Build (dentro del plugin)

```bash
npm install
npm run build      # genera build/ con block.json + bundles
# o, para iterar en vivo:
npm run start
```

## Enlazar y activar

```bash
# desde la raíz del proyecto WordPress
ln -s "../../09-bloque-estatico-wp-scripts" wp-content/plugins/lesson-09
ddev wp plugin activate lesson-09
```

Después abre el editor de entradas, inserta el bloque **Lesson 09 Notice**,
escribe un texto y cambia el *Tone* en la barra lateral.

## Lint

```bash
# PHP (WordPress Coding Standards)
ddev exec vendor/bin/phpcs 09-bloque-estatico-wp-scripts/

# JS / CSS (opcional, con @wordpress/scripts)
npm run lint:js
npm run lint:css
```

## Verificar el markup serializado

```bash
ddev wp post list
ddev wp post get <ID> --field=content
# verás: <!-- wp:lesson-09/notice {"tone":"warning"} --> ... <!-- /wp:lesson-09/notice -->
```
