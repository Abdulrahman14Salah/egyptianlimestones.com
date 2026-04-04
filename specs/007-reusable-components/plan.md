# Implementation Plan: Reusable Component Library (Phase 6)

**Branch**: `007-reusable-components` | **Date**: 2026-04-04 | **Spec**: [spec.md](spec.md)  
**Input**: Feature specification from `/specs/007-reusable-components/spec.md`

## Summary

Phase 6 creates five new self-contained PHP component template parts (`button`, `section-header`, `feature-card`, `stat-item`, `contact-info`) and refactors the existing `product-card` to accept data exclusively via `$args`. All six homepage section template parts are then updated to delegate their inline UI markup to these shared components. No new database entities, no plugins, no JavaScript. The only new file beyond PHP is the `assets/images/product-placeholder.jpg` asset required by the refactored product card.

## Technical Context

**Language/Version**: PHP 8.0+ / WordPress 6.0+  
**Primary Dependencies**: WordPress core only — `get_template_part()` (WP 5.5+ `$args` parameter), `wp_parse_args()`, `get_theme_mod()`, `WP_Query`, `get_the_terms()`  
**Storage**: WordPress options table (theme mods via `get_theme_mod()`) — read only; no writes  
**Testing**: Manual with `WP_DEBUG true`; grep-based regression check for legacy class patterns  
**Target Platform**: WordPress 6.0+ theme (MAMP local, PHP 8.0+)  
**Project Type**: WordPress theme component library  
**Performance Goals**: No measurable change — static PHP template rendering; no new queries  
**Constraints**: No plugins, no Composer; `get_template_part()` only for partials; all output escaped  
**Scale/Scope**: 6 new/refactored component files, 6 section template part refactors, 1 new image asset

## Constitution Check

Constitution file is the default unfilled template — no project-specific gates are defined. Standard WordPress coding standards apply (escaped outputs, no direct DB queries, no plugins).

**Gate status**: Pass — no violations.

## Project Structure

### Documentation (this feature)

```text
specs/007-reusable-components/
├── plan.md              ← this file
├── research.md          ← Phase 0 output
├── data-model.md        ← Phase 1 output
├── quickstart.md        ← Phase 1 output
└── tasks.md             ← Phase 2 output (/speckit.tasks — not yet created)
```

### Source Code Layout

```text
template-parts/
├── components/
│   ├── button.php                   NEW
│   ├── section-header.php           NEW
│   ├── feature-card.php             NEW
│   ├── stat-item.php                NEW
│   ├── contact-info.php             NEW
│   └── product-card.php             REFACTOR (exists — Loop-dependent → $args-driven)
└── sections/
    ├── hero.php                     REFACTOR (2 hardcoded buttons → button component)
    ├── about.php                    REFACTOR (3 stat items + 1 button → components)
    ├── why-choose-us.php            REFACTOR (section header + 6 feature cards → components)
    ├── cta.php                      REFACTOR (1 button → button component)
    ├── contact-preview.php          REFACTOR (inline contact block → contact-info component)
    └── products.php                 REFACTOR (section header + card call + footer button → components)

assets/
└── images/
    ├── hero-fallback.jpg            EXISTING (untouched)
    └── product-placeholder.jpg     NEW ASSET (dedicated card thumbnail placeholder)

inc/
└── helpers.php                     NO CHANGE (JSON-LD LocalBusiness schema stays as-is)
```

**Structure decision**: Single-project WordPress theme. All component partials live in `template-parts/components/`. No new PHP include files, no new functions registered in `functions.php`.

## Phase 0: Research

**Status**: Complete — see [research.md](research.md).

Key decisions resolved:

| # | Decision | Outcome |
|---|----------|---------|
| 1 | `get_template_part()` data passing pattern | `$args` third parameter + `wp_parse_args()` defaults |
| 2 | Clickable card technique | Stretched link via CSS class markers in PHP; `::after` is Phase 9 |
| 3 | Icon argument format | CSS class string → `<span class="icon {class}" aria-hidden="true">` |
| 4 | Address multi-line escaping | `nl2br( esc_html( $address ) )` |
| 5 | Button class migration | `button button--*` → `btn btn--{style} btn--{size}` (SC-003 permits) |
| 6 | Schema.org approach | Inline microdata on contact-info; existing JSON-LD in helpers.php untouched |
| 7 | `about.php` section header | NOT delegated to section-header component (incompatible grid layout) |
| 8 | Product data in Loop | Caller (`products.php`) reads Loop data and passes as `$args` |
| 9 | Product placeholder image | New asset at `assets/images/product-placeholder.jpg` |

## Phase 1: Design

### Component Contracts

No external API contracts. All components are internal PHP template partials. See [data-model.md](data-model.md) for full `$args` schemas and rendered HTML structures.

### Component Implementation Blueprints

#### `button.php`

```php
<?php
$args = wp_parse_args( $args ?? [], [
    'text'  => '',
    'url'   => '#',
    'style' => 'primary',
    'size'  => 'md',
    'icon'  => '',
] );
$classes = 'btn btn--' . esc_attr( $args['style'] ) . ' btn--' . esc_attr( $args['size'] );
?>
<a class="<?php echo $classes; ?>" href="<?php echo esc_url( $args['url'] ); ?>">
    <?php if ( ! empty( $args['icon'] ) ) : ?>
        <span class="icon <?php echo esc_attr( $args['icon'] ); ?>" aria-hidden="true"></span>
    <?php endif; ?>
    <?php echo esc_html( $args['text'] ); ?>
</a>
```

#### `section-header.php`

```php
<?php
$args = wp_parse_args( $args ?? [], [
    'eyebrow'   => '',
    'title'     => '',
    'subtitle'  => '',
    'alignment' => 'center',
] );
?>
<div class="section-header section-header--<?php echo esc_attr( $args['alignment'] ); ?>">
    <?php if ( ! empty( $args['eyebrow'] ) ) : ?>
        <span class="section-header__eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></span>
    <?php endif; ?>
    <h2 class="section-header__title"><?php echo esc_html( $args['title'] ); ?></h2>
    <?php if ( ! empty( $args['subtitle'] ) ) : ?>
        <p class="section-header__subtitle"><?php echo esc_html( $args['subtitle'] ); ?></p>
    <?php endif; ?>
</div>
```

#### `feature-card.php`

```php
<?php
$args = wp_parse_args( $args ?? [], [
    'icon'        => '',
    'title'       => '',
    'description' => '',
] );
?>
<div class="feature-card">
    <?php if ( ! empty( $args['icon'] ) ) : ?>
        <span class="icon <?php echo esc_attr( $args['icon'] ); ?> feature-card__icon" aria-hidden="true"></span>
    <?php endif; ?>
    <h3 class="feature-card__title"><?php echo esc_html( $args['title'] ); ?></h3>
    <p class="feature-card__description"><?php echo esc_html( $args['description'] ); ?></p>
</div>
```

#### `stat-item.php`

```php
<?php
$args = wp_parse_args( $args ?? [], [
    'number' => '',
    'label'  => '',
] );
?>
<div class="stat-item">
    <span class="stat-item__number"><?php echo esc_html( $args['number'] ); ?></span>
    <span class="stat-item__label"><?php echo esc_html( $args['label'] ); ?></span>
</div>
```

#### `contact-info.php`

```php
<?php
$address = get_theme_mod( 'contact_address', '' );
$phone   = get_theme_mod( 'contact_phone', '' );
$email   = get_theme_mod( 'contact_email', '' );

if ( empty( $address ) && empty( $phone ) && empty( $email ) ) {
    return;
}
?>
<div class="contact-info" itemscope itemtype="https://schema.org/LocalBusiness">
    <?php if ( ! empty( $address ) ) : ?>
        <p class="contact-info__address" itemprop="address">
            <?php echo nl2br( esc_html( $address ) ); ?>
        </p>
    <?php endif; ?>
    <?php if ( ! empty( $phone ) ) : ?>
        <p class="contact-info__phone">
            <a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^+\d]/', '', $phone ) ); ?>" itemprop="telephone">
                <?php echo esc_html( $phone ); ?>
            </a>
        </p>
    <?php endif; ?>
    <?php if ( ! empty( $email ) ) : ?>
        <p class="contact-info__email">
            <a href="<?php echo esc_url( 'mailto:' . $email ); ?>" itemprop="email">
                <?php echo esc_html( $email ); ?>
            </a>
        </p>
    <?php endif; ?>
</div>
```

### Section Refactor Map

| Section | Components used | Inline markup removed |
|---------|----------------|----------------------|
| `hero.php` | `button` ×2 | 2× `<a class="button ...">` |
| `about.php` | `stat-item` ×3, `button` ×1 | 3× `about__stat` divs, 1× `<a class="button ...">` |
| `why-choose-us.php` | `section-header` ×1, `feature-card` ×6 | Eyebrow+H2 header block, 6× `features__card` divs |
| `cta.php` | `button` ×1 | 1× `<a class="button ...">` |
| `contact-preview.php` | `contact-info` ×1 | Address/phone/email block in `contact__info` div |
| `products.php` | `section-header` ×1, `product-card` (via `$args`), `button` ×1 | Eyebrow+H2+subtitle header block, footer `<a class="button ...">` |

### Class Name Changes (SC-003 — standardisation permitted)

| Old pattern | New pattern | Where |
|-------------|-------------|-------|
| `button button--primary` | `btn btn--primary btn--md` | All sections |
| `button button--secondary` | `btn btn--secondary btn--md` | hero.php, about.php |
| `features__card` | `feature-card` | why-choose-us.php |
| `features__icon` | `feature-card__icon` (via icon arg) | why-choose-us.php |
| `features__card-title` | `feature-card__title` | why-choose-us.php |
| `features__card-body` | `feature-card__description` | why-choose-us.php |
| `about__stat` / `about__stat-value` / `about__stat-label` | `stat-item` / `stat-item__number` / `stat-item__label` | about.php |
| `eyebrow` (generic class) | `section-header__eyebrow` | why-choose-us.php, products.php |
| `section-features__title` / `section-products__title` | `section-header__title` | why-choose-us.php, products.php |
| `product-card__link` (outer `<a>` wrapper) | removed; `product-card__title-link` on title `<a>` | product-card.php |

### Post-Design Constitution Re-check

No violations. All changes are confined to PHP template partials. No new DB queries, no plugins introduced, all output escaped per FR-019.

## Complexity Tracking

No constitution violations. Table not required.
