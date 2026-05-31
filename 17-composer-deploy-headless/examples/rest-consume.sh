#!/usr/bin/env bash
# Lesson 17 — Consumir el WP REST API con curl + jq.
# Uso:  ./rest-consume.sh [base_url]
set -euo pipefail

BASE_URL="${1:-https://wordpress.test}"
API="${BASE_URL}/wp-json/wp/v2"

echo "== Últimos 5 posts (solo id, slug, title) =="
curl -sk "${API}/posts?per_page=5&_fields=id,title,slug,date" \
  | jq '.[] | {id, slug, title: .title.rendered}'

echo
echo "== Post por slug 'hello-world' (con _embed) =="
curl -sk "${API}/posts?slug=hello-world&_embed" \
  | jq '.[0] | {title: .title.rendered, link}'

echo
echo "== Descubrimiento de rutas disponibles =="
curl -sk "${BASE_URL}/wp-json" | jq '.routes | keys[]' | head -20
