# Implementation Plan: Page Templates (Phase 7)

**Branch**: `008-page-templates` | **Date**: 2026-04-04 | **Spec**: [spec.md](spec.md)
**Input**: Feature specification from `/specs/008-page-templates/spec.md`

## Summary

Phase 7 creates four WordPress page templates (About, Services, Contact, Products) plus one shared page hero partial and four page-specific content template parts — nine new PHP files in total. No new database entities, no new PHP functions, no plugins. All dynamic data comes from WordPress core APIs already available from Phases 4–6. The Products page introduces a category-filtered product listing with server-side pagination via a custom `WP_Query`.

## Technical Context

**Language/Version**: PHP 8.0+ / WordPress 6.0+
**Primary Dependencies**: WordPress core only — `get_template_part()` (WP 5.5+ `$args` parameter), `wp_parse_args()`, `get_theme_mod()`, `WP_Query`, `get_terms()`, `paginate_links()`, `sanitize_title()`, `wp_unslash()`
**Storage**: WordPress options table (theme mods via `get_theme_mod()`) — read only; no writes. WordPress posts/terms tables via `WP_Query` and `get_terms()` — read only.
**Testing**: Manual with `WP_DEBUG true`; visual inspection per quickstart checklist
**Target Platform**: WordPress 6.0+ theme (MAMP local, PHP 8.0+)
**Project Type**: WordPress theme page template library
**Performance Goals**: No measurable change — static PHP template rendering; one new `WP_Query` per Products page load (same cost as homepage products section)
**Constraints**: No plugins, no Composer; `get_template_part()` for all partials; all output escaped; `$_GET` input sanitized via `sanitize_title()` before use in queries
**Scale/Scope**: 9 new files (4 page templates + 1 shared partial + 4 content partials)

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

Constitution file is the default unfilled template — no project-specific gates are defined. Standard WordPress coding standards apply (escaped outputs, no direct DB queries, no plugins).

**Gate status**: Pass — no violations.

## Project Structure

### Documentation (this feature)

```text
specs/008-page-templates/
├── plan.md              ← this file
├── research.md          ← Phase 0 output
├── data-model.md        ← Phase 1 output
├── quickstart.md        ← Phase 1 output
└── tasks.md             ← Phase 2 output (/speckit.tasks — not yet created)
```

### Source Code Layout

```text
page-about.php                                     NEW — WordPress page template
page-services.php                                  NEW — WordPress page template
page-contact.php                                   NEW — WordPress page template
page-products.php                                  NEW — WordPress page template

template-parts/
└── pages/
    ├── page-hero.php                              NEW — shared page hero (no $args)
    ├── about/
    │   └── content-about.php                     NEW
    ├── services/
    │   └── content-services.php                  NEW
    ├── contact/
    │   └── content-contact.php                   NEW
    └── products/
        └── content-products.php                  NEW

inc/
└── helpers.php                                   NO CHANGE
```

**Structure decision**: Single-project WordPress theme. All page template parts live in `template-parts/pages/` with one subdirectory per page. No new PHP functions registered in `functions.php` or `inc/`.

## Phase 0: Research

**Status**: Complete — see [research.md](research.md).

Key decisions resolved:

| # | Decision | Outcome |
|---|----------|---------|
| 1 | Breadcrumb helper | `egyptian_limestones_breadcrumbs()` — already exists, no new code |
| 2 | Page hero BEM block | `section-page-hero` — distinct block from homepage `section-hero` |
| 3 | Category filter param source | `sanitize_title( wp_unslash( $_GET['product_category'] ?? '' ) )` |
| 4 | Pagination on custom `WP_Query` | `paginate_links()` with explicit `total` and `base` args; `get_query_var('page')` for paged |
| 5 | Products page URL vs CPT archive | Page template at admin-assigned URL; CPT archive at `/products/` is separate (Phase 8) |
| 6 | Mission/Vision & Values cards | `feature-card` component for all six cards |
| 7 | Service card links | All six link to `home_url( '/contact/' )` |
| 8 | "All Products" reset link | First item in filter bar; `is-active` / `aria-current="true"` when no filter active |
| 9 | Page hero `$args` | None — reads entirely from WordPress context (`the_title()`, `get_theme_mod()`) |

## Phase 1: Design

### Component Blueprints

#### `page-about.php` / `page-services.php` / `page-contact.php` / `page-products.php`

All four page templates follow the same outer structure:

```php
<?php
/**
 * Template Name: {Name}
 * @package Egyptian_Limestones
 */
get_header();
?>
<main id="main" class="site-main">
    <div class="page-wrapper">
        <?php get_template_part( 'template-parts/pages/page-hero' ); ?>
        <?php get_template_part( 'template-parts/pages/{page}/content-{page}' ); ?>
    </div>
</main>
<?php get_footer(); ?>
```

#### `template-parts/pages/page-hero.php`

No `$args`. Reads from context only.

```php
<?php
$hero_bg = get_theme_mod( 'hero_background_image' );
if ( empty( $hero_bg ) ) {
    $hero_bg = get_template_directory_uri() . '/assets/images/hero-fallback.jpg';
}
?>
<section
    class="section-page-hero"
    style="background-image: url('<?php echo esc_url( $hero_bg ); ?>');"
    aria-label="<?php echo esc_attr( get_the_title() ); ?>"
>
    <div class="section-page-hero__overlay"></div>
    <div class="section-page-hero__content">
        <h1 class="section-page-hero__title"><?php the_title(); ?></h1>
        <?php egyptian_limestones_breadcrumbs(); ?>
    </div>
</section>
```

#### `template-parts/pages/about/content-about.php`

Four sections in order:

1. **Company Story** — two-column layout (`about-story__grid`): left column is an image placeholder `<div class="about-story__image" aria-hidden="true"></div>`; right column has `section-header` component (eyebrow "Our Story", H2 title), paragraphs of company history copy.

2. **Mission & Vision** — wrapper `<div class="mission-vision__grid">` containing two `feature-card` components:
   - Mission: `array( 'icon' => '', 'title' => __('Our Mission', ...), 'description' => '...' )`
   - Vision: `array( 'icon' => '', 'title' => __('Our Vision', ...), 'description' => '...' )`

3. **Our Values** — wrapper `<div class="values__grid">` containing four `feature-card` components:
   - Quality, Integrity, Innovation, Customer Focus

4. **CTA** — `get_template_part( 'template-parts/sections/cta' )`

#### `template-parts/pages/services/content-services.php`

Three sections:

1. **Services grid** — intro paragraph + `<div class="services__grid">` with six hardcoded service items (each is a `<div class="service-card">` — NOT using `feature-card` here since each card also contains a CTA link). Each service card contains: icon placeholder `<span class="service-card__icon" aria-hidden="true"></span>`, `<h3 class="service-card__title">`, `<p class="service-card__description">`, and a `button` component via `get_template_part()` with `url => home_url( '/contact/' )`.

2. **How We Work** — `section-header` component + `<ol class="process__steps">` with four `<li class="process__step">` items (Consultation → Selection → Processing → Delivery). Each step has a number, heading, brief description.

3. **FAQ** — `section-header` component + `<div class="faq">` containing five or more `<div class="faq__item">` accordion items. Each item: `<button class="faq__trigger" type="button" aria-expanded="false" aria-controls="faq-{n}">Question</button>` + `<div class="faq__panel" id="faq-{n}" hidden><p class="faq__answer">Answer</p></div>`.

#### `template-parts/pages/contact/content-contact.php`

Two sections:

1. **Contact section** — `<div class="contact-page__grid">`:
   - Left column (`contact-page__form`): `<h2>`, static `<form class="contact-form contact-form--inert" inert>` with Name, Email, Message fields (all `disabled`), submit `<button type="submit" class="btn btn--primary btn--md" disabled>`, and `<p class="contact-form__note">` "coming soon" notice.
   - Right column (`contact-page__info`): `<h2>`, `get_template_part( 'template-parts/components/contact-info' )`, business hours paragraph.

2. **Map section** — `<div class="map-section"><div class="map-section__embed-placeholder" aria-label="..."></div></div>` with the business address echoed below.

#### `template-parts/pages/products/content-products.php`

```php
<?php
$active_category = sanitize_title( wp_unslash( $_GET['product_category'] ?? '' ) );
$paged           = max( 1, get_query_var( 'page' ) );

// Build query args
$query_args = array(
    'post_type'      => 'product',
    'post_status'    => 'publish',
    'posts_per_page' => 12,
    'paged'          => $paged,
    'orderby'        => 'date',
    'order'          => 'DESC',
);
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

1. **Section header** — `section-header` component (eyebrow "Our Products", title "Premium Limestone Collection").

2. **Category filter bar** — `<nav class="products-filter" aria-label="Product categories">`:
   - "All Products" link: `esc_url( get_permalink() )`, active when `$active_category` is empty.
   - One link per `product_category` term (via `get_terms()`), active when slug matches.

3. **Products grid** — conditional:
   - If `have_posts()`: `<div class="products-page__grid">` → loop → `get_template_part( 'template-parts/components/product-card', null, $args )` with fully populated `$args`.
   - Else: `<p class="products-page__empty">` fallback message.

4. **`wp_reset_postdata()`** after loop.

5. **Pagination** — only when `$products_query->max_num_pages > 1`:
   ```php
   echo paginate_links( array(
       'base'      => trailingslashit( get_permalink() ) . '%_%',
       'format'    => 'page/%#%',
       'current'   => $paged,
       'total'     => $products_query->max_num_pages,
       'prev_text' => __( '&laquo; Previous', 'egyptian-limestones' ),
       'next_text' => __( 'Next &raquo;', 'egyptian-limestones' ),
   ) );
   ```

### Section Refactor Map

No existing files are changed in this phase. All nine files are new.

### Class Name Inventory (new BEM blocks)

| Block | Where |
|-------|-------|
| `section-page-hero` | `page-hero.php` |
| `about-story` | `content-about.php` — company story section |
| `mission-vision` | `content-about.php` — mission/vision grid |
| `values` | `content-about.php` — values grid |
| `services` | `content-services.php` — services grid section |
| `service-card` | `content-services.php` — individual service card |
| `process` | `content-services.php` — how we work section |
| `faq` | `content-services.php` — FAQ accordion |
| `contact-page` | `content-contact.php` — outer grid |
| `map-section` | `content-contact.php` — map embed area |
| `products-filter` | `content-products.php` — category filter nav |
| `products-page` | `content-products.php` — grid and empty state |

### Post-Design Constitution Re-check

No violations. All changes are confined to PHP template partials. No new DB queries beyond one `WP_Query` per Products page load. No plugins introduced. All output escaped per FR-013.

## Complexity Tracking

No constitution violations. Table not required.
