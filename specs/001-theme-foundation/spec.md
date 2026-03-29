# Feature Specification: Phase 1 – Theme Foundation & Structure

**Feature Branch**: `001-theme-foundation`
**Created**: 2026-03-29
**Status**: Draft
**Input**: User description: "Read PLAN.md and create a specification for the phase 1: Foundation and Architecture page ONLY."

## User Scenarios & Testing *(mandatory)*

### User Story 1 – Theme is Recognised by WordPress (Priority: P1)

A developer installs the theme folder into a WordPress site and the theme appears in the WordPress admin Appearance → Themes panel with its correct name, description, and metadata. Activating it produces no errors.

**Why this priority**: Without a valid, recognised theme, no other phase can be built or tested. This is the single gate that allows all subsequent work to proceed.

**Independent Test**: Can be fully tested by uploading the theme folder to a WordPress installation and verifying it appears in the Themes screen with correct metadata and no PHP errors on activation.

**Acceptance Scenarios**:

1. **Given** the theme folder is placed in `wp-content/themes/`, **When** the site administrator opens Appearance → Themes, **Then** "Egyptian Limestones" appears as an available theme with the correct description, version `1.0.0`, and text domain `egyptian-limestones`.
2. **Given** the theme is activated, **When** any page on the site is loaded, **Then** WordPress renders the page without fatal PHP errors.
3. **Given** the theme is activated with WordPress debug mode on, **When** the debug log is reviewed, **Then** no PHP errors, warnings, or notices are logged related to the Phase 1 files.

---

### User Story 2 – Developer Can Navigate the Codebase (Priority: P2)

A developer opening the project for the first time finds a predictable, well-organised folder structure that clearly separates assets, template parts, includes, and core theme files — each with an unambiguous purpose.

**Why this priority**: A clean scaffold enables every future phase to add files in their designated location without confusion or structural rework.

**Independent Test**: Can be verified by listing the directory tree and confirming all specified folders exist, even if currently empty.

**Acceptance Scenarios**:

1. **Given** the theme folder, **When** a developer lists its directory tree, **Then** the folders `assets/css`, `assets/js`, `assets/images`, `template-parts/sections`, `template-parts/pages`, `template-parts/components`, and `inc` all exist.
2. **Given** the folder structure, **When** a developer needs to add a CSS file, **Then** there is an unambiguous, pre-existing `assets/css/` directory to place it in with no further setup needed.

---

### User Story 3 – WordPress Falls Back Gracefully to index.php (Priority: P3)

When WordPress cannot find a more specific template file, it falls back to `index.php` and renders accessible, semantically correct HTML without breaking the page.

**Why this priority**: `index.php` is a WordPress requirement for a valid theme. It only activates for edge-case content requests, but its absence or malfunction makes the theme invalid.

**Independent Test**: Can be tested by visiting a post or archive URL after activation and confirming the page has a valid HTML5 structure with semantic elements and properly escaped output.

**Acceptance Scenarios**:

1. **Given** no specific template file matches the current request, **When** WordPress renders the page, **Then** `index.php` is used and the page output contains a `<main>` element wrapping the post loop.
2. **Given** a post is in the loop, **When** the content is printed, **Then** all dynamic values are escaped before being output to the browser.
3. **Given** the page is rendered, **When** its markup is inspected, **Then** the HTML uses semantic `<main>` and `<article>` tags with no inline CSS or JavaScript present.

---

### Edge Cases

- What happens when Phase 2 `/inc` files do not yet exist but `functions.php` references them? The require calls must not trigger fatal errors on a Phase 1-only install.
- What happens if a WordPress version below the minimum supported version is used? The theme must either degrade gracefully or display a clear admin-facing notice rather than a white screen.
- What happens if the `assets/` or `template-parts/` subdirectories are missing? WordPress must still activate the theme; missing empty directories must not break core functionality.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The theme folder MUST contain a valid `style.css` with a complete WordPress theme header block including Theme Name, Theme URI, Author, Author URI, Description, Version, License, Text Domain, and Tags fields.
- **FR-002**: The `style.css` theme header MUST declare `Theme Name: Egyptian Limestones`, `Version: 1.0.0`, and `Text Domain: egyptian-limestones`.
- **FR-003**: The `functions.php` file MUST define a theme version constant with a value of `1.0.0`.
- **FR-004**: The `functions.php` file MUST define a theme directory path constant usable throughout the theme without hardcoded paths.
- **FR-005**: The `functions.php` file MUST reference the six Phase 2 include files (`inc/setup.php`, `inc/enqueue.php`, `inc/custom-post-types.php`, `inc/helpers.php`, `inc/customizer.php`) in a way that does not produce fatal errors when those files are absent.
- **FR-006**: The `index.php` file MUST call `get_header()` and `get_footer()` to ensure consistent page framing.
- **FR-007**: The `index.php` file MUST wrap the WordPress loop inside a `<main>` element and individual posts inside `<article>` elements.
- **FR-008**: All dynamic content output in `index.php` MUST be escaped using the appropriate WordPress escaping function before being printed to the browser.
- **FR-009**: All user-facing strings in `index.php` MUST be wrapped in translation functions using the `egyptian-limestones` text domain.
- **FR-010**: No inline CSS or JavaScript MUST appear in any Phase 1 file.
- **FR-011**: All PHP files MUST include a file-level documentation header comment describing the file's purpose.
- **FR-012**: The directory structure MUST be created as specified: `assets/css/`, `assets/js/`, `assets/images/`, `template-parts/sections/`, `template-parts/pages/`, `template-parts/components/`, and `inc/`.

### Key Entities

- **Theme Manifest (`style.css` header)**: Represents the theme's identity to WordPress; key attributes are Theme Name, Version, Text Domain, and License.
- **Theme Constants**: Globally accessible values (version, directory path) defined once in `functions.php` and relied upon by all include files in subsequent phases.
- **Include References**: Pointers from `functions.php` to PHP files in `/inc`; absent in Phase 1 but their references must be prepared in a Phase 1-safe manner for Phase 2.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: The theme appears in the WordPress admin Themes screen within 30 seconds of placing the folder in the correct directory — no additional configuration required.
- **SC-002**: Activating the theme on a standard WordPress installation produces zero fatal errors, zero PHP warnings, and zero PHP notices in the debug log.
- **SC-003**: A developer unfamiliar with the project can locate the correct folder for any file type (CSS, JS, images, template parts, include logic) within 60 seconds, without consulting external documentation.
- **SC-004**: All 12 functional requirements pass a clear binary (pass/fail) inspection check — 100% of requirements are verifiable.
- **SC-005**: The `index.php` fallback renders a valid HTML5 page structure with no markup validation errors when checked against the W3C validator.

## Assumptions

- The target WordPress installation runs the current stable release; no legacy WordPress compatibility shims are required in Phase 1.
- Phase 1 is scaffold-only: no visual styling, no JavaScript behaviour, and no custom post types are expected to be functional at this stage.
- The Phase 2 `/inc` files do not exist during Phase 1; their references in `functions.php` must be written defensively (e.g., checking file existence before requiring) to prevent activation failures.
- The developer running Phase 1 has write access to the WordPress `wp-content/themes/` directory on a local or staging environment.
- `index.php` calls `get_sidebar()` as noted in the project plan; WordPress will silently skip this if no `sidebar.php` exists, so no blocker arises in Phase 1.
- BEM CSS naming convention and mobile-first responsive design are project-wide constraints; while no CSS is authored in Phase 1, the folder structure must support these conventions for all future phases.
