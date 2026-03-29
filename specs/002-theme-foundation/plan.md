# Implementation Plan: Phase 1 – Theme Foundation & Structure

**Branch**: `002-theme-foundation` | **Date**: 2026-03-29 | **Spec**: [spec.md](spec.md)
**Input**: Feature specification from `/specs/002-theme-foundation/spec.md`

---

## Summary

Deliver the minimum viable WordPress theme scaffold for the Egyptian Limestones Theme: a valid `style.css` theme manifest, a defensive `functions.php` bootstrapper, and a standards-compliant `index.php` fallback template — plus the full directory tree that all later phases will populate. No CSS, JavaScript, or custom PHP functionality is included in this phase.

---

## Technical Context

**Language/Version**: PHP 8.0+
**Primary Dependencies**: WordPress 6.0+ (core only — no plugins, no Composer packages)
**Storage**: N/A (Phase 1 is file-system scaffold only; no database interactions)
**Testing**: Manual WordPress activation test + `WP_DEBUG` log inspection; static analysis via PHP_CodeSniffer with WordPress ruleset (phpcs)
**Target Platform**: WordPress hosting environment (LAMP/MAMP stack, local or staging)
**Project Type**: WordPress theme (classic PHP theme, no block editor templates, no page builder)
**Performance Goals**: Theme activation in < 30 seconds; zero PHP errors on load
**Constraints**: No inline CSS/JS; no page builders; no pre-made themes; all output escaped; all strings translation-ready; WordPress PHP Coding Standards strictly enforced
**Scale/Scope**: 3 PHP/CSS files + 7 empty directories; foundational scaffold only

---

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-checked after Phase 1 design.*

The project constitution file is a blank template; the authoritative principles come from PLAN.md "Immutable Principles":

| Principle | Status | Notes |
|-----------|--------|-------|
| NO Elementor or any page builder | PASS | Phase 1 contains zero page-builder code |
| NO pre-made themes or starter themes | PASS | Files are written from scratch |
| Follow WordPress Coding Standards strictly | PASS | Enforced via phpcs in acceptance criteria |
| Escape all outputs (esc_html, esc_url, esc_attr) | PASS | See FR-028 and research Decision 6 |
| Use wp_enqueue_scripts for all assets | N/A | No assets enqueued in Phase 1 |
| Mobile-first responsive design | N/A | No CSS in Phase 1 |
| Semantic HTML5 structure | PASS | `<main>` + `<article>` required by FR-025/026 |
| BEM naming convention for CSS | N/A | No CSS in Phase 1; directory structure is BEM-ready |

**Gate result**: PASS — no violations. Proceed to Phase 0.

---

## Project Structure

### Documentation (this feature)

```text
specs/002-theme-foundation/
├── plan.md          # This file
├── research.md      # Phase 0 — all decisions resolved
├── data-model.md    # Phase 1 — entities and relationships
├── contracts/       # Not applicable (internal WordPress theme; no external API)
└── tasks.md         # Phase 2 output (/speckit.tasks — NOT created by /speckit.plan)
```

### Source Code (repository root — theme root)

```text
/                                 ← WordPress theme root (wp-content/themes/egyptian-limestones/)
├── assets/
│   ├── css/          (.gitkeep)
│   ├── js/           (.gitkeep)
│   └── images/       (.gitkeep)
├── template-parts/
│   ├── sections/     (.gitkeep)
│   ├── pages/        (.gitkeep)
│   └── components/   (.gitkeep)
├── inc/              (.gitkeep)
├── style.css                     ← Theme Manifest (FR-005 – FR-014)
├── functions.php                 ← Bootstrapper (FR-015 – FR-021)
└── index.php                     ← Fallback Template (FR-022 – FR-030)
```

**Structure Decision**: Single-project, WordPress-native layout. No `src/` abstraction layer — WordPress resolves templates directly from the theme root, so all PHP files must live at the root or in conventional subdirectories (`inc/`, `template-parts/`).

---

## Phase 0: Research

**Status**: Complete — see [research.md](research.md).

All six technical decisions are resolved with no remaining NEEDS CLARIFICATION items:

| # | Decision | Outcome |
|---|----------|---------|
| 1 | PHP constant guard pattern | `if ( ! defined() )` before each `define()` |
| 2 | Defensive require_once | `file_exists()` guard wrapping each `require_once` |
| 3 | Theme directory constant | `get_template_directory()` → `EGYPTIAN_LIMESTONES_DIR` |
| 4 | Empty directory preservation | `.gitkeep` file in each empty directory |
| 5 | WordPress loop pattern | Classic `while ( have_posts() ) : the_post();` |
| 6 | Escaping strategy | `esc_html()` / `esc_url()` / `the_content()` per WordPress standards |

---

## Phase 1: Design

### Data Model

**Status**: Complete — see [data-model.md](data-model.md).

Five entities defined:

1. **Theme Manifest** — `style.css` header block; 9 required fields with exact values
2. **Theme Constants** — `EGYPTIAN_LIMESTONES_VERSION` and `EGYPTIAN_LIMESTONES_DIR`; guarded with `defined()`
3. **Include References** — 5 forward-declared `require_once` calls; all guarded with `file_exists()`
4. **Directory Scaffold** — 7 directories; each carrying a `.gitkeep` to survive Git clone
5. **Fallback Template State** — `index.php` loop states: pre-loop, active, empty, post-loop

### Contracts

Not applicable. This is a self-contained WordPress theme with no external-facing API, REST endpoints, CLI commands, or inter-service contracts. All interfaces are WordPress internal (hooks, template tags, constants).

### Delivery Checklist

The following artefacts constitute a complete Phase 1 delivery:

| Artefact | FR Coverage | Verification |
|----------|-------------|-------------|
| `style.css` (theme header only) | FR-005 – FR-014 | Theme appears in Themes screen with correct metadata |
| `functions.php` (constants + guarded includes) | FR-015 – FR-021 | Activate theme; zero fatal errors; `WP_DEBUG` shows only "file not found" for inc/ files |
| `index.php` (fallback template) | FR-022 – FR-030 | Visit any URL; `<main>` and `<article>` present in output; no inline CSS/JS |
| `assets/css/.gitkeep` | FR-001, FR-002, FR-004 | Directory listing shows path; survives `git clone` |
| `assets/js/.gitkeep` | FR-001, FR-002, FR-004 | Directory listing shows path |
| `assets/images/.gitkeep` | FR-001, FR-002, FR-004 | Directory listing shows path |
| `template-parts/sections/.gitkeep` | FR-001, FR-003, FR-004 | Directory listing shows path |
| `template-parts/pages/.gitkeep` | FR-001, FR-003, FR-004 | Directory listing shows path |
| `template-parts/components/.gitkeep` | FR-001, FR-003, FR-004 | Directory listing shows path |
| `inc/.gitkeep` | FR-001, FR-004 | Directory listing shows path |

---

## Post-Design Constitution Re-Check

| Principle | Status After Design |
|-----------|-------------------|
| Escape all outputs | PASS — all dynamic index.php output uses `esc_html()`, `esc_url()`, or internally-escaping template tags |
| Semantic HTML5 | PASS — `<main>` wraps loop; `<article>` wraps each post |
| No inline CSS/JS | PASS — `style.css` contains only header comment; `index.php` and `functions.php` contain no `<style>` or `<script>` blocks |
| WordPress Coding Standards | PASS — PHPDoc headers required on all PHP files; indentation/bracing enforced by FR-031 |

**Gate result**: PASS — no violations introduced during design.
