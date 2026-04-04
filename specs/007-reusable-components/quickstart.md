# Quickstart: Reusable Component Library (Phase 6)

## Prerequisites

- Phase 5 (006-homepage-template) merged and functional.
- All six section template parts exist in `template-parts/sections/`.
- WordPress 6.0+ with `WP_DEBUG true` in `wp-config.php` during development.
- MAMP (or equivalent) running with the theme active.

## What This Phase Delivers

Five new component template parts and one refactored component, plus updates to all six homepage sections to delegate to those components. No new pages, CPTs, or customizer settings.

## New Files

```
template-parts/components/button.php
template-parts/components/section-header.php
template-parts/components/feature-card.php
template-parts/components/stat-item.php
template-parts/components/contact-info.php
assets/images/product-placeholder.jpg
```

## Modified Files

```
template-parts/components/product-card.php   (refactor)
template-parts/sections/hero.php             (refactor)
template-parts/sections/about.php            (refactor)
template-parts/sections/why-choose-us.php    (refactor)
template-parts/sections/cta.php              (refactor)
template-parts/sections/contact-preview.php  (refactor)
template-parts/sections/products.php         (refactor)
```

## Calling a Component

All components follow the same calling convention using `get_template_part()` with a `$args` array:

```php
get_template_part(
    'template-parts/components/button',
    null,
    array(
        'text'  => __( 'View Products', 'egyptian-limestones' ),
        'url'   => home_url( '/products/' ),
        'style' => 'primary',
        'size'  => 'lg',
    )
);
```

Inside the component, `$args` is automatically available (WordPress 5.5+). Extract defaults with `wp_parse_args()`:

```php
$args = wp_parse_args(
    $args ?? [],
    array(
        'text'  => '',
        'url'   => '#',
        'style' => 'primary',
        'size'  => 'md',
        'icon'  => '',
    )
);
```

## `contact-info` — no `$args` needed

`contact-info` reads theme mods directly. Call with no arguments:

```php
get_template_part( 'template-parts/components/contact-info' );
```

## Passing product data in the Loop

In `products.php`, read post data within the Loop before calling the component:

```php
while ( $products_query->have_posts() ) :
    $products_query->the_post();
    get_template_part(
        'template-parts/components/product-card',
        null,
        array(
            'id'            => get_the_ID(),
            'title'         => get_the_title(),
            'excerpt'       => get_the_excerpt(),
            'permalink'     => get_permalink(),
            'thumbnail_url' => get_the_post_thumbnail_url( get_the_ID(), 'product-thumbnail' ) ?: '',
            'thumbnail_alt' => get_the_title(),
            'terms'         => get_the_terms( get_the_ID(), 'product_category' ) ?: [],
        )
    );
endwhile;
```

## Verification Checklist

After implementation, verify with `WP_DEBUG true`:

- [ ] Homepage loads with zero PHP warnings or notices.
- [ ] All CTA buttons carry class pattern `btn btn--{style} btn--{size}` (inspect source).
- [ ] Product card with no featured image shows `product-placeholder.jpg`, not `hero-fallback.jpg`.
- [ ] Clicking anywhere on a product card navigates to the product single page.
- [ ] Contact section renders `itemscope itemtype="https://schema.org/LocalBusiness"` on the wrapper.
- [ ] Phone renders as `<a href="tel:...">`, email as `<a href="mailto:...">`.
- [ ] No inline `<a class="button ...">` patterns remain in any section template part (grep check).
- [ ] All six section template parts and five new components pass W3C HTML validation.

## Grep: confirm no legacy button markup remains

```bash
grep -r 'class="button' template-parts/sections/
```

Expected output: no matches.
