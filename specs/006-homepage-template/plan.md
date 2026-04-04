# Implementation Plan: Homepage Template (Phase 5)

**Branch**: `006-homepage-template` | **Date**: 2026-04-03 | **Spec**: [spec.md](spec.md)
**Input**: Feature specification from `/specs/006-homepage-template/spec.md`

## Summary

Create the homepage template (`front-page.php`) and all six section template parts (hero, about, products, why-choose-us, cta, contact-preview) for the Egyptian Limestones WordPress theme. The hero section requires a new customizer image upload control (`hero_background_image`) added to the existing `inc/customizer.php`. Product data is read via `WP_Query` (CPT `product`, newest-first, limit 6). The contact preview mini form is fully inert HTML. LocalBusiness JSON-LD is emitted from a theme helper via `wp_head` on the front page (not inline in template parts). No CSS or JS implementation is in scope — structural markup only.

## Technical Context

**Language/Version**: PHP 8.0+ / WordPress 6.0+
**Primary Dependencies**: WordPress core only — no plugins, no Composer packages
**Storage**: WordPress options table (Theme Mods via `get_theme_mod()`); WordPress posts table via `WP_Query` for the `product` CPT — no direct DB queries
**Testing**: Manual browser testing; W3C HTML validator for markup correctness
**Target Platform**: MAMP local → Apache/PHP WordPress install (egyptianlimestones.com)
**Project Type**: WordPress theme (template files + PHP partials)
**Performance Goals**: Standard WordPress page render; no additional caching in scope for this phase
**Constraints**: WordPress Coding Standards; escape all outputs; `get_template_part()` for all partials; no direct DB queries; no plugins
**Scale/Scope**: Single homepage template, 6 section partials, 1 customizer control addition, 1 helper hook for LocalBusiness schema

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-checked after Phase 1 design.*

Derived from CLAUDE.md immutable principles:

| Gate | Status | Notes |
|------|--------|-------|
| No page builders (Elementor, etc.) | PASS | Pure PHP template files only |
| WordPress Coding Standards | PASS | All code must follow WCS |
| All outputs escaped (`esc_html`, `esc_url`, `esc_attr`) | PASS | Enforced on every template part |
| `wp_enqueue_scripts` for assets | N/A | No new CSS/JS assets in this phase |
| Mobile-first responsive design | PASS | Structural markup only; CSS in Phase 9 |
| Semantic HTML5 structure | PASS | `<section>`, `<article>`, `<header>`, etc. |
| BEM naming convention for CSS classes | PASS | Class names follow BEM; styling deferred to Phase 9 |
| No plugins, no Composer packages | PASS | WordPress core APIs only |

**Post-design re-check**: All gates pass. The only net-new customizer control (`hero_background_image`) uses `WP_Customize_Image_Control` — a WordPress core class. No violations.

## Project Structure

### Documentation (this feature)

```text
specs/006-homepage-template/
├── plan.md              # This file
├── research.md          # Phase 0 output
├── data-model.md        # Phase 1 output
├── quickstart.md        # Phase 1 output
└── tasks.md             # Phase 2 output (/speckit.tasks command)
```

### Source Code (repository root)

```text
inc/
├── customizer.php           # ADD: hero_background_image control; keep contact_email default empty
└── helpers.php              # ADD: wp_head hook to output LocalBusiness JSON-LD on front page only

assets/
└── images/
    └── hero-fallback.jpg    # ADD: bundled fallback hero background image

front-page.php               # CREATE: homepage orchestrator template

template-parts/
└── sections/
    ├── hero.php             # CREATE: hero section with customizer bg image
    ├── about.php            # CREATE: about preview section
    ├── products.php         # CREATE: products grid (WP_Query, 6 newest)
    ├── why-choose-us.php    # CREATE: 6-card features grid
    ├── cta.php              # CREATE: CTA banner section
    └── contact-preview.php  # CREATE: contact info + inert mini form

template-parts/
└── components/
    └── product-card.php     # CREATE: product card component used by products grid
```

**Structure Decision**: WordPress single-theme layout. Section markup lives in `template-parts/sections/`, reusable card markup lives in `template-parts/components/`, and schema output is centralized in `inc/helpers.php` via `wp_head` for safer head-level structured data emission. Existing files modified include `inc/customizer.php` and `inc/helpers.php`.

## Complexity Tracking

No constitution violations. No complexity justification required.
