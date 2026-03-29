# Research: Phase 1 – Theme Foundation & Structure

**Branch**: `002-theme-foundation` | **Date**: 2026-03-29

All decisions below are settled. No NEEDS CLARIFICATION items remain from the spec.

---

## Decision 1: PHP Constant Guard Pattern

**Decision**: Use `if ( ! defined( 'CONSTANT_NAME' ) )` before each `define()` call in `functions.php`.

**Rationale**: WordPress themes can be loaded in environments where a plugin may also define a constant with the same name. The guard prevents "Cannot redefine constant" fatal errors. This is the WordPress VIP and Coding Standards recommended pattern.

**Alternatives considered**:
- Unguarded `define()` — rejected: causes fatal error if constant already declared.
- `const` keyword at global scope — rejected: `const` at file scope cannot be conditionally guarded in PHP < 8.0; `define()` is safer for theme constants.

---

## Decision 2: Defensive require_once for Phase 2 Files

**Decision**: Wrap each `require_once` in a `file_exists()` check:
```
if ( file_exists( get_template_directory() . '/inc/setup.php' ) ) {
    require_once get_template_directory() . '/inc/setup.php';
}
```

**Rationale**: Phase 2 files do not exist during Phase 1. A bare `require_once` on a missing file is a PHP fatal error. Using `file_exists()` allows the theme to activate cleanly without those files, matching Acceptance Scenario 2 in the spec.

**Alternatives considered**:
- `require` (not `require_once`) with `@` suppression — rejected: suppresses all errors, hides real problems.
- Leave includes out entirely until Phase 2 — rejected: the PLAN.md spec explicitly requires the includes to be present in `functions.php` as forward-declarations.

---

## Decision 3: Theme Directory Constant

**Decision**: Use `get_template_directory()` (not `__DIR__` or `TEMPLATEPATH`) as the basis for path resolution and store it in `EGYPTIAN_LIMESTONES_DIR`.

**Rationale**: `get_template_directory()` is the WordPress-canonical function for retrieving the parent theme's filesystem path. It is always correct regardless of folder name or server configuration. `__DIR__` would also work from `functions.php` root, but the WordPress standard function is preferred for consistency with the wider ecosystem.

**Alternatives considered**:
- `TEMPLATEPATH` constant — deprecated since WordPress 3.4; rejected.
- `__DIR__` — valid PHP, but non-standard in WordPress context; may confuse contributors.

---

## Decision 4: Empty Directory Preservation

**Decision**: Commit a `.gitkeep` file inside each empty directory (`assets/css/`, `assets/js/`, `assets/images/`, `template-parts/sections/`, `template-parts/pages/`, `template-parts/components/`, `inc/`).

**Rationale**: Git does not track empty directories. Without a placeholder file, the directory structure is lost on a fresh `git clone`. `.gitkeep` is the widely adopted convention (no official standard exists, but `.gitkeep` is more self-documenting than `.gitignore` hacks).

**Alternatives considered**:
- `.gitignore` with `!.gitignore` trick — works but confusing; rejected.
- Not committing empty dirs and relying on documentation — rejected: breaks the SC-004 success criterion which requires all seven directories to be present after a clone.

---

## Decision 5: WordPress Loop Pattern in index.php

**Decision**: Use the classic `while ( have_posts() ) : the_post();` pattern inside `index.php`.

**Rationale**: This is the canonical WordPress loop, universally understood by WordPress developers and required for proper global `$post` object setup. Template tags like `the_title()` and `the_content()` operate on this global and provide built-in escaping.

**Alternatives considered**:
- Custom WP_Query loop — unnecessary complexity for a fallback template; rejected.
- Block-based template (`index.html`) — the project explicitly uses a classic PHP theme with no page builder; rejected.

---

## Decision 6: Escaping Strategy

**Decision**: Use `esc_html( get_the_title() )` for titles, `esc_url( get_permalink() )` for links, and `the_content()` for body content (which escapes internally via WordPress's `wp_kses_post` pipeline).

**Rationale**: Matches WordPress Coding Standards and the PLAN.md immutable constraint "Escape all outputs (esc_html, esc_url, esc_attr)". Direct template tags that output (e.g., `the_title()`) are also acceptable since they apply `esc_html` internally.

**Alternatives considered**:
- Raw `echo get_the_title()` — violates XSS policy; rejected.
- Custom sanitisation functions — unnecessary when WordPress built-ins cover all cases; rejected.
