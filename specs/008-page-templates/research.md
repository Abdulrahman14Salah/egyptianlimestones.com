# Research: Page Templates (Phase 7)

**Branch**: `008-page-templates` | **Date**: 2026-04-04 | **Plan**: [plan.md](plan.md)

## Decision 1 — Breadcrumb helper function name and behaviour

**Decision**: Call `egyptian_limestones_breadcrumbs()` directly from the page hero template part.

**Rationale**: The function exists in `inc/helpers.php` (line 133), is already hooked into the theme, and already handles `is_page()` correctly — including parent-page detection. No new code required.

**Alternatives considered**: Creating a new breadcrumb wrapper — rejected as unnecessary duplication.

---

## Decision 2 — Page hero BEM block name

**Decision**: Use a new BEM block `section-page-hero` (distinct from the homepage `section-hero`).

**Rationale**: The homepage hero is full-height with a large title/CTA. Page heroes are smaller-scale banners with a page title and breadcrumbs. Using a different block name allows Phase 9 CSS to target them independently without modifiers. A shared block with a modifier (`section-hero--page`) was considered but rejected — the two are structurally different enough to warrant separate blocks.

**Alternatives considered**: `section-hero section-hero--page` modifier — rejected; different internal structure (no CTA, no scroll indicator) argues for a separate block.

---

## Decision 3 — Reading the `?product_category` query parameter on a page template

**Decision**: Read the active category slug via `sanitize_title( wp_unslash( $_GET['product_category'] ?? '' ) )`.

**Rationale**: On a custom page template (not a CPT archive), WordPress does not automatically populate `get_query_var( 'product_category' )` from the URL query string. The `$_GET` superglobal is the reliable source. `sanitize_title()` strips any unsafe characters (same function WordPress uses internally for taxonomy slugs), and `wp_unslash()` handles magic quotes. The value is used only as a `WP_Query` `tax_query` slug — never echoed directly — so no further escaping is needed before the query.

**Alternatives considered**: `get_query_var( 'product_category' )` — unreliable on page templates since WordPress only populates custom query vars for archive/search contexts. Rejected.

---

## Decision 4 — Pagination on a custom WP_Query within a page template

**Decision**: Use `paginate_links()` directly with the custom `WP_Query`'s `max_num_pages`. Read the current page number from `get_query_var( 'page' )` (not `paged` — `paged` is for archives; `page` is for static pages).

**Rationale**: `the_posts_pagination()` reads from the global `$wp_query`, which on a page template is the Page post itself — not the custom query. Temporarily swapping the global `$wp_query` is fragile. `paginate_links()` with explicit `total` and `current` arguments is the clean WordPress-recommended approach for custom queries on page templates.

**Implementation pattern**:
```php
$paged           = max( 1, get_query_var( 'page' ) );
$products_query  = new WP_Query( array( ..., 'paged' => $paged, ... ) );

// Later, after the loop:
if ( $products_query->max_num_pages > 1 ) {
    echo paginate_links( array(
        'base'    => trailingslashit( get_permalink() ) . '%_%',
        'format'  => 'page/%#%',
        'current' => $paged,
        'total'   => $products_query->max_num_pages,
    ) );
}
```

**Alternatives considered**: `the_posts_pagination()` with global `$wp_query` swap — fragile, rejected. WP-PageNavi plugin — rejected (no plugins constraint).

---

## Decision 5 — Products page URL vs CPT archive at `/products/`

**Decision**: The `page-products.php` template is assigned to a WordPress Page at a URL of the site admin's choosing (e.g., `/products-listing/`). The CPT archive at `/products/` is a separate URL managed by WordPress core.

**Rationale**: The CPT was registered with `has_archive => true` and `rewrite slug => 'products'`, reserving the `/products/` URL for the CPT archive (`archive-product.php` — Phase 8). Creating a WordPress Page with the exact slug `products` conflicts with the CPT archive reservation; WordPress will deduplicate the slug (adding `-2`). The `page-products.php` template provides a richer listing page (category filter, pagination) that can live at any URL the admin assigns.

**Note for admin setup**: When creating the Products page in the WordPress admin, assign the `page-products.php` template. The URL slug `products` may be taken by the CPT archive — use a slug like `our-products` or `product-catalogue` instead, or disable the CPT archive in Phase 8 and repurpose `/products/` for this page template.

**Alternatives considered**: Overriding the CPT archive with the page template — too brittle, depends on WordPress URL resolution order. Using `archive-product.php` instead — deferred to Phase 8 per spec.

---

## Decision 6 — About page: using `feature-card` component for Mission/Vision and Values

**Decision**: All six cards (2 Mission/Vision + 4 Values) rendered via `get_template_part( 'template-parts/components/feature-card', null, $args )`.

**Rationale**: Confirmed via `/speckit.clarify`. The `feature-card` component accepts `icon`, `title`, `description` — an exact match for these cards. Icons are CSS class strings (empty in Phase 7, populated in Phase 9).

---

## Decision 7 — Service card links

**Decision**: All six service card links point to `home_url( '/contact/' )`.

**Rationale**: Confirmed via `/speckit.clarify`. No service detail pages exist in Phase 7; the Contact page is the conversion-optimal destination.

---

## Decision 8 — "All Products" reset link

**Decision**: An "All Products" anchor is the first item in the category filter bar, pointing to `get_permalink()` (current page URL, no query params). It carries `is-active` and `aria-current="true"` when no category filter is active.

**Rationale**: Confirmed via `/speckit.clarify`. Standard category filter UX pattern; trivial to implement.

---

## Decision 9 — Page hero `$args`

**Decision**: The page hero template part (`page-hero.php`) does NOT accept `$args`. It reads everything from context: `the_title()` for the `<h1>`, `get_theme_mod( 'hero_background_image' )` for the background, and calls `egyptian_limestones_breadcrumbs()` directly.

**Rationale**: The spec explicitly states per-page hero image customizer settings are out of scope. All four pages use the same background source. No caller-supplied data needed → no `$args` contract to maintain.

**Alternatives considered**: Accepting `$args['title']` override — rejected (always `the_title()`); `$args['bg_image']` override — rejected (out of scope per spec assumption).
