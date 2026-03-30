# Research: Header & Footer Templates

**Branch**: `004-header-footer-templates` | **Date**: 2026-03-30

---

## Decision 1: `wp_body_open()` — bare call, no compatibility shim

**Decision**: Call `wp_body_open()` directly with no `function_exists()` guard.
**Rationale**: `wp_body_open()` was introduced in WordPress 5.2 (May 2019). The project targets WordPress 6.0+, making the function always available. A `function_exists()` shim would add noise for a version that is years past EOL.
**Alternatives considered**: Wrapping in `if ( function_exists( 'wp_body_open' ) )` — rejected because WordPress 6.0+ minimum makes it unnecessary per PHP 8.0+/WP 6.0+ project constraint.

---

## Decision 2: `language_attributes()` and `body_class()` — standard WordPress calls, no extra arguments

**Decision**: Use `language_attributes()` (no arguments) for the `<html>` tag and `body_class()` (no arguments) for the `<body>` tag.
**Rationale**: Both functions are WordPress core helpers that automatically populate `lang`, `dir`, and a rich set of conditional body classes. No extra class injection is needed at this phase.
**Alternatives considered**: Hard-coding `lang="en"` — rejected; violates the translation-ready principle and breaks RTL support.

---

## Decision 3: Custom logo — `the_custom_logo()` with `has_custom_logo()` conditional

**Decision**: Use `if ( has_custom_logo() ) { the_custom_logo(); }` for logo output; fall through to site title + tagline when false.
**Rationale**: `the_custom_logo()` outputs a fully escaped, accessibility-ready `<a>` wrapping `<img>`. `has_custom_logo()` is the correct WordPress API for the conditional check. Direct `get_custom_logo()` echo is functionally equivalent but adds no benefit here.
**Alternatives considered**: `get_custom_logo()` — would require `echo wp_kses_post()` wrapper; `the_custom_logo()` is cleaner.

---

## Decision 4: Site title heading level — `<h1>` on front page, `<p>` on all other pages

**Decision**: Use `is_front_page()` to output `<h1>` on the front page and `<p>` on all other pages. Both wrap a `<a href="<?php echo esc_url( home_url( '/' ) ); ?>">` link.
**Rationale**: WCAG 2.1 and SEO best practice — each page should have exactly one `<h1>`. On the front page the site title is the primary heading. On inner pages the primary `<h1>` is the page/post title in `<main>`.
**Alternatives considered**: Always `<h1>` — violates heading hierarchy on inner pages. Always `<p>` — loses semantic value on the front page.

---

## Decision 5: `wp_nav_menu()` arguments — `fallback_cb => false` everywhere

**Decision**: All three `wp_nav_menu()` calls (primary, mobile, footer) use `'fallback_cb' => false`.
**Rationale**: The default `fallback_cb` is `wp_page_menu`, which would output a page list when no menu is assigned. This produces unexpected markup and clutters the page. With `false`, nothing is output when no menu is assigned — which is the correct behaviour for a theme under construction (no menus assigned until the admin configures them).
**Alternatives considered**: `wp_page_menu` fallback — rejected because it renders confusing UI when menus haven't been set up; a blank output is preferable.

---

## Decision 6: Primary nav `wp_nav_menu()` container — `'div'` with explicit classes

**Decision**: `'container' => 'div'`, `'container_class' => 'nav-menu-wrapper'`, `'menu_class' => 'nav-menu'`.
**Rationale**: A `<div>` container allows CSS targeting of `.nav-menu-wrapper` for layout (flex, positioning). The `<nav>` element is the outer element managed by the template, not WordPress, so `container` is `div` (not `nav`). Using a class on both container and menu enables BEM-compliant CSS without relying on WordPress-generated IDs.
**Alternatives considered**: `'container' => false` — would place `<ul>` directly inside `<nav>`, losing the layout hook. `'container' => 'nav'` — would create nested `<nav>` elements (outer from template + inner from WordPress), invalid HTML.

---

## Decision 7: Mobile nav container — `id="mobile-navigation"` paired with `aria-controls`

**Decision**: The `.mobile-nav-container` div carries `id="mobile-navigation"`. The `.menu-toggle` button carries `aria-controls="mobile-navigation"` and `aria-expanded="false"`.
**Rationale**: `aria-controls` requires the `id` of the controlled element to be valid. `aria-expanded` must be toggled between `"true"` and `"false"` by JavaScript when the menu opens/closes — the HTML sets the closed initial state. This is the ARIA authoring practices pattern for a disclosure widget.
**Alternatives considered**: No `id` — would make `aria-controls` point to nothing, invalidating the accessibility contract. Managing state via CSS class only — insufficient for screen readers.

---

## Decision 8: Copyright year — `gmdate('Y')` preferred over `date('Y')`

**Decision**: Use `gmdate( 'Y' )` for the copyright year in `footer.php`.
**Rationale**: WordPress runs in UTC internally; `gmdate()` uses UTC regardless of server timezone, avoiding edge cases where the server is in a timezone where the year differs from UTC at year boundaries. PHPCS (`WordPress.DateTime.RestrictedFunctions`) flags `date()` and recommends `gmdate()` or `wp_date()` in WordPress context.
**Alternatives considered**: `date('Y')` — flagged by PHPCS; server-timezone-dependent. `wp_date('Y')` — would apply the site's configured timezone (which is correct for display), but for a copyright year UTC is equally valid and avoids a `wp_date()` function call.

---

## Decision 9: SVG icon for back-to-top — `arrow-right` rotated in CSS

**Decision**: Use `egyptian_limestones_get_svg_icon( 'arrow-right' )` for the back-to-top button. The CSS rotation (`transform: rotate(-90deg)`) to point the arrow upward is applied in the assets phase.
**Rationale**: Phase 2 registered only 7 icons: menu, close, search, arrow-right, phone, email, location. There is no `arrow-up` icon. Adding a new icon to the registry is a Phase 2 concern. Using `arrow-right` rotated is the lightest path that keeps the template correct now.
**Alternatives considered**: Inline SVG `<path>` for an up arrow — violates the centralized icon registry pattern. Requesting a new icon for this phase — premature; CSS rotation achieves the same result.

---

## Decision 10: Contact fields in templates — conditional rendering with `get_theme_mod()`

**Decision**: Each Customizer field (`contact_phone`, `contact_email`, `contact_address`, `footer_text`) is fetched via `get_theme_mod( 'key', '' )` and checked with a non-empty guard before rendering. Fields with an empty value produce no HTML output.
**Rationale**: Matches the edge-case spec requirement that absent contact fields are omitted entirely rather than rendered blank. Using the empty-string default in `get_theme_mod()` makes the guard simple (`if ( $phone )`).
**Alternatives considered**: Always rendering container divs and letting CSS hide empty elements — produces invalid/confusing markup (empty `<a>` tags). Checking `get_option()` directly — bypasses Theme Mod caching layer; `get_theme_mod()` is the correct API.

---

## Decision 11: Social placeholder links — static `href="#"` with `aria-label`

**Decision**: Render three static `<a href="#" aria-label="[Platform]" class="social-link">` anchors for Facebook, Instagram, and LinkedIn. No SVG icons in this phase (no social icons in the Phase 2 registry).
**Rationale**: PLAN.md specifies "social media links placeholder" — static links satisfy the spec and keep the icon registry unchanged. `aria-label` on each anchor ensures accessibility despite no visible text.
**Alternatives considered**: Text labels instead of aria-label — clashes with the visual-icon intent. Deferring social links entirely — spec explicitly requires a placeholder; empty DOM is not compliant.
