# Data Model: Homepage Template (Phase 5)

**Branch**: `006-homepage-template` | **Date**: 2026-04-03

---

## Entities

### 1. Customizer Settings (Theme Mods)

All values retrieved via `get_theme_mod( $key, $default )`. Stored in WordPress options table under `theme_mods_{theme_slug}`.

| Setting Key | Type | Default | Sanitizer | Registered In | Notes |
|---|---|---|---|---|---|
| `hero_title` | `string` | `'Premium Egyptian Limestone'` | `sanitize_text_field` | Phase 2 (existing) | H1 in hero section |
| `hero_subtitle` | `string` | `'Direct from the Quarries of Egypt'` | `sanitize_text_field` | Phase 2 (existing) | Subtitle paragraph in hero |
| `hero_button_text` | `string` | `'View Products'` | `sanitize_text_field` | Phase 2 (existing) | Primary CTA button label |
| `hero_button_url` | `url` | `'/products/'` (fallback in template) | `esc_url_raw` | Phase 2 (existing) | Primary CTA button href |
| `hero_background_image` | `url` | `''` (triggers bundled fallback) | `esc_url_raw` | **Phase 5 (NEW)** | Hero bg image; falls back to `assets/images/hero-fallback.jpg` |
| `contact_phone` | `string` | `''` | `sanitize_text_field` | Phase 2 (existing) | Displayed in contact-preview |
| `contact_email` | `string` | `'info@egyptianlimestones.com'` | `sanitize_email` | Phase 2 (existing) | Displayed in contact-preview + schema |
| `contact_address` | `string` | `''` | `sanitize_text_field` | Phase 2 (existing) | Displayed in contact-preview + schema |

**Validation rules**:
- All text fields: non-empty check in template; show field only if not empty, or use default fallback.
- `hero_background_image`: if empty, use `get_template_directory_uri() . '/assets/images/hero-fallback.jpg'`.
- All URL fields: output via `esc_url()` in templates.

---

### 2. Product (WP_Query result)

Queried from WordPress posts table. Post type: `product`. Registered in Phase 4.

| Attribute | Source | Notes |
|---|---|---|
| Post ID | `$post->ID` | Used to pass context to product-card partial |
| Title | `get_the_title()` | Displayed in product card (Phase 6) |
| Excerpt | `get_the_excerpt()` | Short description in product card |
| Featured Image URL | `get_the_post_thumbnail_url( $post->ID, 'medium' )` | Thumbnail in product card; CPT supports `thumbnail` |
| Permalink | `get_permalink()` | Link to single product page |
| Product Categories | `get_the_terms( $post->ID, 'product_category' )` | Optional label in product card |

**Query constraints**:
```
post_type      => 'product'
post_status    => 'publish'
posts_per_page => 6
orderby        => 'date'
order          => 'DESC'
```

**Empty state**: When `$query->have_posts()` returns false, render:
```html
<p class="products-section__empty">
    Products coming soon. Please check back later.
</p>
```

---

### 3. Homepage Template Structure

Logical assembly of all section template parts. No persistent data entity.

| File | Section ID | Heading Level | Primary Data Source |
|---|---|---|---|
| `front-page.php` | — | — | Orchestrator only |
| `template-parts/sections/hero.php` | `#hero` | H1 | Customizer: `hero_title`, `hero_subtitle`, `hero_background_image` |
| `template-parts/sections/about.php` | `#about` | H2 | Hardcoded (static copy + stats) |
| `template-parts/sections/products.php` | `#products` | H2 | WP_Query: `product` CPT |
| `template-parts/sections/why-choose-us.php` | `#why-choose-us` | H2 / H3 | Hardcoded (6 feature cards) |
| `template-parts/sections/cta.php` | `#cta` | H2 | Hardcoded |
| `template-parts/sections/contact-preview.php` | `#contact` | H2 | Customizer: `contact_phone`, `contact_email`, `contact_address` |

---

### 4. Schema.org LocalBusiness (JSON-LD)

Embedded in `contact-preview.php`. Populated from customizer settings at render time.

```json
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "Egyptian Limestones",
  "email": "<contact_email>",
  "telephone": "<contact_phone>",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "<contact_address>"
  }
}
```

**Output rule**: Fields with empty customizer values are omitted from the JSON-LD object (do not output empty `""` values for telephone/address). `name` is always present as a hardcoded constant.

---

## State Transitions

No state transitions apply. This feature renders read-only display templates. All data mutations (publishing products, updating customizer settings) occur via WordPress admin UI and are outside this feature's scope.
