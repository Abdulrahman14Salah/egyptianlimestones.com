# Research: Homepage Template (Phase 5)

**Branch**: `006-homepage-template` | **Date**: 2026-04-03

---

## Decision 1: Hero Background Image — Customizer Control Type

**Decision**: Use `WP_Customize_Image_Control` registered in `inc/customizer.php`, with a bundled `assets/images/hero-fallback.jpg` used when the customizer value is empty.

**Rationale**: `WP_Customize_Image_Control` is the WordPress core control designed for this purpose — it handles media library integration, URL sanitization via `esc_url_raw`, and live preview plumbing without any plugins. The bundled fallback ensures the hero never renders with a broken or empty background on a fresh install before the site owner has configured the customizer.

**Alternatives considered**:
- CSS-only background in stylesheet: Rejected — stylesheet is Phase 9 scope; embedding a hardcoded image path in CSS makes it non-editable without code changes.
- `WP_Customize_Upload_Control`: Superseded by `WP_Customize_Image_Control` (which extends it); the image-specific subclass is the correct modern choice.

**Implementation note**: The setting key is `hero_background_image`. Sanitize callback: `esc_url_raw`. Default: empty string (triggers fallback). In `hero.php`, retrieve with `get_theme_mod('hero_background_image')` and fall back to `get_template_directory_uri() . '/assets/images/hero-fallback.jpg'`.

---

## Decision 2: Product Query — WP_Query Arguments

**Decision**: Use `WP_Query` with `post_type => 'product'`, `posts_per_page => 6`, `orderby => 'date'`, `order => 'DESC'`, `post_status => 'publish'`. Always call `wp_reset_postdata()` after the loop.

**Rationale**: "Newest first" was confirmed in the clarification session. Using `WP_Query` (not `query_posts()`) is the WordPress Coding Standards-compliant approach. `posts_per_page => 6` matches the spec. `post_status => 'publish'` prevents draft/private products from appearing. `wp_reset_postdata()` is required after any secondary `WP_Query` loop to restore the global `$post` object.

**Alternatives considered**:
- `get_posts()`: Acceptable but returns an array, requiring manual looping without the standard `have_posts()`/`the_post()` pattern. `WP_Query` is more idiomatic for template files.
- `menu_order` ordering: Rejected per clarification — not selected.

**Empty state**: When `$query->have_posts()` is false, output a `<p class="products-section__empty">` placeholder message.

---

## Decision 3: Mini Contact Form — Fully Inert HTML

**Decision**: Render the form element with no `action` or `method` attributes. All `<input>` and `<textarea>` elements carry the `disabled` attribute. No WordPress nonce is required.

**Rationale**: Confirmed in clarification session. A disabled form with no action cannot be submitted by any mechanism (keyboard, JS, form submission). This is semantically correct, visually representative of the final form, and requires zero security consideration in this phase. Browsers will not submit a form with no action even if fields were enabled; disabling fields makes intent unambiguous.

**Alternatives considered**:
- `action="#"` with `method="post"`: Rejected — a form pointing to `#` can be submitted, reloading the page with a GET or POST, which is undesirable for a placeholder.
- Functional form with nonce: Rejected — full form processing is explicitly out of scope for Phase 5.

---

## Decision 4: Schema.org LocalBusiness Markup

**Decision**: Embed JSON-LD `<script type="application/ld+json">` block inside `contact-preview.php` containing a `LocalBusiness` schema object. Populate `name`, `email`, `telephone`, and `address` from customizer settings.

**Rationale**: JSON-LD is Google's preferred schema format and does not intermingle with HTML markup, making it simpler to maintain and validate. WordPress outputs it inside `<script>` tags which is valid and clean. The contact-preview section is the correct location as it already displays the same business contact data.

**Alternatives considered**:
- Microdata inline attributes: Rejected — verbose, tightly couples schema to HTML structure, harder to maintain.
- Placing JSON-LD in `<head>` via `wp_head`: Rejected — would require a separate hook and passing customizer values through a global, adding unnecessary complexity for a template-local concern.

**Implementation note**: All values must be retrieved via `get_theme_mod()` and echoed inside the JSON string using `esc_js()` or `wp_json_encode()` to prevent XSS in the JSON-LD block.

---

## Decision 5: `front-page.php` — Template Orchestration Pattern

**Decision**: `front-page.php` calls `get_header()`, opens `<main id="main" class="site-main">`, calls `get_template_part()` for each of the 6 sections in order, closes `</main>`, then calls `get_footer()`. No logic resides in `front-page.php` itself.

**Rationale**: This is the standard WordPress template hierarchy pattern. `front-page.php` is automatically used by WordPress as the homepage template when a static front page is set OR when the blog is the front page. Keeping it as a pure orchestrator (no logic, no queries) means all section-specific logic lives in the section partial where it is co-located with the markup.

**Alternatives considered**:
- Placing all section markup directly in `front-page.php`: Rejected — results in an unmaintainable monolithic file; contradicts the established pattern used by `header.php`/`footer.php`.

---

## Decision 6: Heading Hierarchy Enforcement

**Decision**: `hero.php` uses `<h1>` for the main title. All other sections use `<h2>` for section titles and `<h3>` for sub-items (feature card titles in why-choose-us). No other heading levels appear on the homepage.

**Rationale**: Required by FR-014 and SC-006 (W3C validation). A single `<h1>` per page is the accessibility and SEO standard. The hero section is the logical primary heading as it contains the page's core value proposition.

**Implementation note**: The about section eyebrow text ("About Us") and product section eyebrow ("Our Products") are `<p>` or `<span>` elements styled as eyebrows — not headings — to preserve the H1→H2 hierarchy.
