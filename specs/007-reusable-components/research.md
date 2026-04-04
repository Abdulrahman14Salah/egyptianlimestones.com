# Research: Reusable Component Library (Phase 6)

## Decision 1: `get_template_part()` third-argument pattern

**Decision**: Pass component data via the `$args` array (third parameter of `get_template_part()`), extracted inside the component with `wp_parse_args()`.

**Rationale**: WordPress 5.5+ natively passes the third argument as `$args` inside the included template. This is the canonical WordPress pattern, requires no globals, and keeps each component self-contained. `wp_parse_args()` merges caller-supplied values with component defaults in a single expression.

**Alternatives considered**: PHP `global` variables (ruled out — couples component to call site), `set_query_var()` / `get_query_var()` (ruled out — pollutes the query vars namespace for non-query data).

---

## Decision 2: Stretched-link technique for clickable product card

**Decision**: `position: relative` on `.product-card` wrapper; the title `<a class="product-card__link">` gets an `::after` pseudo-element with `position: absolute; inset: 0; content: ""` to expand its click target to the full card.

**Rationale**: No JavaScript, no nested interactive elements (which would violate HTML spec if an `<a>` wrapped other `<a>` elements), no accessibility issues. A single semantic `<a>` on the H3 title remains the screen-reader-accessible link. Bootstrap and Tailwind both use this pattern for card components.

**Alternatives considered**: Outer `<a>` wrapper (invalid HTML if card contains links or buttons), JavaScript `onclick` (violates progressive enhancement, requires JS for basic navigation).

**PHP implication**: The component markup must carry the BEM modifier class `product-card--linked` (or equivalent) so CSS knows to apply the stretched-link rule. The PHP just outputs the class; the CSS rule is Phase 9 work.

---

## Decision 3: Icon argument as CSS class string

**Decision**: The `icon` argument in `feature-card` and `button` components is a plain CSS class string (e.g. `"icon-star"`). The component renders `<span class="icon <?php echo esc_attr( $icon ); ?>" aria-hidden="true"></span>`.

**Rationale**: Deferrable to Phase 9 icon system (font, SVG sprite, or custom properties). The PHP output is trivially escaped with `esc_attr()`. Callers pass a class name, not markup — zero HTML injection surface.

**Alternatives considered**: Inline SVG string (requires `wp_kses_post()` — higher attack surface, larger string in PHP), icon ligature text content (non-semantic, fragile font dependency).

---

## Decision 4: Address escaping with `nl2br( esc_html() )`

**Decision**: `contact_address` is output as `nl2br( esc_html( $address ) )`.

**Rationale**: Customizer address fields commonly contain multi-line postal addresses. `esc_html()` neutralises all HTML characters; `nl2br()` then converts the surviving newlines to `<br>` tags, preserving line breaks without allowing arbitrary markup. This is the standard WordPress pattern for multi-line text field output.

**Alternatives considered**: `wp_kses_post()` (allows HTML — unnecessary trust elevation for a customizer field), `esc_html()` alone (collapses multi-line addresses to a single line in the browser).

---

## Decision 5: Existing button class migration (`button` → `btn`)

**Decision**: All refactored section template parts switch from the legacy `button button--primary` / `button button--secondary` class pattern to the standardised `btn btn--{style} btn--{size}` pattern via the button component.

**Rationale**: SC-003 clarification (Session 2026-04-03, Pass 2) explicitly states component standardisation takes precedence over byte-for-byte identical markup. Keeping the legacy classes in parallel would require the Phase 9 stylesheet to target two divergent patterns.

**Scope**: All six section template parts. CSS for both old and new class names is Phase 9 work — no styling exists yet so no regression risk.

---

## Decision 6: `contact-preview.php` schema.org microdata vs. JSON-LD

**Decision**: `contact-info` component outputs inline `itemscope`/`itemtype="https://schema.org/LocalBusiness"`/`itemprop` attributes. The existing JSON-LD output in `inc/helpers.php` (`egyptian_limestones_output_local_business_schema()`) is not touched.

**Rationale**: Per clarification (Session 2026-04-03, Pass 2), the JSON-LD remains the canonical structured data source; the inline microdata is supplementary visible markup. No duplication concern — Google supports both simultaneously.

---

## Decision 7: `about.php` section header handling

**Decision**: The eyebrow + title inside `about__content` are NOT delegated to the `section-header` component. The `section-header` component is used only in `why-choose-us.php` and `products.php` where the header is a standalone centred block above a grid.

**Rationale**: `about.php` uses a two-column grid layout; the eyebrow (`<p class="eyebrow">`) and title (`<h2 class="about__title">`) are inline inside `about__content`, not a standalone section header. Wrapping them in `section-header` would inject a `<div class="section-header ...">` wrapper that changes the grid layout DOM. FR-017 requires refactoring to "use the new components wherever applicable" — this case is not applicable because the layout context is incompatible with the section-header wrapper.

**Sections using section-header**: `why-choose-us.php`, `products.php`  
**Sections NOT using section-header**: `hero.php` (no H2 section header), `about.php` (grid-embedded), `cta.php` (no eyebrow pattern), `contact-preview.php` (no eyebrow pattern)

---

## Decision 8: `products.php` — passing `$args` to product-card

**Decision**: Inside the `WP_Query` loop in `products.php`, product data is read from the current post object and passed explicitly to `get_template_part()` as `$args`.

**Rationale**: The refactored `product-card.php` must not call loop-dependent functions like `get_the_title()` internally (FR-001: all data via `$args`). Instead, `products.php` — which owns the loop — reads `get_the_ID()`, `get_the_title()`, `get_the_excerpt()`, `get_permalink()`, `has_post_thumbnail()`, `get_the_post_thumbnail_url()`, and `get_the_terms()` within the loop and passes them as `$args`.

---

## Decision 9: Product placeholder image

**Decision**: A dedicated `assets/images/product-placeholder.jpg` must be committed alongside the PHP changes. This is a new binary asset.

**Rationale**: FR-003 and SC-007 both require a distinct placeholder sized for card thumbnails, not the `hero-fallback.jpg` (which is landscape-aspect, full-bleed). The registered `product-thumbnail` image size (from Phase 4) defines the card thumbnail dimensions.

**Action**: Source or generate a neutral-tone limestone-texture JPEG at the `product-thumbnail` registered dimensions and place at `assets/images/product-placeholder.jpg`.
