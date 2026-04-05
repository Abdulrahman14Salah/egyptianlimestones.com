# new-limestone Development Guidelines

Auto-generated from all feature plans. Last updated: 2026-04-04

## Active Technologies
- WordPress options table (Theme Mods for 8 customizer settings); no direct database queries (003-theme-setup-config)
- PHP 8.0+ / WordPress 6.0+ + WordPress core only — no plugins, no Composer packages (004-header-footer-templates)
- WordPress options table (Theme Mods) read via `get_theme_mod()` — registered in Phase 2 (004-header-footer-templates)
- WordPress database (posts table, terms tables, options table for rewrite rules) — all managed by WordPress core APIs; no direct DB queries (005-product-cpt-taxonomy)
- WordPress options table (Theme Mods via `get_theme_mod()`); WordPress posts table via `WP_Query` for the `product` CPT — no direct DB queries (006-homepage-template)
- PHP 8.0+ / WordPress 6.0+ + WordPress core only — `get_template_part()` (WP 5.5+ `$args` parameter), `wp_parse_args()`, `get_theme_mod()`, `WP_Query`, `get_the_terms()` (007-reusable-components)
- WordPress options table (theme mods via `get_theme_mod()`) — read only; no writes (007-reusable-components)
- PHP 8.0+ / WordPress 6.0+ + WordPress core only — `get_template_part()` (WP 5.5+ `$args` parameter), `wp_parse_args()`, `get_theme_mod()`, `WP_Query`, `get_terms()`, `paginate_links()`, `sanitize_title()`, `wp_unslash()` (008-page-templates)
- WordPress options table (theme mods via `get_theme_mod()`) — read only; no writes. WordPress posts/terms tables via `WP_Query` and `get_terms()` — read only. (008-page-templates)
- PHP 8.0+ / WordPress 6.0+ + WordPress core only — `get_attached_media()`, `get_post_meta()`, `wp_get_attachment_image()`, `wp_get_attachment_image_url()`, `the_posts_pagination()`, `dynamic_sidebar()`, `register_sidebar()`, `get_search_form()`, `get_search_query()`, `sanitize_key()`, `add_query_arg()`, `remove_query_arg()`, `wp_list_pluck()`, `pre_get_posts` hook, `widgets_init` hook (009-single-archive-templates)
- WordPress posts table (product CPT, posts), terms tables (product_category), postmeta table (5 product spec fields + `_wp_attachment_image_alt`) — all read-only, via WordPress core APIs (009-single-archive-templates)

- PHP 8.0+ + WordPress 6.0+ (core only — no plugins, no Composer packages) (002-theme-foundation)

## Project Structure

```text
src/
tests/
```

## Commands

# Add commands for PHP 8.0+

## Code Style

PHP 8.0+: Follow standard conventions

## Recent Changes
- 009-single-archive-templates: Added PHP 8.0+ / WordPress 6.0+ + WordPress core only — `get_attached_media()`, `get_post_meta()`, `wp_get_attachment_image()`, `wp_get_attachment_image_url()`, `the_posts_pagination()`, `dynamic_sidebar()`, `register_sidebar()`, `get_search_form()`, `get_search_query()`, `sanitize_key()`, `add_query_arg()`, `remove_query_arg()`, `wp_list_pluck()`, `pre_get_posts` hook, `widgets_init` hook
- 008-page-templates: Added PHP 8.0+ / WordPress 6.0+ + WordPress core only — `get_template_part()` (WP 5.5+ `$args` parameter), `wp_parse_args()`, `get_theme_mod()`, `WP_Query`, `get_terms()`, `paginate_links()`, `sanitize_title()`, `wp_unslash()`
- 007-reusable-components: Added PHP 8.0+ / WordPress 6.0+ + WordPress core only — `get_template_part()` (WP 5.5+ `$args` parameter), `wp_parse_args()`, `get_theme_mod()`, `WP_Query`, `get_the_terms()`


<!-- MANUAL ADDITIONS START -->
<!-- MANUAL ADDITIONS END -->
