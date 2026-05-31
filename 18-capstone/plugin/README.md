# Book Reviews — Capstone plugin

Production-quality WordPress plugin that integrates the whole course: a
`book_review` Custom Post Type with a `review_genre` taxonomy, a meta box and a
Settings API screen, a dynamic Gutenberg block, a custom REST endpoint with a
`permission_callback`, transient caching, full i18n (`text-domain: lesson-18`),
clean PHPCS/WPCS and a PHPUnit test.

Text domain: **`lesson-18`** · Requires WP **6.5+** · Requires PHP **8.1+**.

## Architecture

```
plugin/
├── book-reviews.php          # Plugin header + bootstrap (autoloader, boot on plugins_loaded)
├── uninstall.php             # Destructive cleanup, only on delete
├── composer.json             # PSR-4 autoload (BookReviews\ => src/) + dev tooling
├── phpcs.xml.dist            # Local WPCS config (root ruleset already covers it)
├── phpunit.xml.dist          # PHPUnit config
├── blocks/
│   └── book-list/
│       ├── block.json        # Block metadata (apiVersion 3, dynamic)
│       └── index.js          # Editor script (build with @wordpress/scripts)
├── languages/
│   └── lesson-18.pot         # Translation template
├── src/
│   ├── Plugin.php            # Tiny service container; wires Hookable services
│   ├── Activator.php         # Activation/deactivation (register types + flush rewrites)
│   ├── Support/
│   │   └── Hookable.php      # Interface: register_hooks()
│   ├── PostType/
│   │   ├── BookReviewPostType.php   # CPT + register_post_meta (typed, sanitized)
│   │   └── ReviewGenreTaxonomy.php  # Hierarchical taxonomy
│   ├── Admin/
│   │   ├── ReviewMetaBox.php        # Nonce + capability + sanitize/escape
│   │   └── SettingsPage.php         # Settings API options screen
│   ├── Rest/
│   │   └── BookReviewsController.php # /book-reviews/v1/recent + permission_callback + transient
│   └── Block/
│       └── BookListBlock.php        # Dynamic block render_callback (escaped + cached)
└── tests/
    ├── bootstrap.php
    └── BookReviewPostTypeTest.php
```

Each feature is one class implementing `Hookable`; `Plugin` instantiates them
and calls `register_hooks()`. No global side effects outside the bootstrap file.

## Setup

```bash
# 1. Install Composer deps (generates the PSR-4 autoloader and dev tooling).
cd 18-capstone/plugin && composer install

# 2. Build the block editor script.
ddev exec "cd 18-capstone/plugin && npx wp-scripts build blocks/book-list"

# 3. Symlink into WordPress and activate.
ln -s "../../18-capstone/plugin" wp-content/plugins/book-reviews
ddev wp plugin activate book-reviews

# 4. Verify the REST endpoint.
curl -s https://wordpress.test/wp-json/book-reviews/v1/recent | jq .
```

## Quality commands

```bash
# Lint (from the repo root: root ruleset covers the plugin).
ddev exec vendor/bin/phpcs 18-capstone/plugin/

# Autofix style.
ddev exec vendor/bin/phpcbf 18-capstone/plugin/

# Regenerate the .pot.
ddev wp i18n make-pot 18-capstone/plugin 18-capstone/plugin/languages/lesson-18.pot

# Run the PHPUnit suite (needs the WP test library installed once).
ddev exec "cd 18-capstone/plugin && composer test"
```

## Definition of Done (production checklist)

- [ ] CPT + taxonomy registered, REST-enabled, archive + permalinks work.
- [ ] Post meta registered with `type`, `sanitize_callback` and `auth_callback`.
- [ ] Meta box save path: autosave guard + nonce + `current_user_can('edit_post', $id)` + sanitize.
- [ ] Settings API: registered setting with a `sanitize_callback`; screen gated by `manage_options`.
- [ ] Dynamic block registered from `block.json`; output escaped at the boundary.
- [ ] Custom REST route with a real `permission_callback` (never bare `__return_true`) and validated `args`.
- [ ] Reads cached in transients; cache invalidated on save (`delete_transient`).
- [ ] Every user-facing string wrapped in an i18n function with `lesson-18`; `.pot` regenerated.
- [ ] `phpcs` is clean (zero errors/warnings) against the root ruleset.
- [ ] At least one passing PHPUnit test (`WP_UnitTestCase`).
- [ ] Activation flushes rewrites once; `uninstall.php` handles destructive cleanup only on delete.
- [ ] No PHP notices/warnings with `WP_DEBUG = true`.

## Release checklist

1. Bump `Version` in the plugin header, `composer.json` and `block.json`.
2. `composer install --no-dev` for the shipped artifact; build the block.
3. `phpcs` clean; PHPUnit green.
4. Regenerate `.pot`; ship `/languages`.
5. Smoke-test: activate on a clean WP, create a review, view archive, hit REST,
   insert the block, deactivate, uninstall.
6. Tag the release and write a changelog entry.
