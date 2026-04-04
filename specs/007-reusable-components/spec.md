# Feature Specification: Reusable Component Library (Phase 6)

**Feature Branch**: `007-reusable-components`
**Created**: 2026-04-03
**Status**: Draft
**Input**: User description: "Read PLAN.md and create a specification for the phase 6: Foundation and Architecture page ONLY."

## Clarifications

### Session 2026-04-03

- Q: The product card component (`template-parts/components/product-card.php`) was created during Phase 5. How should Phase 6 treat it? → A: Phase 6 must refactor it to accept a standardised `$args` array via the third parameter of `get_template_part()`, bringing it in line with all other components in this phase.
- Q: Should existing homepage section template parts be refactored in this phase to use the new components? → A: Yes — Phase 6 includes updating the six existing section template parts to delegate to the new reusable components wherever applicable.
- Q: Should the button component replace the hardcoded anchor tags in hero.php, cta.php, and other sections? → A: Yes — any CTA or navigation button in a section template part must be delegated to the button component.

### Session 2026-04-04

- Q: What value type does the `icon` argument hold in the `feature-card` and `button` components? → A: A CSS class string (e.g. `"icon-star"`); rendered as `<span class="icon {value}" aria-hidden="true"></span>` and escaped with `esc_attr()`.
- Q: What technique makes the entire product card clickable? → A: Stretched link via CSS — card wrapper uses `position: relative`; the title `<a>` gets a `::after` pseudo-element with `position: absolute; inset: 0`. No JavaScript, no outer `<a>` wrapper.
- Q: What HTML elements does the `stat-item` component use for number and label? → A: `<div class="stat-item">` wrapping `<span class="stat-item__number">` and `<span class="stat-item__label">`.
- Q: What HTML element renders the eyebrow in the `section-header` component? → A: `<span class="section-header__eyebrow">` — inline-level, no structural semantic weight.
- Q: How should the `contact_address` customizer value be escaped to preserve multi-line formatting? → A: `nl2br( esc_html( $address ) )` — escapes HTML first, then converts newlines to `<br>` tags.

### Session 2026-04-03 (Pass 2)

- Q: SC-003 says homepage HTML should be identical before/after refactor, but FR-008 standardises button classes to `btn btn--{style} btn--{size}`. Which takes precedence? → A: Component standardisation takes precedence. SC-003 should be interpreted as no functional/content regression, not byte-for-byte identical markup.
- Q: Should `contact-info` duplicate the Phase 5 LocalBusiness JSON-LD output? → A: No. `contact-info` provides inline microdata only; existing JSON-LD emitted via helper hook remains the single JSON-LD source.
- Q: What placeholder image should `product-card` use when featured image is missing? → A: A dedicated bundled asset at `assets/images/product-placeholder.jpg`, sized for card thumbnails (not `hero-fallback.jpg`).

---

## User Scenarios & Testing *(mandatory)*

### User Story 1 — Visitor Browses the Product Catalogue (Priority: P1)

A site visitor browsing the products section on the homepage or the products page sees product cards rendered consistently. Each card shows the product image (or a placeholder), category badges, title, excerpt, and a "Learn More" link. The entire card is clickable.

**Why this priority**: The product card is the primary interface between site visitors and the product catalogue. It is already partially in use on the homepage (Phase 5) and will be the core component on the Products archive page (Phase 7). Making it fully argument-driven is the most impactful change in this phase.

**Independent Test**: Can be tested on the homepage products section. Verify that the card renders with all elements present, that removing the featured image causes a placeholder to appear, and that clicking anywhere on the card navigates to the product permalink.

**Acceptance Scenarios**:

1. **Given** a product with a featured image is published, **When** the product card renders, **Then** the image is displayed at the registered thumbnail size with a descriptive `alt` attribute.
2. **Given** a product has no featured image, **When** the product card renders, **Then** a dedicated product placeholder image (sized for card dimensions) is displayed — not the hero background image.
3. **Given** a product has one or more product categories, **When** the card renders, **Then** all category badge(s) appear above the title.
4. **Given** any product card renders, **When** a visitor clicks anywhere on the card, **Then** they are taken to the single product page.
5. **Given** product data is passed via `$args`, **When** the component renders, **Then** it uses those values correctly and does not depend on the global post context being set externally.

---

### User Story 2 — Visitor Reads Page Sections with Consistent Headers and Feature Cards (Priority: P2)

A visitor navigating between the homepage, About page, and Services page sees a consistent visual structure: every section opens with the same eyebrow / H2 / subtitle pattern, and every feature or value proposition card follows the same icon / heading / description layout.

**Why this priority**: The section header and feature card appear on every content-heavy page. Inconsistent markup across pages forces duplicated CSS and makes future redesigns expensive.

**Independent Test**: Can be tested by loading the homepage and inspecting any section header. Verify the BEM class names and HTML structure are identical whether the header has a subtitle or not, and whether alignment is left, center, or right.

**Acceptance Scenarios**:

1. **Given** a section header is rendered with only a title and eyebrow (no subtitle), **When** viewed in the browser, **Then** no subtitle element appears in the HTML output.
2. **Given** a section header is rendered with `alignment` set to `left`, `center`, or `right`, **When** inspected, **Then** the wrapper carries the corresponding BEM modifier class.
3. **Given** a feature card is rendered with an icon placeholder, title, and description, **When** a visitor views it, **Then** all three elements are present and the icon carries `aria-hidden="true"`.
4. **Given** a stat item is rendered with a number and label, **When** a visitor reads it, **Then** the number appears in `<span class="stat-item__number">` and the label in `<span class="stat-item__label">`, each independently styleable.

---

### User Story 3 — Visitor Interacts with CTA Buttons Consistently (Priority: P3)

A visitor clicking any call-to-action button on the site — "View Products", "Request a Quote", "Learn More", "Contact Us" — encounters a consistently marked-up anchor element with a predictable class structure, regardless of which section or page it appears on.

**Why this priority**: Consistent button markup is a prerequisite for the CSS stylesheet (Phase 9) to style all CTAs with a single rule set. Divergent markup creates divergent CSS and regression risk.

**Independent Test**: Can be tested by inspecting the HTML output of the hero, CTA, and product card sections and confirming all buttons carry the `btn btn--{style} btn--{size}` class pattern.

**Acceptance Scenarios**:

1. **Given** a button component is rendered with `style => 'primary'` and `size => 'lg'`, **When** the HTML is inspected, **Then** the anchor has classes `btn btn--primary btn--lg`.
2. **Given** a button component is rendered with no `size` argument, **When** the HTML is inspected, **Then** the anchor carries a defined default size class.
3. **Given** an optional `icon` argument is provided, **When** the button renders, **Then** an icon element appears alongside the label text.
4. **Given** any button URL is passed through the component, **When** rendered, **Then** the URL is escaped and the label text is escaped.

---

### User Story 4 — Visitor Finds Business Contact Information (Priority: P4)

A visitor on the contact preview section or the Contact page (Phase 7) sees address, phone, and email rendered with consistent markup, appropriate links, and schema.org structured data — regardless of which page they are viewing.

**Why this priority**: Centralising contact info rendering in one component ensures schema.org microdata is applied consistently and that future edits to the display format require changing only one file.

**Independent Test**: Can be tested by loading the homepage contact section and inspecting the HTML for `itemscope`/`itemprop` attributes, and verifying phone and email render as correct links.

**Acceptance Scenarios**:

1. **Given** a phone number is set in the customizer, **When** the contact-info component renders, **Then** it appears as a `tel:` link with only digits and `+` in the href.
2. **Given** an email address is set in the customizer, **When** the component renders, **Then** it appears as a `mailto:` link with the URL properly escaped.
3. **Given** any of address, phone, or email is empty in the customizer, **When** the component renders, **Then** that field is omitted entirely from the output.
4. **Given** the component renders, **When** the page source is inspected, **Then** `itemscope`, `itemtype="https://schema.org/LocalBusiness"`, and the appropriate `itemprop` attributes are present on the relevant elements.

---

### User Story 5 — Developer Maintains Sections Using Shared Components (Priority: P5)

A developer maintaining the codebase edits any homepage section template part and finds that its buttons, feature cards, stat items, and contact info are all delegated to shared components — no markup is duplicated across section files.

**Why this priority**: This is an internal maintainability story with no direct visitor-facing change. It depends on all components (US1–US4) being complete first and is the lowest priority as a result.

**Independent Test**: Can be tested by auditing the six section template parts and confirming that none contain inline button anchors, feature card divs, stat item divs, or contact info blocks — all are delegated to component partials. The homepage must render identically before and after refactoring.

**Acceptance Scenarios**:

1. **Given** `hero.php` is read, **When** inspected, **Then** CTA buttons are rendered via the button component, not hardcoded `<a>` tags.
2. **Given** `about.php` is read, **When** inspected, **Then** stat items are rendered via the stat-item component.
3. **Given** `why-choose-us.php` is read, **When** inspected, **Then** feature cards are rendered via the feature-card component.
4. **Given** `contact-preview.php` is read, **When** inspected, **Then** contact details are rendered via the contact-info component.
5. **Given** the homepage loads after refactoring, **When** compared to the pre-refactor state, **Then** the rendered HTML structure and content are identical — no visible regression.

---

### Edge Cases

- What happens when a component receives no arguments at all? → Every argument must have a defined default value so the component renders gracefully without PHP warnings.
- What happens when `$args['url']` in the button component is an empty string or absent? → The button renders but the URL falls back to `#`; no unescaped or null value is ever output in the `href`.
- What happens when a product card is called outside the WordPress Loop with no `$args`? → The component must not call loop-dependent functions without valid data; defaults prevent PHP errors but the card may render empty.
- What happens when all three contact fields (address, phone, email) are empty? → The contact-info component outputs nothing — an empty container with schema markup but no content is not acceptable.
- What happens if a component partial file is missing when `get_template_part()` is called? → WordPress fails silently; the section renders without the component. No PHP fatal error must occur.
- What happens when `$args` contains an unexpected key? → The component ignores unknown keys; no PHP notice for undefined array access.

---

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The system MUST provide a `product-card` component at `template-parts/components/product-card.php` that accepts all product data exclusively via a `$args` array passed as the third parameter of `get_template_part()`.
- **FR-002**: The product card MUST display: featured image (or a dedicated placeholder), category badge(s) if any, H3 title linked to the product permalink, excerpt, and a "Learn More" link. The entire card MUST be clickable via a CSS stretched-link: the card wrapper carries `position: relative` and the title `<a>` is expanded to cover the full card using a `::after` pseudo-element with `position: absolute; inset: 0`. No JavaScript click handler and no outer `<a>` wrapper.
- **FR-003**: The product card MUST use a dedicated placeholder image sized for card dimensions (`assets/images/product-placeholder.jpg`) when no featured image is set — not the hero background image.
- **FR-004**: The system MUST provide a `section-header` component at `template-parts/components/section-header.php` accepting `eyebrow`, `title`, `subtitle`, and `alignment` arguments.
- **FR-005**: The section-header MUST apply BEM alignment modifier classes (`section-header--left`, `section-header--center`, `section-header--right`) based on the `alignment` argument, defaulting to `center`.
- **FR-006**: The section-header eyebrow MUST be rendered as `<span class="section-header__eyebrow">` and MUST be omitted from output entirely when its argument value is empty or not provided. The subtitle MUST likewise be omitted when empty or absent.
- **FR-007**: The system MUST provide a `button` component at `template-parts/components/button.php` accepting `text`, `url`, `style`, `size`, and an optional `icon` argument. The `icon` argument is a CSS class string (e.g. `"icon-arrow"`); when provided, a `<span class="icon {value}" aria-hidden="true"></span>` is rendered alongside the label, with the class escaped via `esc_attr()`.
- **FR-008**: The button component MUST render an anchor with classes `btn btn--{style} btn--{size}`, defaulting `style` to `primary` and `size` to `md`.
- **FR-009**: The button component MUST escape `url` with `esc_url()` and `text` with `esc_html()`.
- **FR-010**: The system MUST provide a `feature-card` component at `template-parts/components/feature-card.php` accepting `icon`, `title`, and `description` arguments.
- **FR-011**: The feature-card MUST render an icon container as `<span class="icon {value}" aria-hidden="true"></span>` (class escaped via `esc_attr()`), an H3 title, and a paragraph description. The `icon` argument is a CSS class string.
- **FR-012**: The system MUST provide a `stat-item` component at `template-parts/components/stat-item.php` accepting `number` and `label` arguments. The component MUST render `<div class="stat-item"><span class="stat-item__number">{number}</span><span class="stat-item__label">{label}</span></div>`, with both values escaped via `esc_html()`.
- **FR-013**: The system MUST provide a `contact-info` component at `template-parts/components/contact-info.php` that reads `contact_address`, `contact_phone`, and `contact_email` from theme customizer settings via `get_theme_mod()`.
- **FR-014**: The contact-info component MUST render inline schema.org `LocalBusiness` microdata (`itemscope`, `itemtype`, `itemprop`) on the relevant HTML elements.
- **FR-015**: The contact-info component MUST conditionally render each field — address, phone, email — only when the corresponding customizer value is non-empty.
- **FR-016**: The contact-info component MUST render phone as a `tel:` link and email as a `mailto:` link, both escaped with `esc_url()`.
- **FR-017**: All six existing homepage section template parts MUST be refactored to use the new components via `get_template_part()` with no change to rendered HTML output.
- **FR-018**: All component arguments MUST have defined default values so that calling any component with no `$args` does not produce a PHP warning or fatal error.
- **FR-019**: All component text outputs MUST be escaped with `esc_html()` or `esc_html_e()`; all URL outputs with `esc_url()`; all HTML attribute values with `esc_attr()`. Exception: the `contact_address` field MUST be output with `nl2br( esc_html( $address ) )` to preserve multi-line formatting while preventing HTML injection.
- **FR-020**: All components MUST follow BEM naming convention for CSS classes.

### Key Entities

- **Component**: A self-contained PHP template partial in `template-parts/components/` that accepts data via `$args`, provides defaults for all arguments, and renders a single UI element with correct escaping and BEM class names.
- **Section Template Part**: An existing PHP partial in `template-parts/sections/` that orchestrates one homepage section. After Phase 6 these delegate UI rendering to components rather than containing inline markup.
- **Customizer Setting**: A theme mod value read via `get_theme_mod()`, used exclusively by the contact-info component to source business contact details.

---

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: All six component files exist and each renders correctly in isolation when supplied with valid `$args`, confirmed by loading each component directly on a test page.
- **SC-002**: All six homepage section template parts load without PHP warnings or notices after refactoring, verified with `WP_DEBUG` enabled.
- **SC-003**: The rendered homepage preserves identical visitor-facing content and behavior after refactor, with zero visible regressions; class-level standardisation for shared components is permitted.
- **SC-004**: No component produces broken HTML (unclosed tags, empty `href` attributes, or empty required elements) when called with an empty `$args` array.
- **SC-005**: Every CTA button on the homepage passes through the button component — zero hardcoded `<a class="button ...">` patterns remain in section template parts.
- **SC-006**: The contact-info component's phone and email links use the correct URI schemes (`tel:`, `mailto:`) and pass W3C HTML validation.
- **SC-007**: The product card placeholder image is a dedicated asset at `assets/images/product-placeholder.jpg`, distinct from the hero background image.

---

## Assumptions

- Phase 5 (Homepage Template) is complete and all six section template parts exist and function before this phase begins.
- The `product-card.php` created in Phase 5 will be replaced by the argument-driven version in this phase; its current implicit reliance on the global Loop context will be removed.
- CSS styling for all components is out of scope for this phase; BEM class names are applied now and styled in Phase 9 (Main Stylesheet).
- JavaScript behaviour (e.g. hover animations, accordion) is structural markup only here; JS implementation is Phase 11.
- The contact-info component uses inline microdata (`itemscope`/`itemprop`) for schema.org. The JSON-LD `LocalBusiness` schema already present in `inc/helpers.php` (Phase 5) is unaffected and not duplicated.
- A dedicated placeholder image for product cards (`assets/images/product-placeholder.jpg`) must be bundled at a size appropriate for card thumbnail display.
- The button component renders anchor elements only — no `<button>` form elements.
- The `product-thumbnail` image size was registered in Phase 4 and is available without re-registration.
- All code must follow WordPress Coding Standards: escaped outputs, `get_template_part()` for partials, no direct database queries, no plugins.
