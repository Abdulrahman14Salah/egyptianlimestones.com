# Feature Specification: Phase 1 - Theme Foundation & Structure

**Feature Branch**: `002-theme-foundation`
**Created**: 2026-03-29
**Status**: Draft
**Input**: User description: "Read PLAN.md and create a specification for the phase 1: Foundation and Architecture page ONLY."

---

## Overview

Establish the foundational file and folder structure for the **Egyptian Limestones Theme** — a custom WordPress theme for egyptianlimestones.com, a premium Egyptian limestone supplier. This phase delivers the minimum skeleton required for a WordPress-recognisable theme: the mandatory theme header, a root functions file, and a fallback index template. No presentational styles or interactive scripts are included; those arrive in later phases.

---

## User Scenarios & Testing *(mandatory)*

### User Story 1 - WordPress Activates the Theme (Priority: P1)

A WordPress site administrator installs the theme folder in the `wp-content/themes/` directory and activates it from the Appearance › Themes screen without errors or warnings.

**Why this priority**: WordPress cannot recognise the theme at all without a valid `style.css` header and a working `functions.php`. Every subsequent phase depends on this.

**Independent Test**: Navigate to Appearance › Themes, select "Egyptian Limestones", click Activate, and confirm the admin dashboard shows the theme as active with no PHP notices or fatal errors.

**Acceptance Scenarios**:

1. **Given** the theme folder is placed in `wp-content/themes/`, **When** the administrator opens Appearance › Themes, **Then** the theme appears in the list with the correct name "Egyptian Limestones", version "1.0.0", and description text.
2. **Given** the theme is activated, **When** any front-end page is loaded, **Then** no PHP fatal errors, warnings, or notices appear (even though `inc/` files referenced in `functions.php` do not yet exist).
3. **Given** the theme is active, **When** `WP_DEBUG` is enabled, **Then** only "file not found" notices for the `inc/` includes are logged — no syntax errors or undefined-constant errors.

---

### User Story 2 - Developer Verifies Folder Scaffold (Priority: P2)

A developer cloning the repository can confirm that all required directories exist with the correct hierarchy, enabling parallel work on later phases without merge conflicts caused by missing parent folders.

**Why this priority**: The folder scaffold establishes the agreed contract for where Phase 2–N files will live. Missing directories would block other developers.

**Independent Test**: Run a directory tree listing against the theme root and verify every specified path exists (directories may be empty).

**Acceptance Scenarios**:

1. **Given** the theme root, **When** a developer lists the directory tree, **Then** the following paths exist: `assets/css/`, `assets/js/`, `assets/images/`, `template-parts/sections/`, `template-parts/pages/`, `template-parts/components/`, `inc/`.
2. **Given** any of the `assets/` or `template-parts/` subdirectories, **When** inspected, **Then** they are empty (no placeholder files required, but the directory itself must be present).

---

### User Story 3 - Fallback Content Renders on Unsupported URLs (Priority: P3)

When WordPress cannot match a more specific template (e.g., no `single.php`, `page.php`, or `archive.php` exists yet), it falls back to `index.php`, which must produce well-formed HTML without errors.

**Why this priority**: Provides a safe baseline so the site does not return a blank or broken page during early development when most template files are absent.

**Independent Test**: Delete all templates except `index.php` and `style.css`, then load the site homepage — it must render a structurally valid HTML page with a `<main>` element and the WordPress loop.

**Acceptance Scenarios**:

1. **Given** only `index.php` exists as a template, **When** any front-end URL is visited, **Then** the page renders a valid HTML structure including a `<main>` element containing the WordPress loop output.
2. **Given** the loop runs with no posts, **When** `index.php` is loaded, **Then** the page still renders without errors (empty `<main>` is acceptable).
3. **Given** a post exists, **When** the loop in `index.php` executes, **Then** the post title and content are output with all dynamic values properly escaped.

---

### Edge Cases

- What happens when `inc/` required files do not yet exist? `functions.php` must not throw a fatal error — each `require_once` call should be guarded with a `file_exists()` check until Phase 2 supplies those files.
- What if the theme folder name on disk differs from the text domain slug? The text domain `egyptian-limestones` must be explicitly declared and must not rely on folder-name inference.
- What if another active plugin defines `EGYPTIAN_LIMESTONES_VERSION`? The constant definition must be guarded with `defined()` to prevent redeclaration fatal errors.
- What if WordPress is running with `WP_DEBUG` disabled? The theme must still activate cleanly; the `file_exists()` guards prevent silent failures from becoming user-visible errors.

---

## Requirements *(mandatory)*

### Functional Requirements

**Folder Structure**

- **FR-001**: The theme root MUST contain the following top-level directories: `assets/`, `template-parts/`, `inc/`.
- **FR-002**: `assets/` MUST contain three subdirectories: `css/`, `js/`, `images/`.
- **FR-003**: `template-parts/` MUST contain three subdirectories: `sections/`, `pages/`, `components/`.
- **FR-004**: All directories MUST be created and committed even if empty (use `.gitkeep` or equivalent to preserve empty directories in version control).

**style.css — Theme Header**

- **FR-005**: `style.css` MUST begin with a valid WordPress theme header comment block containing: `Theme Name`, `Theme URI`, `Author`, `Author URI`, `Description`, `Version`, `License`, `Text Domain`, and `Tags`.
- **FR-006**: `Theme Name` MUST be `Egyptian Limestones`.
- **FR-007**: `Theme URI` MUST be `https://egyptianlimestones.com`.
- **FR-008**: `Author` MUST be `Egyptian Limestones`.
- **FR-009**: `Author URI` MUST be `https://egyptianlimestones.com`.
- **FR-010**: `Version` MUST be `1.0.0`.
- **FR-011**: `License` MUST be `GNU General Public License v2 or later`.
- **FR-012**: `Text Domain` MUST be `egyptian-limestones`.
- **FR-013**: `Tags` MUST include `limestone`, `business`, `custom-theme`, `responsive`.
- **FR-014**: `style.css` MUST contain no inline styles below the header comment in Phase 1.

**functions.php — Core Bootstrapper**

- **FR-015**: `functions.php` MUST define the constant `EGYPTIAN_LIMESTONES_VERSION` with value `'1.0.0'`, guarded by `defined()`.
- **FR-016**: `functions.php` MUST define the constant `EGYPTIAN_LIMESTONES_DIR` pointing to the theme's absolute directory path, guarded by `defined()`.
- **FR-017**: `functions.php` MUST include (via `require_once`) the following five files: `inc/setup.php`, `inc/enqueue.php`, `inc/custom-post-types.php`, `inc/helpers.php`, `inc/customizer.php`.
- **FR-018**: Each `require_once` call for `inc/` files MUST be wrapped in a `file_exists()` guard so the theme activates without fatal errors before Phase 2 files are created.
- **FR-019**: `functions.php` MUST contain no inline CSS or JavaScript.
- **FR-020**: All user-facing string literals in `functions.php` MUST use `__()` or `esc_html__()` with text domain `egyptian-limestones`.
- **FR-021**: `functions.php` MUST include a file-level PHPDoc comment block.

**index.php — Fallback Template**

- **FR-022**: `index.php` MUST call `get_header()` at the top of the file.
- **FR-023**: `index.php` MUST call `get_footer()` at the bottom of the file.
- **FR-024**: `index.php` MUST call `get_sidebar()`.
- **FR-025**: The main content area MUST be wrapped in a semantic `<main>` element.
- **FR-026**: Individual loop items MUST be wrapped in `<article>` elements.
- **FR-027**: `index.php` MUST implement the standard WordPress loop using `have_posts()` and `the_post()`.
- **FR-028**: All dynamic output within the loop (post title, permalink, content) MUST use appropriate WordPress escaping functions (`esc_html`, `esc_url`, `esc_attr`, or template tags that escape internally such as `the_title()`, `the_content()`).
- **FR-029**: `index.php` MUST contain no inline CSS or JavaScript.
- **FR-030**: `index.php` MUST include a file-level PHPDoc comment block.

**Coding Standards (all files)**

- **FR-031**: All PHP files MUST follow WordPress PHP Coding Standards for indentation, bracing, and naming.
- **FR-032**: No Elementor, page-builder dependencies, or pre-made theme includes are permitted anywhere in Phase 1.

---

### Key Entities

- **Theme Root Directory**: The folder WordPress identifies as a theme. Parent of all assets, templates, and configuration files.
- **Theme Header** (`style.css`): The metadata block that registers the theme with WordPress. Attributes: Theme Name, URI, Author, Version, License, Text Domain, Tags.
- **Bootstrapper** (`functions.php`): PHP entry point executed on every WordPress request. Defines constants and loads sub-modules from `inc/`.
- **Fallback Template** (`index.php`): Lowest-priority file in the WordPress Template Hierarchy. Renders any URL that no more specific template handles.
- **Theme Constants**: `EGYPTIAN_LIMESTONES_VERSION` and `EGYPTIAN_LIMESTONES_DIR` — named values used by sub-modules across phases to reference the theme version and file paths.

---

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: The theme appears in the WordPress Appearance › Themes list with the exact name "Egyptian Limestones", version "1.0.0", and specified description — verifiable within 30 seconds of installation.
- **SC-002**: Theme activation produces zero PHP fatal errors and zero syntax errors across all three delivered files.
- **SC-003**: With `WP_DEBUG` enabled, the only log entries attributable to this theme are "file not found" notices for the five `inc/` files — no other error types.
- **SC-004**: All seven specified subdirectories are present and committed to version control, confirmed by a single directory listing.
- **SC-005**: The fallback `index.php` renders a page containing `<main>` and at least one `<article>` element when at least one post exists, with zero output-escaping violations detectable by static analysis.
- **SC-006**: A developer unfamiliar with the project can identify the purpose of each of the three delivered files within 2 minutes by reading only the PHPDoc headers.

---

## Assumptions

- WordPress 6.0 or later is installed; PHP 8.0 or later is the runtime.
- The five `inc/` files (`setup.php`, `enqueue.php`, `custom-post-types.php`, `helpers.php`, `customizer.php`) are intentionally absent in Phase 1 and will be created in Phase 2; their absence must not prevent activation.
- No sidebar widget areas are registered in Phase 1 — `get_sidebar()` will silently output nothing until Phase 2 adds sidebar support.
- `style.css` serves solely as the WordPress theme registration file in Phase 1; no presentational CSS is added until Phase 3 onwards.
- The constant referenced in PLAN.md as `SUSPENDED_VERSION` is treated as a documentation artefact; the correct constant name for this theme is `EGYPTIAN_LIMESTONES_VERSION`.
- `.gitkeep` files are an acceptable mechanism to commit otherwise-empty directories to version control.
- The theme folder name on the server may vary; the `Text Domain` and `EGYPTIAN_LIMESTONES_DIR` constant must be set explicitly and must not rely on folder-name inference.
