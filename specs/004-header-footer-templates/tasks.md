# Tasks: Header & Footer Templates

**Input**: Design documents from `/specs/004-header-footer-templates/`
**Prerequisites**: plan.md ✓, spec.md ✓, research.md ✓, data-model.md ✓

**Organization**: Tasks are grouped by user story. Each task provides the **complete file content** to write — no partial edits, no guessing where to insert code. Replace the entire file with the exact content shown.

**Critical rules for implementation**:
- Use **tabs** (not spaces) for all indentation — WordPress Coding Standards require tabs
- NO closing `?>` at the end of any PHP file
- All dynamic values MUST be escaped at point of output
- Every file MUST end with a trailing newline character after the last line
- `echo egyptian_limestones_get_svg_icon(...)` always needs `// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped` on the same line

---

## Phase 1: Setup

**Purpose**: Create both template file stubs with PHPDoc headers. Both files are independent — create them in parallel.

- [X] T001 [P] Create `header.php` at theme root with PHPDoc file header comment only

  Write EXACTLY this content to `/header.php` (theme root, same level as functions.php):

  ```php
  <?php
  /**
   * Header Template
   *
   * Outputs the opening HTML document structure, WordPress head and body
   * hooks, skip-to-content link, and the site header with top bar
   * (contact info, social placeholders), site branding (custom logo or
   * site title fallback), primary desktop navigation, mobile hamburger
   * toggle button, and mobile navigation container.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */
  ```

  ⚠️ File ends with a blank line after the closing `*/`. No closing `?>`.

- [X] T002 [P] Create `footer.php` at theme root with PHPDoc file header comment only

  Write EXACTLY this content to `/footer.php` (theme root, same level as functions.php):

  ```php
  <?php
  /**
   * Footer Template
   *
   * Outputs the site footer with four widget columns (About/Logo, Quick
   * Links, Products, Contact Info), a bottom copyright bar, a back-to-top
   * button, the WordPress footer hook, and the closing </body></html> tags.
   * Loaded automatically by get_footer() in every page template.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */
  ```

  ⚠️ File ends with a blank line after the closing `*/`. No closing `?>`.

---

## Phase 2: Foundational

**Purpose**: No separate foundational phase required — the document structure (US1) IS the foundation. Proceed directly to Phase 3.

---

## Phase 3: User Story 1 — Valid HTML Document Structure (Priority: P1) 🎯 MVP

**Goal**: Every page returns a valid HTML5 document with all WordPress hooks firing in the correct positions. Skip-to-content link is present as the first focusable element.

**Independent Test**: Load any WordPress page → View Source → Verify:
1. Document starts with `<!DOCTYPE html>`
2. `<html lang="en">` (or site language) is present
3. `<meta charset="UTF-8">` and viewport meta are in `<head>`
4. `wp_head()` output (styles, scripts) appears before `</head>`
5. `<body class="...">` has WordPress body classes
6. Skip-to-content link `<a class="skip-link" href="#main-content">` is first in `<body>`
7. `</body>` and `</html>` close the document
8. `wp_footer()` output (scripts) appears before `</body>`
9. Zero PHP errors or warnings in WordPress debug log

Both T003 and T004 are independent (different files) — create them in parallel.

- [X] T003 [P] [US1] Write HTML document structure skeleton to `header.php`

  Replace the entire content of `/header.php` with EXACTLY this:

  ```php
  <?php
  /**
   * Header Template
   *
   * Outputs the opening HTML document structure, WordPress head and body
   * hooks, skip-to-content link, and the site header with top bar
   * (contact info, social placeholders), site branding (custom logo or
   * site title fallback), primary desktop navigation, mobile hamburger
   * toggle button, and mobile navigation container.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */
  ?><!DOCTYPE html>
  <html <?php language_attributes(); ?>>
  <head>
  	<meta charset="UTF-8">
  	<meta name="viewport" content="width=device-width, initial-scale=1">
  	<?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <a class="skip-link screen-reader-text" href="#main-content">
  	<?php echo esc_html__( 'Skip to content', 'egyptian-limestones' ); ?>
  </a>

  <header class="site-header" id="masthead">

  </header><!-- .site-header -->
  ```

  **Critical notes**:
  - `?><!DOCTYPE html>` — the closing `?>` and `<!DOCTYPE` MUST be on the same line with no space between them. This prevents a blank line being output before `<!DOCTYPE`.
  - `wp_body_open()` — bare call, no `function_exists()` guard needed (WP 6.0+ minimum).
  - `language_attributes()` — no arguments; WordPress populates `lang` and `dir` automatically.
  - `body_class()` — no arguments; WordPress generates all body classes automatically.
  - File ends with a trailing newline after the last line.

- [X] T004 [P] [US1] Write HTML document closer skeleton to `footer.php`

  Replace the entire content of `/footer.php` with EXACTLY this:

  ```php
  <?php
  /**
   * Footer Template
   *
   * Outputs the site footer with four widget columns (About/Logo, Quick
   * Links, Products, Contact Info), a bottom copyright bar, a back-to-top
   * button, the WordPress footer hook, and the closing </body></html> tags.
   * Loaded automatically by get_footer() in every page template.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */
  ?>
  <footer class="site-footer" id="colophon">

  </footer><!-- .site-footer -->

  <?php wp_footer(); ?>
  </body>
  </html>
  ```

  **Critical notes**:
  - `wp_footer()` MUST appear immediately before `</body>` — this is what loads all `wp_enqueue_script()` footer scripts and fires any registered `wp_footer` hooks.
  - The `?>` before `</body>` is NOT a "trailing PHP close tag" — it is a mid-file close that switches from PHP mode (for `wp_footer()`) back to HTML mode. WordPress Coding Standards only prohibit trailing close tags at the end of purely-PHP files.
  - File ends with a trailing newline after `</html>`.

**Checkpoint US1**: At this point, load any WordPress page. View Source. The document MUST have valid DOCTYPE, head, body with classes, wp_head output, skip-to-content link, site header wrapper, site footer wrapper, wp_footer output, and closing tags. Zero PHP errors.

---

## Phase 4: User Story 2 — Site Branding and Desktop Navigation (Priority: P2)

**Goal**: The header shows a top bar with Customizer-driven contact details (phone and email), social placeholder links, site logo or site title/tagline fallback, and the primary navigation menu.

**Independent Test**: After saving phone and email in WordPress Admin → Appearance → Customize → Theme Options:
1. `.header-top-bar` is visible with phone and email links rendered
2. Custom logo appears when set; site title + tagline appear when no logo is set
3. On the front page, site title is wrapped in `<h1>`; on inner pages it is wrapped in `<p>`
4. Primary nav renders when a menu is assigned to "Primary Menu" location
5. When no menu is assigned to "Primary Menu", NO empty `<nav>` or `<ul>` is output

- [X] T005 [US2] Replace `header.php` with complete content including top bar, site branding, and primary navigation

  Replace the entire content of `/header.php` with EXACTLY this:

  ```php
  <?php
  /**
   * Header Template
   *
   * Outputs the opening HTML document structure, WordPress head and body
   * hooks, skip-to-content link, and the site header with top bar
   * (contact info, social placeholders), site branding (custom logo or
   * site title fallback), primary desktop navigation, mobile hamburger
   * toggle button, and mobile navigation container.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */

  $contact_phone = get_theme_mod( 'contact_phone', '' );
  $contact_email = get_theme_mod( 'contact_email', 'info@egyptianlimestones.com' );
  ?><!DOCTYPE html>
  <html <?php language_attributes(); ?>>
  <head>
  	<meta charset="UTF-8">
  	<meta name="viewport" content="width=device-width, initial-scale=1">
  	<?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <a class="skip-link screen-reader-text" href="#main-content">
  	<?php echo esc_html__( 'Skip to content', 'egyptian-limestones' ); ?>
  </a>

  <header class="site-header" id="masthead">

  	<div class="header-top-bar">
  		<div class="container">
  			<div class="header-top-bar__contact">
  				<?php if ( $contact_phone ) : ?>
  					<a href="<?php echo esc_url( 'tel:' . $contact_phone ); ?>" class="header-top-bar__phone">
  						<?php echo egyptian_limestones_get_svg_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  						<?php echo esc_html( $contact_phone ); ?>
  					</a>
  				<?php endif; ?>
  				<?php if ( $contact_email ) : ?>
  					<a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>" class="header-top-bar__email">
  						<?php echo egyptian_limestones_get_svg_icon( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  						<?php echo esc_html( $contact_email ); ?>
  					</a>
  				<?php endif; ?>
  			</div><!-- .header-top-bar__contact -->

  			<div class="header-top-bar__social">
  				<a href="#" class="social-link" aria-label="<?php echo esc_attr__( 'Facebook', 'egyptian-limestones' ); ?>">
  					<span aria-hidden="true">f</span>
  				</a>
  				<a href="#" class="social-link" aria-label="<?php echo esc_attr__( 'Instagram', 'egyptian-limestones' ); ?>">
  					<span aria-hidden="true">ig</span>
  				</a>
  				<a href="#" class="social-link" aria-label="<?php echo esc_attr__( 'LinkedIn', 'egyptian-limestones' ); ?>">
  					<span aria-hidden="true">in</span>
  				</a>
  			</div><!-- .header-top-bar__social -->
  		</div><!-- .container -->
  	</div><!-- .header-top-bar -->

  	<div class="header-main">
  		<div class="container">

  			<div class="site-branding">
  				<?php if ( has_custom_logo() ) : ?>
  					<?php the_custom_logo(); ?>
  				<?php else : ?>
  					<?php if ( is_front_page() ) : ?>
  						<h1 class="site-title">
  							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
  								<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
  							</a>
  						</h1>
  					<?php else : ?>
  						<p class="site-title">
  							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
  								<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
  							</a>
  						</p>
  					<?php endif; ?>
  					<?php
  					$description = get_bloginfo( 'description' );
  					if ( $description ) :
  					?>
  						<p class="site-description"><?php echo esc_html( $description ); ?></p>
  					<?php endif; ?>
  				<?php endif; ?>
  			</div><!-- .site-branding -->

  			<nav class="main-navigation" aria-label="<?php echo esc_attr__( 'Primary Navigation', 'egyptian-limestones' ); ?>">
  				<?php
  				wp_nav_menu(
  					array(
  						'theme_location'  => 'primary',
  						'container'       => 'div',
  						'container_class' => 'nav-menu-wrapper',
  						'menu_class'      => 'nav-menu',
  						'fallback_cb'     => false,
  					)
  				);
  				?>
  			</nav><!-- .main-navigation -->

  		</div><!-- .container -->
  	</div><!-- .header-main -->

  </header><!-- .site-header -->
  ```

  **Critical notes**:
  - `get_theme_mod( 'contact_phone', '' )` — second argument is the default; empty string means the `if ( $contact_phone )` guard omits the element entirely when the field is blank.
  - `esc_url( 'tel:' . $contact_phone )` — WordPress's `esc_url()` allows the `tel:` scheme and sanitises the value.
  - `esc_url( 'mailto:' . $contact_email )` — same pattern for `mailto:` scheme.
  - `egyptian_limestones_get_svg_icon( 'phone' )` returns developer-authored SVG markup (not user input), so the `// phpcs:ignore` suppression is correct and intentional.
  - `has_custom_logo()` / `the_custom_logo()` — these are the correct WordPress custom logo API functions. `the_custom_logo()` outputs a fully escaped `<a><img></a>` structure.
  - `is_front_page()` — returns true on the static front page OR the blog posts index when set as the front page. Use this (not `is_home()`) for the heading-level decision.
  - `get_bloginfo( 'name' )` returns the site title. `get_bloginfo( 'description' )` returns the tagline. Both are escaped with `esc_html()` at point of output.
  - `wp_nav_menu()` with `'fallback_cb' => false` — outputs NOTHING when no menu is assigned to the `primary` location. This prevents empty `<nav>` markup.
  - `'container' => 'div'` — WordPress wraps the `<ul>` in a `<div class="nav-menu-wrapper">`. The `<nav>` is the template's own element wrapping the whole thing. Do NOT set `container => 'nav'` — that would create nested nav elements.

**Checkpoint US2**: After this task, loading any page must show `.header-top-bar` (with contact links when values are set in Customizer), `.site-branding` (logo or site title), and `.main-navigation` (menu when assigned).

---

## Phase 5: User Story 3 — Mobile Navigation (Priority: P3)

**Goal**: A `.menu-toggle` button appears in the header with correct ARIA attributes. A `.mobile-nav-container` with `id="mobile-navigation"` is present in the DOM and outputs the mobile menu when one is assigned.

**Independent Test**: On any page:
1. Inspect the DOM for `<button class="menu-toggle" aria-controls="mobile-navigation" aria-expanded="false">`
2. Verify button contains three `<span class="menu-toggle__bar">` elements plus a `<span class="screen-reader-text">Open menu</span>`
3. Verify `<div class="mobile-nav-container" id="mobile-navigation">` exists immediately after `.header-main`
4. When a menu is assigned to the "Mobile Menu" location, menu items appear inside `.mobile-nav-container`

- [X] T006 [US3] Replace `header.php` with FINAL complete content adding mobile toggle and mobile nav container

  Replace the entire content of `/header.php` with EXACTLY this (this is the same as T005 with two additions: the `<button class="menu-toggle">` inside `.header-main` and the `<div class="mobile-nav-container">` after `.header-main`):

  ```php
  <?php
  /**
   * Header Template
   *
   * Outputs the opening HTML document structure, WordPress head and body
   * hooks, skip-to-content link, and the site header with top bar
   * (contact info, social placeholders), site branding (custom logo or
   * site title fallback), primary desktop navigation, mobile hamburger
   * toggle button, and mobile navigation container.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */

  $contact_phone = get_theme_mod( 'contact_phone', '' );
  $contact_email = get_theme_mod( 'contact_email', 'info@egyptianlimestones.com' );
  ?><!DOCTYPE html>
  <html <?php language_attributes(); ?>>
  <head>
  	<meta charset="UTF-8">
  	<meta name="viewport" content="width=device-width, initial-scale=1">
  	<?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <a class="skip-link screen-reader-text" href="#main-content">
  	<?php echo esc_html__( 'Skip to content', 'egyptian-limestones' ); ?>
  </a>

  <header class="site-header" id="masthead">

  	<div class="header-top-bar">
  		<div class="container">
  			<div class="header-top-bar__contact">
  				<?php if ( $contact_phone ) : ?>
  					<a href="<?php echo esc_url( 'tel:' . $contact_phone ); ?>" class="header-top-bar__phone">
  						<?php echo egyptian_limestones_get_svg_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  						<?php echo esc_html( $contact_phone ); ?>
  					</a>
  				<?php endif; ?>
  				<?php if ( $contact_email ) : ?>
  					<a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>" class="header-top-bar__email">
  						<?php echo egyptian_limestones_get_svg_icon( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  						<?php echo esc_html( $contact_email ); ?>
  					</a>
  				<?php endif; ?>
  			</div><!-- .header-top-bar__contact -->

  			<div class="header-top-bar__social">
  				<a href="#" class="social-link" aria-label="<?php echo esc_attr__( 'Facebook', 'egyptian-limestones' ); ?>">
  					<span aria-hidden="true">f</span>
  				</a>
  				<a href="#" class="social-link" aria-label="<?php echo esc_attr__( 'Instagram', 'egyptian-limestones' ); ?>">
  					<span aria-hidden="true">ig</span>
  				</a>
  				<a href="#" class="social-link" aria-label="<?php echo esc_attr__( 'LinkedIn', 'egyptian-limestones' ); ?>">
  					<span aria-hidden="true">in</span>
  				</a>
  			</div><!-- .header-top-bar__social -->
  		</div><!-- .container -->
  	</div><!-- .header-top-bar -->

  	<div class="header-main">
  		<div class="container">

  			<div class="site-branding">
  				<?php if ( has_custom_logo() ) : ?>
  					<?php the_custom_logo(); ?>
  				<?php else : ?>
  					<?php if ( is_front_page() ) : ?>
  						<h1 class="site-title">
  							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
  								<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
  							</a>
  						</h1>
  					<?php else : ?>
  						<p class="site-title">
  							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
  								<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
  							</a>
  						</p>
  					<?php endif; ?>
  					<?php
  					$description = get_bloginfo( 'description' );
  					if ( $description ) :
  					?>
  						<p class="site-description"><?php echo esc_html( $description ); ?></p>
  					<?php endif; ?>
  				<?php endif; ?>
  			</div><!-- .site-branding -->

  			<nav class="main-navigation" aria-label="<?php echo esc_attr__( 'Primary Navigation', 'egyptian-limestones' ); ?>">
  				<?php
  				wp_nav_menu(
  					array(
  						'theme_location'  => 'primary',
  						'container'       => 'div',
  						'container_class' => 'nav-menu-wrapper',
  						'menu_class'      => 'nav-menu',
  						'fallback_cb'     => false,
  					)
  				);
  				?>
  			</nav><!-- .main-navigation -->

  			<button class="menu-toggle" aria-controls="mobile-navigation" aria-expanded="false">
  				<span class="menu-toggle__bar"></span>
  				<span class="menu-toggle__bar"></span>
  				<span class="menu-toggle__bar"></span>
  				<span class="screen-reader-text"><?php echo esc_html__( 'Open menu', 'egyptian-limestones' ); ?></span>
  			</button><!-- .menu-toggle -->

  		</div><!-- .container -->
  	</div><!-- .header-main -->

  	<div class="mobile-nav-container" id="mobile-navigation">
  		<?php
  		wp_nav_menu(
  			array(
  				'theme_location' => 'mobile',
  				'container'      => false,
  				'menu_class'     => 'mobile-menu',
  				'fallback_cb'    => false,
  			)
  		);
  		?>
  	</div><!-- .mobile-nav-container -->

  </header><!-- .site-header -->
  ```

  **Critical notes**:
  - `aria-controls="mobile-navigation"` MUST match the `id="mobile-navigation"` on `.mobile-nav-container` exactly — this is the ARIA contract that connects the toggle button to its controlled element.
  - `aria-expanded="false"` sets the initial closed state. The Phase 5 JavaScript file (main.js) will toggle this between `"false"` and `"true"` — do NOT change this initial value.
  - Three `<span class="menu-toggle__bar">` elements are the visual hamburger bars. CSS (later phase) will style them as three horizontal lines.
  - `<span class="screen-reader-text">` — the class name `screen-reader-text` is a WordPress convention; CSS (later phase) will visually hide this text while keeping it accessible.
  - `'container' => false` on the mobile `wp_nav_menu()` call — no wrapper div is added; the `<ul>` is output directly inside `.mobile-nav-container`. This differs from the primary nav which uses `'container' => 'div'`.
  - `.mobile-nav-container` is OUTSIDE `.header-main` but INSIDE `<header class="site-header">`.

**Checkpoint US3**: Inspect the rendered DOM. `<button class="menu-toggle" aria-controls="mobile-navigation" aria-expanded="false">` must be present with its three bar spans and screen-reader-text. `<div class="mobile-nav-container" id="mobile-navigation">` must immediately follow `.header-main` and be inside `<header>`.

---

## Phase 6: User Story 4 — Footer with Contact, Links, and Copyright (Priority: P4)

**Goal**: The footer shows four columns (About/Logo, Quick Links, Products, Contact Info), a bottom bar with dynamic copyright year and optional footer menu, and a back-to-top button.

**Independent Test**: On any page, scroll to the footer:
1. `.footer-widgets` contains exactly four `.footer-col` elements
2. Column 4 shows phone, email, and address from Customizer — only when those values are non-empty
3. `.footer-bottom__copyright` shows the current year (e.g., "2026") — verify by viewing source
4. Back-to-top button `<a class="back-to-top" href="#main-content">` is present in the DOM
5. Zero PHP errors in WordPress debug log

T007 is [P] relative to T005/T006 because `footer.php` is entirely independent of `header.php` development.

- [X] T007 [P] [US4] Replace `footer.php` with FINAL complete content including all footer sections

  Replace the entire content of `/footer.php` with EXACTLY this:

  ```php
  <?php
  /**
   * Footer Template
   *
   * Outputs the site footer with four widget columns (About/Logo, Quick
   * Links, Products, Contact Info), a bottom copyright bar, a back-to-top
   * button, the WordPress footer hook, and the closing </body></html> tags.
   * Loaded automatically by get_footer() in every page template.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */

  $contact_phone   = get_theme_mod( 'contact_phone', '' );
  $contact_email   = get_theme_mod( 'contact_email', 'info@egyptianlimestones.com' );
  $contact_address = get_theme_mod( 'contact_address', '' );
  $footer_text     = get_theme_mod( 'footer_text', '' );
  ?>

  <footer class="site-footer" id="colophon">

  	<div class="footer-widgets">
  		<div class="container">

  			<div class="footer-col">
  				<div class="footer-col__branding">
  					<?php if ( has_custom_logo() ) : ?>
  						<?php the_custom_logo(); ?>
  					<?php else : ?>
  						<p class="footer-col__site-name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
  					<?php endif; ?>
  					<p class="footer-col__description">
  						<?php echo esc_html__( 'Premium Egyptian limestone supplier and exporter. Direct from the quarries of Egypt to your project.', 'egyptian-limestones' ); ?>
  					</p>
  				</div><!-- .footer-col__branding -->
  			</div><!-- .footer-col (About) -->

  			<div class="footer-col">
  				<h3 class="footer-col__title"><?php echo esc_html__( 'Quick Links', 'egyptian-limestones' ); ?></h3>
  				<?php
  				wp_nav_menu(
  					array(
  						'theme_location' => 'footer',
  						'container'      => false,
  						'menu_class'     => 'footer-nav-list',
  						'menu_id'        => 'footer-col-menu',
  						'fallback_cb'    => false,
  					)
  				);
  				?>
  			</div><!-- .footer-col (Quick Links) -->

  			<div class="footer-col">
  				<h3 class="footer-col__title"><?php echo esc_html__( 'Products', 'egyptian-limestones' ); ?></h3>
  				<ul class="footer-nav-list">
  					<li>
  						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
  							<?php echo esc_html__( 'Limestone Tiles', 'egyptian-limestones' ); ?>
  						</a>
  					</li>
  					<li>
  						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
  							<?php echo esc_html__( 'Limestone Paving', 'egyptian-limestones' ); ?>
  						</a>
  					</li>
  					<li>
  						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
  							<?php echo esc_html__( 'Limestone Blocks', 'egyptian-limestones' ); ?>
  						</a>
  					</li>
  					<li>
  						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
  							<?php echo esc_html__( 'Limestone Slabs', 'egyptian-limestones' ); ?>
  						</a>
  					</li>
  				</ul>
  			</div><!-- .footer-col (Products) -->

  			<div class="footer-col">
  				<h3 class="footer-col__title"><?php echo esc_html__( 'Contact Info', 'egyptian-limestones' ); ?></h3>
  				<ul class="footer-contact-list">
  					<?php if ( $contact_phone ) : ?>
  						<li class="footer-contact-list__item">
  							<?php echo egyptian_limestones_get_svg_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  							<a href="<?php echo esc_url( 'tel:' . $contact_phone ); ?>">
  								<?php echo esc_html( $contact_phone ); ?>
  							</a>
  						</li>
  					<?php endif; ?>
  					<?php if ( $contact_email ) : ?>
  						<li class="footer-contact-list__item">
  							<?php echo egyptian_limestones_get_svg_icon( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  							<a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>">
  								<?php echo esc_html( $contact_email ); ?>
  							</a>
  						</li>
  					<?php endif; ?>
  					<?php if ( $contact_address ) : ?>
  						<li class="footer-contact-list__item">
  							<?php echo egyptian_limestones_get_svg_icon( 'location' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  							<?php echo esc_html( $contact_address ); ?>
  						</li>
  					<?php endif; ?>
  				</ul>
  			</div><!-- .footer-col (Contact Info) -->

  		</div><!-- .container -->
  	</div><!-- .footer-widgets -->

  	<div class="footer-bottom">
  		<div class="container">
  			<p class="footer-bottom__copyright">
  				<?php
  				if ( $footer_text ) {
  					echo esc_html( $footer_text ) . ' ';
  				}
  				echo esc_html(
  					sprintf(
  						/* translators: 1: current year, 2: site name */
  						__( 'Copyright %1$s %2$s. All rights reserved.', 'egyptian-limestones' ),
  						gmdate( 'Y' ),
  						get_bloginfo( 'name' )
  					)
  				);
  				?>
  			</p><!-- .footer-bottom__copyright -->

  			<nav class="footer-bottom__nav" aria-label="<?php echo esc_attr__( 'Footer Navigation', 'egyptian-limestones' ); ?>">
  				<?php
  				wp_nav_menu(
  					array(
  						'theme_location' => 'footer',
  						'container'      => false,
  						'menu_class'     => 'footer-bottom-nav-list',
  						'menu_id'        => 'footer-bottom-menu',
  						'fallback_cb'    => false,
  					)
  				);
  				?>
  			</nav><!-- .footer-bottom__nav -->
  		</div><!-- .container -->
  	</div><!-- .footer-bottom -->

  	<a class="back-to-top" href="#main-content" aria-label="<?php echo esc_attr__( 'Back to top', 'egyptian-limestones' ); ?>">
  		<?php echo egyptian_limestones_get_svg_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  	</a><!-- .back-to-top -->

  </footer><!-- .site-footer -->

  <?php wp_footer(); ?>
  </body>
  </html>
  ```

  **Critical notes**:
  - `gmdate( 'Y' )` — use `gmdate()`, NOT `date()`. WordPress PHPCS standards flag `date()` as timezone-unsafe; `gmdate()` uses UTC and avoids server timezone edge cases.
  - Copyright output: if `$footer_text` is set, it is output first (e.g., "© Egyptian Limestones"), followed by a space, then the auto-generated copyright string. If `$footer_text` is empty, only the auto-generated string shows. The auto-generated string uses `esc_html( sprintf( __(...), ...) )` — `esc_html()` wraps the entire `sprintf()` result, which is the correct PHPCS-safe escaping pattern for translated strings with dynamic values.
  - The `footer` menu location is used TWICE: once in column 2 (Quick Links) and once in `.footer-bottom__nav`. They use different `menu_id` values (`footer-col-menu` and `footer-bottom-menu`) to prevent duplicate HTML IDs on the page.
  - Products column links use `home_url('/')` as placeholder `href` values — these will be replaced with actual category archive URLs when the Custom Post Types phase is complete.
  - `arrow-right` SVG is used for the back-to-top button. CSS (later phase) will rotate this icon 90 degrees counter-clockwise to point upward.
  - `wp_footer()` MUST appear immediately before `</body>` — do not move it.
  - File ends with a trailing newline after `</html>`.

**Checkpoint US4**: View any page source. Verify `.footer-widgets` has four `.footer-col` divs. Verify `.footer-bottom__copyright` contains the current year. Verify `.back-to-top` anchor is present. Check WordPress debug log for zero PHP errors.

---

## Phase 7: Polish & Cross-Cutting Concerns

- [X] T008 [P] Verify PHPCS compliance for both `header.php` and `footer.php` at theme root

  Run this command from the theme root to check both files:

  ```bash
  phpcs --standard=WordPress header.php footer.php
  ```

  **Expected result**: Zero errors, zero warnings.

  **Common issues to fix if PHPCS reports errors**:
  - "Output not escaped" — ensure every `echo` of a dynamic value uses `esc_html()`, `esc_attr()`, or `esc_url()`; ensure every SVG echo has `// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped`
  - "Use gmdate() instead of date()" — replace any `date()` calls with `gmdate()`
  - "Tabs not spaces" — indentation must use tab characters, not spaces
  - "Missing translator comment" — every `sprintf( __(...), $dynamic_value )` call needs a `/* translators: */` comment immediately before it

---

## Dependencies & Execution Order

### Phase Dependencies

- **Phase 1 (Setup)**: No dependencies — T001 and T002 can start immediately, in parallel.
- **Phase 3 (US1)**: Depends on Phase 1 completion. T003 and T004 can run in parallel (independent files).
- **Phase 4 (US2)**: T005 depends on T003 (`header.php` skeleton must exist first).
- **Phase 5 (US3)**: T006 depends on T005 (`header.php` with US2 content must exist first).
- **Phase 6 (US4)**: T007 depends on T004 (`footer.php` skeleton must exist first). T007 can run in parallel with T005 and T006 — different file.
- **Phase 7 (Polish)**: T008 depends on T006 and T007 both being complete.

### User Story Dependencies

- **US1 (P1)**: Independent — can implement after Phase 1 stubs
- **US2 (P2)**: Depends on US1 (header.php skeleton)
- **US3 (P3)**: Depends on US2 (header.php with top bar + branding + nav)
- **US4 (P4)**: Depends on US1 footer.php skeleton only — fully independent of US2/US3

### Within Each User Story

- Each task writes the COMPLETE file content. No partial edits.
- When a task says "Replace entire content of file X with EXACTLY this:" — overwrite the whole file.
- Use tabs for all indentation throughout.

### Parallel Opportunities

```
T001 ──────┬──── T003 ──── T005 ──── T006 ──┬──── T008
            │                                │
T002 ──────┴──── T004 ──────────────── T007 ─┘
```

- T001 ∥ T002 (Phase 1 stubs, different files)
- T003 ∥ T004 (US1 skeletons, different files)
- T007 ∥ T005/T006 (footer.php independent of header.php development)

---

## Parallel Example: US1

```
Task A: "Write HTML document structure skeleton to header.php (T003)"
Task B: "Write HTML document closer skeleton to footer.php (T004)"
→ Both tasks operate on different files — run simultaneously
```

## Parallel Example: US4 alongside US2/US3

```
Task A (US2): "Replace header.php with complete content (T005)"
Task B (US4): "Replace footer.php with final footer content (T007)"
→ T007 can start as soon as T004 is done — completely independent of T005/T006
```

---

## Implementation Strategy

### MVP First (US1 Only — T001 → T004)

1. Complete T001 + T002 in parallel (stubs)
2. Complete T003 + T004 in parallel (document structure)
3. **STOP and VALIDATE**: Load any WordPress page. View Source. Confirm valid HTML5 document, wp_head, wp_footer, skip-to-content link — zero PHP errors.
4. This is the minimum viable template pair. Every subsequent story adds content within the existing structure.

### Incremental Delivery

1. T001 + T002 → stubs ready (30 seconds)
2. T003 + T004 → valid document structure (US1 validated)
3. T005 → header with branding + nav (US2 validated)
4. T006 → header with mobile toggle (US3 validated) — footer.php unchanged
5. T007 → footer with all content (US4 validated) — can run in parallel with T005/T006
6. T008 → PHPCS clean (Polish validated)

---

## Notes

- [P] = task operates on a different file than concurrent tasks; no shared dependencies
- Each task description includes the COMPLETE file content — never partially edit a file; always overwrite in full
- The `// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped` comment is REQUIRED on every line that echoes `egyptian_limestones_get_svg_icon()` — the function returns developer-authored SVG (not user input) so the suppression is correct
- All four `get_theme_mod()` keys (`contact_phone`, `contact_email`, `contact_address`, `footer_text`) were registered in Phase 2 — they are read-only here
- All three nav menu locations (`primary`, `mobile`, `footer`) were registered in Phase 2 — they are consumed here
- `egyptian_limestones_get_svg_icon()` was registered in Phase 2 `inc/helpers.php` — it is called here without re-declaration
- Product links in footer column 3 use `home_url('/')` as placeholder URLs — update to actual category archives in the CPT phase
