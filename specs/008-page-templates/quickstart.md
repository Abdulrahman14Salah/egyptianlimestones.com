# Quickstart: Page Templates (Phase 7)

**Branch**: `008-page-templates` | **Date**: 2026-04-04

## What is being built

9 new PHP files providing four WordPress page templates (About, Services, Contact, Products) plus one shared page hero template part and four page-specific content template parts.

## Prerequisites

- Phase 6 complete: all six components in `template-parts/components/` exist and function.
- `egyptian_limestones_breadcrumbs()` available in `inc/helpers.php` (already exists).
- `product_category` taxonomy and `product` CPT registered (Phase 5 — already exists).

## File creation order

1. `template-parts/pages/page-hero.php` — required by all four templates
2. `page-about.php` + `template-parts/pages/about/content-about.php`
3. `page-services.php` + `template-parts/pages/services/content-services.php`
4. `page-contact.php` + `template-parts/pages/contact/content-contact.php`
5. `page-products.php` + `template-parts/pages/products/content-products.php`

## Verifying each page

After creating each template pair, in WordPress admin:
1. Create a new Page
2. Set Template to the new template name
3. Publish and visit the page URL

## Products page setup note

The CPT archive already exists at `/products/` (registered in Phase 5 with `has_archive => true`). The `page-products.php` template is a separate WordPress Page. Assign it a distinct slug (e.g., `product-catalogue`) to avoid URL conflict with the CPT archive. The CPT archive will be given its own template (`archive-product.php`) in Phase 8.

## Key patterns used

### Page template structure (all four)
```php
<?php get_header(); ?>
<main id="main" class="site-main">
    <div class="page-wrapper">
        <?php get_template_part( 'template-parts/pages/page-hero' ); ?>
        <?php get_template_part( 'template-parts/pages/{page}/content-{page}' ); ?>
    </div>
</main>
<?php get_footer(); ?>
```

### Page hero (no $args — reads from context)
```php
<?php
$hero_bg = get_theme_mod( 'hero_background_image' )
    ?: get_template_directory_uri() . '/assets/images/hero-fallback.jpg';
?>
<section class="section-page-hero" style="background-image: url('<?php echo esc_url( $hero_bg ); ?>');" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
    <div class="section-page-hero__overlay"></div>
    <div class="section-page-hero__content">
        <h1 class="section-page-hero__title"><?php the_title(); ?></h1>
        <?php egyptian_limestones_breadcrumbs(); ?>
    </div>
</section>
```

### Products page: reading the category filter
```php
$active_category = sanitize_title( wp_unslash( $_GET['product_category'] ?? '' ) );
$paged           = max( 1, get_query_var( 'page' ) );
```

### Products page: category filter bar
```php
$terms = get_terms( array( 'taxonomy' => 'product_category', 'hide_empty' => true ) );
$page_url = get_permalink();

// "All Products" link
$is_all_active = empty( $active_category );
echo '<a href="' . esc_url( $page_url ) . '"'
   . ( $is_all_active ? ' class="products-filter__link products-filter__link--active is-active" aria-current="true"' : ' class="products-filter__link"' )
   . '>' . esc_html__( 'All Products', 'egyptian-limestones' ) . '</a>';

// Category links
foreach ( $terms as $term ) {
    $is_active = ( $active_category === $term->slug );
    $url       = add_query_arg( 'product_category', $term->slug, $page_url );
    echo '<a href="' . esc_url( $url ) . '"'
       . ( $is_active ? ' class="products-filter__link products-filter__link--active is-active" aria-current="true"' : ' class="products-filter__link"' )
       . '>' . esc_html( $term->name ) . '</a>';
}
```

### Products page: pagination
```php
if ( $products_query->max_num_pages > 1 ) {
    echo paginate_links( array(
        'base'      => trailingslashit( get_permalink() ) . '%_%',
        'format'    => 'page/%#%',
        'current'   => $paged,
        'total'     => $products_query->max_num_pages,
        'prev_text' => __( '&laquo; Previous', 'egyptian-limestones' ),
        'next_text' => __( 'Next &raquo;', 'egyptian-limestones' ),
    ) );
}
```

## Testing checklist

- [ ] All four templates appear in WordPress page editor "Template" dropdown
- [ ] Page hero renders on all four pages with correct `<h1>` and breadcrumbs
- [ ] Products page: all products shown with no `?product_category`
- [ ] Products page: filtered correctly when `?product_category=tiles` (or other seeded slug)
- [ ] Products page: "All Products" link is active when no filter, inactive otherwise
- [ ] Products page: pagination appears with 13+ products, absent with 12 or fewer
- [ ] Products page: fallback message when no products or zero-result category
- [ ] Contact page: `contact-info` component renders correctly
- [ ] About page: Mission, Vision, and four Values cards render via `feature-card`
- [ ] About page: shared CTA section renders at bottom
- [ ] Services page: six service cards, four process steps, five+ FAQ items
- [ ] `WP_DEBUG` enabled: zero PHP warnings on any page
