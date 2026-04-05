# Implementation Plan: Single & Archive Templates (Phase 8)

**Branch**: `009-single-archive-templates` | **Date**: 2026-04-04 | **Spec**: [spec.md](spec.md)
**Input**: Feature specification from `/specs/009-single-archive-templates/spec.md`

## Summary

Phase 8 creates nine WordPress template files at the theme root plus one new `inc/widgets.php` file, covering the full WordPress template hierarchy for the Egyptian Limestones theme: a rich single-product template with gallery, schema.org microdata, and related products; a full product CPT/taxonomy archive with server-side sort control via `pre_get_posts`; default fallback templates for archives, posts, pages, 404, and search; a custom search form; a sidebar template; and the "Main Sidebar" widget area registration. No new CPTs, no plugins, no Composer. `functions.php` gains one `require_once` line.

## Technical Context

**Language/Version**: PHP 8.0+ / WordPress 6.0+
**Primary Dependencies**: WordPress core only — `get_attached_media()`, `get_post_meta()`, `wp_get_attachment_image()`, `wp_get_attachment_image_url()`, `the_posts_pagination()`, `dynamic_sidebar()`, `register_sidebar()`, `get_search_form()`, `get_search_query()`, `sanitize_key()`, `add_query_arg()`, `remove_query_arg()`, `wp_list_pluck()`, `pre_get_posts` hook, `widgets_init` hook
**Storage**: WordPress posts table (product CPT, posts), terms tables (product_category), postmeta table (5 product spec fields + `_wp_attachment_image_alt`) — all read-only, via WordPress core APIs
**Testing**: Manual with `WP_DEBUG true`; visual inspection per quickstart.md checklist
**Target Platform**: WordPress 6.0+ theme (MAMP local, PHP 8.0+)
**Project Type**: WordPress theme template library
**Performance Goals**: No measurable regression — one additional `WP_Query` per single product page (related products, max 3 posts); all other templates use the main query
**Constraints**: No plugins, no Composer; all output escaped; `query_posts()` prohibited — use `pre_get_posts`; `paginate_links()` only on custom `WP_Query` (page templates); `the_posts_pagination()` on true archive templates
**Scale/Scope**: 10 new files (9 theme root templates + 1 `inc/widgets.php`) + 1 line change to `functions.php`

## Constitution Check

Constitution file is the default unfilled template — no project-specific gates are defined. Standard WordPress coding standards apply (escaped outputs, no direct DB queries, no plugins, no `query_posts()`).

**Gate status**: Pass — no violations.

## Project Structure

### Documentation (this feature)

```text
specs/009-single-archive-templates/
├── plan.md              ← this file
├── research.md          ← Phase 0 output
├── data-model.md        ← Phase 1 output
├── quickstart.md        ← Phase 1 output
└── tasks.md             ← Phase 2 output (/speckit.tasks — not yet created)
```

### Source Code Layout

```text
single-product.php                     NEW — CPT single product template
archive-product.php                    NEW — CPT + product_category taxonomy archive
archive.php                            NEW — default archive fallback
single.php                             NEW — default single post fallback
page.php                               NEW — default page fallback (minimal, no sidebar)
404.php                                NEW — 404 error page
search.php                             NEW — search results page
searchform.php                         NEW — custom search form (loaded by get_search_form())
sidebar.php                            NEW — sidebar widget area template

inc/
├── widgets.php                        NEW — register_sidebar() + pre_get_posts sort hook
├── setup.php                          NO CHANGE
├── enqueue.php                        NO CHANGE
├── custom-post-types.php              NO CHANGE
├── helpers.php                        NO CHANGE
└── customizer.php                     NO CHANGE

functions.php                          MODIFIED — adds require_once for inc/widgets.php
```

**Structure decision**: Single-project WordPress theme. All new files at theme root per WordPress template hierarchy requirements. Supporting PHP logic in `inc/widgets.php`. No template parts needed — all new files are standalone templates that call existing component template parts.

## Phase 0: Research

**Status**: Complete — see [research.md](research.md).

Key decisions resolved:

| # | Decision | Outcome |
|---|----------|---------|
| 1 | Archive sort control | `pre_get_posts` hook (not `query_posts`) — preserves global `$wp_query` for `the_posts_pagination()` |
| 2 | Gallery API | `get_attached_media( 'image', get_the_ID() )` + `wp_get_attachment_image()` for thumbnails |
| 3 | Gallery alt text fallback | `get_post_meta( $id, '_wp_attachment_image_alt', true )` → product title when empty |
| 4 | Archive pagination | `the_posts_pagination()` (no args needed on true archive templates using main query) |
| 5 | Sidebar registration | New `inc/widgets.php` with `widgets_init` hook; loaded from `functions.php` |
| 6 | Schema.org microdata | Inline on `<article>` — `itemprop="name"`, `itemprop="description"`, `itemprop="image"` wrapper |
| 7 | Breadcrumbs on single product | Direct `egyptian_limestones_breadcrumbs()` call (not page-hero template part) |
| 8 | Related products | `WP_Query` with `post__not_in`, `tax_query` on `term_id`, `posts_per_page => 3`, `orderby => 'rand'` |
| 9 | Search form mechanism | `searchform.php` at theme root; auto-used by `get_search_form()` |
| 10 | archive-product.php scope | Handles both `/products/` and `/product-category/{slug}/` — single file, context detection via `is_tax()` |

## Phase 1: Design

### Component Blueprints

---

#### `inc/widgets.php` — NEW

Two responsibilities: sidebar registration and archive sort hook.

```php
<?php
/**
 * Sidebar registration and archive query modifications.
 *
 * Registers the Main Sidebar widget area and hooks into pre_get_posts
 * to apply sort parameters on the product CPT and taxonomy archives.
 *
 * @package Egyptian_Limestones
 */

add_action( 'widgets_init', 'egyptian_limestones_register_sidebars' );
/**
 * Register widget areas.
 */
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

add_action( 'pre_get_posts', 'egyptian_limestones_sort_products_archive' );
/**
 * Apply sort parameters to the product CPT and taxonomy archive main query.
 *
 * @param WP_Query $query
 */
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

---

#### `functions.php` — MODIFIED

Add one `require_once` line after the existing four `inc/` requires:

```php
require_once get_template_directory() . '/inc/widgets.php';
```

---

#### `single-product.php` — NEW

WordPress single template for the `product` CPT.

```php
<?php
/**
 * Single product template.
 *
 * @package Egyptian_Limestones
 */
get_header();
?>
<main id="main" class="site-main">
    <?php while ( have_posts() ) : the_post(); ?>
    <article
        class="product-single"
        itemscope
        itemtype="https://schema.org/Product"
    >

        <!-- 1. Gallery -->
        <section class="product-gallery" aria-label="<?php esc_attr_e( 'Product images', 'egyptian-limestones' ); ?>">
            <div class="product-gallery__main" itemprop="image">
                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'product-large', array( 'class' => 'product-gallery__featured-img' ) ); ?>
                <?php else : ?>
                    <img
                        class="product-gallery__featured-img product-gallery__featured-img--placeholder"
                        src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/product-placeholder.jpg' ); ?>"
                        alt="<?php esc_attr_e( 'No image available', 'egyptian-limestones' ); ?>"
                    />
                <?php endif; ?>
            </div>
            <?php
            $gallery_images  = get_attached_media( 'image', get_the_ID() );
            $featured_img_id = (int) get_post_thumbnail_id();
            $extra_images    = array_filter(
                $gallery_images,
                function ( $attachment ) use ( $featured_img_id ) {
                    return (int) $attachment->ID !== $featured_img_id;
                }
            );
            if ( ! empty( $extra_images ) ) : ?>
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
        </section>

        <!-- 2. Header: categories, title, excerpt -->
        <div class="product-single__header">
            <?php
            $terms = get_the_terms( get_the_ID(), 'product_category' );
            if ( $terms && ! is_wp_error( $terms ) ) : ?>
                <div class="product-single__categories">
                    <?php foreach ( $terms as $term ) : ?>
                        <a
                            class="product-single__category-badge"
                            href="<?php echo esc_url( get_term_link( $term ) ); ?>"
                        ><?php echo esc_html( $term->name ); ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <h1 class="product-single__title" itemprop="name"><?php echo esc_html( get_the_title() ); ?></h1>

            <?php if ( has_excerpt() ) : ?>
                <div class="product-single__excerpt" itemprop="description">
                    <?php the_excerpt(); ?>
                </div>
            <?php endif; ?>

            <?php
            get_template_part(
                'template-parts/components/button',
                null,
                array(
                    'text'  => __( 'Request a Quote', 'egyptian-limestones' ),
                    'url'   => esc_url( home_url( '/contact/' ) . '?subject=' . rawurlencode( 'Enquiry: ' . get_the_title() ) ),
                    'style' => 'primary',
                    'size'  => 'md',
                )
            );
            ?>
        </div>

        <!-- 3. Breadcrumbs -->
        <div class="product-single__breadcrumbs">
            <?php egyptian_limestones_breadcrumbs(); ?>
        </div>

        <!-- 4. Specifications -->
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

        <!-- 5. Full content -->
        <div class="product-single__content">
            <?php the_content(); ?>
        </div>

        <!-- 6. Related products -->
        <?php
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

    </article>
    <?php endwhile; ?>

    <?php get_template_part( 'template-parts/sections/cta' ); ?>
</main>
<?php get_footer(); ?>
```

---

#### `archive-product.php` — NEW

Handles both the CPT archive (`/products/`) and `product_category` taxonomy term archives (`/product-category/{slug}/`). Uses the main WordPress query — no custom `WP_Query`.

Structure:
1. Archive hero: `<h1>` (context-dependent title), breadcrumbs, optional term description.
2. Category filter bar: "All Products" link + one link per category term (hide_empty: true). Active state via `is_tax()` context detection.
3. Sort control: "Newest" / "A → Z" links with `?orderby=title`.
4. Products grid: loop via `product-card` component.
5. Empty state fallback.
6. Pagination: `the_posts_pagination()`.

```php
<?php
/**
 * Product CPT archive template.
 *
 * Handles both /products/ (CPT archive) and /product-category/{slug}/ (taxonomy archive).
 *
 * @package Egyptian_Limestones
 */
get_header();

$active_orderby = isset( $_GET['orderby'] ) ? sanitize_key( $_GET['orderby'] ) : 'date';
$queried_object = get_queried_object();
$is_tax         = is_tax( 'product_category' );
?>
<main id="main" class="site-main">
    <div class="product-archive">

        <!-- 1. Archive hero -->
        <div class="archive-hero">
            <h1 class="archive-hero__title">
                <?php
                if ( $is_tax ) {
                    echo esc_html( $queried_object->name );
                } else {
                    esc_html_e( 'Our Products', 'egyptian-limestones' );
                }
                ?>
            </h1>
            <?php egyptian_limestones_breadcrumbs(); ?>
            <?php if ( $is_tax ) : ?>
                <div class="archive-hero__description">
                    <?php echo wp_kses_post( term_description() ); ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- 2. Category filter -->
        <?php
        $categories = get_terms( array(
            'taxonomy'   => 'product_category',
            'hide_empty' => true,
        ) );
        ?>
        <nav class="archive-filter" aria-label="<?php esc_attr_e( 'Filter by category', 'egyptian-limestones' ); ?>">
            <?php $all_active = ! $is_tax; ?>
            <a
                class="archive-filter__link <?php echo $all_active ? 'is-active' : ''; ?>"
                href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>"
                <?php echo $all_active ? 'aria-current="true"' : ''; ?>
            ><?php esc_html_e( 'All Products', 'egyptian-limestones' ); ?></a>
            <?php if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) : ?>
                <?php foreach ( $categories as $cat ) : ?>
                    <?php $cat_active = $is_tax && (int) $queried_object->term_id === (int) $cat->term_id; ?>
                    <a
                        class="archive-filter__link <?php echo $cat_active ? 'is-active' : ''; ?>"
                        href="<?php echo esc_url( get_term_link( $cat ) ); ?>"
                        <?php echo $cat_active ? 'aria-current="true"' : ''; ?>
                    ><?php echo esc_html( $cat->name ); ?></a>
                <?php endforeach; ?>
            <?php endif; ?>
        </nav>

        <!-- 3. Sort control -->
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

        <!-- 4. Products grid or empty state -->
        <?php if ( have_posts() ) : ?>
            <div class="archive-grid">
                <?php while ( have_posts() ) : the_post(); ?>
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
            <?php the_posts_pagination( array(
                'prev_text' => __( '&laquo; Previous', 'egyptian-limestones' ),
                'next_text' => __( 'Next &raquo;', 'egyptian-limestones' ),
            ) ); ?>
        <?php else : ?>
            <p class="archive-empty"><?php esc_html_e( 'No products found. Please check back soon.', 'egyptian-limestones' ); ?></p>
        <?php endif; ?>

    </div>
</main>
<?php get_footer(); ?>
```

---

#### `archive.php` — NEW

Default archive fallback for categories, tags, authors, and date archives.

Structure: archive title + description + breadcrumbs → post card list → pagination → sidebar.

```php
<?php
/**
 * Default archive template.
 *
 * @package Egyptian_Limestones
 */
get_header();
?>
<main id="main" class="site-main">
    <div class="post-archive">
        <div class="post-archive__main">
            <header class="post-archive__header">
                <h1 class="post-archive__title"><?php the_archive_title(); ?></h1>
                <?php the_archive_description( '<div class="post-archive__description">', '</div>' ); ?>
                <?php egyptian_limestones_breadcrumbs(); ?>
            </header>

            <?php if ( have_posts() ) : ?>
                <div class="post-archive__list">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <article class="post-card">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a class="post-card__image-link" href="<?php echo esc_url( get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
                                    <?php the_post_thumbnail( 'medium', array( 'class' => 'post-card__image' ) ); ?>
                                </a>
                            <?php endif; ?>
                            <div class="post-card__body">
                                <h2 class="post-card__title">
                                    <a class="post-card__title-link" href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
                                </h2>
                                <p class="post-card__meta">
                                    <time class="post-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                                    <span class="post-card__author"><?php echo esc_html( get_the_author() ); ?></span>
                                </p>
                                <p class="post-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
                                <a class="post-card__more btn btn--secondary btn--sm" href="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'Read More', 'egyptian-limestones' ); ?></a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                <?php the_posts_pagination( array(
                    'prev_text' => __( '&laquo; Previous', 'egyptian-limestones' ),
                    'next_text' => __( 'Next &raquo;', 'egyptian-limestones' ),
                ) ); ?>
            <?php else : ?>
                <p class="post-archive__empty"><?php esc_html_e( 'No posts found.', 'egyptian-limestones' ); ?></p>
            <?php endif; ?>
        </div>
        <?php get_sidebar(); ?>
    </div>
</main>
<?php get_footer(); ?>
```

---

#### `single.php` — NEW

Default single post template. Breadcrumbs → title → meta → featured image → content → tags → post nav → comments → sidebar.

```php
<?php
/**
 * Default single post template.
 *
 * @package Egyptian_Limestones
 */
get_header();
?>
<main id="main" class="site-main">
    <div class="post-single">
        <div class="post-single__main">
            <?php while ( have_posts() ) : the_post(); ?>
                <article class="post-single__article">
                    <?php egyptian_limestones_breadcrumbs(); ?>

                    <h1 class="post-single__title"><?php echo esc_html( get_the_title() ); ?></h1>

                    <p class="post-single__meta">
                        <time class="post-single__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                        <span class="post-single__author"><?php echo esc_html( get_the_author() ); ?></span>
                    </p>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-single__featured-image">
                            <?php the_post_thumbnail( 'large' ); ?>
                        </div>
                    <?php endif; ?>

                    <div class="post-single__content">
                        <?php the_content(); ?>
                    </div>

                    <?php
                    $tags = get_the_tags();
                    if ( $tags && ! is_wp_error( $tags ) ) : ?>
                        <div class="post-single__tags">
                            <?php foreach ( $tags as $tag ) : ?>
                                <a class="post-single__tag" href="<?php echo esc_url( get_tag_link( $tag ) ); ?>"><?php echo esc_html( $tag->name ); ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <nav class="post-single__nav" aria-label="<?php esc_attr_e( 'Post navigation', 'egyptian-limestones' ); ?>">
                        <?php
                        $prev = get_previous_post();
                        $next = get_next_post();
                        if ( $prev ) : ?>
                            <a class="post-single__nav-link post-single__nav-link--prev" href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><?php esc_html_e( '&laquo; Previous', 'egyptian-limestones' ); ?></a>
                        <?php endif; ?>
                        <?php if ( $next ) : ?>
                            <a class="post-single__nav-link post-single__nav-link--next" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><?php esc_html_e( 'Next &raquo;', 'egyptian-limestones' ); ?></a>
                        <?php endif; ?>
                    </nav>

                    <?php comments_template(); ?>
                </article>
            <?php endwhile; ?>
        </div>
        <?php get_sidebar(); ?>
    </div>
</main>
<?php get_footer(); ?>
```

---

#### `page.php` — NEW

Minimal fallback page template. No sidebar (Phase 7 dedicated page templates handle all intentional page designs).

```php
<?php
/**
 * Default page template (minimal fallback — no sidebar).
 *
 * @package Egyptian_Limestones
 */
get_header();
?>
<main id="main" class="site-main">
    <div class="post-page">
        <?php while ( have_posts() ) : the_post(); ?>
            <article class="post-page__article">
                <?php egyptian_limestones_breadcrumbs(); ?>
                <h1 class="post-page__title"><?php echo esc_html( get_the_title() ); ?></h1>
                <div class="post-page__content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</main>
<?php get_footer(); ?>
```

---

#### `404.php` — NEW

```php
<?php
/**
 * 404 error page template.
 *
 * @package Egyptian_Limestones
 */
get_header();
?>
<main id="main" class="site-main">
    <div class="page-404">
        <p class="page-404__code" aria-hidden="true">404</p>
        <h1 class="page-404__title"><?php esc_html_e( 'Page Not Found', 'egyptian-limestones' ); ?></h1>
        <p class="page-404__message"><?php esc_html_e( 'Sorry, the page you are looking for does not exist. Try searching for what you need, or return to the homepage.', 'egyptian-limestones' ); ?></p>
        <?php get_search_form(); ?>
        <?php
        get_template_part(
            'template-parts/components/button',
            null,
            array(
                'text'  => __( 'Back to Home', 'egyptian-limestones' ),
                'url'   => home_url( '/' ),
                'style' => 'secondary',
                'size'  => 'md',
            )
        );
        ?>
    </div>
</main>
<?php get_footer(); ?>
```

---

#### `search.php` — NEW

```php
<?php
/**
 * Search results template.
 *
 * @package Egyptian_Limestones
 */
get_header();
$search_query = get_search_query();
global $wp_query;
$result_count = (int) $wp_query->found_posts;
?>
<main id="main" class="site-main">
    <div class="search-results">

        <h1 class="search-results__title">
            <?php
            /* translators: %s: search query */
            printf(
                esc_html__( 'Search Results for: %s', 'egyptian-limestones' ),
                '<span class="search-results__query">' . esc_html( $search_query ) . '</span>'
            );
            ?>
        </h1>

        <?php if ( $result_count > 0 ) : ?>
            <p class="search-results__count">
                <?php
                printf(
                    /* translators: %d: number of results */
                    esc_html( _n( '%d result', '%d results', $result_count, 'egyptian-limestones' ) ),
                    (int) $result_count
                );
                ?>
            </p>
        <?php endif; ?>

        <?php get_search_form(); ?>

        <?php if ( have_posts() ) : ?>
            <div class="search-results__list">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article class="search-card">
                        <h2 class="search-card__title">
                            <a class="search-card__link" href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
                        </h2>
                        <p class="search-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
                    </article>
                <?php endwhile; ?>
            </div>
            <?php the_posts_pagination( array(
                'prev_text' => __( '&laquo; Previous', 'egyptian-limestones' ),
                'next_text' => __( 'Next &raquo;', 'egyptian-limestones' ),
            ) ); ?>
        <?php else : ?>
            <p class="search-results__empty"><?php esc_html_e( 'No results found. Try a different search term.', 'egyptian-limestones' ); ?></p>
            <?php get_search_form(); ?>
        <?php endif; ?>

    </div>
</main>
<?php get_footer(); ?>
```

---

#### `searchform.php` — NEW

WordPress auto-uses this file when `get_search_form()` is called. Must output a complete form with `role="search"`, `name="s"`, and the current query pre-populated.

```php
<?php
/**
 * Custom search form template.
 *
 * Used by get_search_form() automatically when present in the theme root.
 *
 * @package Egyptian_Limestones
 */
?>
<form
    role="search"
    method="get"
    class="search-form"
    action="<?php echo esc_url( home_url( '/' ) ); ?>"
>
    <label class="screen-reader-text" for="search-input-<?php echo esc_attr( uniqid() ); ?>">
        <?php esc_html_e( 'Search for:', 'egyptian-limestones' ); ?>
    </label>
    <input
        type="search"
        id="search-input-<?php echo esc_attr( uniqid() ); ?>"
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

**Note on `uniqid()`**: The `<label for>` and `<input id>` both use the same `uniqid()` call within a single PHP execution, but since `uniqid()` is called twice, the IDs will differ. The correct pattern is to assign to a variable first: `$uid = esc_attr( uniqid() );` then use `$uid` in both attributes.

**Corrected pattern**:
```php
<?php $search_uid = esc_attr( uniqid( 'search-', true ) ); ?>
<label class="screen-reader-text" for="<?php echo $search_uid; ?>">
<input ... id="<?php echo $search_uid; ?>" ...>
```

---

#### `sidebar.php` — NEW

```php
<?php
/**
 * Sidebar template.
 *
 * Renders the Main Sidebar widget area. Called via get_sidebar().
 *
 * @package Egyptian_Limestones
 */
if ( ! is_active_sidebar( 'main-sidebar' ) ) {
    return;
}
?>
<aside class="sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'egyptian-limestones' ); ?>">
    <?php dynamic_sidebar( 'main-sidebar' ); ?>
</aside>
```

---

### Section Refactor Map

| File | Status | Change |
|------|--------|--------|
| `functions.php` | Modified | Add `require_once get_template_directory() . '/inc/widgets.php';` |
| `inc/widgets.php` | New | Sidebar registration + archive sort hook |
| `single-product.php` | New | — |
| `archive-product.php` | New | — |
| `archive.php` | New | — |
| `single.php` | New | — |
| `page.php` | New | — |
| `404.php` | New | — |
| `search.php` | New | — |
| `searchform.php` | New | — |
| `sidebar.php` | New | — |

### Class Name Inventory (new BEM blocks)

| Block | Template |
|-------|----------|
| `product-single` | `single-product.php` |
| `product-gallery` | `single-product.php` |
| `product-gallery__main` | `single-product.php` |
| `product-gallery__strip` | `single-product.php` |
| `product-gallery__item` | `single-product.php` |
| `product-gallery__link` | `single-product.php` |
| `product-gallery__link--lightbox` | `single-product.php` (modifier) |
| `product-specs` | `single-product.php` |
| `product-related` | `single-product.php` |
| `product-archive` | `archive-product.php` |
| `archive-hero` | `archive-product.php` |
| `archive-filter` | `archive-product.php` |
| `archive-sort` | `archive-product.php` |
| `archive-grid` | `archive-product.php` |
| `archive-empty` | `archive-product.php` |
| `post-archive` | `archive.php` |
| `post-card` | `archive.php`, `search.php` |
| `post-single` | `single.php` |
| `post-page` | `page.php` |
| `page-404` | `404.php` |
| `search-results` | `search.php` |
| `search-card` | `search.php` |
| `search-form` | `searchform.php` |
| `sidebar` | `sidebar.php` |
| `widget` | `sidebar.php` (via `register_sidebar` wrapper) |

### Post-Design Constitution Re-check

No violations. All changes are confined to PHP templates and one new `inc/` file. One custom `WP_Query` on the single product page (related products, max 3 posts). All other templates use the main query. No plugins introduced. All output escaped per FR-016. `pre_get_posts` used instead of `query_posts()` per research Decision 1.

## Complexity Tracking

No constitution violations. Table not required.
