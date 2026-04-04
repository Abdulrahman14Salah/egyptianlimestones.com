# Feature Specification: Page Templates (Phase 7)

**Feature Branch**: `008-page-templates`
**Created**: 2026-04-04
**Status**: Draft
**Input**: User description: "Read PLAN.md and create a specification for the phase 7: Foundation and Architecture page ONLY."

## Clarifications

### Session 2026-04-04

- Q: The Contact page references a Contact Form 7 (CF7) shortcode. Since the project constraint is "no plugins", should CF7 be excluded entirely? → A: Yes — no CF7 dependency. The contact form on the Contact page is a static HTML form rendered in an `inert` state with a "coming soon" notice, identical in approach to the contact form placeholder used in Phase 5. No plugin shortcodes are rendered.
- Q: Should the category filter on the Products page use JavaScript to filter cards client-side, or should it be a server-side filter via page reload? → A: The category filter renders as anchor links to `?product_category={slug}` URLs. WordPress handles the filtering server-side via `WP_Query` `tax_query`. No JavaScript required for filtering in this phase.
- Q: The PLAN.md mentions a layout toggle (grid/list) on the Products page as "optional" — is it in scope? → A: Out of scope for Phase 7. Grid-only layout. The toggle is deferred to a later phase.
- Q: Should the Mission/Vision and Our Values cards on the About page use the Phase 6 `feature-card` component, or custom inline markup? → A: Use `get_template_part( 'template-parts/components/feature-card', null, $args )` for both Mission/Vision cards and all four Values cards.
- Q: Where should the links on the six Services page service cards point, given no service detail pages exist in this phase? → A: All six service card links point to the Contact page (`home_url( '/contact/' )`).
- Q: Should the Products page category filter bar include an "All Products" link to clear an active category filter? → A: Yes — an "All Products" link appears first in the filter bar, pointing to the Products page URL with no `?product_category` parameter. It carries `is-active` and `aria-current="true"` when no category filter is active.

---

## User Scenarios & Testing *(mandatory)*

### User Story 1 — Visitor Explores the Products Catalogue (Priority: P1)

A site visitor navigates to the Products page and sees all published products in a grid, optionally filtered by product category. They can click a category link to narrow results, page through the catalogue, and click any product card to reach its detail page.

**Why this priority**: The Products page is the primary commercial entry point for buyers. It is the most visited non-homepage destination and relies on Phase 6's product card component — making it the highest-value deliverable in this phase.

**Independent Test**: Load `/products/`. Verify: the page hero renders, at least one product card appears (or a fallback message when empty), category filter links are present when categories exist, pagination renders when products exceed the per-page limit, and clicking a card navigates to the single product page.

**Acceptance Scenarios**:

1. **Given** products are published, **When** a visitor loads the Products page, **Then** product cards are displayed in a responsive multi-column grid using the existing `product-card` component.
2. **Given** product categories exist, **When** the visitor views the filter bar, **Then** category links are displayed; clicking one reloads the page showing only products in that category.
3. **Given** more products exist than fit on one page, **When** the visitor scrolls to the bottom, **Then** WordPress pagination links are rendered and function correctly.
4. **Given** no products are published, **When** the visitor loads the Products page, **Then** a friendly fallback message is displayed instead of an empty grid.
5. **Given** a product category filter is active, **When** a visitor views the page, **Then** the active category is visually indicated via an `is-active` class modifier and `aria-current="true"` attribute.

---

### User Story 2 — Visitor Learns About the Company (Priority: P2)

A visitor navigating to the About page reads the company's story, mission, vision, and values, and can find a CTA to get in touch. The page uses consistent visual structure shared with other pages.

**Why this priority**: The About page builds trust — a critical conversion factor for B2B buyers evaluating a new supplier. It reuses the shared CTA section from Phase 5 and the section-header component from Phase 6, making it a key validation of the component library.

**Independent Test**: Load `/about/`. Verify: the page hero renders with the correct `<h1>`, the company story section is present with two-column layout, Mission and Vision cards appear side by side, the Values grid shows four cards, and the shared CTA section appears at the bottom.

**Acceptance Scenarios**:

1. **Given** a visitor loads the About page, **When** the page renders, **Then** the page hero contains the `<h1>` page title and a breadcrumb trail.
2. **Given** the About page loads, **When** a visitor scrolls through it, **Then** sections appear in order: Hero → Company Story → Mission & Vision → Our Values → CTA.
3. **Given** the Mission & Vision section renders, **When** inspected, **Then** both cards appear side by side, each with an icon placeholder, heading, and paragraph.
4. **Given** the Our Values section renders, **When** inspected, **Then** four value cards (Quality, Integrity, Innovation, Customer Focus) are displayed in a grid.
5. **Given** any visitor reaches the bottom of the About page, **When** they view the CTA section, **Then** it is identical to the homepage CTA section (shared template part).

---

### User Story 3 — Visitor Contacts the Business (Priority: P3)

A visitor on the Contact page sees the business address, phone, and email rendered via the shared contact-info component, alongside a static placeholder form and a map embed placeholder.

**Why this priority**: The Contact page completes the visitor journey started by the homepage CTA section. It reuses the contact-info component from Phase 6, validating its use on a dedicated page rather than just in a preview section.

**Independent Test**: Load `/contact/`. Verify: the contact-info component renders correctly (address, phone, email with correct links), the placeholder form is visible with the "coming soon" notice, and the map embed placeholder is present.

**Acceptance Scenarios**:

1. **Given** contact details are set in the customizer, **When** a visitor loads the Contact page, **Then** the contact-info component renders address, phone (`tel:` link), and email (`mailto:` link) correctly.
2. **Given** a visitor views the contact form area, **When** the page renders, **Then** a static HTML form in `inert` state is displayed with a visible "coming soon" notice — no broken shortcodes or missing plugin errors.
3. **Given** the map section renders, **When** inspected, **Then** a full-width placeholder container for a map embed is present with the business address below it.
4. **Given** the page loads, **When** inspected, **Then** the page hero contains an `<h1>` with the page title and breadcrumbs.

---

### User Story 4 — Visitor Reads About Services (Priority: P4)

A visitor on the Services page reads about the six service offerings, follows the "How We Work" process steps, and can read answers to frequently asked questions in an accordion.

**Why this priority**: The Services page is informational and supports the sales funnel, but it has no dynamic data and therefore no direct dependency on WordPress content. It is the lowest-risk page in this phase.

**Independent Test**: Load `/services/`. Verify: the page hero renders, six service cards are visible, the four-step process section is present, and the FAQ section renders with five or more question/answer pairs.

**Acceptance Scenarios**:

1. **Given** a visitor loads the Services page, **When** the page renders, **Then** six service cards are displayed in a grid, each with an icon placeholder, heading, description, and a link.
2. **Given** the "How We Work" section renders, **When** inspected, **Then** four numbered steps (Consultation, Selection, Processing, Delivery) are displayed in sequence.
3. **Given** the FAQ section renders, **When** inspected, **Then** at least five question/answer pairs are present; the structural markup uses BEM naming convention and supports future JavaScript accordion behaviour without inline JavaScript.
4. **Given** the page hero renders, **When** inspected, **Then** breadcrumbs are present below the `<h1>`.

---

### User Story 5 — Developer Maintains Consistent Page Structure (Priority: P5)

A developer adding a new page observes that all four page templates share the same page hero pattern, breadcrumb helper, and header/footer calls — no markup is duplicated across template files.

**Why this priority**: This is a maintainability story. Consistent page structure is enforced by the shared `page-hero` template part. It has no direct visitor-facing impact and depends on all other pages being implemented first.

**Independent Test**: Read all four page template files (`page-about.php`, `page-services.php`, `page-contact.php`, `page-products.php`). Each must: call `get_header()`, include the page hero template part, include a page-specific content template part, call `get_footer()`. No inline hero markup in any template file.

**Acceptance Scenarios**:

1. **Given** any of the four page templates is read, **When** inspected, **Then** it calls `get_template_part( 'template-parts/pages/page-hero' )` for the hero rather than containing inline hero HTML.
2. **Given** the shared page hero template part renders, **When** inspected, **Then** it outputs: a smaller-scale hero section, the `<h1>` using `the_title()`, and breadcrumbs via the existing breadcrumb helper.
3. **Given** `WP_DEBUG` is enabled, **When** any page template renders, **Then** zero PHP warnings or notices are output.

---

### Edge Cases

- What happens when a visitor loads the Products page with a `?product_category` query parameter for a non-existent category slug? → `WP_Query` returns zero posts; the fallback "no products" message is displayed.
- What happens when the Products page has exactly one page of results? → Pagination controls are not rendered (WordPress `the_posts_pagination()` default behaviour).
- What happens when all contact customizer fields are empty on the Contact page? → The `contact-info` component returns nothing (existing Phase 6 behaviour); the section still renders with the placeholder form and map container, minus the contact details block.
- What happens if the page hero background image customizer setting is empty on a page template? → The page hero falls back to the `assets/images/hero-fallback.jpg` asset, consistent with the homepage hero.
- What happens when the About page company story image placeholder is rendered? → A styled `<div>` placeholder element with `aria-hidden="true"` is displayed — not a broken `<img>` tag.
- What happens if `get_template_part()` cannot find a content template part file? → WordPress fails silently; the page renders without that section. No PHP fatal error occurs.

---

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The system MUST provide four page template files at the theme root: `page-about.php`, `page-services.php`, `page-contact.php`, and `page-products.php`, each with a valid WordPress `Template Name:` header comment so they appear in the page editor template dropdown.
- **FR-002**: The system MUST provide a shared page hero template part at `template-parts/pages/page-hero.php` that renders: a smaller-scale hero section with background image (from the `hero_background_image` customizer setting, or the `hero-fallback.jpg` asset when unset), a dark overlay, an `<h1>` using `the_title()`, and breadcrumbs via the existing breadcrumb helper function.
- **FR-003**: Each of the four page template files MUST follow the structure: `get_header()` → page hero template part → page-specific content template part → `get_footer()`. No inline section markup is permitted in the template file itself.
- **FR-004**: The system MUST provide the About page content template part at `template-parts/pages/about/content-about.php` containing: Company Story (two-column image/content layout), Mission & Vision (two side-by-side cards rendered via the `feature-card` component), Our Values (grid of four value cards rendered via the `feature-card` component: Quality, Integrity, Innovation, Customer Focus), and the shared CTA section via `get_template_part( 'template-parts/sections/cta' )`.
- **FR-005**: The system MUST provide the Services page content template part at `template-parts/pages/services/content-services.php` containing: a services overview intro paragraph, a grid of six service cards (each with icon placeholder, H3 heading, description, and a link to the Contact page), a four-step "How We Work" process section (Consultation, Selection, Processing, Delivery), and an FAQ section with at least five question/answer pairs.
- **FR-006**: The FAQ section in `content-services.php` MUST render structural markup for an accordion pattern (BEM-named wrapper, item, trigger, and panel elements) suitable for JavaScript activation in a future phase. No inline JavaScript or event handlers are permitted.
- **FR-007**: The system MUST provide the Contact page content template part at `template-parts/pages/contact/content-contact.php` containing: a two-column layout with a static HTML placeholder form (in `inert` state, all fields `disabled`, visible "coming soon" notice) on the left and the `contact-info` component rendered via `get_template_part( 'template-parts/components/contact-info' )` plus business hours on the right, plus a full-width map embed placeholder section with address below.
- **FR-008**: The system MUST provide the Products page content template part at `template-parts/pages/products/content-products.php`. It MUST query all published `product` CPT posts via `WP_Query`, with optional filtering by `product_category` term slug when the `?product_category` query parameter is present in the URL.
- **FR-009**: The Products page MUST render product cards using `get_template_part( 'template-parts/components/product-card', null, $args )`, passing all product data via `$args` — no direct loop-dependent function calls inside the component.
- **FR-010**: The Products page MUST display a category filter bar beginning with an "All Products" link (pointing to the Products page URL with no `?product_category` parameter) followed by anchor tags for each `product_category` term pointing to `?product_category={slug}` URLs. The active link — "All Products" when no filter is set, or the matching category when one is — MUST carry an `aria-current="true"` attribute and an `is-active` BEM modifier class.
- **FR-011**: The Products page MUST render WordPress-native pagination using `the_posts_pagination()` when the total number of matching products exceeds 12 (the per-page default). Pagination MUST NOT render when all results fit on one page.
- **FR-012**: The Products page MUST display a fallback message element when no products match the current query — whether because no products are published or a category filter yields zero results.
- **FR-013**: All text outputs across all new template parts MUST be escaped with `esc_html()` or `esc_html_e()`; all URL outputs with `esc_url()`; all HTML attribute values with `esc_attr()`. No raw unescaped output is permitted.
- **FR-014**: All CSS classes across new template parts MUST follow BEM naming convention, consistent with Phase 6 components.
- **FR-015**: All static copy (service descriptions, FAQ content, value card text, company story paragraphs) MUST be internationalised using `__()` or `esc_html_e()` with the `egyptian-limestones` text domain.

### Key Entities

- **Page Template**: A PHP file at the theme root with a `Template Name:` header comment, assignable to any WordPress page via the editor. Controls the outer structure for one page type.
- **Content Template Part**: A PHP partial in `template-parts/pages/{page}/` that provides the inner content sections for a specific page. Called from the page template via `get_template_part()`.
- **Page Hero**: The shared smaller-scale banner at the top of every page template — distinct from the full-height homepage hero. Rendered via `template-parts/pages/page-hero.php`.
- **Category Filter**: A set of anchor links on the Products page that pass a `product_category` term slug as a URL query parameter, triggering a server-side `WP_Query` taxonomy filter.

---

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: All four page templates appear in the WordPress page editor's "Template" dropdown and can be assigned to pages without error.
- **SC-002**: The Products page renders all published products correctly and filters by category when a valid `?product_category` parameter is present — verified by loading the page with and without a valid category slug.
- **SC-003**: All four content pages load without PHP warnings or notices with `WP_DEBUG` enabled.
- **SC-004**: Zero hardcoded `<a class="btn ...">` or `<a class="button ...">` patterns exist in any new template part — all CTA buttons are delegated to the `button` component.
- **SC-005**: The page hero renders on all four pages with a correct `<h1>` (via `the_title()`) and breadcrumbs, confirmed by loading each page and inspecting the HTML.
- **SC-006**: The contact-info component renders its output correctly on the Contact page using the same customizer values as on the homepage contact section — no duplication of contact data sourcing logic.
- **SC-007**: The Products page pagination renders and navigates correctly when more than 12 products exist; pagination is absent when 12 or fewer products exist.

---

## Assumptions

- Phase 6 (Reusable Component Library) is complete: `button`, `section-header`, `feature-card`, `stat-item`, `contact-info`, and `product-card` components all exist and function.
- The breadcrumb helper function was created in Phase 4 (header/footer templates) and is available without re-registration.
- The `product-thumbnail` image size was registered in Phase 4 and remains available.
- No plugin (including Contact Form 7) is required or installed; the contact form is a static placeholder for this phase.
- All page hero sections use the same `hero_background_image` customizer setting as the homepage, falling back to `assets/images/hero-fallback.jpg`. Per-page hero image customizer settings are out of scope.
- The layout toggle (grid/list view) on the Products page is out of scope; grid-only layout is implemented.
- The Team section on the About page is out of scope (listed as optional in PLAN.md); it will be addressed in a later phase.
- The Office/Showroom section on the Contact page is out of scope (listed as optional in PLAN.md).
- JavaScript behaviour (FAQ accordion open/close, client-side category filter) is out of scope; structural markup only.
- Products per page defaults to 12. This value is not configurable via the customizer in this phase.
- All static copy is hardcoded in the template parts and internationalised via the `egyptian-limestones` text domain.
- CSS styling is out of scope; BEM class names are applied now and styled in Phase 9 (Main Stylesheet).
