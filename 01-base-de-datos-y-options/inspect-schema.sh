#!/usr/bin/env bash
#
# inspect-schema.sh — Read-only tour of the WordPress core schema via WP-CLI.
#
# Run from the project root:
#   bash 01-base-de-datos-y-options/inspect-schema.sh
#
# It only reads data. To get demo rows first, run:
#   ddev wp eval-file 01-base-de-datos-y-options/seed.php

set -euo pipefail

line() { printf '\n=== %s ===\n' "$1"; }

line "Tables and prefix"
ddev wp db query 'SHOW TABLES;'
ddev wp eval 'global $wpdb; echo "prefix: " . $wpdb->prefix . "\n";'

line "wp_posts: content by type and status"
ddev wp db query "SELECT post_type, post_status, COUNT(*) AS n
                  FROM wp_posts GROUP BY post_type, post_status ORDER BY n DESC;"

line "Published posts (via the WP layer)"
ddev wp post list --post_type=post --post_status=publish --fields=ID,post_title,post_date

line "Heaviest autoload options (performance hot spot)"
ddev wp db query "SELECT option_name, LENGTH(option_value) AS bytes
                  FROM wp_options WHERE autoload IN ('yes','on')
                  ORDER BY bytes DESC LIMIT 10;"

line "Core options"
ddev wp option get siteurl
ddev wp option get home
ddev wp option get blogname

line "Taxonomy join: posts <-> terms"
ddev wp db query "SELECT p.post_title, tt.taxonomy, t.name
                  FROM wp_posts p
                  JOIN wp_term_relationships tr ON tr.object_id = p.ID
                  JOIN wp_term_taxonomy tt ON tt.term_taxonomy_id = tr.term_taxonomy_id
                  JOIN wp_terms t ON t.term_id = tt.term_id
                  WHERE p.post_type='post' LIMIT 20;"

printf '\nDone. Read-only tour of the core schema.\n'
