# Implementation Plan: Phase 2 – Theme Setup & Configuration

**Branch**: `003-theme-setup-config` | **Date**: 2026-03-30 | **Spec**: [spec.md](spec.md)
**Input**: Feature specification from `/specs/003-theme-setup-config/spec.md`

---

## Summary

Deliver the four PHP sub-modules in `inc/` that give the Egyptian Limestones Theme its full WordPress configuration: `setup.php` (theme capabilities + menus + image sizes), `enqueue.php` (Google Fonts + CSS/JS asset queue), `helpers.php` (five template utility functions including category-aware breadcrumbs and a 7-icon SVG registry), and `customizer.php` (eight live-preview Theme Options settings with correct sanitization). All files are loaded automatically by the Phase 1 `functions.php` bootstrapper via its `file_exists()`-guarded `require_once` calls.

---

## Technical Context

**Language/Version**: PHP 8.0+
**Primary Dependencies**: WordPress 6.0+ (core only — no plugins, no Composer packages)
**Storage**: WordPress options table (Theme Mods for 8 customizer settings); no direct database queries
**Testing**: Manual WordPress admin inspection + `WP_DEBUG` log; `php -l` syntax check; PHP_CodeSniffer with WordPress ruleset (`phpcs --standard=WordPress`)
**Target Platform**: WordPress hosting environment (LAMP/MAMP stack, local or staging)
**Project Type**: WordPress theme sub-modules (classic PHP theme, `inc/` includes, no block editor templates)
**Performance Goals**: Zero PHP errors on load; assets enqueued in correct dependency order; Google Fonts loaded with preconnect hints
**Constraints**: No inline CSS/JS; no page builders; all outputs escaped; all strings translation-ready (`__()` / `esc_html__()`); all inputs sanitized; all functions prefixed `egyptian_limestones_`; WordPress PHP Coding Standards
**Scale/Scope**: 4 PHP files in `inc/`; 8 customizer settings; 5 helper functions; 7 SVG icons; 4 enqueued assets

---

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-checked after Phase 1 design.*

Authoritative principles from PLAN.md "Immutable Principles":

| Principle | Status | Notes |
|-----------|--------|-------|
| NO Elementor or any page builder | PASS | No page-builder code in any `inc/` file |
| NO pre-made themes or starter themes | PASS | All files written from scratch |
| Follow WordPress Coding Standards strictly | PASS | Enforced via `phpcs` in acceptance criteria; all functions prefixed |
| Escape all outputs (esc_html, esc_url, esc_attr) | PASS | FR-026 requires escaping on all helper outputs; FR-030 enforces sanitization |
| Use wp_enqueue_scripts for all assets | PASS | FR-018 hooks all enqueue logic to `wp_enqueue_scripts` |
| Mobile-first responsive design | N/A | No CSS authored in Phase 2; `responsive.css` handle registered but file created in Phase 3 |
| Semantic HTML5 structure | PASS | Helper functions use semantic elements (`<time>`, `<nav>`, `<ol>`, `<li>`) |
| BEM naming convention for CSS | N/A | No CSS in Phase 2 |

**Gate result**: PASS — no violations. Proceed to Phase 0.

---

## Project Structure

### Documentation (this feature)

```text
specs/003-theme-setup-config/
├── plan.md          # This file
├── research.md      # Phase 0 — all decisions resolved
├── data-model.md    # Phase 1 — entities and relationships
├── contracts/       # Not applicable (internal theme; no external API)
└── tasks.md         # Phase 2 output (/speckit.tasks — NOT created by /speckit.plan)
```

### Source Code (repository root — theme root)

```text
/                                     ← WordPress theme root
├── inc/
│   ├── setup.php                     ← FR-001 – FR-011 (theme supports, menus, image sizes)
│   ├── enqueue.php                   ← FR-012 – FR-019 (Google Fonts, CSS, JS)
│   ├── helpers.php                   ← FR-020 – FR-026 (5 template utility functions)
│   └── customizer.php               ← FR-027 – FR-031 (8 Theme Options settings)
├── assets/css/.gitkeep              ← Phase 1 scaffold (main.css added in Phase 3)
├── assets/js/.gitkeep               ← Phase 1 scaffold (main.js added in Phase 3)
└── [Phase 1 files: style.css, functions.php, index.php]
```

**Structure Decision**: WordPress-native `inc/` split pattern. Each concern in a dedicated file loaded by `functions.php`. No `src/` abstraction — WordPress resolves includes directly. Matches Phase 1 forward-declarations exactly.

---

## Phase 0: Research

**Status**: Complete — see [research.md](research.md).

All eight technical decisions resolved with no remaining NEEDS CLARIFICATION items:

| # | Decision | Outcome |
|---|----------|---------|
| 1 | Google Fonts API version | API v2 (`css2`) with `display=swap`; single URL combining both families |
| 2 | Preconnect output mechanism | `add_action( 'wp_head', ..., 1 )` — priority 1 ensures output before font `<link>` |
| 3 | Script `defer` attribute | WordPress 6.0 `$args` array: `array( 'strategy' => 'defer', 'in_footer' => true )` |
| 4 | Breadcrumb structured data | JSON-LD in `<script type="application/ld+json">` block; output alongside visible HTML |
| 5 | Customizer transport mode | `'refresh'` for all 8 settings; `'postMessage'` deferred to a future phase |
| 6 | Sanitization callbacks | `sanitize_text_field` (text), `esc_url_raw` (URL), `sanitize_email` (email) |
| 7 | SVG icon implementation | `switch` on whitelisted `$icon_name`; hardcoded strings; returns `''` for unknowns |
| 8 | Helper string i18n | All user-visible label strings use `__()` / `esc_html__()` with text domain `egyptian-limestones` |

---

## Phase 1: Design

### Data Model

**Status**: Complete — see [data-model.md](data-model.md).

Six entities defined:

1. **Theme Setup State** — capabilities, menu locations, image sizes, content width loaded at `after_setup_theme`
2. **Enqueued Asset** — 4 handles (fonts, main, responsive, script) with dependency chain and version
3. **Theme Modification** — 8 key-value pairs in wp_options with defaults and sanitizers
4. **SVG Icon Registry** — 7 hardcoded icon name → markup mappings
5. **Breadcrumb Item** — runtime value object: label, URL (nullable), position index
6. **Helper Function Contract** — signatures and output contracts for all 5 helper functions

### Contracts

Not applicable. This is a self-contained WordPress theme with no external-facing API, REST endpoints, CLI commands, or inter-service contracts. All interfaces are WordPress internal (action hooks, template tags, `get_theme_mod()`).

### Delivery Checklist

| Artefact | FR Coverage | Verification |
|----------|-------------|--------------|
| `inc/setup.php` | FR-001 – FR-011 | Appearance › Menus shows 3 locations; Customize shows logo upload; Featured Image meta box present; 3 custom image sizes available |
| `inc/enqueue.php` | FR-012 – FR-019 | DevTools Network shows preconnect + Google Fonts; `main.css` after fonts; `responsive.css` after `main.css`; `main.js` in footer with `defer`; no jQuery dependency |
| `inc/helpers.php` | FR-020 – FR-026 | All 5 functions callable without fatal errors; `get_svg_icon('arrow-right')` returns non-empty string; `get_svg_icon('nonexistent')` returns empty string; breadcrumbs render correct trail per page context |
| `inc/customizer.php` | FR-027 – FR-031 | "Theme Options" panel visible in Customize; 8 fields present with correct defaults; saved values persist on reload |

---

## Post-Design Constitution Re-Check

| Principle | Status After Design |
|-----------|-------------------|
| Escape all outputs | PASS — all helper outputs use `esc_html()`, `esc_url()`, `esc_attr()` per entity contracts |
| Sanitize all inputs | PASS — all 8 customizer settings use explicit sanitization callbacks |
| Use wp_enqueue_scripts for all assets | PASS — all assets hooked to `wp_enqueue_scripts`; preconnect via `wp_head` action (not enqueue, which is correct) |
| WordPress Coding Standards | PASS — PHPDoc on all files and functions; tabs; prefixed functions; translation wrappers |
| Semantic HTML5 | PASS — `<time>` for dates, `<nav>` + `<ol>` + `<li>` for breadcrumbs, `<a>` for links |

**Gate result**: PASS — no violations introduced during design.
