# Data Model: Phase 1 – Theme Foundation & Structure

**Branch**: `002-theme-foundation` | **Date**: 2026-03-29

---

## Entities

### 1. Theme Manifest

**Represents**: The WordPress identity record for the theme, declared as a comment block at the top of `style.css`.

**Attributes**:

| Field | Value | Validation Rule |
|-------|-------|-----------------|
| Theme Name | `Egyptian Limestones` | Must be exact string; WordPress uses this as the display name |
| Theme URI | `https://egyptianlimestones.com` | Must be a valid absolute URL |
| Author | `Egyptian Limestones` | Free text; displayed in Themes screen |
| Author URI | `https://egyptianlimestones.com` | Must be a valid absolute URL |
| Description | `Custom theme for Egyptian Limestones - Premium Egyptian limestone supplier and exporter` | Free text |
| Version | `1.0.0` | Semantic version string; must match `EGYPTIAN_LIMESTONES_VERSION` constant |
| License | `GNU General Public License v2 or later` | Must be a valid SPDX-compatible licence identifier or phrase |
| Text Domain | `egyptian-limestones` | Must match the slug used in all `__()` / `esc_html__()` calls across the theme |
| Tags | `limestone, business, custom-theme, responsive` | Comma-separated; used for theme directory categorisation |

**State Transitions**: None — the Theme Manifest is static configuration, not mutable runtime state.

---

### 2. Theme Constants

**Represents**: Globally accessible named values loaded once at bootstrap time via `functions.php`.

| Constant Name | Value | Guard Required | Purpose |
|---------------|-------|---------------|---------|
| `EGYPTIAN_LIMESTONES_VERSION` | `'1.0.0'` | `defined()` check | Version string used for cache-busting in later phases |
| `EGYPTIAN_LIMESTONES_DIR` | `get_template_directory()` | `defined()` check | Absolute filesystem path to the theme root; used by `require_once` calls and file lookups |

**Relationships**: Both constants are consumed by every Phase 2–N file loaded via `functions.php`. `EGYPTIAN_LIMESTONES_DIR` is the base path for all include references.

---

### 3. Include References

**Represents**: The five forward-declared `require_once` statements in `functions.php` that will load Phase 2 sub-modules.

| File Path | Status in Phase 1 | Guard |
|-----------|-------------------|-------|
| `inc/setup.php` | Absent — not yet created | `file_exists()` wrapping `require_once` |
| `inc/enqueue.php` | Absent — not yet created | `file_exists()` wrapping `require_once` |
| `inc/custom-post-types.php` | Absent — not yet created | `file_exists()` wrapping `require_once` |
| `inc/helpers.php` | Absent — not yet created | `file_exists()` wrapping `require_once` |
| `inc/customizer.php` | Absent — not yet created | `file_exists()` wrapping `require_once` |

**Relationships**: Each include reference becomes a concrete file in Phase 2. The `EGYPTIAN_LIMESTONES_DIR` constant is used to build the absolute path argument for both `file_exists()` and `require_once`.

---

### 4. Directory Scaffold

**Represents**: The filesystem layout that defines where all future theme assets and code will live.

```
egyptian-limestones-theme/       ← Theme Root Directory
├── assets/
│   ├── css/          (.gitkeep)  ← Phase 3+: compiled CSS
│   ├── js/           (.gitkeep)  ← Phase 3+: compiled JS
│   └── images/       (.gitkeep)  ← Phase 3+: theme images
├── template-parts/
│   ├── sections/     (.gitkeep)  ← Phase 3+: reusable section partials
│   ├── pages/        (.gitkeep)  ← Phase 3+: page-specific partials
│   └── components/   (.gitkeep)  ← Phase 3+: atomic UI components
├── inc/              (.gitkeep)  ← Phase 2: PHP sub-modules
├── style.css                     ← Phase 1: Theme Manifest
├── functions.php                 ← Phase 1: Bootstrapper
└── index.php                     ← Phase 1: Fallback Template
```

**Constraints**:
- Empty directories must contain a `.gitkeep` file to be tracked by Git.
- No files other than `.gitkeep` placeholders and the three Phase 1 PHP/CSS files may exist at delivery.

---

### 5. Fallback Template State

**Represents**: The runtime state managed by `index.php` during a WordPress page request.

| State | Description |
|-------|-------------|
| Pre-loop | `get_header()` called; HTML `<head>` and site header rendered |
| Loop active | `have_posts()` returns `true`; `<main>` and `<article>` elements are open |
| Loop empty | `have_posts()` returns `false`; `<main>` renders with no `<article>` children |
| Post-loop | `get_sidebar()` and `get_footer()` called; page closed |

**Validation rules**:
- Post title output: `esc_html( get_the_title() )` or `the_title()` with safe wrapper.
- Post link output: `esc_url( get_permalink() )`.
- Post content output: `the_content()` (WordPress applies `wp_kses_post` internally).
- No raw `echo` of unescaped user-supplied data.
