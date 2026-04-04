# Feature Specification: Homepage Template (Phase 5)

**Feature Branch**: `006-homepage-template`
**Created**: 2026-04-03
**Status**: Draft
**Input**: User description: "Read PLAN.md and create a specification for the phase 5: Homepage Template (front-page.php) ONLY."

## Clarifications

### Session 2026-04-03

- Q: How is the hero background image sourced? → A: Customizer image upload field, with a bundled theme asset as fallback.
- Q: How should the 6 products be ordered in the homepage grid? → A: Date published, newest first (default WordPress order).
- Q: What is the security posture of the contact preview mini form? → A: Fully inert — no `action`/`method` attributes, all fields `disabled`.

### Session 2026-04-03 (Pass 3)

- Q: Where should LocalBusiness JSON-LD be emitted for homepage contact data? → A: Via `wp_head` hook (theme helper) instead of inline template output.
- Q: Should JSON-LD use `JSON_UNESCAPED_SLASHES`? → A: No. Use `wp_json_encode( ..., JSON_PRETTY_PRINT )` to avoid `</script>` breakout risks.
- Q: Should `contact_email` render by default on fresh installs? → A: No. Default is empty string, and contact email renders only when set by admin.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - First-time Visitor Discovers the Business (Priority: P1)

A potential client visits egyptianlimestones.com for the first time. They land on the homepage, see a compelling hero section with the company value proposition, browse featured products, and proceed to contact the company or explore further.

**Why this priority**: The homepage is the primary entry point and conversion funnel. A complete hero + product showcase + contact call-to-action represents the minimal viable visitor journey.

**Independent Test**: Can be fully tested by visiting the homepage URL and verifying that the hero, products, and contact sections all render with correct content sourced from customizer settings.

**Acceptance Scenarios**:

1. **Given** the homepage is loaded, **When** a visitor views the page, **Then** the hero section displays the title and subtitle from theme customizer settings (or defined default fallbacks).
2. **Given** the homepage is loaded, **When** a visitor views the hero, **Then** two CTA buttons are visible — one linking to `/products/` and one to `/contact/`.
3. **Given** the homepage is loaded with published products, **When** a visitor views the products section, **Then** up to 6 products from the Product CPT are displayed in a grid.
4. **Given** no products are published, **When** a visitor views the products section, **Then** a placeholder message is shown instead of an empty grid.

---

### User Story 2 - Visitor Learns About the Company (Priority: P2)

A visitor who wants to understand the company's background scrolls to the About preview section to read a summary, see company stats, and find a link to the full About page.

**Why this priority**: Brand trust is critical for B2B buyers in this industry. The about section supports trust-building without requiring the visitor to leave the homepage.

**Independent Test**: Can be tested by verifying the About section renders with a two-column layout, stats row ("25+ Years", "50+ Countries", "1000+ Projects"), and a working "Learn More" link to `/about/`.

**Acceptance Scenarios**:

1. **Given** the homepage is loaded, **When** a visitor scrolls to the About section, **Then** a two-column layout shows an image placeholder on the left and company content on the right.
2. **Given** the About section is visible, **When** a visitor reads the stats row, **Then** they see "25+ Years", "50+ Countries", and "1000+ Projects".
3. **Given** the About section is visible, **When** a visitor clicks "Learn More", **Then** they are directed to `/about/`.

---

### User Story 3 - Visitor Evaluates the Company's Value Propositions (Priority: P3)

A visitor comparing suppliers reads the "Why Choose Us" features grid to understand the company's competitive advantages before deciding to make contact.

**Why this priority**: Supports conversion by addressing objections. Secondary to the product showcase but important for the B2B decision-making process.

**Independent Test**: Can be tested by verifying the features section renders all 6 feature cards (icon placeholder, H3 title, and paragraph description) in a grid layout.

**Acceptance Scenarios**:

1. **Given** the homepage is loaded, **When** a visitor scrolls to the features section, **Then** exactly 6 feature cards are displayed in a grid.
2. **Given** the features section is visible, **When** a visitor reads the cards, **Then** each card contains a visual icon placeholder, a heading title, and a descriptive paragraph.

---

### User Story 4 - Visitor Initiates Contact from the Homepage (Priority: P4)

A visitor ready to enquire uses either the CTA banner or the contact preview section to get in touch, without navigating away from the homepage.

**Why this priority**: Reduces friction in the conversion flow. Tertiary as full contact functionality is handled elsewhere.

**Independent Test**: Can be tested by verifying the CTA section renders a "Request a Quote" button to `/contact/`, and the contact preview shows customizer values (address, phone, email) plus a mini form.

**Acceptance Scenarios**:

1. **Given** the homepage is loaded, **When** a visitor views the CTA section, **Then** a "Request a Quote" button links to `/contact/`.
2. **Given** the homepage is loaded, **When** a visitor views the contact preview section, **Then** address, phone, and email from customizer settings are displayed.
3. **Given** the contact preview section is visible, **When** a visitor views the mini form, **Then** Name, Email, and Message fields plus a submit button are present.

---

### Edge Cases

- What happens when no products are published in the Product CPT? → A placeholder message is displayed in the products grid; the section does not render empty or broken.
- What happens when customizer fields (hero title, subtitle, hero background image, address, phone, email) are empty? → Each field falls back to a defined default value (or bundled theme asset for the background image) so the page never renders blank content areas.
- What happens if the `/products/`, `/about/`, or `/contact/` pages do not exist as WordPress pages? → Links still render with the correct URLs; 404 handling for missing destination pages is out of scope for this feature.
- What happens when the page is viewed on a mobile screen? → All sections must be responsive across all breakpoints defined in the project design tokens (mobile < 576px, tablet 576–992px, desktop > 992px).

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The system MUST render the homepage via `front-page.php`, assembling all six section template parts in order: hero, about, products, why-choose-us, cta, contact-preview.
- **FR-002**: The hero section MUST display a title and subtitle sourced from theme customizer settings, with defined default fallback text when settings are empty.
- **FR-002a**: The hero section MUST render a background image sourced from a theme customizer image upload field, falling back to a bundled theme asset when no customizer image is set.
- **FR-003**: The hero section MUST provide two CTA buttons: one linking to `/products/` and one to `/contact/`, with all URLs properly escaped.
- **FR-004**: The hero section MUST include a scroll-indicator animation element (down arrow).
- **FR-005**: The about section MUST display a two-column layout with an image placeholder on the left and company content on the right (eyebrow text, H2, two paragraphs, stats row, "Learn More" link to `/about/`).
- **FR-006**: The products section MUST query up to 6 published items from the `product` custom post type, ordered by date published (newest first), and render each using the product card component template part.
- **FR-007**: The products section MUST display a placeholder message when no products are published.
- **FR-008**: The products section MUST include a "View All Products" button linking to `/products/`.
- **FR-009**: The why-choose-us section MUST display exactly 6 feature cards in a grid, each containing an icon placeholder, an H3 title, and a descriptive paragraph.
- **FR-010**: The CTA section MUST render a full-width background area and a "Request a Quote" button linking to `/contact/`.
- **FR-011**: The contact preview section MUST display address, phone, and email values from theme customizer settings.
- **FR-012**: The contact preview section MUST include a fully inert HTML form with Name, Email, and Message fields (all `disabled`) and a submit button, with no `action` or `method` attributes, accompanied by a note about full contact form functionality. The form MUST NOT be submittable and requires no nonce.
- **FR-013**: All sections MUST have unique HTML IDs to support anchor-link navigation.
- **FR-014**: The page MUST maintain proper heading hierarchy: H1 used only in the hero section, H2 for all section titles, H3 for feature card titles.
- **FR-015**: All images MUST have descriptive `alt` attributes.
- **FR-016**: All URL outputs MUST be escaped with `esc_url()`; all text outputs MUST be escaped with the appropriate WordPress escaping function.
- **FR-017**: The contact preview section MUST include schema.org `LocalBusiness` structured markup.

### Key Entities

- **Homepage Template** (`front-page.php`): The root template file that assembles and loads all homepage section template parts.
- **Section Template Part**: A PHP partial file (hero, about, products, why-choose-us, cta, contact-preview) loaded via `get_template_part()` and responsible for rendering one section of the page.
- **Product**: A published post of the `product` custom post type, queried and rendered via the product card component template part.
- **Customizer Setting**: A theme mod value (hero title, hero subtitle, hero background image, address, phone, email) registered in Phase 2 and retrieved via `get_theme_mod()`.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: All six homepage sections render on every page load with no missing, empty, or broken content areas.
- **SC-002**: The hero section always displays content — either from customizer settings or default fallback text — with zero occurrences of blank title or subtitle fields.
- **SC-003**: The products grid renders up to 6 products when available, and shows a placeholder message when none are published, covering 100% of product availability states.
- **SC-004**: All six feature cards in the why-choose-us section are fully populated (icon placeholder, title, description) on every page load.
- **SC-005**: All internal links on the homepage point to the correct destinations (`/products/`, `/contact/`, `/about/`) and contain properly escaped URLs.
- **SC-006**: The homepage passes W3C HTML validation with no errors related to heading hierarchy, missing alt attributes, or improper element nesting.
- **SC-007**: Schema.org `LocalBusiness` structured markup is present and parseable in the contact preview section.
- **SC-008**: All page sections are readable and accessible across mobile, tablet, and desktop breakpoints as defined in the project design tokens.

## Assumptions

- The `product` custom post type (registered in Phase 4) is available and functional when this phase is implemented.
- The product card component template part (`template-parts/components/product-card`) will be created in Phase 6; the products section in this phase references it but may show a placeholder if Phase 6 is not yet complete.
- Theme customizer settings for hero title, hero subtitle, hero background image (image upload field), address, phone, and email were registered in Phase 2 and are readable via `get_theme_mod()`. If the hero background image customizer setting was not created in Phase 2, it must be added as part of this phase.
- The contact preview mini form is a fully inert HTML placeholder (no `action`/`method`, all fields `disabled`) — it cannot be submitted, requires no nonce, and no server-side processing is in scope for this phase.
- CSS styling for all homepage sections is out of scope for this phase and will be handled in Phase 9 (Main Stylesheet).
- JavaScript behaviour (e.g., scroll indicator animation) structural markup is provided in this phase, but the JS implementation is in scope for Phase 11.
- The `/about/`, `/products/`, and `/contact/` pages are assumed to exist as WordPress pages; 404 handling for missing destination pages is not in scope.
- All code must follow WordPress Coding Standards: escaped outputs, `get_template_part()` for partials, and no direct database queries.
