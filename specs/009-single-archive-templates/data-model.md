# Data Model: Single & Archive Templates (Phase 8)

**Branch**: `009-single-archive-templates` | **Date**: 2026-04-04 | **Plan**: [plan.md](plan.md)

## Data Sources by Template

| Template | Data Source | WordPress API |
|----------|-------------|---------------|
| `single-product.php` | Current post (product CPT) | `the_title()`, `the_content()`, `the_excerpt()`, `the_post_thumbnail()` |
| `single-product.php` | Product specifications | `get_post_meta( get_the_ID(), 'product_*', true )` |
| `single-product.php` | Gallery images | `get_attached_media( 'image', get_the_ID() )` |
| `single-product.php` | Category terms | `get_the_terms( get_the_ID(), 'product_category' )` |
| `single-product.php` | Related products | `new WP_Query( ... )` with `tax_query` and `post__not_in` |
| `archive-product.php` | Products grid | Main WordPress query (no custom WP_Query) |
| `archive-product.php` | Category terms (filter) | `get_terms( array( 'taxonomy' => 'product_category', 'hide_empty' => true ) )` |
| `archive-product.php` | Current taxonomy term | `get_queried_object()` |
| `archive.php` | Post list | Main WordPress query |
| `single.php` | Current post (any post type) | `the_title()`, `the_content()`, `the_excerpt()`, `the_post_thumbnail()` |
| `page.php` | Current page | `the_title()`, `the_content()` |
| `404.php` | Static content only | No WordPress query |
| `search.php` | Search results | Main WordPress query (pre-populated from `?s=` param) |
| `searchform.php` | Current search query | `get_search_query()` |
| `sidebar.php` | Active widgets | `dynamic_sidebar( 'main-sidebar' )` |

---

## Entity: Product Specification (post meta)

Five post meta fields stored on `product` CPT posts. All optional — the specifications table is omitted entirely when all five are empty.

| Meta Key | Label | Display Order |
|----------|-------|---------------|
| `product_material` | Material | 1 |
| `product_finish` | Finish | 2 |
| `product_dimensions` | Dimensions | 3 |
| `product_color_variations` | Colour Variations | 4 |
| `product_usage` | Typical Usage | 5 |

**Access pattern**:
```php
$specs = array(
    __( 'Material', 'egyptian-limestones' )          => get_post_meta( get_the_ID(), 'product_material', true ),
    __( 'Finish', 'egyptian-limestones' )             => get_post_meta( get_the_ID(), 'product_finish', true ),
    __( 'Dimensions', 'egyptian-limestones' )         => get_post_meta( get_the_ID(), 'product_dimensions', true ),
    __( 'Colour Variations', 'egyptian-limestones' )  => get_post_meta( get_the_ID(), 'product_color_variations', true ),
    __( 'Typical Usage', 'egyptian-limestones' )      => get_post_meta( get_the_ID(), 'product_usage', true ),
);
$has_specs = array_filter( $specs ); // truthy values only
```

**Render rule**: If `$has_specs` is empty → entire `<dl>` is omitted. If non-empty → render only the populated `<dt>`/`<dd>` pairs.

---

## Entity: Attached Gallery Images

Images attached to a product post are fetched via `get_attached_media( 'image', get_the_ID() )`. The featured image is set via `_thumbnail_id` post meta and appears in `get_attached_media()` results — it MUST be excluded from the gallery thumbnail strip.

**Exclusion pattern**:
```php
$gallery_images  = get_attached_media( 'image', get_the_ID() );
$featured_img_id = get_post_thumbnail_id();
foreach ( $gallery_images as $attachment ) {
    if ( (int) $attachment->ID === (int) $featured_img_id ) {
        continue; // skip featured image — already shown above gallery strip
    }
    // render thumbnail
}
```

**Alt text resolution**:
```php
$alt = get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true );
if ( empty( $alt ) ) {
    $alt = get_the_title(); // product title fallback
}
```

**Image sizes used**:
| Context | Registered Size | Dimensions |
|---------|----------------|------------|
| Featured image (large display) | `product-large` | 800×600 |
| Gallery thumbnail | `product-thumbnail` | 400×300 |
| Gallery link target | `full` | Original upload |

---

## Component `$args` Schemas

### `product-card` component (from Phase 6)

```php
array(
    'post_id'   => (int)    // required: WP post ID
    'title'     => (string) // required: product title, esc_html applied in component
    'excerpt'   => (string) // optional: product excerpt
    'image_id'  => (int)    // optional: featured image attachment ID (0 if none)
    'permalink' => (string) // required: product URL
    'terms'     => (array)  // optional: WP_Term objects from get_the_terms()
)
```

**Usage in archive-product.php loop**:
```php
while ( have_posts() ) : the_post();
    get_template_part(
        'template-parts/components/product-card',
        null,
        array(
            'post_id'   => get_the_ID(),
            'title'     => get_the_title(),
            'excerpt'   => get_the_excerpt(),
            'image_id'  => (int) get_post_thumbnail_id(),
            'permalink' => get_permalink(),
            'terms'     => get_the_terms( get_the_ID(), 'product_category' ) ?: array(),
        )
    );
endwhile;
```

### `button` component (from Phase 6)

```php
array(
    'text'  => (string) // required: button label
    'url'   => (string) // required: link href
    'style' => (string) // 'primary' | 'secondary'
    'size'  => (string) // 'sm' | 'md' | 'lg'
)
```

### `section-header` component (from Phase 6)

```php
array(
    'eyebrow'   => (string) // optional: small label above title
    'title'     => (string) // required: main heading text
    'subtitle'  => (string) // optional: paragraph below title
    'alignment' => (string) // 'left' | 'center' | 'right'
)
```

---

## WP_Query Contracts

### Related Products Query (`single-product.php`)

```php
new WP_Query( array(
    'post_type'      => 'product',
    'post_status'    => 'publish',
    'posts_per_page' => 3,
    'post__not_in'   => array( get_the_ID() ),
    'orderby'        => 'rand',
    'tax_query'      => array(
        array(
            'taxonomy' => 'product_category',
            'field'    => 'term_id',
            'terms'    => $term_ids, // array of term_id from get_the_terms()
        ),
    ),
) )
```

**Output**: Up to 3 product card components rendered via `get_template_part()`. If 0 results → related products section is omitted entirely (no heading, no empty grid). Always call `wp_reset_postdata()` after loop.

### Product Archive Main Query modifications via `pre_get_posts`

The main query is modified before it runs — no `WP_Query` instantiation in the template.

| URL param | Query modification |
|-----------|-------------------|
| (default / `?orderby=date`) | `orderby => 'date'`, `order => 'DESC'` |
| `?orderby=title` | `orderby => 'title'`, `order => 'ASC'` |

---

## Sidebar Widget Area Registration

**Widget area ID**: `main-sidebar`

```php
register_sidebar( array(
    'name'          => __( 'Main Sidebar', 'egyptian-limestones' ),
    'id'            => 'main-sidebar',
    'description'   => __( 'Widgets in this area are shown on blog posts and archive pages.', 'egyptian-limestones' ),
    'before_widget' => '<div id="%1$s" class="widget %2$s">',
    'after_widget'  => '</div>',
    'before_title'  => '<h2 class="widget__title">',
    'after_title'   => '</h2>',
) );
```

**Used by**: `sidebar.php` via `dynamic_sidebar( 'main-sidebar' )`, consumed by `single.php` and `archive.php` via `get_sidebar()`.

---

## New BEM Blocks Introduced

| Block | Template | Purpose |
|-------|----------|---------|
| `product-single` | `single-product.php` | Outer article wrapper |
| `product-gallery` | `single-product.php` | Image + thumbnail strip section |
| `product-gallery__main` | `single-product.php` | Featured image area |
| `product-gallery__strip` | `single-product.php` | Thumbnail row (only renders when >0 extra images) |
| `product-gallery__item` | `single-product.php` | Individual thumbnail list item |
| `product-gallery__link` | `single-product.php` | Anchor wrapping thumbnail |
| `product-gallery__link--lightbox` | `single-product.php` | Modifier: JS hook for Phase 11 |
| `product-specs` | `single-product.php` | `<dl>` specifications section |
| `product-related` | `single-product.php` | Related products section |
| `product-archive` | `archive-product.php` | Outer archive wrapper |
| `archive-hero` | `archive-product.php` | Top hero banner (h1 + breadcrumbs) |
| `archive-filter` | `archive-product.php` | Category filter nav |
| `archive-sort` | `archive-product.php` | Sort controls form |
| `archive-grid` | `archive-product.php` | Products grid |
| `archive-empty` | `archive-product.php` | No-products fallback |
| `post-archive` | `archive.php` | Default archive wrapper |
| `post-single` | `single.php` | Default single post wrapper |
| `post-page` | `page.php` | Default page wrapper |
| `page-404` | `404.php` | 404 error page wrapper |
| `search-results` | `search.php` | Search results wrapper |
| `search-form` | `searchform.php` | Custom search form |
| `sidebar` | `sidebar.php` | Sidebar widget area |
