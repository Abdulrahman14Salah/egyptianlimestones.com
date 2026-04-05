# Feature Specification: Single & Archive Templates (Phase 8)

**Feature Branch**: `009-single-archive-templates`
**Created**: 2026-04-04
**Status**: Draft
**Input**: User description: "Read PLAN.md and create a specification for the phase 8: Foundation and Architecture page ONLY."

## Clarifications

### Session 2026-04-04

- Q: The PLAN.md mentions an ACF gallery for the single product image gallery. Since the project constraint is "no plugins", how should the gallery be handled? → A: Use WordPress native media attachments. The gallery queries images attached to the product post via `get_attached_media( 'image', get_the_ID() )`. If no additional images are attached (only a featured image), the gallery renders the featured image alone with no thumbnail strip. No ACF, no plugin dependency.
- Q: The PLAN.md mentions "share buttons (optional)" on the single product page. Are these in scope? → A: Out of scope for Phase 8. Share buttons require either a plugin or JavaScript-driven popups, neither of which is appropriate in this phase. Deferred to a later phase.
- Q: The PLAN.md mentions a "lightbox functionality class" on the product gallery. Is JavaScript lightbox in scope? → A: No JS in Phase 8. The gallery images carry a BEM modifier class (`product-gallery__link--lightbox`) as a CSS/JS hook for future activation in Phase 11. Clicking a gallery thumbnail navigates to the full image URL as a plain link. No JavaScript, no overlay behaviour.
- Q: When a gallery thumbnail's stored alt text (from the WordPress media library) is empty, what fallback should the `alt` attribute use? → A: Fall back to the product title (`get_the_title()`). The stored attachment alt text is used when present; the product title is used when the attachment alt field is empty.
- Q: What HTML element should render the product specifications key-value pairs (Material, Finish, etc.)? → A: A `<dl>` (description list) — `<dt>` for each label, `<dd>` for each value. Semantically correct for key-value metadata; more flexible to style than `<table>`.
- Q: Should the featured image on `single-product.php` carry `itemprop="image"` for richer schema.org Product structured data? → A: Yes — `itemprop="image"` is added to the featured image `<img>` element. Together with `itemprop="name"` and `itemprop="description"`, this satisfies Google's recommended Product schema properties.

---

## User Scenarios & Testing *(mandatory)*

### User Story 1 — Visitor Views a Single Product (Priority: P1)

A buyer navigating from a product card on the homepage or Products page clicks through to a single product page. They see the product's featured image, a thumbnail gallery of additional attached images, category badges, title, excerpt, a specifications table (when custom field data exists), and a prominent "Request a Quote" button pre-populated with the product name. They can also read the full product description and see related products from the same category.

**Why this priority**: The single product page is the primary conversion point for the site — it is where buyers gather the information needed to place an enquiry. It must display all available product data clearly and funnel visitors toward contacting the business.

**Independent Test**: Publish one product with a featured image, two additional attached images, at least one category, an excerpt, full description content, and at least two custom field values. Load the product URL. Verify: gallery renders featured image + thumbnails, category badges appear, title is `<h1>`, excerpt present, specifications table shows only populated fields, "Request a Quote" button links to the Contact page with the product name in the URL, full description renders below, related products show up to 3 cards from the same category, and the CTA section appears at the bottom.

**Acceptance Scenarios**:

1. **Given** a product has a featured image and additional attached images, **When** a visitor loads the product page, **Then** the featured image is displayed prominently and thumbnail images appear in a gallery strip below it, each linking to the full-size image.
2. **Given** a product has no additional attached images, **When** the product page loads, **Then** only the featured image is shown with no thumbnail strip rendered.
3. **Given** a product has no featured image at all, **When** the product page loads, **Then** the dedicated product placeholder image is displayed in place of the featured image.
4. **Given** a product has at least one custom field populated (e.g., Material), **When** the specifications table renders, **Then** only rows with non-empty values are shown — empty fields are omitted entirely.
5. **Given** a visitor views the product page, **When** they click the "Request a Quote" button, **Then** they are taken to the Contact page with the product name passed as a URL query parameter (`?subject=`).
6. **Given** a product belongs to a category with other published products, **When** the visitor scrolls to the related products section, **Then** up to 3 product cards from the same category are displayed, excluding the current product.
7. **Given** a product page renders, **When** the page source is inspected, **Then** `schema.org/Product` microdata is present on the article element with `name` and `description` itemprop attributes.

---

### User Story 2 — Visitor Browses the Products Archive (Priority: P2)

A visitor navigates to the Products archive URL and sees all published products in a grid. They can filter by category and sort by date or title. The page handles empty states and paginates correctly.

**Why this priority**: The products archive at `/products/` is the primary product discovery page driven by WordPress's native CPT archive routing — distinct from the Phase 7 custom page template. Providing a dedicated `archive-product.php` gives full control over layout and filtering on this canonical URL.

**Independent Test**: Load `/products/`. Verify: an archive hero with `<h1>` and breadcrumbs renders, product cards appear in a grid, category filter and sort controls are present, pagination appears when more than 12 products exist, and the fallback message appears when no products are published.

**Acceptance Scenarios**:

1. **Given** products are published, **When** a visitor loads the archive, **Then** products render in a multi-column grid using the `product-card` component.
2. **Given** a visitor selects a category filter, **When** the page reloads, **Then** only products in that category are displayed.
3. **Given** a visitor selects "A → Z" sort, **When** the page reloads, **Then** products are ordered alphabetically by title.
4. **Given** more products exist than fit on one page, **When** pagination links are visible, **Then** navigating to page 2 shows the next set of products.
5. **Given** no products are published, **When** a visitor loads the archive, **Then** a friendly fallback message is shown instead of an empty grid.
6. **Given** the archive loads for a specific `product_category` taxonomy term URL (e.g., `/product-category/tiles/`), **When** inspected, **Then** the `<h1>` reflects the category name and only products in that category are shown.

---

### User Story 3 — Visitor Lands on a 404 Page (Priority: P3)

A visitor who follows a broken link or mistyped URL receives a clear, helpful 404 page that explains the error, offers a search form, and provides a "Back to Home" link to continue browsing.

**Why this priority**: A branded 404 page prevents dead-ends that cause visitors to leave. It is a quick win with no dynamic data dependency and can be implemented independently of other templates.

**Independent Test**: Navigate to any non-existent URL on the site (e.g., `/this-page-does-not-exist`). Verify: a large "404" indicator, an `<h1>` "Page Not Found", a helpful message, a working search form, and a "Back to Home" link are all present.

**Acceptance Scenarios**:

1. **Given** a visitor navigates to a non-existent URL, **When** the 404 page renders, **Then** a prominent "404" text, an `<h1>` with "Page Not Found", and an explanatory paragraph are visible.
2. **Given** the 404 page renders, **When** a visitor submits the search form, **Then** they are taken to the search results page with their query.
3. **Given** the 404 page renders, **When** a visitor clicks "Back to Home", **Then** they are taken to the homepage.

---

### User Story 4 — Visitor Searches the Site (Priority: P4)

A visitor uses the search form to find content. The search results page displays matching posts and products in a card list, shows the result count, and offers a repeat search. If no results are found, a friendly message and the search form are shown.

**Why this priority**: Site search is a secondary discovery mechanism. It depends on the search form (`searchform.php`) and results template (`search.php`), both of which are reusable across the site. It is lower priority than product browsing but important for visitors who know what they are looking for.

**Independent Test**: Use the search form to search for a term that matches at least one published post or product. Verify: the results page shows the result count, displays matching items as cards, and the search form is pre-populated with the query. Then search for a term with no matches and verify the empty state message and search form appear.

**Acceptance Scenarios**:

1. **Given** a search query matches published content, **When** the results page loads, **Then** matching items are displayed as cards with title, excerpt, and a link to the full item.
2. **Given** a search query returns results, **When** the results page renders, **Then** a result count ("X results for 'query'") is displayed.
3. **Given** a search query returns no results, **When** the results page renders, **Then** a helpful message and the search form are displayed — no broken or empty grid.
4. **Given** search results span multiple pages, **When** the visitor navigates to page 2, **Then** the next set of results is displayed correctly.
5. **Given** any page on the site, **When** the custom search form renders, **Then** it has a visible label (or accessible screen-reader label), a text input, and a submit button — with correct `role="search"` on the form element.

---

### User Story 5 — Visitor Reads Standard WordPress Content (Priority: P5)

A visitor reading a blog post, a default page, or browsing a default archive encounters consistent markup — heading hierarchy, author/date meta, tag list, post navigation, and a sidebar — without relying on any page-specific template.

**Why this priority**: The default templates (`page.php`, `single.php`, `archive.php`) are fallback templates required by WordPress. They ensure any content not covered by a specific template still renders correctly. They also enable future blog functionality without additional work.

**Acceptance Scenarios**:

1. **Given** a default WordPress page is published without a specific template assigned, **When** a visitor loads it, **Then** `page.php` renders the page title as `<h1>` and the full content via `the_content()`.
2. **Given** a blog post is published, **When** a visitor loads it, **Then** `single.php` renders the post title as `<h1>`, publication date, author, featured image, full content, tag list, previous/next post navigation, and the comments section.
3. **Given** a category or tag archive is visited, **When** the page renders, **Then** `archive.php` shows the archive title and description, followed by a paginated card list of posts.
4. **Given** any template that includes the sidebar, **When** the sidebar widget area has at least one active widget, **Then** the widgets are rendered in an `<aside>` element.

---

### User Story 6 — Developer Registers and Uses the Sidebar Widget Area (Priority: P6)

A developer or site admin can add widgets to a registered sidebar widget area in the WordPress admin. Templates that call `get_sidebar()` pick up those widgets automatically.

**Why this priority**: This is a developer/admin-facing story. A sidebar widget area must be registered before any template can use it. Without it, `get_sidebar()` renders nothing.

**Acceptance Scenarios**:

1. **Given** the theme is active, **When** a developer opens Appearance > Widgets in the WordPress admin, **Then** a "Main Sidebar" widget area is available to receive widgets.
2. **Given** at least one widget is added to the Main Sidebar area, **When** `archive.php` or `single.php` renders, **Then** the sidebar widget content appears in the `<aside class="sidebar">` element.

---

### Edge Cases

- What happens when a single product has no custom fields at all? → The specifications table is omitted entirely from the output — no empty table, no empty rows.
- What happens when a single product has no products in its category to relate to? → The related products section is omitted entirely — no heading, no empty grid.
- What happens when the product archive has products but they all belong to a single category? → The category filter still renders all available category terms, even if only one is populated.
- What happens when a search query contains HTML or special characters? → The query is sanitised before display and the raw input is never echoed unescaped.
- What happens when the sidebar widget area has no active widgets? → `get_sidebar()` renders nothing visible — the `<aside>` element is either empty or not output at all.
- What happens when the product archive URL is visited for a valid category term slug with no published products? → The fallback empty message is displayed — same message as no-products state.
- What happens when the `single.php` post has no featured image? → The featured image block is omitted; no broken `<img>` tag renders.
- What happens if `comments_template()` is called on a post with comments disabled? → WordPress handles this silently — `comments_template()` outputs nothing when comments are closed and no comments exist.

---

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The system MUST provide `single-product.php` as a WordPress single post template for the `product` post type, rendering: featured image or placeholder, thumbnail gallery of additional attached images (when present), category badges, `<h1>` product title, excerpt, specifications table (only for populated custom fields), "Request a Quote" button linking to the Contact page with the product name as a `?subject=` query parameter, full post content, related products (up to 3 from the same category, excluding the current product), and the shared CTA section.
- **FR-002**: The product gallery in `single-product.php` MUST use WordPress native media attachments. When additional images are attached to the product post, each thumbnail MUST link to its full-size image URL carrying a `product-gallery__link--lightbox` class. The `alt` attribute of each thumbnail MUST use the attachment's stored alt text from the media library; when that field is empty, it MUST fall back to the product title (`get_the_title()`). When only a featured image exists, the thumbnail strip MUST NOT render.
- **FR-003**: The specifications section in `single-product.php` MUST read five WordPress post meta fields: `product_material`, `product_finish`, `product_dimensions`, `product_color_variations`, and `product_usage`. It MUST be rendered as a `<dl>` element with a `<dt>` for each label and a `<dd>` for each value. Each `<dt>`/`<dd>` pair MUST be rendered only when the corresponding meta value is non-empty. The entire `<dl>` MUST NOT render when all five fields are empty.
- **FR-004**: `single-product.php` MUST emit `schema.org/Product` inline microdata on the wrapping `<article>` element (`itemscope itemtype="https://schema.org/Product"`), with `itemprop="name"` on the `<h1>` title, `itemprop="description"` on the excerpt, and `itemprop="image"` on the featured image `<img>` element.
- **FR-005**: The system MUST provide `archive-product.php` as the WordPress CPT archive template for the `product` post type. It MUST render: an archive hero with an `<h1>` (product archive title or current category name), breadcrumbs, description, a category filter bar, a sort control (Newest / A → Z), a product grid using the `product-card` component, and pagination via `the_posts_pagination()`.
- **FR-006**: The archive-product.php category filter MUST render links for all `product_category` terms (hide_empty: true). The active category or "All Products" link MUST carry `aria-current="true"` and an `is-active` modifier class. Filtering MUST be server-side, driven by WordPress's native taxonomy archive routing — not URL query parameters on a page template.
- **FR-007**: The archive-product.php sort control MUST support two options: "Newest" (default, `orderby=date order=DESC`) and "A → Z" (`orderby=title order=ASC`), driven by a `?orderby=title` URL query parameter. The active sort option MUST be visually indicated.
- **FR-008**: The system MUST provide `archive.php` as the default archive template, rendering: archive title (`the_archive_title()`), archive description (`the_archive_description()`), breadcrumbs, a paginated list of post cards (thumbnail, title, excerpt, date, author, "Read More" link), and a sidebar via `get_sidebar()`.
- **FR-009**: The system MUST provide `single.php` as the default single post template, rendering: breadcrumbs, post `<h1>` title, publication date, author, featured image (when present), full content via `the_content()`, tag list (when tags exist), previous/next post navigation, comments section via `comments_template()`, and a sidebar via `get_sidebar()`.
- **FR-010**: The system MUST provide `page.php` as the default page template, rendering: breadcrumbs, page `<h1>` title, and full content via `the_content()`. No sidebar.
- **FR-011**: The system MUST provide `404.php` rendering: a prominent "404" indicator, an `<h1>` "Page Not Found", an explanatory paragraph, the custom search form, and a "Back to Home" button linking to `home_url('/')`.
- **FR-012**: The system MUST provide `search.php` rendering: an `<h1>` "Search Results for: {query}", the result count, the custom search form pre-populated with the current query, a paginated list of result cards when results exist, and a "no results" message with the search form when the query returns zero results.
- **FR-013**: The system MUST provide `searchform.php` as a custom search form template with `role="search"` on the `<form>` element, a visually hidden `<label>`, a text `<input>` pre-populated with the current search query when on the search results page, and a submit `<button>`.
- **FR-014**: The system MUST provide `sidebar.php` rendering the "Main Sidebar" widget area inside `<aside class="sidebar">` via `dynamic_sidebar()`.
- **FR-015**: The theme MUST register a "Main Sidebar" widget area so it is available in the WordPress Widgets admin screen.
- **FR-016**: All text outputs across all templates MUST be escaped with `esc_html()` or `esc_html_e()`; all URL outputs with `esc_url()`; all attribute values with `esc_attr()`. The search query displayed in `<h1>` and the search input value MUST be escaped with `esc_html()` and `esc_attr()` respectively.
- **FR-017**: All CSS classes MUST follow BEM naming convention, consistent with existing phases.

### Key Entities

- **Single Product Template** (`single-product.php`): The rendering context for one `product` CPT post. Sources data from post title, content, excerpt, featured image, attached media, post meta, and `product_category` terms.
- **Product Specification**: A key-value pair stored as WordPress post meta on a `product` post. Five defined keys: `product_material`, `product_finish`, `product_dimensions`, `product_color_variations`, `product_usage`. All optional — omitted when empty.
- **Product Archive Template** (`archive-product.php`): The rendering context for the CPT archive and taxonomy archive pages at `/products/` and `/product-category/{slug}/`. Uses WordPress's native query — no custom `WP_Query`.
- **Sidebar Widget Area**: A named WordPress widget area registered in the theme. Rendered by `sidebar.php` and consumed by `single.php` and `archive.php`.

---

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: The single product page renders all populated data fields correctly — confirmed by publishing a product with all five custom fields populated and loading its URL.
- **SC-002**: The product archive renders and filters correctly at the native `/products/` URL — confirmed by loading the archive with and without a `product_category` taxonomy URL.
- **SC-003**: All nine template files are present at the theme root and WordPress selects the correct template for each content type — confirmed by loading a product, archive, 404, search, default page, and default post URL.
- **SC-004**: Zero PHP warnings or notices appear on any template with `WP_DEBUG` enabled.
- **SC-005**: The 404 page renders for any invalid URL — confirmed by navigating to a non-existent path and verifying the correct template is loaded.
- **SC-006**: Search returns correctly escaped output — the search query string in the `<h1>` and input value are visibly correct and no unescaped HTML is output.
- **SC-007**: The "Main Sidebar" widget area appears in Appearance > Widgets and widgets added to it render on `archive.php` and `single.php`.

---

## Assumptions

- Phase 6 (Reusable Component Library) is complete: `product-card`, `button`, `section-header`, and `contact-info` components are available.
- Phase 7 (Page Templates) is complete: `template-parts/pages/page-hero.php` and `egyptian_limestones_breadcrumbs()` are available. `single-product.php` uses the breadcrumb helper directly (not the page-hero template part, which is designed for page templates).
- No ACF or any other plugin is available; the product gallery uses WordPress native attached media.
- Product specification custom fields (`product_material`, `product_finish`, `product_dimensions`, `product_color_variations`, `product_usage`) are entered directly in the WordPress post editor via the native Custom Fields metabox. No custom metabox is built in this phase.
- The "Request a Quote" button URL format is `home_url('/contact/') . '?subject=' . urlencode('Enquiry: ' . get_the_title())`.
- The archive-product.php template handles both the CPT archive (`/products/`) and the `product_category` taxonomy archive (`/product-category/{slug}/`) — WordPress selects `archive-product.php` for both contexts.
- The sort control on the archive passes `?orderby=title` as a query param; WordPress's main query does not automatically honour this — the template manually reads this param and re-orders via `query_posts()` or a filtered `pre_get_posts` hook. Implementation detail deferred to the plan.
- `page.php` is a minimal fallback template — no sidebar, since the dedicated Phase 7 page templates handle all intentional page designs.
- The search form on 404 and search pages uses WordPress's `searchform.php` mechanism via `get_search_form()`.
- CSS styling for all new templates is out of scope — BEM class names are applied now and styled in Phase 9.
- JavaScript (lightbox, accordion) is out of scope — class hooks only, activated in Phase 11.
- The "related posts" feature on `single.php` is out of scope; only `single-product.php` has a related products section.
- Comments support is assumed enabled on default posts (`single.php`); comments on products are out of scope.
