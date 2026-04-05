# Quickstart: Single & Archive Templates (Phase 8)

**Branch**: `009-single-archive-templates` | **Date**: 2026-04-04 | **Plan**: [plan.md](plan.md)

## Code Patterns Reference

### Pattern 1 — Product meta specs block (conditionally rendered `<dl>`)

```php
<?php
$specs = array(
    __( 'Material', 'egyptian-limestones' )         => get_post_meta( get_the_ID(), 'product_material', true ),
    __( 'Finish', 'egyptian-limestones' )            => get_post_meta( get_the_ID(), 'product_finish', true ),
    __( 'Dimensions', 'egyptian-limestones' )        => get_post_meta( get_the_ID(), 'product_dimensions', true ),
    __( 'Colour Variations', 'egyptian-limestones' ) => get_post_meta( get_the_ID(), 'product_color_variations', true ),
    __( 'Typical Usage', 'egyptian-limestones' )     => get_post_meta( get_the_ID(), 'product_usage', true ),
);
$has_specs = array_filter( $specs );
if ( ! empty( $has_specs ) ) : ?>
    <section class="product-specs">
        <h2 class="product-specs__heading"><?php esc_html_e( 'Specifications', 'egyptian-limestones' ); ?></h2>
        <dl class="product-specs__list">
            <?php foreach ( $specs as $label => $value ) : ?>
                <?php if ( ! empty( $value ) ) : ?>
                    <dt class="product-specs__label"><?php echo esc_html( $label ); ?></dt>
                    <dd class="product-specs__value"><?php echo esc_html( $value ); ?></dd>
                <?php endif; ?>
            <?php endforeach; ?>
        </dl>
    </section>
<?php endif; ?>
```

### Pattern 2 — Gallery with featured image exclusion

```php
<?php
$gallery_images  = get_attached_media( 'image', get_the_ID() );
$featured_img_id = (int) get_post_thumbnail_id();
$extra_images    = array_filter(
    $gallery_images,
    function ( $attachment ) use ( $featured_img_id ) {
        return (int) $attachment->ID !== $featured_img_id;
    }
);
?>
<?php if ( ! empty( $extra_images ) ) : ?>
    <ul class="product-gallery__strip">
        <?php foreach ( $extra_images as $attachment ) : ?>
            <?php
            $alt = get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true );
            if ( empty( $alt ) ) {
                $alt = get_the_title();
            }
            ?>
            <li class="product-gallery__item">
                <a
                    class="product-gallery__link product-gallery__link--lightbox"
                    href="<?php echo esc_url( wp_get_attachment_image_url( $attachment->ID, 'full' ) ); ?>"
                >
                    <?php echo wp_get_attachment_image( $attachment->ID, 'product-thumbnail', false, array( 'alt' => esc_attr( $alt ) ) ); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
```

### Pattern 3 — Archive sort control (`?orderby=` param)

```php
<?php $active_orderby = isset( $_GET['orderby'] ) ? sanitize_key( $_GET['orderby'] ) : 'date'; ?>
<div class="archive-sort">
    <a
        class="archive-sort__option <?php echo 'date' === $active_orderby ? 'is-active' : ''; ?>"
        href="<?php echo esc_url( remove_query_arg( 'orderby' ) ); ?>"
        <?php echo 'date' === $active_orderby ? 'aria-current="true"' : ''; ?>
    ><?php esc_html_e( 'Newest', 'egyptian-limestones' ); ?></a>
    <a
        class="archive-sort__option <?php echo 'title' === $active_orderby ? 'is-active' : ''; ?>"
        href="<?php echo esc_url( add_query_arg( 'orderby', 'title' ) ); ?>"
        <?php echo 'title' === $active_orderby ? 'aria-current="true"' : ''; ?>
    ><?php esc_html_e( 'A &rarr; Z', 'egyptian-limestones' ); ?></a>
</div>
```

### Pattern 4 — Search form (`searchform.php`)

```php
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label class="screen-reader-text" for="search-input">
        <?php esc_html_e( 'Search for:', 'egyptian-limestones' ); ?>
    </label>
    <input
        type="search"
        id="search-input"
        class="search-form__input"
        name="s"
        placeholder="<?php esc_attr_e( 'Search&hellip;', 'egyptian-limestones' ); ?>"
        value="<?php echo esc_attr( get_search_query() ); ?>"
    />
    <button type="submit" class="search-form__submit btn btn--primary btn--md">
        <?php esc_html_e( 'Search', 'egyptian-limestones' ); ?>
    </button>
</form>
```

### Pattern 5 — `the_posts_pagination()` on archive templates

```php
<?php the_posts_pagination( array(
    'prev_text' => __( '&laquo; Previous', 'egyptian-limestones' ),
    'next_text' => __( 'Next &raquo;', 'egyptian-limestones' ),
) ); ?>
```

No `total` or `current` args needed — the function reads from the global `$wp_query` automatically.

### Pattern 6 — `get_sidebar()` usage

```php
<?php get_sidebar(); ?>
```

WordPress looks for `sidebar.php` in the theme root. If the "Main Sidebar" has no active widgets, `dynamic_sidebar()` returns `false` and nothing renders.

### Pattern 7 — Related products section (conditional)

```php
<?php
$terms = get_the_terms( get_the_ID(), 'product_category' );
if ( $terms && ! is_wp_error( $terms ) ) :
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
    if ( $related->have_posts() ) : ?>
        <section class="product-related">
            <h2 class="product-related__heading"><?php esc_html_e( 'Related Products', 'egyptian-limestones' ); ?></h2>
            <div class="product-related__grid">
                <?php while ( $related->have_posts() ) : $related->the_post(); ?>
                    <?php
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
                    ?>
                <?php endwhile; ?>
            </div>
        </section>
    <?php endif; ?>
    <?php wp_reset_postdata(); ?>
<?php endif; ?>
```

---

## Testing Checklist

### Pre-flight Setup

Before testing:
1. Enable `WP_DEBUG` and `WP_DEBUG_LOG` in `wp-config.php`.
2. Publish at least 3 products, with:
   - Product 1: featured image + 2 attached images, category "Tiles", all 5 custom fields populated.
   - Product 2: featured image only, no extra images, category "Slabs", no custom fields.
   - Product 3: no featured image, category "Tiles", 2 custom fields populated.
3. Publish at least 1 standard WordPress post (for `single.php` and `archive.php` tests).
4. Publish at least 1 WordPress page without a specific template assigned (for `page.php` test).
5. Add at least 1 widget to the "Main Sidebar" via Appearance > Widgets.

### Single Product Template (`single-product.php`)

- [ ] Load Product 1 URL → gallery shows featured image + 2 thumbnails; `lightbox` class present on each thumbnail link.
- [ ] Load Product 2 URL → no thumbnail strip renders (featured image only in main slot).
- [ ] Load Product 3 URL → placeholder image renders in featured image slot; no broken `<img>`.
- [ ] Product 1 → specs table shows all 5 rows (only populated ones).
- [ ] Product 2 → specs section is entirely absent (no `<dl>`, no heading).
- [ ] Product 3 → specs shows only 2 rows.
- [ ] "Request a Quote" button href contains `?subject=Enquiry%3A+{product-title}`.
- [ ] `schema.org/Product` microdata present on `<article>` element in page source.
- [ ] `itemprop="name"` on `<h1>`, `itemprop="description"` on excerpt wrapper, `itemprop="image"` on featured image wrapper.
- [ ] Related products (Product 1 "Tiles" → shows Product 3 "Tiles", not Product 1 itself).
- [ ] Product 2 "Slabs" alone in category → related products section absent entirely.
- [ ] Breadcrumbs render correctly.
- [ ] Zero PHP warnings in debug log.

### Product Archive (`archive-product.php`)

- [ ] Load `/products/` → `<h1>` "Our Products", products grid visible.
- [ ] Load `/product-category/tiles/` → `<h1>` "Tiles", only Tiles products shown.
- [ ] Sort: click "A → Z" → URL has `?orderby=title` → products sorted alphabetically.
- [ ] Sort: click "Newest" → `?orderby=` param removed → products sorted by date.
- [ ] Active sort option has `is-active` class and `aria-current="true"`.
- [ ] Category filter: "All Products" link active (no filter) / term links active (when on term archive).
- [ ] Pagination renders when > 12 products (set `posts_per_page` to 2 temporarily and publish 3 products to test).
- [ ] `the_posts_pagination()` pagination works on page 2.
- [ ] No products → fallback message shown.
- [ ] Zero PHP warnings.

### 404 Page (`404.php`)

- [ ] Navigate to `/this-url-does-not-exist` → 404 page renders.
- [ ] "404" text visible.
- [ ] `<h1>` "Page Not Found" present.
- [ ] Search form renders and submitting it goes to search results.
- [ ] "Back to Home" button links to `home_url('/')`.

### Search Results (`search.php` + `searchform.php`)

- [ ] Search for known product name → results page shows that product.
- [ ] `<h1>` contains the search query (properly escaped).
- [ ] Result count ("X results for 'query'") visible.
- [ ] Search form pre-populated with current query.
- [ ] Search for `<script>alert(1)</script>` → query is escaped in `<h1>` and input value (no JS execution).
- [ ] Search for term with no matches → "no results" message + search form shown.
- [ ] Pagination renders for multi-page results.

### Default Templates

- [ ] Load a standard page (no template assigned) → `page.php` renders title and content; no sidebar.
- [ ] Load a blog post → `single.php` renders: title, date, author, featured image, content, tags, post navigation, comments section, sidebar with widgets.
- [ ] Load a category archive → `archive.php` renders: archive title, description, post list, sidebar with widgets.

### Sidebar (`sidebar.php`)

- [ ] Appearance > Widgets → "Main Sidebar" widget area visible.
- [ ] Add a "Text" widget to Main Sidebar → widget renders on `single.php` and `archive.php`.
- [ ] Remove all widgets → sidebar renders nothing (no empty `<aside>` with visible styling issues).

### Global Checks

- [ ] `WP_DEBUG` shows zero PHP warnings or notices across all templates.
- [ ] All URLs in output are properly escaped (`esc_url()`).
- [ ] Search query XSS test passes (Pattern 4 above).
- [ ] BEM class names consistent across all new blocks (see data-model.md New BEM Blocks table).

---

## File Checklist

New files to create in this phase:

| File | Type | Notes |
|------|------|-------|
| `single-product.php` | Theme root | CPT single template |
| `archive-product.php` | Theme root | CPT + taxonomy archive |
| `archive.php` | Theme root | Default archive |
| `single.php` | Theme root | Default single post |
| `page.php` | Theme root | Default page (minimal, no sidebar) |
| `404.php` | Theme root | 404 error page |
| `search.php` | Theme root | Search results |
| `searchform.php` | Theme root | Custom search form (used by `get_search_form()`) |
| `sidebar.php` | Theme root | Sidebar widget area |
| `inc/widgets.php` | `inc/` directory | Sidebar registration + archive sort hook |

Existing file to modify:

| File | Change |
|------|--------|
| `functions.php` | Add `require_once get_template_directory() . '/inc/widgets.php';` |
