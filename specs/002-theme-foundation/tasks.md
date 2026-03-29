# Tasks: Phase 1 – Theme Foundation & Structure

**Feature**: `002-theme-foundation`
**Input**: Design documents from `/specs/002-theme-foundation/`
**Prerequisites**: plan.md ✅  spec.md ✅  research.md ✅  data-model.md ✅
**Tests**: Not included (not requested)
**Organization**: Tasks grouped by user story for independent implementation and testing

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no shared dependencies)
- **[Story]**: Which user story this task belongs to (US1, US2, US3)
- All file paths are **relative to the WordPress theme root** (the repository root at `wp-content/themes/new-limeston/new-limestone/`)

---

## Phase 1: Setup

**Purpose**: Verify the working context before creating any files.

- [X] T001 Confirm active git branch is `002-theme-foundation` by running `git branch --show-current`; the output must be exactly `002-theme-foundation`; do not proceed if on a different branch

---

## Phase 2: Foundational (Directory Scaffold)

**Purpose**: Create the 7 required empty directories, each with a `.gitkeep` placeholder file. Git does not track empty directories; `.gitkeep` files ensure the scaffold survives a fresh `git clone`. These directories are a prerequisite for US2 verification and for all Phase 2–N sub-modules.

**⚠️ CRITICAL**: No user story work can be verified without this phase complete. Each `.gitkeep` must be an **empty file — zero bytes, no content, no newlines**.

- [X] T002 [P] Create empty file `assets/css/.gitkeep` — create the `assets/css/` directory if it does not already exist, then create an empty file named `.gitkeep` inside it (the file must contain no content at all)
- [X] T003 [P] Create empty file `assets/js/.gitkeep` — create the `assets/js/` directory if it does not already exist, then create an empty file named `.gitkeep` inside it
- [X] T004 [P] Create empty file `assets/images/.gitkeep` — create the `assets/images/` directory if it does not already exist, then create an empty file named `.gitkeep` inside it
- [X] T005 [P] Create empty file `template-parts/sections/.gitkeep` — create the `template-parts/sections/` directory if it does not already exist, then create an empty file named `.gitkeep` inside it
- [X] T006 [P] Create empty file `template-parts/pages/.gitkeep` — create the `template-parts/pages/` directory if it does not already exist, then create an empty file named `.gitkeep` inside it
- [X] T007 [P] Create empty file `template-parts/components/.gitkeep` — create the `template-parts/components/` directory if it does not already exist, then create an empty file named `.gitkeep` inside it
- [X] T008 [P] Create empty file `inc/.gitkeep` — create the `inc/` directory if it does not already exist, then create an empty file named `.gitkeep` inside it

**Checkpoint**: Run `find . -name '.gitkeep' | sort` from the theme root. Exactly 7 paths must be listed before proceeding to user story phases.

---

## Phase 3: User Story 1 — WordPress Activates the Theme (Priority: P1) 🎯 MVP

**Goal**: Create `style.css` (the WordPress theme manifest) and `functions.php` (the bootstrapper) so WordPress can recognise, list, and activate the theme without fatal PHP errors.

**Independent Test**: Navigate to Appearance › Themes in the WordPress admin, activate "Egyptian Limestones", then load any front-end URL with `WP_DEBUG = true` in `wp-config.php`. The theme must appear with the correct name, version, and description. The debug log must contain **only** "No such file or directory" notices for the five `inc/` files — no syntax errors, no undefined constant errors.

### Implementation for User Story 1

- [X] T009 [US1] Create `style.css` at the theme root with the exact content shown below — this file contains **only** the WordPress theme header comment block and nothing else:

  ```css
  /*
  Theme Name: Egyptian Limestones
  Theme URI: https://egyptianlimestones.com
  Author: Egyptian Limestones
  Author URI: https://egyptianlimestones.com
  Description: Custom theme for Egyptian Limestones - Premium Egyptian limestone supplier and exporter
  Version: 1.0.0
  License: GNU General Public License v2 or later
  License URI: http://www.gnu.org/licenses/gpl-2.0.html
  Text Domain: egyptian-limestones
  Tags: limestone, business, custom-theme, responsive
  */
  ```

  **Rules for T009**:
  - The comment block MUST start on line 1 with `/*` — no blank lines or BOM before it.
  - End the comment with `*/` on its own line.
  - Do NOT add any CSS rules, blank lines, or any content below the closing `*/`.
  - Save with UTF-8 encoding, no BOM.
  - `Theme Name`, `Version`, `Text Domain`, and all other fields must match the values above exactly (case-sensitive).

- [X] T010 [US1] Create `functions.php` at the theme root with the exact content shown below:

  ```php
  <?php
  /**
   * Egyptian Limestones Theme Functions
   *
   * Core bootstrapper: defines theme constants and loads Phase 2 sub-modules
   * from the inc/ directory. All require_once calls are guarded with
   * file_exists() so the theme activates cleanly before Phase 2 files exist.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */

  // Theme version constant — used for asset cache-busting in later phases.
  if ( ! defined( 'EGYPTIAN_LIMESTONES_VERSION' ) ) {
  	define( 'EGYPTIAN_LIMESTONES_VERSION', '1.0.0' );
  }

  // Theme root directory constant — used to build absolute paths for require_once.
  if ( ! defined( 'EGYPTIAN_LIMESTONES_DIR' ) ) {
  	define( 'EGYPTIAN_LIMESTONES_DIR', get_template_directory() );
  }

  // Load sub-modules (Phase 2 files — guarded with file_exists() so Phase 1
  // activates without fatal errors when these files do not yet exist).
  if ( file_exists( EGYPTIAN_LIMESTONES_DIR . '/inc/setup.php' ) ) {
  	require_once EGYPTIAN_LIMESTONES_DIR . '/inc/setup.php';
  }

  if ( file_exists( EGYPTIAN_LIMESTONES_DIR . '/inc/enqueue.php' ) ) {
  	require_once EGYPTIAN_LIMESTONES_DIR . '/inc/enqueue.php';
  }

  if ( file_exists( EGYPTIAN_LIMESTONES_DIR . '/inc/custom-post-types.php' ) ) {
  	require_once EGYPTIAN_LIMESTONES_DIR . '/inc/custom-post-types.php';
  }

  if ( file_exists( EGYPTIAN_LIMESTONES_DIR . '/inc/helpers.php' ) ) {
  	require_once EGYPTIAN_LIMESTONES_DIR . '/inc/helpers.php';
  }

  if ( file_exists( EGYPTIAN_LIMESTONES_DIR . '/inc/customizer.php' ) ) {
  	require_once EGYPTIAN_LIMESTONES_DIR . '/inc/customizer.php';
  }
  ```

  **Rules for T010**:
  - Opening `<?php` tag on line 1 with **no closing** `?>` tag at the end of the file.
  - PHPDoc block immediately after the opening tag.
  - Indentation uses **tabs** (one tab per level), not spaces — WordPress Coding Standards.
  - Control structure syntax: `if ( ! defined( ... ) )` with a single space inside each pair of parentheses.
  - Each of the five `require_once` calls must be individually wrapped in its own `if ( file_exists(...) )` block.
  - All five `inc/` files must be present even though they do not exist yet — they are forward declarations.
  - No inline CSS, no `<style>` tags, no inline JavaScript, no `<script>` tags.
  - The `EGYPTIAN_LIMESTONES_DIR` constant (not `__DIR__`, not `TEMPLATEPATH`) must be used as the path base for all `file_exists()` and `require_once` calls.

**Checkpoint (US1)**: Activate the theme from Appearance › Themes. The theme must appear in the list as "Egyptian Limestones" version "1.0.0". With `define( 'WP_DEBUG', true )` and `define( 'WP_DEBUG_LOG', true )` in `wp-config.php`, the only theme-related entries in `wp-content/debug.log` must be `failed to open stream: No such file or directory` for each of the five `inc/` files — no other errors.

---

## Phase 4: User Story 2 — Developer Verifies Folder Scaffold (Priority: P2)

**Goal**: Stage all `.gitkeep` files so the 7-directory scaffold is tracked by git and survives a fresh `git clone`.

**Independent Test**: Run `find . -name '.gitkeep' | sort` from the theme root — exactly 7 paths must appear. Run `git status` — all 7 `.gitkeep` files must appear as staged new files.

### Implementation for User Story 2

- [X] T011 [US2] Stage all 7 `.gitkeep` files explicitly by running the following command from the theme root (add each file by name — do not use `git add .` or `git add -A`):

  ```
  git add assets/css/.gitkeep assets/js/.gitkeep assets/images/.gitkeep template-parts/sections/.gitkeep template-parts/pages/.gitkeep template-parts/components/.gitkeep inc/.gitkeep
  ```

- [X] T012 [US2] Run `git status` and verify the output shows exactly the 7 `.gitkeep` files (and no unintended files) listed under "Changes to be committed"; if any of the 7 are missing, re-run the missing `file_exists` creation steps from Phase 2

**Checkpoint (US2)**: `find . -name '.gitkeep' | sort` lists exactly these 7 paths (order may vary):

```
./assets/css/.gitkeep
./assets/images/.gitkeep
./assets/js/.gitkeep
./inc/.gitkeep
./template-parts/components/.gitkeep
./template-parts/pages/.gitkeep
./template-parts/sections/.gitkeep
```

---

## Phase 5: User Story 3 — Fallback Content Renders on Unsupported URLs (Priority: P3)

**Goal**: Create `index.php` as the last-resort WordPress template so any URL that matches no more specific template still renders a valid HTML page — not a blank screen.

**Independent Test**: With the theme active and only `style.css`, `functions.php`, and `index.php` present as template files, visit any front-end URL. The rendered HTML must contain a `<main>` element. If at least one post exists, at least one `<article>` element must appear inside `<main>`. No PHP errors. No inline CSS or JavaScript in the output.

### Implementation for User Story 3

- [X] T013 [US3] Create `index.php` at the theme root with the exact content shown below:

  ```php
  <?php
  /**
   * The main fallback template
   *
   * WordPress uses this file when no more specific template is found
   * (e.g., single.php, page.php, archive.php). Implements the standard
   * WordPress loop inside semantic HTML5 elements with all output escaped.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */

  get_header();
  ?>

  <main id="primary" class="site-main">

  	<?php if ( have_posts() ) : ?>

  		<?php while ( have_posts() ) : the_post(); ?>

  			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

  				<h2 class="entry-title">
  					<a href="<?php echo esc_url( get_permalink() ); ?>">
  						<?php echo esc_html( get_the_title() ); ?>
  					</a>
  				</h2>

  				<div class="entry-content">
  					<?php the_content(); ?>
  				</div>

  			</article>

  		<?php endwhile; ?>

  	<?php endif; ?>

  </main>

  <?php
  get_sidebar();
  get_footer();
  ```

  **Rules for T013**:
  - Opening `<?php` tag on line 1 with **no closing** `?>` tag at the very end of the file (the last line is `get_footer();`).
  - PHPDoc block immediately follows the opening tag.
  - Indentation uses **tabs** (one tab per level) — WordPress Coding Standards.
  - Call `get_header()` before any HTML output.
  - Wrap the entire content area in `<main id="primary" class="site-main">`.
  - Use the alternate `if ( have_posts() ) :` / `while ( have_posts() ) : the_post();` / `endwhile;` / `endif;` loop syntax — this is the standard WordPress template loop style.
  - Wrap each post in `<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>` — `the_ID()` is safe (outputs an integer); `post_class()` outputs WordPress-generated class attribute values.
  - Output post permalink with `esc_url( get_permalink() )` — **never** use `get_permalink()` directly in an `href` without `esc_url()`.
  - Output post title with `esc_html( get_the_title() )` — **never** use `get_the_title()` directly without `esc_html()`.
  - Output post body with `the_content()` — this function applies `wp_kses_post` internally so it is safe to call without additional escaping.
  - Call `get_sidebar()` then `get_footer()` at the end.
  - No `<style>` tags, no `<script>` tags, no `style=""` attributes, no `onclick=""` attributes anywhere in this file.

**Checkpoint (US3)**: Visit the site's front page in a browser. The HTML source must contain a `<main id="primary" class="site-main">` element. If at least one published post exists, the source must also contain at least one `<article` element. No PHP errors or warnings in the browser or debug log.

---

## Final Phase: Polish & Cross-Cutting Concerns

**Purpose**: Syntax validation and a clean commit of all Phase 1 deliverables.

- [X] T014 [P] Run PHP syntax check on `functions.php`: execute `php -l functions.php` from the theme root; the output must be exactly `No syntax errors detected in functions.php`; fix any reported errors before proceeding
- [X] T015 [P] Run PHP syntax check on `index.php`: execute `php -l index.php` from the theme root; the output must be exactly `No syntax errors detected in index.php`; fix any reported errors before proceeding
- [X] T016 Stage the three Phase 1 source files for commit: run `git add style.css functions.php index.php` from the theme root (the `.gitkeep` files should already be staged from T011)
- [X] T017 Create the Phase 1 commit: run `git commit -m "feat: Phase 1 – theme foundation scaffold"` — the commit should include all 10 files: `style.css`, `functions.php`, `index.php`, and the 7 `.gitkeep` files; verify with `git log --oneline -1`

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies — start immediately
- **Foundational (Phase 2)**: Depends on Phase 1 completion; T002–T008 can all run **in parallel** with each other
- **US1 (Phase 3)**: Can begin after Phase 2; T009 and T010 can run **in parallel** with each other
- **US2 (Phase 4)**: Depends on Phase 2 (directories must exist to stage them); T011 then T012 **sequentially**
- **US3 (Phase 5)**: Depends on US1 completion (theme must be recognisable before testing fallback rendering); T013 is standalone
- **Polish (Final Phase)**: T014 and T015 can run **in parallel**; T016 after both pass; T017 after T016

### User Story Dependencies

- **US1 (P1)**: Phase 2 directories should exist; not strictly blocking for file creation but needed for full verification
- **US2 (P2)**: Phase 2 must be complete (directories and `.gitkeep` files must exist)
- **US3 (P3)**: US1 must be complete (WordPress must recognise the theme before the fallback template is meaningful)

### Within Each User Story

- US1: T009 (style.css) and T010 (functions.php) can be written in parallel — different files
- US2: T011 then T012 must be sequential — staging before verifying
- US3: T013 is a single task

---

## Parallel Example: Phase 2 — Directory Scaffold

```
# All 7 .gitkeep files can be created simultaneously (no dependencies between them):
Create: assets/css/.gitkeep
Create: assets/js/.gitkeep
Create: assets/images/.gitkeep
Create: template-parts/sections/.gitkeep
Create: template-parts/pages/.gitkeep
Create: template-parts/components/.gitkeep
Create: inc/.gitkeep
```

## Parallel Example: User Story 1 — Core Files

```
# Both core files can be created simultaneously (different files, no cross-dependency):
Create: style.css  (theme header comment block only)
Create: functions.php  (constants + guarded require_once calls)
```

---

## Implementation Strategy

### MVP First (User Story 1 Only)

1. T001 — verify branch
2. T002–T008 — create directory scaffold
3. T009–T010 — create style.css and functions.php
4. **STOP and VALIDATE**: Activate theme in WordPress admin; confirm no fatal errors
5. MVP delivered: WordPress recognises and activates the theme

### Incremental Delivery

1. Phase 1 → Phase 2 → Phase 3 (US1) → **Validate theme activation** (MVP)
2. Phase 4 (US2): stage directories → verify `git clone` restores structure
3. Phase 5 (US3): create index.php → visit any URL → confirm fallback renders
4. Final Phase: syntax checks → clean commit

### Single-Developer Sequence

Work strictly in task order T001 → T017. Batch all `[P]` tasks in Phase 2 into a single operation to save time.

---

## Notes

- All file paths are relative to the WordPress theme root (the repository root)
- Use **tabs** (not spaces) for PHP indentation — WordPress Coding Standards requirement
- Do NOT add a closing `?>` tag to any PHP file — omitting it prevents accidental whitespace from being output before WordPress headers are sent
- `style.css` must contain **only** the comment block header — no CSS rules, no blank lines after `*/`, no content of any kind below the closing `*/`
- The five `inc/` files (`setup.php`, `enqueue.php`, `custom-post-types.php`, `helpers.php`, `customizer.php`) are **intentionally not created** in this phase — their absence is expected and handled by `file_exists()` guards in `functions.php`
- `[P]` means different files with no shared dependencies — safe to create simultaneously
- `[Story]` label maps each task to a specific user story for full traceability back to `spec.md`
- Commit **once** at the end of the Final Phase (T017), not after every individual task
