# Tasks: Phase 2 – Theme Setup & Configuration

**Feature**: `003-theme-setup-config`
**Input**: Design documents from `/specs/003-theme-setup-config/`
**Prerequisites**: plan.md ✅  spec.md ✅  research.md ✅  data-model.md ✅
**Tests**: Not included (not requested)
**Organization**: Tasks grouped by user story for independent implementation and testing

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no shared dependencies)
- **[Story]**: Which user story this task belongs to (US1, US2, US3, US4)
- All file paths are **relative to the WordPress theme root**

---

## Phase 1: Setup

**Purpose**: Verify working context and confirm Phase 1 scaffold is in place.

- [X] T001 Confirm active git branch is `003-theme-setup-config` by running `git branch --show-current`; output must be exactly `003-theme-setup-config`; do not proceed if on a different branch
- [X] T002 Confirm all four target files do not yet exist (expected at this point): run `ls inc/setup.php inc/enqueue.php inc/helpers.php inc/customizer.php 2>&1`; output should show "No such file or directory" for all four; if any already exist, review before overwriting

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: No shared infrastructure is needed beyond confirming `inc/` exists (created in Phase 1). No tasks needed here — each `inc/` file is an independent deliverable mapped directly to its user story.

*(No foundational tasks — all four files are independently implementable)*

**Checkpoint**: Proceed directly to user story phases.

---

## Phase 3: User Story 1 — Theme Features and Menus Are Active (Priority: P1) 🎯 MVP

**Goal**: Create `inc/setup.php` so WordPress registers all theme capabilities, navigation menus, custom image sizes, and content width upon activation.

**Independent Test**: Activate theme, go to Appearance › Menus — three locations must appear (Primary Menu, Footer Menu, Mobile Menu). Go to Appearance › Customize › Site Identity — logo upload field must be present. Edit any post — Featured Image meta box must appear.

### Implementation for User Story 1

- [X] T003 [US1] Create `inc/setup.php` with the exact content shown below:

  ```php
  <?php
  /**
   * Theme Setup
   *
   * Registers theme supports, navigation menus, custom image sizes,
   * and content width for the Egyptian Limestones Theme.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */

  /**
   * Sets up theme defaults and registers support for various WordPress features.
   *
   * @return void
   */
  function egyptian_limestones_setup() {
  	// Allow WordPress to manage the document title.
  	add_theme_support( 'title-tag' );

  	// Enable support for Post Thumbnails on posts and pages.
  	add_theme_support( 'post-thumbnails' );

  	// Switch default core markup to output valid HTML5.
  	add_theme_support(
  		'html5',
  		array(
  			'search-form',
  			'comment-form',
  			'comment-list',
  			'gallery',
  			'caption',
  			'style',
  			'script',
  		)
  	);

  	// Add support for a custom logo.
  	add_theme_support(
  		'custom-logo',
  		array(
  			'height'      => 80,
  			'width'       => 250,
  			'flex-height' => true,
  			'flex-width'  => true,
  		)
  	);

  	// Add default posts and comments RSS feed links to head.
  	add_theme_support( 'automatic-feed-links' );

  	// Enable selective refresh for widgets in customizer.
  	add_theme_support( 'customize-selective-refresh-widgets' );

  	// Register navigation menu locations.
  	register_nav_menus(
  		array(
  			'primary' => __( 'Primary Menu', 'egyptian-limestones' ),
  			'footer'  => __( 'Footer Menu', 'egyptian-limestones' ),
  			'mobile'  => __( 'Mobile Menu', 'egyptian-limestones' ),
  		)
  	);

  	// Add custom image sizes.
  	add_image_size( 'product-thumbnail', 400, 300, true );
  	add_image_size( 'product-large', 800, 600, true );
  	add_image_size( 'hero-image', 1920, 800, true );

  	// Set content width.
  	global $content_width;
  	if ( ! isset( $content_width ) ) {
  		$content_width = 1200;
  	}
  }
  add_action( 'after_setup_theme', 'egyptian_limestones_setup', 10 );
  ```

  **Rules for T003**:
  - Opening `<?php` on line 1 with **no closing** `?>` at end of file.
  - PHPDoc file block immediately after opening tag.
  - Use **tabs** (not spaces) for indentation — WordPress Coding Standards.
  - Single space inside all parentheses: `add_theme_support( 'title-tag' )` not `add_theme_support('title-tag')`.
  - All three menu label strings MUST use `__( 'Label', 'egyptian-limestones' )`.
  - `add_image_size()` third argument `true` means hard-crop — do not omit it.
  - `$content_width` must be set inside the setup function using a `global` declaration and guarded with `! isset()`.
  - Hook must be `add_action( 'after_setup_theme', 'egyptian_limestones_setup', 10 )` — priority 10 explicitly.
  - File ends with the `add_action` call followed by a single newline character — no closing `?>`.

**Checkpoint (US1)**: Run `php -l inc/setup.php` — output must be `No syntax errors detected`. Activate theme and verify three menu locations appear in Appearance › Menus.

---

## Phase 4: User Story 2 — Site Assets Load Correctly (Priority: P2)

**Goal**: Create `inc/enqueue.php` so Google Fonts (with preconnect), `main.css`, `responsive.css`, and `main.js` are all queued with correct dependency order and load attributes.

**Independent Test**: Load any front-end page in browser DevTools › Network. Confirm: (1) two preconnect `<link>` tags before Google Fonts `<link>` in `<head>`; (2) Google Fonts URL uses `css2` API and combines both font families; (3) `main.css` loads after Google Fonts; (4) `responsive.css` loads after `main.css`; (5) `main.js` appears before `</body>` with `defer` attribute; (6) no `jquery` listed as a dependency of `main.js`.

### Implementation for User Story 2

- [X] T004 [US2] Create `inc/enqueue.php` with the exact content shown below:

  ```php
  <?php
  /**
   * Enqueue Scripts and Styles
   *
   * Loads Google Fonts (with preconnect hints), the main stylesheet,
   * the responsive stylesheet, and the main JavaScript file for the
   * Egyptian Limestones Theme. All assets are versioned with
   * EGYPTIAN_LIMESTONES_VERSION for cache-busting.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */

  /**
   * Outputs preconnect link tags for Google Fonts in <head>.
   * Priority 1 ensures these appear before the Google Fonts stylesheet link.
   *
   * @return void
   */
  function egyptian_limestones_preconnect_fonts() {
  	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
  	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
  }
  add_action( 'wp_head', 'egyptian_limestones_preconnect_fonts', 1 );

  /**
   * Enqueues theme stylesheets and scripts.
   *
   * Load order enforced via dependency array:
   *   fonts → main.css → responsive.css
   *   main.js (no deps, footer, defer)
   *
   * @return void
   */
  function egyptian_limestones_scripts() {
  	// Google Fonts — Playfair Display + Montserrat, combined single request.
  	wp_enqueue_style(
  		'egyptian-limestones-fonts',
  		'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Montserrat:wght@400;500;600;700&display=swap',
  		array(),
  		false
  	);

  	// Main stylesheet — depends on Google Fonts.
  	wp_enqueue_style(
  		'egyptian-limestones-main',
  		get_template_directory_uri() . '/assets/css/main.css',
  		array( 'egyptian-limestones-fonts' ),
  		EGYPTIAN_LIMESTONES_VERSION
  	);

  	// Responsive stylesheet — depends on main stylesheet.
  	wp_enqueue_style(
  		'egyptian-limestones-responsive',
  		get_template_directory_uri() . '/assets/css/responsive.css',
  		array( 'egyptian-limestones-main' ),
  		EGYPTIAN_LIMESTONES_VERSION
  	);

  	// Main script — no jQuery dependency, footer placement, defer strategy.
  	wp_enqueue_script(
  		'egyptian-limestones-script',
  		get_template_directory_uri() . '/assets/js/main.js',
  		array(),
  		EGYPTIAN_LIMESTONES_VERSION,
  		array(
  			'strategy'  => 'defer',
  			'in_footer' => true,
  		)
  	);
  }
  add_action( 'wp_enqueue_scripts', 'egyptian_limestones_scripts' );
  ```

  **Rules for T004**:
  - Opening `<?php` on line 1 with **no closing** `?>` at end of file.
  - Two separate functions: `egyptian_limestones_preconnect_fonts` (hooked to `wp_head` priority `1`) and `egyptian_limestones_scripts` (hooked to `wp_enqueue_scripts`).
  - The preconnect function MUST echo the two `<link>` tags directly — one with no extra attributes, one with `crossorigin`.
  - Google Fonts `wp_enqueue_style()` fourth argument (version) MUST be `false` — NOT `EGYPTIAN_LIMESTONES_VERSION` — to prevent WordPress appending `?ver=` to the external Google Fonts URL.
  - `main.css` and `responsive.css` fourth argument MUST be `EGYPTIAN_LIMESTONES_VERSION`.
  - `wp_enqueue_script()` for `main.js` uses the **5-argument form** with the last argument as an array `array( 'strategy' => 'defer', 'in_footer' => true )` — this is the WordPress 6.0 native defer syntax. Do NOT use the old boolean `true` as the fifth argument.
  - Dependency array for `main.js` MUST be `array()` — no jQuery.
  - Use **tabs** for indentation.
  - File ends with the second `add_action` call followed by a single newline — no closing `?>`.

**Checkpoint (US2)**: Run `php -l inc/enqueue.php`. Load site in browser — DevTools Network tab must show preconnect links, Google Fonts stylesheet, and `main.js` in footer with `defer`.

---

## Phase 5: User Story 3 — Customizer Controls Save and Preview Content (Priority: P3)

**Goal**: Create `inc/customizer.php` so a "Theme Options" panel with 8 settings appears in Appearance › Customize with correct defaults and sanitization.

**Independent Test**: Open Appearance › Customize — "Theme Options" panel must be visible with 8 fields. Verify defaults are pre-populated (Hero Title = "Premium Egyptian Limestone", etc.). Save a test value and confirm it persists on reload. Enter a script tag in a text field — confirm it is stripped on save.

### Implementation for User Story 3

- [X] T005 [US3] Create `inc/customizer.php` with the exact content shown below:

  ```php
  <?php
  /**
   * Theme Customizer
   *
   * Registers the "Theme Options" customizer section with eight settings
   * for hero content, contact details, and footer text. All settings use
   * 'refresh' transport and appropriate sanitization callbacks.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */

  /**
   * Registers customizer settings, controls, and section.
   *
   * @param WP_Customize_Manager $wp_customize Customizer object.
   * @return void
   */
  function egyptian_limestones_customize_register( $wp_customize ) {

  	// Add Theme Options section.
  	$wp_customize->add_section(
  		'egyptian_limestones_options',
  		array(
  			'title'    => __( 'Theme Options', 'egyptian-limestones' ),
  			'priority' => 130,
  		)
  	);

  	// --- Hero Settings ---

  	// Hero Title.
  	$wp_customize->add_setting(
  		'hero_title',
  		array(
  			'default'           => __( 'Premium Egyptian Limestone', 'egyptian-limestones' ),
  			'transport'         => 'refresh',
  			'sanitize_callback' => 'sanitize_text_field',
  		)
  	);
  	$wp_customize->add_control(
  		'hero_title',
  		array(
  			'label'   => __( 'Hero Title', 'egyptian-limestones' ),
  			'section' => 'egyptian_limestones_options',
  			'type'    => 'text',
  		)
  	);

  	// Hero Subtitle.
  	$wp_customize->add_setting(
  		'hero_subtitle',
  		array(
  			'default'           => __( 'Direct from the Quarries of Egypt', 'egyptian-limestones' ),
  			'transport'         => 'refresh',
  			'sanitize_callback' => 'sanitize_text_field',
  		)
  	);
  	$wp_customize->add_control(
  		'hero_subtitle',
  		array(
  			'label'   => __( 'Hero Subtitle', 'egyptian-limestones' ),
  			'section' => 'egyptian_limestones_options',
  			'type'    => 'text',
  		)
  	);

  	// Hero Button Text.
  	$wp_customize->add_setting(
  		'hero_button_text',
  		array(
  			'default'           => __( 'View Products', 'egyptian-limestones' ),
  			'transport'         => 'refresh',
  			'sanitize_callback' => 'sanitize_text_field',
  		)
  	);
  	$wp_customize->add_control(
  		'hero_button_text',
  		array(
  			'label'   => __( 'Hero Button Text', 'egyptian-limestones' ),
  			'section' => 'egyptian_limestones_options',
  			'type'    => 'text',
  		)
  	);

  	// Hero Button URL.
  	$wp_customize->add_setting(
  		'hero_button_url',
  		array(
  			'default'           => '',
  			'transport'         => 'refresh',
  			'sanitize_callback' => 'esc_url_raw',
  		)
  	);
  	$wp_customize->add_control(
  		'hero_button_url',
  		array(
  			'label'   => __( 'Hero Button URL', 'egyptian-limestones' ),
  			'section' => 'egyptian_limestones_options',
  			'type'    => 'url',
  		)
  	);

  	// --- Contact Settings ---

  	// Contact Phone.
  	$wp_customize->add_setting(
  		'contact_phone',
  		array(
  			'default'           => '',
  			'transport'         => 'refresh',
  			'sanitize_callback' => 'sanitize_text_field',
  		)
  	);
  	$wp_customize->add_control(
  		'contact_phone',
  		array(
  			'label'   => __( 'Contact Phone', 'egyptian-limestones' ),
  			'section' => 'egyptian_limestones_options',
  			'type'    => 'text',
  		)
  	);

  	// Contact Email.
  	$wp_customize->add_setting(
  		'contact_email',
  		array(
  			'default'           => 'info@egyptianlimestones.com',
  			'transport'         => 'refresh',
  			'sanitize_callback' => 'sanitize_email',
  		)
  	);
  	$wp_customize->add_control(
  		'contact_email',
  		array(
  			'label'   => __( 'Contact Email', 'egyptian-limestones' ),
  			'section' => 'egyptian_limestones_options',
  			'type'    => 'email',
  		)
  	);

  	// Contact Address.
  	$wp_customize->add_setting(
  		'contact_address',
  		array(
  			'default'           => '',
  			'transport'         => 'refresh',
  			'sanitize_callback' => 'sanitize_text_field',
  		)
  	);
  	$wp_customize->add_control(
  		'contact_address',
  		array(
  			'label'   => __( 'Contact Address', 'egyptian-limestones' ),
  			'section' => 'egyptian_limestones_options',
  			'type'    => 'text',
  		)
  	);

  	// --- Footer Settings ---

  	// Footer Text.
  	$wp_customize->add_setting(
  		'footer_text',
  		array(
  			'default'           => '',
  			'transport'         => 'refresh',
  			'sanitize_callback' => 'sanitize_text_field',
  		)
  	);
  	$wp_customize->add_control(
  		'footer_text',
  		array(
  			'label'   => __( 'Footer Text', 'egyptian-limestones' ),
  			'section' => 'egyptian_limestones_options',
  			'type'    => 'text',
  		)
  	);
  }
  add_action( 'customize_register', 'egyptian_limestones_customize_register' );
  ```

  **Rules for T005**:
  - Opening `<?php` on line 1 with **no closing** `?>` at end of file.
  - The function parameter is `$wp_customize` typed as `WP_Customize_Manager` in the PHPDoc `@param`.
  - Every setting uses `'transport' => 'refresh'` — no `'postMessage'`.
  - `hero_button_url` sanitize callback is `'esc_url_raw'` (NOT `'esc_url'` — the raw variant is for storage).
  - `contact_email` sanitize callback is `'sanitize_email'`.
  - All other settings use `'sanitize_text_field'`.
  - `hero_button_url` control type is `'url'`; `contact_email` control type is `'email'`; all others are `'text'`.
  - Default values for `hero_button_url`, `contact_phone`, `contact_address`, `footer_text` are empty strings `''` — not `null`, not `false`.
  - Default for `contact_email` is the plain string `'info@egyptianlimestones.com'` (NOT translated — email addresses must not be wrapped in `__()`).
  - Hero title, subtitle, and button text defaults ARE wrapped in `__()` because they are user-facing prose.
  - Use **tabs** for indentation.
  - File ends with `add_action( 'customize_register', 'egyptian_limestones_customize_register' );` + newline.

**Checkpoint (US3)**: Run `php -l inc/customizer.php`. Open Appearance › Customize — "Theme Options" panel must appear with all 8 fields showing correct defaults.

---

## Phase 6: User Story 4 — Template Helper Functions Available Site-Wide (Priority: P4)

**Goal**: Create `inc/helpers.php` with all 5 helper functions: post date, post author, entry footer (categories + tags), SVG icon registry (7 icons), and category-aware breadcrumbs with JSON-LD structured data.

**Independent Test**: Add temporary calls to `index.php` for each function. Load a post page — no fatal errors; each function produces output or returns a string. Call `egyptian_limestones_get_svg_icon('arrow-right')` — returns non-empty SVG string. Call `egyptian_limestones_get_svg_icon('nonexistent')` — returns empty string.

### Implementation for User Story 4

- [X] T006 [US4] Create `inc/helpers.php` with the full content shown below — this is the most complex file; follow each section precisely:

  ```php
  <?php
  /**
   * Template Helper Functions
   *
   * Reusable output functions for post metadata (date, author, terms),
   * SVG icons, and breadcrumb navigation. Called from template files.
   * All output is escaped; all visible strings are translation-ready.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */

  /**
   * Outputs the post publication date wrapped in a <time> element.
   *
   * @return void
   */
  function egyptian_limestones_posted_on() {
  	$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';

  	$time_string = sprintf(
  		$time_string,
  		esc_attr( get_the_date( DATE_W3C ) ),
  		esc_html( get_the_date() )
  	);

  	echo '<span class="posted-on">';
  	/* translators: %s: post date */
  	printf( esc_html__( 'Posted on %s', 'egyptian-limestones' ), $time_string ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
  	echo '</span>';
  }

  /**
   * Outputs the post author name linked to the author archive.
   *
   * @return void
   */
  function egyptian_limestones_posted_by() {
  	echo '<span class="byline">';
  	printf(
  		/* translators: %s: post author linked name */
  		esc_html__( 'by %s', 'egyptian-limestones' ),
  		'<a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a>'
  	); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
  	echo '</span>';
  }

  /**
   * Outputs post categories and tags in the entry footer.
   *
   * @return void
   */
  function egyptian_limestones_entry_footer() {
  	// Categories.
  	$categories_list = get_the_category_list( ', ' );
  	if ( $categories_list ) {
  		echo '<span class="cat-links">';
  		printf(
  			/* translators: %s: comma-separated list of category links */
  			esc_html__( 'Categories: %s', 'egyptian-limestones' ),
  			$categories_list // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
  		);
  		echo '</span>';
  	}

  	// Tags.
  	$tags_list = get_the_tag_list( '', ', ' );
  	if ( $tags_list ) {
  		echo '<span class="tags-links">';
  		printf(
  			/* translators: %s: comma-separated list of tag links */
  			esc_html__( 'Tags: %s', 'egyptian-limestones' ),
  			$tags_list // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
  		);
  		echo '</span>';
  	}
  }

  /**
   * Returns SVG icon markup for a named icon from the hardcoded whitelist.
   * Returns an empty string if the icon name is not recognised.
   *
   * @param string $icon_name Icon name. One of: menu, close, search, arrow-right, phone, email, location.
   * @return string SVG markup string, or empty string for unknown names.
   */
  function egyptian_limestones_get_svg_icon( $icon_name ) {
  	switch ( $icon_name ) {
  		case 'menu':
  			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>';

  		case 'close':
  			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>';

  		case 'search':
  			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>';

  		case 'arrow-right':
  			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6z"/></svg>';

  		case 'phone':
  			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>';

  		case 'email':
  			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>';

  		case 'location':
  			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>';

  		default:
  			return '';
  	}
  }

  /**
   * Outputs a category-aware breadcrumb navigation trail with JSON-LD structured data.
   *
   * Trail rules:
   * - Homepage:              Home (plain text, no link)
   * - Single post w/ cat:   Home > Category > Post Title
   * - Single post, no cat:  Home > Post Title
   * - Page w/ parent:       Home > Parent Page > Page Title
   * - Page, no parent:      Home > Page Title
   * - Category archive:     Home > Category Name
   * - Tag archive:          Home > Tag Name
   * - Date archive:         Home > [formatted date]
   * - Search results:       Home > Search Results
   *
   * All items except the last are hyperlinks.
   * The last item is plain text with aria-current="page".
   *
   * @return void
   */
  function egyptian_limestones_breadcrumbs() {
  	$items     = array();
  	$home_url  = home_url( '/' );
  	$home_text = __( 'Home', 'egyptian-limestones' );

  	if ( is_front_page() ) {
  		$items[] = array(
  			'label'      => $home_text,
  			'url'        => null,
  			'is_current' => true,
  		);
  	} elseif ( is_single() ) {
  		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
  		$categories = get_the_category();
  		if ( $categories ) {
  			$cat     = $categories[0];
  			$items[] = array(
  				'label'      => $cat->name,
  				'url'        => get_category_link( $cat->term_id ),
  				'is_current' => false,
  			);
  		}
  		$items[] = array( 'label' => get_the_title(), 'url' => null, 'is_current' => true );
  	} elseif ( is_page() ) {
  		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
  		$post    = get_post();
  		if ( $post->post_parent ) {
  			$items[] = array(
  				'label'      => get_the_title( $post->post_parent ),
  				'url'        => get_permalink( $post->post_parent ),
  				'is_current' => false,
  			);
  		}
  		$items[] = array( 'label' => get_the_title(), 'url' => null, 'is_current' => true );
  	} elseif ( is_category() ) {
  		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
  		$items[] = array( 'label' => single_cat_title( '', false ), 'url' => null, 'is_current' => true );
  	} elseif ( is_tag() ) {
  		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
  		$items[] = array( 'label' => single_tag_title( '', false ), 'url' => null, 'is_current' => true );
  	} elseif ( is_date() ) {
  		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
  		$items[] = array( 'label' => get_the_date( 'F Y' ), 'url' => null, 'is_current' => true );
  	} elseif ( is_search() ) {
  		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
  		$items[] = array( 'label' => __( 'Search Results', 'egyptian-limestones' ), 'url' => null, 'is_current' => true );
  	} else {
  		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
  	}

  	// Build visible HTML.
  	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'egyptian-limestones' ) . '">';
  	echo '<ol class="breadcrumbs__list">';
  	foreach ( $items as $item ) {
  		if ( $item['is_current'] ) {
  			echo '<li class="breadcrumbs__item breadcrumbs__item--current" aria-current="page">' . esc_html( $item['label'] ) . '</li>';
  		} else {
  			echo '<li class="breadcrumbs__item"><a class="breadcrumbs__link" href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
  		}
  	}
  	echo '</ol>';
  	echo '</nav>';

  	// Build JSON-LD structured data.
  	$json_items = array();
  	foreach ( $items as $index => $item ) {
  		$list_item = array(
  			'@type'    => 'ListItem',
  			'position' => $index + 1,
  			'name'     => $item['label'],
  		);
  		if ( ! $item['is_current'] && $item['url'] ) {
  			$list_item['item'] = $item['url'];
  		}
  		$json_items[] = $list_item;
  	}

  	$json_ld = array(
  		'@context'        => 'https://schema.org',
  		'@type'           => 'BreadcrumbList',
  		'itemListElement' => $json_items,
  	);

  	echo '<script type="application/ld+json">' . wp_json_encode( $json_ld ) . '</script>' . "\n";
  }
  ```

  **Rules for T006**:
  - Opening `<?php` on line 1 with **no closing** `?>` at end of file.
  - All five functions MUST be present — do not omit any.
  - Use **tabs** for indentation throughout.
  - `egyptian_limestones_get_svg_icon()` uses a `switch` statement — do NOT use if/elseif chains. The `default` case MUST return `''`.
  - Each SVG tag MUST include `aria-hidden="true"` and `focusable="false"` attributes.
  - In `posted_on()` and `posted_by()`, the `printf()` outputs HTML inside the translated string. The `// phpcs:ignore` comment suppresses the PHPCS escaping warning that would otherwise fire because the translated string itself contains HTML (the `<time>` and `<a>` tags). Include these ignore comments exactly as shown — they are not optional.
  - In `entry_footer()`, `get_the_category_list()` and `get_the_tag_list()` already return escaped HTML (WordPress core functions). The `// phpcs:ignore` comment is required for the same reason.
  - In `breadcrumbs()`, the `$items` array uses associative keys `label`, `url`, `is_current`.
  - The JSON-LD block uses `wp_json_encode()` (WordPress wrapper for `json_encode`) — do NOT use `json_encode()` directly.
  - The current item in JSON-LD MUST omit the `'item'` key (per schema.org spec) — the condition `! $item['is_current'] && $item['url']` handles this.
  - File ends with the closing `}` of `egyptian_limestones_breadcrumbs()` followed by a single newline — no closing `?>`.

**Checkpoint (US4)**: Run `php -l inc/helpers.php`. Temporarily add `<?php egyptian_limestones_posted_on(); ?>` and `<?php echo egyptian_limestones_get_svg_icon('arrow-right'); ?>` to `index.php`, load the front page — no fatal errors, date output and SVG must appear.

---

## Final Phase: Polish & Cross-Cutting Concerns

**Purpose**: Syntax validation across all four files and a clean commit.

- [X] T007 [P] Run PHP syntax check on `inc/setup.php`: execute `php -l inc/setup.php`; output must be `No syntax errors detected in inc/setup.php`
- [X] T008 [P] Run PHP syntax check on `inc/enqueue.php`: execute `php -l inc/enqueue.php`; output must be `No syntax errors detected in inc/enqueue.php`
- [X] T009 [P] Run PHP syntax check on `inc/customizer.php`: execute `php -l inc/customizer.php`; output must be `No syntax errors detected in inc/customizer.php`
- [X] T010 [P] Run PHP syntax check on `inc/helpers.php`: execute `php -l inc/helpers.php`; output must be `No syntax errors detected in inc/helpers.php`
- [X] T011 Verify all four files end with a trailing newline: run `python3 -c "import sys; files=['inc/setup.php','inc/enqueue.php','inc/customizer.php','inc/helpers.php']; [print(f, 'OK' if open(f,'rb').read().endswith(b'\n') else 'MISSING NEWLINE') for f in files]"`; all must show `OK`; if any show `MISSING NEWLINE`, append a newline to that file
- [X] T012 Stage and commit all four files: run `git add inc/setup.php inc/enqueue.php inc/customizer.php inc/helpers.php` then `git commit -m "feat: Phase 2 – theme setup and configuration"`

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies — start immediately
- **No Foundational phase** — all four `inc/` files are independently implementable
- **US1 (Phase 3)**: No dependencies on other user stories; requires only Phase 1 complete
- **US2 (Phase 4)**: No dependencies on US1; can start in parallel with US1
- **US3 (Phase 5)**: No dependencies on US1 or US2; can start in parallel
- **US4 (Phase 6)**: No dependencies on US1, US2, or US3; can start in parallel
- **Polish (Final Phase)**: Depends on all four user story phases being complete

### User Story Dependencies

All four user stories are **fully independent** — they write to different files:
- US1 → `inc/setup.php`
- US2 → `inc/enqueue.php`
- US3 → `inc/customizer.php`
- US4 → `inc/helpers.php`

### Within Each User Story

Each story is a single-task implementation (one file). No internal ordering needed.

---

## Parallel Example: All Four Files

```
# After Phase 1 (T001–T002), all four story tasks can run simultaneously:
T003: Create inc/setup.php        (US1)
T004: Create inc/enqueue.php      (US2)
T005: Create inc/customizer.php   (US3)
T006: Create inc/helpers.php      (US4)

# After all four are written, syntax checks run in parallel:
T007: php -l inc/setup.php
T008: php -l inc/enqueue.php
T009: php -l inc/customizer.php
T010: php -l inc/helpers.php
```

---

## Implementation Strategy

### MVP First (User Story 1 Only)

1. T001–T002 — verify context
2. T003 — create `inc/setup.php`
3. T007 — syntax check
4. **STOP and VALIDATE**: Activate theme; confirm 3 menu locations, logo upload, featured image box
5. MVP delivered: theme is fully configured in WordPress

### Full Delivery (All Stories)

1. T001–T002 — setup
2. T003–T006 — create all four files (can be parallel)
3. T007–T010 — syntax checks (parallel)
4. T011 — trailing newline check
5. T012 — commit

---

## Notes

- All file paths are relative to the WordPress theme root
- Use **tabs** (not spaces) for PHP indentation — WordPress Coding Standards
- Do NOT add a closing `?>` tag to any PHP file
- The `$args` array form of `wp_enqueue_script()` for `defer` requires **WordPress 6.0+** — do not use the old boolean fifth argument
- Google Fonts version argument MUST be `false` to avoid appending `?ver=` to the external URL; all local assets MUST use `EGYPTIAN_LIMESTONES_VERSION`
- The `// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped` comments in `helpers.php` are **required** — without them, static analysis tools will flag the `printf()` calls even though the HTML in those strings is developer-authored and safe
- `[P]` = different files, no shared dependencies — safe to run simultaneously
- Commit once at T012 — not after every individual file
