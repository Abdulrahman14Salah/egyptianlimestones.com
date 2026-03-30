# new-limestone Development Guidelines

Auto-generated from all feature plans. Last updated: 2026-03-30

## Active Technologies
- WordPress options table (Theme Mods for 8 customizer settings); no direct database queries (003-theme-setup-config)
- PHP 8.0+ / WordPress 6.0+ + WordPress core only — no plugins, no Composer packages (004-header-footer-templates)
- WordPress options table (Theme Mods) read via `get_theme_mod()` — registered in Phase 2 (004-header-footer-templates)
- WordPress database (posts table, terms tables, options table for rewrite rules) — all managed by WordPress core APIs; no direct DB queries (005-product-cpt-taxonomy)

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
- 005-product-cpt-taxonomy: Added PHP 8.0+ / WordPress 6.0+ + WordPress core only — no plugins, no Composer packages
- 004-header-footer-templates: Added PHP 8.0+ / WordPress 6.0+ + WordPress core only — no plugins, no Composer packages
- 003-theme-setup-config: Added PHP 8.0+ + WordPress 6.0+ (core only — no plugins, no Composer packages)


<!-- MANUAL ADDITIONS START -->
<!-- MANUAL ADDITIONS END -->
