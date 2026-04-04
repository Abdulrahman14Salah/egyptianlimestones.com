# Data Model: Reusable Component Library (Phase 6)

No new database entities are introduced in this phase. All data flows through PHP function arguments (`$args` arrays) and WordPress theme mod settings.

---

## Component Argument Schemas

Each schema lists argument name, type, default, and escaping function used in output.

### `button` — `template-parts/components/button.php`

| Argument | Type   | Default     | Escaping       | Notes |
|----------|--------|-------------|----------------|-------|
| `text`   | string | `''`        | `esc_html()`   | Button label. Empty string renders a button with no label text. |
| `url`    | string | `'#'`       | `esc_url()`    | Falls back to `#` if absent or empty. |
| `style`  | string | `'primary'` | `esc_attr()`   | BEM modifier — produces `btn--{style}`. |
| `size`   | string | `'md'`      | `esc_attr()`   | BEM modifier — produces `btn--{size}`. |
| `icon`   | string | `''`        | `esc_attr()`   | CSS class string. Empty string suppresses icon element entirely. |

**Rendered structure**:
```html
<a class="btn btn--{style} btn--{size}" href="{url}">
  <!-- if icon non-empty: -->
  <span class="icon {icon}" aria-hidden="true"></span>
  {text}
</a>
```

---

### `section-header` — `template-parts/components/section-header.php`

| Argument    | Type   | Default    | Escaping     | Notes |
|-------------|--------|------------|--------------|-------|
| `eyebrow`   | string | `''`       | `esc_html()` | Omitted from output if empty. |
| `title`     | string | `''`       | `esc_html()` | Always rendered (H2). |
| `subtitle`  | string | `''`       | `esc_html()` | Omitted from output if empty. |
| `alignment` | string | `'center'` | `esc_attr()` | One of: `left`, `center`, `right`. Produces `section-header--{alignment}`. |

**Rendered structure**:
```html
<div class="section-header section-header--{alignment}">
  <!-- if eyebrow non-empty: -->
  <span class="section-header__eyebrow">{eyebrow}</span>
  <h2 class="section-header__title">{title}</h2>
  <!-- if subtitle non-empty: -->
  <p class="section-header__subtitle">{subtitle}</p>
</div>
```

---

### `feature-card` — `template-parts/components/feature-card.php`

| Argument      | Type   | Default | Escaping     | Notes |
|---------------|--------|---------|--------------|-------|
| `icon`        | string | `''`    | `esc_attr()` | CSS class string. Empty string suppresses icon element. |
| `title`       | string | `''`    | `esc_html()` | H3 element. |
| `description` | string | `''`    | `esc_html()` | Paragraph element. |

**Rendered structure**:
```html
<div class="feature-card">
  <!-- if icon non-empty: -->
  <span class="icon {icon} feature-card__icon" aria-hidden="true"></span>
  <h3 class="feature-card__title">{title}</h3>
  <p class="feature-card__description">{description}</p>
</div>
```

---

### `stat-item` — `template-parts/components/stat-item.php`

| Argument | Type   | Default | Escaping     | Notes |
|----------|--------|---------|--------------|-------|
| `number` | string | `''`    | `esc_html()` | The stat value (e.g. `"25+"`). String, not int — may include symbols. |
| `label`  | string | `''`    | `esc_html()` | The stat label (e.g. `"Years"`). |

**Rendered structure**:
```html
<div class="stat-item">
  <span class="stat-item__number">{number}</span>
  <span class="stat-item__label">{label}</span>
</div>
```

---

### `contact-info` — `template-parts/components/contact-info.php`

No `$args` — reads directly from theme customizer.

| Theme Mod         | Source                    | Escaping                          | Notes |
|-------------------|---------------------------|-----------------------------------|-------|
| `contact_address` | `get_theme_mod()`         | `nl2br( esc_html() )`             | Multi-line support. Omitted if empty. |
| `contact_phone`   | `get_theme_mod()`         | display: `esc_html()`; href: `esc_url( 'tel:' . preg_replace('/[^+\d]/', '', ...) )` | `tel:` link. Omitted if empty. |
| `contact_email`   | `get_theme_mod()`         | display: `esc_html()`; href: `esc_url( 'mailto:' . ... )` | `mailto:` link. Omitted if empty. |

**Rendered structure**:
```html
<div class="contact-info" itemscope itemtype="https://schema.org/LocalBusiness">
  <!-- if address non-empty: -->
  <p class="contact-info__address" itemprop="address">{nl2br(esc_html(address))}</p>
  <!-- if phone non-empty: -->
  <p class="contact-info__phone">
    <a href="tel:{digits-only}" itemprop="telephone">{phone display}</a>
  </p>
  <!-- if email non-empty: -->
  <p class="contact-info__email">
    <a href="mailto:{email}" itemprop="email">{email display}</a>
  </p>
</div>
```

**Safety**: If all three fields are empty, the component outputs nothing (no empty container).

---

### `product-card` — `template-parts/components/product-card.php` (refactored)

All data passed via `$args`. Caller (e.g. `products.php`) populates args within the Loop.

| Argument          | Type    | Default                          | Escaping           | Notes |
|-------------------|---------|----------------------------------|--------------------|-------|
| `id`              | int     | `0`                              | N/A (int)          | Post ID — used for `get_the_terms()` if terms not pre-fetched. |
| `title`           | string  | `''`                             | `esc_html()`       | Product title. |
| `excerpt`         | string  | `''`                             | `esc_html()`       | Short description. Omitted if empty. |
| `permalink`       | string  | `'#'`                            | `esc_url()`        | Product single page URL. |
| `thumbnail_url`   | string  | `''`                             | `esc_url()`        | Featured image URL. Falls back to placeholder if empty. |
| `thumbnail_alt`   | string  | computed from `title`            | `esc_attr()`       | Image alt text. |
| `terms`           | array   | `[]`                             | `esc_html()`       | Array of `WP_Term` objects or `[]`. |

**Stretched-link marker**: Card wrapper `<article>` carries class `product-card product-card--linked`. The title `<a>` carries class `product-card__title-link`. CSS (Phase 9) applies the `::after` pseudo-element.

**Placeholder**: `get_template_directory_uri() . '/assets/images/product-placeholder.jpg'` when `thumbnail_url` is empty.

---

## Affected Existing Files

| File | Change Type | What changes |
|------|-------------|--------------|
| `template-parts/components/product-card.php` | Refactor | Remove loop-dependent calls; accept full data via `$args` |
| `template-parts/sections/hero.php` | Refactor | 2 hardcoded `<a class="button ...">` → button component |
| `template-parts/sections/about.php` | Refactor | 3 stat items → stat-item component; 1 button → button component |
| `template-parts/sections/why-choose-us.php` | Refactor | Header → section-header component; 6 feature cards → feature-card component |
| `template-parts/sections/cta.php` | Refactor | 1 button → button component |
| `template-parts/sections/contact-preview.php` | Refactor | Inline contact fields → contact-info component |
| `template-parts/sections/products.php` | Refactor | Header → section-header component; card call → pass `$args`; footer button → button component |
| `assets/images/product-placeholder.jpg` | New asset | Dedicated card thumbnail placeholder |

---

## No New Database Entities

This phase introduces no new CPTs, taxonomies, or database tables. All state is:
- Theme mod customizer values (existing: `contact_address`, `contact_phone`, `contact_email`)
- WordPress posts/terms (existing: `product` CPT, `product_category` taxonomy)
