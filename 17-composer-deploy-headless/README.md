# 17 · Composer-based WP, deploy y headless

Fase 7 — Performance, deploy y release · ~75 min · Nivel: Fase 7

Manual de la lección: [`notes/leccion-17-composer-deploy-headless.html`](notes/leccion-17-composer-deploy-headless.html)
(autocontenido, ábrelo en el navegador; imprime a PDF con `Ctrl+P`).

## De qué va

Tratar WordPress como un proyecto Composer real, desplegarlo como un build
artifact reproducible y, opcionalmente, usarlo headless.

### El modelo Composer-based (estilo Bedrock)

WordPress por defecto mezcla código y datos y se "instala" con clics. El enfoque
Composer-based lo reorganiza para que encaje con tu mundo Laravel/Magento:

- El **core de WP** es una dependencia de Composer (`roots/wordpress`)
  ≈ `magento/product-community-edition` o `laravel/framework`.
- Los **plugins/themes** se instalan desde **wpackagist** (mirror de wp.org como
  repo Composer) ≈ `repo.magento.com`.
- La **configuración por entorno** vive en `.env` + phpdotenv ≈ `.env` de Laravel
  o `app/etc/env.php` de Magento.
- `wp-content` se renombra a **`web/app`** y queda bajo el webroot; `composer.json`,
  `.env` y `vendor/` quedan **por encima** del webroot (defensa en profundidad).

### Deploy

- **Build artifact** inmutable (`composer install --no-dev`), no editar en prod.
- `DISALLOW_FILE_MODS` / `DISALLOW_FILE_EDIT` en producción.
- **Código por deploy, datos por persistencia**: `uploads` nunca va en el artifact
  ni en git; vive en un volumen persistente o storage externo (S3).
- Migraciones de DB controladas; nada de instalar plugins a mano en prod.

### Headless (opcional)

WP como backend de contenido vía **REST** (`/wp-json/wp/v2/...`) o **WPGraphQL**,
con frontend desacoplado (Next.js/Astro). Pros: frontend moderno, multi-canal.
Contras: pierdes themes/preview/plugins de frontend, más piezas que operar.

## Archivos de ejemplo (`examples/`)

| Archivo | Qué muestra |
|---|---|
| `composer.json` | `composer.json` estilo Bedrock: wpackagist, `installer-paths`, `wordpress-install-dir`. |
| `.env.example` | Plantilla de entorno (URLs, DB, salts). El `.env` real no se commitea. |
| `application.php` | Config compartida: carga `.env`, mueve `wp-content` a `web/app`, endurece producción por `WP_ENV`. |
| `bedrock.gitignore` | `.gitignore` que ignora lo que Composer regenera y los datos, pero versiona tu código propio. |
| `rest-client.mjs` | Cliente JS (`fetch`, Node 18+) para un frontend headless. |
| `rest-consume.sh` | Consumo del REST API con `curl` + `jq`. |

> Estos archivos describen un proyecto Bedrock **independiente**; no conviertas la
> instalación clásica de este curso. Créalo aparte con `composer create-project roots/bedrock`.

## Cómo probarlo

```bash
# El REST API ya está vivo en tu WP local del curso:
curl -sk 'https://wordpress.test/wp-json/wp/v2/posts?_fields=id,slug' | jq '.[].slug'

# Cliente JS (Node 18+):
WP_API='https://wordpress.test/wp-json/wp/v2' node 17-composer-deploy-headless/examples/rest-client.mjs

# Cliente curl:
bash 17-composer-deploy-headless/examples/rest-consume.sh https://wordpress.test

# Proyecto Bedrock de práctica (fuera de este repo):
composer create-project roots/bedrock acme-site
```

## Ejercicios

1. Crea un proyecto Bedrock, añade un plugin de wpackagist y documenta qué queda
   por encima del webroot.
2. Escribe el `.gitignore` y justifica cada exclusión (código vs. dato vs. secreto).
3. **Reto:** mini frontend headless contra tu WP local (maneja CORS) y compáralo
   con la misma consulta vía WPGraphQL.

Detalle completo en el manual HTML.
