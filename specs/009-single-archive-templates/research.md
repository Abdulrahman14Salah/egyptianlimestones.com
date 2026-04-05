# Research: Single & Archive Templates (Phase 8)

**Branch**: `009-single-archive-templates` | **Date**: 2026-04-04 | **Plan**: [plan.md](plan.md)

## Decision 1 — Archive sort control: `pre_get_posts` not `query_posts`

**Decision**: Archive sort on `archive-product.php` is controlled via a `pre_get_posts` action hook registered in `inc/widgets.php` (same new file used for sidebar registration). The hook reads the `?orderby=title` query parameter and modifies the main query `orderby` and `order` values before the query runs.

**Rationale**: `query_posts()` replaces the global `$wp_query` and is explicitly discouraged by WordPress Codex — it breaks pagination, `the_posts_pagination()`, and other functions that read from the global query. `pre_get_posts` modifies the query before it runs, leaving the global intact and making `the_posts_pagination()` work correctly with no additional configuration.

**Implementation pattern**:
```php
add_action( 'pre_get_posts', 'egyptian_limestones_sort_products_archive' );
function egyptian_limestones_sort_products_archive( WP_Query $query ) {
    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }
    if ( $query->is_post_type_archive( 'product' ) || $query->is_tax( 'product_category' ) ) {
        $orderby = isset( $_GET['orderby'] ) ? sanitize_key( $_GET['orderby'] ) : 'date';
        if ( 'title' === $orderby ) {
            $query->set( 'orderby', 'title' );
            $query->set( 'order', 'ASC' );
        } else {
            $query->set( 'orderby', 'date' );
            $query->set( 'order', 'DESC' );
        }
    }
}
```

**Alternatives considered**: `query_posts()` — explicitly rejected (global query corruption, breaks pagination). `WP_Query` on archive template — correct for page templates, but `archive-product.php` should use the main query to keep `the_posts_pagination()` working without extra configuration.

---

## Decision 2 — Product gallery: `get_attached_media()` + `wp_get_attachment_image()`

**Decision**: Use `get_attached_media( 'image', get_the_ID() )` to retrieve all images attached to the product post. For each attachment, render the thumbnail via `wp_get_attachment_image( $attachment->ID, 'product-thumbnail' )` (registered in Phase 3 as 400×300). Each thumbnail is wrapped in an `<a>` linking to `wp_get_attachment_image_url( $attachment->ID, 'full' )`.

**Rationale**: `get_attached_media()` is the idiomatic WordPress API for querying media attached to a specific post — no ACF, no custom meta required. `wp_get_attachment_image()` generates a complete, accessible `<img>` tag with `srcset` and `sizes` automatically. The featured image post ID is excluded from `get_attached_media()` results naturally since it is set via `_thumbnail_id` meta — however to guarantee no duplication the featured image ID should be excluded explicitly from the gallery loop using `get_post_thumbnail_id()`.

**Alt text pattern**:
```php
$alt = get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true );
if ( empty( $alt ) ) {
    $alt = get_the_title();
}
```

**Alternatives considered**: `wp_get_attachment_image_src()` — returns array of URL/width/height, requires manual `<img>` construction, loses `srcset`/`sizes`. Rejected in favour of `wp_get_attachment_image()`.

---

## Decision 3 — Attachment alt text fallback

**Decision**: For each gallery image, read alt text from post meta key `_wp_attachment_image_alt` via `get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true )`. When the value is empty, fall back to `get_the_title()` (the product title).

**Rationale**: Confirmed via `/speckit.clarify`. This is the same meta key WordPress itself reads to populate the `alt` attribute in the Media Library and in Gutenberg. Using it directly is consistent with platform behaviour and avoids duplicating logic.

**Alternatives considered**: Always using the product title — rejected (ignores meaningful media library alt text). Skipping alt entirely for fallback — rejected (accessibility violation).

---

## Decision 4 — Archive pagination: `the_posts_pagination()` works correctly on `archive-product.php`

**Decision**: Use `the_posts_pagination()` (no custom arguments needed) on `archive-product.php` and `archive.php`.

**Rationale**: Both `archive-product.php` and `archive.php` use the main WordPress query (`$wp_query`) — they never instantiate a custom `WP_Query`. Since `the_posts_pagination()` reads `$wp_query->max_num_pages` internally, it works correctly with no extra arguments on true archive templates. This contrasts with Phase 7's `page-products.php` which requires `paginate_links()` with explicit args because it uses a custom `WP_Query`.

**Alternatives considered**: `paginate_links()` with explicit args — unnecessary overhead when main query is in use; correct but verbose. Rejected in favour of `the_posts_pagination()`.

---

## Decision 5 — Sidebar registration: new `inc/widgets.php`, loaded from `functions.php`

**Decision**: Create `inc/widgets.php` containing both the `register_sidebar()` call (on `widgets_init` hook) and the `pre_get_posts` sort hook from Decision 1. Load it from `functions.php` via `require_once get_template_directory() . '/inc/widgets.php';`.

**Rationale**: `functions.php` already uses the pattern of delegating theme feature sets to separate `inc/*.php` files (setup.php, enqueue.php, custom-post-types.php, helpers.php, customizer.php). Adding sidebar registration and archive hooks to the same new file keeps `functions.php` clean and co-locates archive-related behaviour with widget configuration. An alternative of adding `register_sidebar()` directly in `inc/setup.php` was rejected — `setup.php`'s `after_setup_theme` hook fires before `widgets_init` and is semantically scoped to non-widget theme setup.

**`register_sidebar()` args**:
```php
add_action( 'widgets_init', 'egyptian_limestones_register_sidebars' );
function egyptian_limestones_register_sidebars() {
    register_sidebar( array(
        'name'          => __( 'Main Sidebar', 'egyptian-limestones' ),
        'id'            => 'main-sidebar',
        'description'   => __( 'Widgets in this area are shown on blog posts and archive pages.', 'egyptian-limestones' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget__title">',
        'after_title'   => '</h2>',
    ) );
}
```

**Alternatives considered**: Inline in `inc/setup.php` — wrong hook (`after_setup_theme` vs `widgets_init`). Inline in `functions.php` — breaks separation of concerns, inconsistent with existing pattern.

---

## Decision 6 — Schema.org Product microdata: inline on `<article>` element

**Decision**: `single-product.php` wraps its content in `<article itemscope itemtype="https://schema.org/Product">` with `itemprop="name"` on `<h1>`, `itemprop="description"` on the excerpt `<div>`, and `itemprop="image"` on the featured image `<img>`. No JSON-LD block; inline microdata only.

**Rationale**: Consistent with Phase 3's `inc/helpers.php` approach for LocalBusiness (JSON-LD is used there because LocalBusiness data is not visible on-page). For Product, the name, description, and image are all visible DOM elements — inline microdata avoids duplication. `itemprop="image"` is added directly to the `<img>` element generated by `the_post_thumbnail()`, which requires using `the_post_thumbnail()` with the `wp_get_attachment_image_attributes` filter or writing the `<img>` manually. The simpler approach is to call `get_the_post_thumbnail()` and add the itemprop manually via the filter hook — or wrap in a `<div>` with `itemprop="image"` pointing to the image URL via `<meta>`. The practical solution: use `<div itemprop="image">` wrapping the featured image output, since modifying `the_post_thumbnail()`'s attributes inline requires a filter.

**Implementation pattern**:
```php
<article itemscope itemtype="https://schema.org/Product">
    <h1 class="product-single__title" itemprop="name"><?php echo esc_html( get_the_title() ); ?></h1>
    <div class="product-single__excerpt" itemprop="description"><?php the_excerpt(); ?></div>
    <div class="product-single__featured-image" itemprop="image">
        <?php the_post_thumbnail( 'product-large' ); ?>
    </div>
</article>
```

**Alternatives considered**: JSON-LD block in `<head>` — requires echoing post data into a `<script>` tag; more complex escaping; inconsistent with visible content. Modifying `the_post_thumbnail()` via filter — overengineered for one template. Both rejected.

---

## Decision 7 — Breadcrumbs on `single-product.php`: direct call, not `page-hero.php`

**Decision**: `single-product.php` calls `egyptian_limestones_breadcrumbs()` directly (not via `get_template_part( 'template-parts/pages/page-hero' )`). The product gallery and title are displayed within the template, not under a page hero banner.

**Rationale**: The `page-hero.php` template part is scoped to WordPress Pages — it reads `the_title()` from the current page context and uses the customizer hero background image. On a CPT single post, a full-bleed page hero is not specified in the spec. The breadcrumbs helper is a standalone function available anywhere in the template stack.

**Alternatives considered**: Reusing `page-hero.php` — requires adding `$args` to override title, which the spec explicitly ruled out. Custom hero for product single — not in spec scope.

---

## Decision 8 — Related products: `WP_Query` with `post__not_in`

**Decision**: Fetch related products with a new `WP_Query` on the single product template. Scope: same `product_category` term, exclude current post (`post__not_in`), `posts_per_page => 3`, `orderby => 'rand'`.

**Implementation pattern**:
```php
$terms = get_the_terms( get_the_ID(), 'product_category' );
if ( $terms && ! is_wp_error( $terms ) ) {
    $term_ids = wp_list_pluck( $terms, 'term_id' );
    $related  = new WP_Query( array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 3,
        'post__not_in'   => array( get_the_ID() ),
        'orderby'        => 'rand',
        'tax_query'      => array(
            array(
                'taxonomy' => 'product_category',
                'field'    => 'term_id',
                'terms'    => $term_ids,
            ),
        ),
    ) );
}
```
Always call `wp_reset_postdata()` after the related products loop.

**Alternatives considered**: `$posts_per_page => -1` — rejected (no upper bound on related products is bad for performance). Using the first term only — simpler but arbitrary when multi-category products exist. Using `term_id` array covers multi-category membership.

---

## Decision 9 — `searchform.php` mechanism: `get_search_form()` auto-discovery

**Decision**: WordPress's `get_search_form()` automatically uses `searchform.php` in the theme root when present — no custom function registration needed. The template must output a `<form>` with `role="search"`, `action="<?php echo esc_url( home_url( '/' ) ); ?>"`, `method="get"`, a hidden `<label>`, a text `<input name="s">`, and a submit `<button>`.

**Rationale**: Standard WordPress search form override mechanism. Confirmed by WordPress core template hierarchy documentation. The `name="s"` attribute is required — WordPress reads the `s` query param for search queries.

**Alternatives considered**: Custom function echoing HTML — unnecessary; `searchform.php` is exactly the right hook for this.

---

## Decision 10 — `archive-product.php` handles both CPT archive and taxonomy term archives

**Decision**: A single `archive-product.php` file handles both `/products/` (CPT archive) and `/product-category/{slug}/` (taxonomy term archive). The template detects the context using `is_post_type_archive('product')` and `is_tax('product_category')` to display the correct `<h1>` content.

**Rationale**: WordPress's template hierarchy selects `archive-product.php` for `product_category` taxonomy archives before falling back to `archive.php`. The spec (FR-005, FR-006) requires this single file to serve both contexts. A single template avoids code duplication.

**H1 pattern**:
```php
if ( is_tax( 'product_category' ) ) {
    $term = get_queried_object();
    echo '<h1>' . esc_html( $term->name ) . '</h1>';
} else {
    echo '<h1>' . esc_html__( 'Our Products', 'egyptian-limestones' ) . '</h1>';
}
```

**Alternatives considered**: Separate `taxonomy-product_category.php` — would duplicate the archive grid and category filter logic. Rejected.
