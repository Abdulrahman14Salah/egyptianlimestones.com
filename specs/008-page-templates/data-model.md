# Data Model: Page Templates (Phase 7)

**Branch**: `008-page-templates` | **Date**: 2026-04-04

No new database entities are introduced in this phase. All data is read-only, sourced from WordPress core APIs.

---

## Template File Map

| File | Type | WordPress context |
|------|------|-------------------|
| `page-about.php` | Page Template | Assigned to a WordPress Page; `is_page()` = true |
| `page-services.php` | Page Template | Assigned to a WordPress Page |
| `page-contact.php` | Page Template | Assigned to a WordPress Page |
| `page-products.php` | Page Template | Assigned to a WordPress Page |
| `template-parts/pages/page-hero.php` | Template Part | Included by all four page templates |
| `template-parts/pages/about/content-about.php` | Template Part | Included by `page-about.php` |
| `template-parts/pages/services/content-services.php` | Template Part | Included by `page-services.php` |
| `template-parts/pages/contact/content-contact.php` | Template Part | Included by `page-contact.php` |
| `template-parts/pages/products/content-products.php` | Template Part | Included by `page-products.php` |

---

## Data Sources per Template Part

### `page-hero.php`

| Data | Source | API |
|------|--------|-----|
| Background image URL | Customizer `hero_background_image` | `get_theme_mod()` → fallback `get_template_directory_uri() . '/assets/images/hero-fallback.jpg'` |
| Page `<h1>` text | Current page title | `the_title()` |
| Breadcrumb trail | Current page context | `egyptian_limestones_breadcrumbs()` |

No `$args`. Reads entirely from WordPress context.

---

### `content-about.php`

All content is hardcoded static copy (internationalised). No dynamic data sources.

| Component | Via |
|-----------|-----|
| Mission card | `get_template_part( 'template-parts/components/feature-card', null, $args )` |
| Vision card | `get_template_part( 'template-parts/components/feature-card', null, $args )` |
| Values cards (×4) | `get_template_part( 'template-parts/components/feature-card', null, $args )` |
| CTA section | `get_template_part( 'template-parts/sections/cta' )` |

---

### `content-services.php`

All content is hardcoded static copy (internationalised). No dynamic data sources.

| Component | Via |
|-----------|-----|
| Service cards (×6) | Inline HTML with link `home_url( '/contact/' )` |
| FAQ items (×5+) | Inline BEM accordion HTML |

---

### `content-contact.php`

| Data | Source | API |
|------|--------|-----|
| Address, phone, email | Theme Customizer | `contact-info` component via `get_template_part()` |
| Contact form | Static HTML | Hardcoded `inert` `<form>` |
| Map placeholder | Static HTML | Hardcoded `<div>` |

---

### `content-products.php`

| Data | Source | API |
|------|--------|-----|
| Active category slug | URL query string | `sanitize_title( wp_unslash( $_GET['product_category'] ?? '' ) )` |
| All `product_category` terms | Taxonomy | `get_terms( array( 'taxonomy' => 'product_category', 'hide_empty' => true ) )` |
| Products list | Custom `WP_Query` | `post_type => 'product'`, `posts_per_page => 12`, optional `tax_query` |
| Pagination current page | Page query var | `max( 1, get_query_var( 'page' ) )` |
| Product image URL | Post thumbnail | `get_the_post_thumbnail_url( get_the_ID(), 'product-thumbnail' ) ?: ''` |
| Product terms | Taxonomy | `get_the_terms( get_the_ID(), 'product_category' ) ?: array()` |

---

## Component `$args` Contracts (Phase 6, consumed here)

### `feature-card` component (used in about, services)

```php
array(
    'icon'        => '',       // CSS class string, e.g. 'icon-star'. Empty = no icon span rendered.
    'title'       => '',       // H3 heading text. Escaped via esc_html().
    'description' => '',       // Paragraph text. Escaped via esc_html().
)
```

### `product-card` component (used in products)

```php
array(
    'id'            => 0,
    'title'         => '',     // get_the_title()
    'excerpt'       => '',     // get_the_excerpt()
    'permalink'     => '#',    // get_permalink()
    'thumbnail_url' => '',     // get_the_post_thumbnail_url() or ''
    'thumbnail_alt' => '',     // get_the_title() as alt text
    'terms'         => array(),// get_the_terms( id, 'product_category' ) ?: []
)
```

### `contact-info` component (used in contact)

No `$args`. Reads customizer settings internally.

### `button` component (used in about, services, products)

```php
array(
    'text'  => '',        // Button label. esc_html().
    'url'   => '#',       // esc_url().
    'style' => 'primary', // BEM modifier.
    'size'  => 'md',      // BEM modifier.
    'icon'  => '',        // Optional icon CSS class.
)
```

---

## WP_Query: Products Page

```php
// Inputs
$paged           = max( 1, get_query_var( 'page' ) );
$active_category = sanitize_title( wp_unslash( $_GET['product_category'] ?? '' ) );

// Query args
$query_args = array(
    'post_type'      => 'product',
    'post_status'    => 'publish',
    'posts_per_page' => 12,
    'paged'          => $paged,
    'orderby'        => 'date',
    'order'          => 'DESC',
);

// Conditional tax_query
if ( ! empty( $active_category ) ) {
    $query_args['tax_query'] = array(
        array(
            'taxonomy' => 'product_category',
            'field'    => 'slug',
            'terms'    => $active_category,
        ),
    );
}

$products_query = new WP_Query( $query_args );
```

---

## FAQ Accordion Markup Contract (services page)

Structural markup only — no JS in Phase 7. JavaScript activation deferred to Phase 11.

```html
<div class="faq">
    <div class="faq__item">
        <button class="faq__trigger" type="button" aria-expanded="false" aria-controls="faq-1">
            Question text
        </button>
        <div class="faq__panel" id="faq-1" hidden>
            <p class="faq__answer">Answer text</p>
        </div>
    </div>
    <!-- repeat for each FAQ item -->
</div>
```

**Notes**:
- `<button type="button">` prevents form submission if nested in a form.
- `aria-expanded="false"` and `hidden` on panel = correct collapsed state by default.
- `aria-controls` references the panel `id` for ARIA mapping.
- JavaScript in Phase 11 toggles `aria-expanded` and removes/adds `hidden`.
