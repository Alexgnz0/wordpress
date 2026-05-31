#!/usr/bin/env bash
#
# explore-env.sh — Quick tour of the local WordPress environment via WP-CLI.
#
# Every command runs INSIDE the DDEV web container through the `ddev wp`
# wrapper, so the right PHP (8.3), database host (`db`) and wp-config.php are
# all in scope. Run it from the project root:
#
#   bash 00-entorno-y-wp-cli/explore-env.sh
#
# Read-only: it only inspects the site, it does not mutate anything.

set -euo pipefail

line() { printf '\n=== %s ===\n' "$1"; }

line "DDEV / stack status"
ddev describe || true

line "WordPress & WP-CLI versions"
ddev wp core version
ddev wp --info

line "Core options"
ddev wp option get blogname
ddev wp option get siteurl
ddev wp option get home
ddev wp eval 'echo "environment_type: " . wp_get_environment_type() . "\n";'

line "Plugins"
ddev wp plugin list

line "Themes"
ddev wp theme list

line "Users"
ddev wp user list --fields=ID,user_login,roles

line "Database tables"
ddev wp db query 'SHOW TABLES;'

line "Pages"
ddev wp post list --post_type=page --fields=ID,post_title,post_status

printf '\nDone. This was a read-only tour of the environment.\n'
