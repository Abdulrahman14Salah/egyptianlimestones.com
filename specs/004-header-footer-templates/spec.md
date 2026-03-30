# Feature Specification: Header & Footer Templates

**Feature Branch**: `004-header-footer-templates`
**Created**: 2026-03-30
**Status**: Draft
**Input**: User description: "Read PLAN.md and create a specification for the phase 3: Foundation and Architecture page ONLY."

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Valid HTML Document Structure (Priority: P1)

A site visitor's browser requests any page on egyptianlimestones.com. The server must return a well-formed HTML5 document with all required WordPress integration hooks so that scripts, styles, and plugins can function correctly. `header.php` provides the opening document structure (DOCTYPE through `<body>`) and `footer.php` closes it (`</body></html>`), with `wp_head()` and `wp_footer()` in the correct positions.

**Why this priority**: Without a valid HTML5 structure and functioning WordPress hooks, no other feature (navigation, styles, scripts, plugins) can work. Every page on the site depends on this foundation.

**Independent Test**: Can be fully tested by loading any WordPress page, viewing page source, and verifying the HTML structure — delivers a fully valid, parseable page even before any other content is added.

**Acceptance Scenarios**:

1. **Given** any page is requested, **When** the browser parses the response, **Then** the document begins with `<!DOCTYPE html>`, contains a valid `<html lang="...">` tag, `<head>` with charset and viewport meta tags, and `wp_head()` output.
2. **Given** any page is requested, **When** the browser parses the response, **Then** `<body>` carries WordPress body classes via `body_class()`, `wp_body_open()` fires immediately after `<body>`, and `wp_footer()` fires immediately before `</body>`.
3. **Given** a keyboard-only user visits any page, **When** they press Tab as their first action, **Then** a "Skip to content" link becomes visible and navigates to `#main-content` when activated.

---

### User Story 2 - Site Branding and Desktop Navigation (Priority: P2)

A desktop visitor lands on any page of the site. They see the Egyptian Limestones logo (or site name as text fallback) in the header along with the primary navigation menu. The header also shows a top bar with contact details (phone and email from the Customizer) so the visitor can immediately reach the business.

**Why this priority**: Branding and primary navigation are the core wayfinding elements. A site visitor cannot explore the site without them. Contact details in the header address B2B buyers who need immediate access to the supplier's contact information.

**Independent Test**: Can be fully tested on any page by verifying the header renders with the site logo/title, a populated primary navigation (when a menu is assigned in the WordPress admin), and Customizer-driven contact info in the top bar.

**Acceptance Scenarios**:

1. **Given** a custom logo is uploaded via Customizer, **When** any page loads, **Then** the logo image is displayed inside `.site-branding` using the WordPress custom logo function.
2. **Given** no custom logo is uploaded, **When** any page loads, **Then** the site title and tagline are displayed as text fallback inside `.site-branding`.
3. **Given** the home page is displayed with no custom logo, **When** the site title renders, **Then** it is wrapped in an `<h1>` element; on all other pages it is wrapped in a `<p>` element.
4. **Given** a menu is assigned to the "Primary Menu" location, **When** a desktop visitor views the header, **Then** the menu items are rendered inside `.main-navigation` with correct links and no PHP errors.
5. **Given** no menu is assigned to "Primary Menu", **When** a desktop visitor views the header, **Then** no empty `<nav>` or broken HTML is output.
6. **Given** phone and email are saved in Theme Options, **When** any page loads, **Then** those values are displayed in `.header-top-bar` with proper escaping.

---

### User Story 3 - Mobile Navigation (Priority: P3)

A mobile visitor lands on any page. The primary navigation is hidden and replaced by a hamburger toggle button. Tapping the button reveals the mobile navigation menu. The toggle button carries correct accessibility attributes so screen reader users understand the control's purpose and current state.

**Why this priority**: Mobile traffic is significant for all sites. The mobile navigation enables exploration on small screens. It is independently testable on a narrow viewport without depending on footer content.

**Independent Test**: Can be fully tested by resizing the browser below 576px (or using a mobile device), verifying the toggle button is visible with correct ARIA attributes, and confirming the mobile nav container is present in the DOM with navigation links.

**Acceptance Scenarios**:

1. **Given** a visitor is on a mobile viewport, **When** the page loads, **Then** a `.menu-toggle` button is present in the header with `aria-controls="mobile-navigation"`, `aria-expanded="false"`, and a screen-reader-visible label.
2. **Given** the `.menu-toggle` button is present, **When** its state is toggled by JavaScript (Phase 5), **Then** the `aria-expanded` attribute correctly reflects the open/closed state — the HTML structure supports this without modification.
3. **Given** a menu is assigned to the "Mobile Menu" location, **When** the mobile nav container renders, **Then** all menu items from that location are output inside `.mobile-nav-container` with `id="mobile-navigation"`.

---

### User Story 4 - Footer with Contact, Links, and Copyright (Priority: P4)

A visitor scrolls to the bottom of any page. The footer displays a four-column layout: site logo/description, quick navigation links, product category links, and business contact details drawn from the Customizer. A copyright line with the current year and an optional footer menu anchor the bottom. A "back to top" button is present for long-page usability.

**Why this priority**: The footer reinforces brand trust and provides secondary navigation and contact options. It is independently testable without any dependency on the header's interactivity or mobile menu.

**Independent Test**: Can be fully tested by loading any page, scrolling to the footer, and verifying all four columns render with correct Customizer values, the footer menu (if assigned) appears, the copyright year is current, and the back-to-top button is present.

**Acceptance Scenarios**:

1. **Given** any page loads, **When** the visitor views the footer, **Then** `.footer-widgets` contains four `.footer-col` elements: About/Logo, Quick Links, Products, and Contact Info.
2. **Given** phone, email, and address are saved in Theme Options, **When** the footer renders, **Then** those values appear in the Contact Info column with the appropriate SVG icons and proper escaping.
3. **Given** footer text is saved in Theme Options, **When** the footer renders, **Then** the copyright line in `.footer-bottom` shows the saved text alongside the current four-digit calendar year.
4. **Given** a menu is assigned to the "Footer Menu" location, **When** the footer renders, **Then** those menu items appear in `.footer-bottom`.
5. **Given** any page loads, **When** the visitor views the footer, **Then** a `.back-to-top` button is present in the DOM linking to `#main-content`.

---

### Edge Cases

- What happens when no custom logo is set and the site title is also empty? WordPress always has a non-empty site title (defaults to "WordPress"); the fallback always renders.
- What happens when `contact_phone` is empty in the Customizer? The phone row must not render an empty anchor — absent contact fields are conditionally omitted.
- What happens when `contact_email` is empty? Same as phone — the email row is omitted, not rendered blank.
- What happens when no menu is assigned to "Primary Menu"? `wp_nav_menu()` with `fallback_cb => false` outputs nothing; no empty `<nav>` or `<ul>` is rendered.
- What happens when no menu is assigned to "Mobile Menu"? Same behavior — `.mobile-nav-container` renders as an empty container without broken markup.
- What happens when no menu is assigned to "Footer Menu"? No empty nav element is rendered in `.footer-bottom`.
- What happens when `footer_text` is empty in the Customizer? The copyright line still renders with the current year and the site name as a minimum default.

## Requirements *(mandatory)*

### Functional Requirements

**Document Structure**

- **FR-001**: `header.php` MUST output `<!DOCTYPE html>` as the first line of every page response.
- **FR-002**: `header.php` MUST output an `<html>` opening tag using `language_attributes()` for language and direction attributes.
- **FR-003**: `header.php` MUST include a `<meta charset="UTF-8">` and `<meta name="viewport" content="width=device-width, initial-scale=1">` inside `<head>`.
- **FR-004**: `header.php` MUST call `wp_head()` immediately before the closing `</head>` tag.
- **FR-005**: `header.php` MUST open the `<body>` tag using `body_class()`.
- **FR-006**: `header.php` MUST call `wp_body_open()` immediately after the opening `<body>` tag.
- **FR-007**: `header.php` MUST include a skip-to-content link (`<a class="skip-link" href="#main-content">`) as the first focusable element inside `<body>`, with translated link text.
- **FR-008**: `footer.php` MUST call `wp_footer()` immediately before the closing `</body>` tag.
- **FR-009**: `footer.php` MUST close the document with `</body>` and `</html>`.

**Header — Top Bar**

- **FR-010**: `header.php` MUST render a `<div class="header-top-bar">` section inside `<header class="site-header">`.
- **FR-011**: When `contact_phone` Customizer value is non-empty, `header.php` MUST render it as a `tel:` anchor with the phone SVG icon; when empty, the element MUST be omitted.
- **FR-012**: When `contact_email` Customizer value is non-empty, `header.php` MUST render it as a `mailto:` anchor with the email SVG icon; when empty, the element MUST be omitted.
- **FR-013**: `header.php` MUST include a social media links placeholder (static `href="#"` links for Facebook, Instagram, and LinkedIn) inside `.header-top-bar`.

**Header — Branding**

- **FR-014**: `header.php` MUST render a `<div class="site-branding">` element inside `<div class="header-main">`.
- **FR-015**: When a custom logo is configured, `header.php` MUST output it via `the_custom_logo()`.
- **FR-016**: When no custom logo is configured, `header.php` MUST output the site title as a link to `home_url('/')` — as `<h1>` on the front page and `<p>` on all other pages — and the site tagline as a `<p class="site-description">`.
- **FR-017**: The site title link and tagline MUST be escaped with `esc_url()` and `esc_html()` respectively.

**Header — Primary Navigation**

- **FR-018**: `header.php` MUST render a `<nav class="main-navigation">` element with a translated `aria-label` attribute inside `.header-main`.
- **FR-019**: The primary navigation MUST call `wp_nav_menu()` with the `primary` theme location, `container => 'div'`, `container_class => 'nav-menu-wrapper'`, `menu_class => 'nav-menu'`, and `fallback_cb => false`.

**Header — Mobile Toggle and Mobile Nav**

- **FR-020**: `header.php` MUST render a `<button class="menu-toggle">` inside `.header-main` with `aria-controls="mobile-navigation"` and `aria-expanded="false"`.
- **FR-021**: The `.menu-toggle` button MUST contain three `<span>` elements (hamburger bars) and a `<span class="screen-reader-text">` with translated "Open menu" label text.
- **FR-022**: `header.php` MUST render a `<div class="mobile-nav-container" id="mobile-navigation">` immediately after `.header-main` closes.
- **FR-023**: The mobile nav container MUST call `wp_nav_menu()` with the `mobile` theme location and `fallback_cb => false`.

**Footer — Widgets Area**

- **FR-024**: `footer.php` MUST render a `<div class="footer-widgets">` containing four `<div class="footer-col">` elements.
- **FR-025**: Footer column 1 MUST display the custom logo via `the_custom_logo()` when set, or the site title text when not set, followed by a static translated description paragraph.
- **FR-026**: Footer column 2 ("Quick Links") MUST call `wp_nav_menu()` with the `footer` theme location and `fallback_cb => false`.
- **FR-027**: Footer column 3 ("Products") MUST render hardcoded links for: Limestone Tiles, Limestone Paving, Limestone Blocks, and Limestone Slabs — all using `esc_url( home_url('/') )` as placeholder `href` values.
- **FR-028**: Footer column 4 ("Contact Info") MUST conditionally render `contact_phone` (with phone icon), `contact_email` (with email icon), and `contact_address` (with location icon) from the Customizer — each omitted when its value is empty.

**Footer — Bottom Bar**

- **FR-029**: `footer.php` MUST render a `<div class="footer-bottom">` containing a copyright paragraph and a footer nav element.
- **FR-030**: The copyright paragraph MUST output: the `footer_text` Customizer value (when non-empty) followed by the current year via `date('Y')` and the site name via `get_bloginfo('name')`; when `footer_text` is empty, a default translated copyright string with year and site name MUST be shown.
- **FR-031**: The footer bottom nav MUST call `wp_nav_menu()` with the `footer` theme location and `fallback_cb => false`.

**Back to Top**

- **FR-032**: `footer.php` MUST render an `<a class="back-to-top" href="#main-content">` element with a translated `aria-label` and an upward-arrow SVG icon from `egyptian_limestones_get_svg_icon('arrow-right')`.

**Escaping & Accessibility**

- **FR-033**: All URL attributes in both templates MUST be escaped with `esc_url()`.
- **FR-034**: All text content in both templates MUST be escaped with `esc_html()` or `esc_attr()` as contextually appropriate.
- **FR-035**: All user-visible strings in both templates MUST be wrapped in `__()`, `esc_html__()`, or `esc_attr__()` with text domain `'egyptian-limestones'`.
- **FR-036**: Both templates MUST use semantic HTML5 elements: `<header>`, `<nav>`, `<footer>`.

### Key Entities

- **Header Template** (`header.php`): Opens the HTML document; contains top bar, site branding, desktop nav, mobile toggle, and mobile nav container.
- **Footer Template** (`footer.php`): Contains four-column widgets area, bottom copyright bar, and back-to-top button; closes the HTML document.
- **Customizer Value** (Theme Mod, read-only here): `contact_phone`, `contact_email`, `contact_address`, `footer_text` — registered in Phase 2.
- **Navigation Menu Location** (read-only here): `primary`, `footer`, `mobile` — registered in Phase 2.
- **SVG Icon** (read-only here): `phone`, `email`, `location`, `arrow-right` — returned by `egyptian_limestones_get_svg_icon()` from Phase 2.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Every page on the site produces a valid HTML5 document with zero structural errors in the header/footer markup (verified by W3C validator or browser dev tools).
- **SC-002**: The skip-to-content link is the first Tab stop on every page, satisfying WCAG 2.1 AA bypass-block requirement (SC 2.4.1).
- **SC-003**: The site logo or site title renders on 100% of page loads, regardless of whether a custom logo is configured in the Customizer.
- **SC-004**: Contact details set in the Customizer appear in the header top bar within one page refresh — zero additional configuration steps required.
- **SC-005**: The mobile menu toggle button carries complete ARIA markup (`aria-controls`, `aria-expanded`, screen reader label) on 100% of page loads, enabling assistive technology users to identify its purpose.
- **SC-006**: Footer contact information set in the Customizer appears in the footer within one page refresh.
- **SC-007**: The copyright year in the footer always reflects the current calendar year — requires zero manual updates when the year changes.
- **SC-008**: Both templates produce zero PHP errors, warnings, or notices on a standard WordPress 6.0+ / PHP 8.0+ installation.

## Assumptions

- Phase 1 (theme scaffold) and Phase 2 (setup, enqueue, helpers, customizer) are fully implemented — `header.php` and `footer.php` depend on `EGYPTIAN_LIMESTONES_VERSION`, `egyptian_limestones_get_svg_icon()`, and all eight Customizer settings from those phases.
- The `primary`, `footer`, and `mobile` navigation menu locations are already registered (Phase 2 `inc/setup.php`) — these templates only consume them.
- JavaScript-driven behavior (sticky header, mobile menu open/close animation, back-to-top visibility) is out of scope for this phase; the HTML structure and ARIA attributes are set correctly so that the Phase 5 JavaScript file can activate them without template changes.
- Footer columns use `wp_nav_menu()` and hardcoded static links rather than `dynamic_sidebar()` — widget areas are not registered in this phase.
- Social media links in `.header-top-bar` are static placeholder anchors (`href="#"`) — dynamic social media URLs via Customizer are deferred to a later phase.
- The back-to-top button is hidden by default via CSS (written in a later phase) — the HTML element is present in the DOM from this phase onward.
- The site operates in a single language — no multilingual plugin integration is required.
- `get_header()` and `get_footer()` are already called from `index.php` (Phase 1) — no changes to `index.php` are required in this phase.
