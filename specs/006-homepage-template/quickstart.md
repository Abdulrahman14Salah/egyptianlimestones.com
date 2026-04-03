# Quickstart: Homepage Template (Phase 5)

**Branch**: `006-homepage-template` | **Date**: 2026-04-03

---

## Prerequisites

All of the following must be in place before implementing Phase 5:

- [ ] Phase 2 complete: `inc/customizer.php` registers `hero_title`, `hero_subtitle`, `hero_button_text`, `hero_button_url`, `contact_phone`, `contact_email`, `contact_address`
- [ ] Phase 3 complete: `header.php` and `footer.php` exist and are callable via `get_header()` / `get_footer()`
- [ ] Phase 4 complete: `product` CPT registered and accessible via `WP_Query`
- [ ] Directories exist: `template-parts/sections/`, `template-parts/components/`, `assets/images/`

---

## Implementation Order

Follow this sequence to avoid broken intermediate states:

### Step 1 — Add hero background image customizer control

**File**: `inc/customizer.php`

Inside `egyptian_limestones_customize_register()`, after the `hero_button_url` block, add:

```php
// Hero Background Image.
$wp_customize->add_setting(
    'hero_background_image',
    array(
        'default'           => '',
        'transport'         => 'refresh',
        'sanitize_callback' => 'esc_url_raw',
    )
);
$wp_customize->add_control(
    new WP_Customize_Image_Control(
        $wp_customize,
        'hero_background_image',
        array(
            'label'   => __( 'Hero Background Image', 'egyptian-limestones' ),
            'section' => 'egyptian_limestones_options',
        )
    )
);
```

### Step 2 — Add bundled fallback hero image

Place a limestone-texture JPEG at:
```
assets/images/hero-fallback.jpg
```
Recommended dimensions: 1920×1080px. Referenced in `hero.php` as:
```php
get_template_directory_uri() . '/assets/images/hero-fallback.jpg'
```

### Step 3 — Create `front-page.php`

Structure (logic-free orchestrator):
```php
<?php get_header(); ?>
<main id="main" class="site-main">
    <?php
    get_template_part( 'template-parts/sections/hero' );
    get_template_part( 'template-parts/sections/about' );
    get_template_part( 'template-parts/sections/products' );
    get_template_part( 'template-parts/sections/why-choose-us' );
    get_template_part( 'template-parts/sections/cta' );
    get_template_part( 'template-parts/sections/contact-preview' );
    ?>
</main>
<?php get_footer(); ?>
```

### Step 4 — Create `template-parts/sections/hero.php`

Key requirements:
- Section tag: `<section id="hero" class="section-hero">`
- Background image: retrieve via `get_theme_mod( 'hero_background_image' )`, fall back to bundled asset
- Apply background as inline style on the section or a child container div
- `<h1>`: output `get_theme_mod( 'hero_title', __( 'Premium Egyptian Limestone', 'egyptian-limestones' ) )` via `esc_html()`
- Subtitle `<p>`: output `get_theme_mod( 'hero_subtitle', __( 'Direct from the Quarries of Egypt', 'egyptian-limestones' ) )` via `esc_html()`
- Primary CTA: "View Products" → `esc_url( home_url( '/products/' ) )`
- Secondary CTA: "Contact Us" → `esc_url( home_url( '/contact/' ) )`
- Scroll indicator: `<div class="hero__scroll-indicator" aria-hidden="true">` with a down-arrow SVG or Unicode character

### Step 5 — Create `template-parts/sections/about.php`

Key requirements:
- Section tag: `<section id="about" class="section-about">`
- Two-column layout: `.about__grid` containing `.about__image` (left) and `.about__content` (right)
- Eyebrow: `<p class="eyebrow">About Us</p>` (not a heading)
- `<h2>`: "Supplying Premium Egyptian Limestone Since 1995"
- Two static paragraphs of company copy
- Stats row: `.about__stats` with three `.about__stat` items: "25+ Years", "50+ Countries", "1000+ Projects"
- "Learn More" link: `esc_url( home_url( '/about/' ) )`

### Step 6 — Create `template-parts/sections/products.php`

Key requirements:
- Section tag: `<section id="products" class="section-products">`
- Section header: eyebrow `<p>Our Products</p>`, `<h2>Premium Limestone Collection</h2>`, subtitle `<p>`
- `WP_Query` with args: `post_type => 'product'`, `posts_per_page => 6`, `orderby => 'date'`, `order => 'DESC'`, `post_status => 'publish'`
- Loop: call `get_template_part( 'template-parts/components/product-card' )` for each post
- Empty state: `<p class="products-section__empty">Products coming soon. Please check back later.</p>`
- Always call `wp_reset_postdata()` after the loop
- "View All Products" button: `esc_url( home_url( '/products/' ) )`

### Step 7 — Create `template-parts/sections/why-choose-us.php`

Key requirements:
- Section tag: `<section id="why-choose-us" class="section-features">`
- Eyebrow: `<p class="eyebrow">Why Choose Us</p>`, `<h2>The Egyptian Limestones Difference</h2>`
- `.features__grid` containing 6 `.features__card` items:
  1. Premium Quality
  2. Direct from Quarry
  3. Global Shipping
  4. Competitive Pricing
  5. Custom Cuts
  6. Expert Support
- Each card: `<div class="features__icon" aria-hidden="true">` (icon placeholder), `<h3>`, `<p>`

### Step 8 — Create `template-parts/sections/cta.php`

Key requirements:
- Section tag: `<section id="cta" class="section-cta">`
- Centered container: `.cta__content`
- `<h2>`: "Ready to Transform Your Project?"
- `<p>`: "Get in touch with our experts for a free consultation"
- Button: "Request a Quote" → `esc_url( home_url( '/contact/' ) )`

### Step 9 — Create `template-parts/sections/contact-preview.php`

Key requirements:
- Section tag: `<section id="contact" class="section-contact-preview">`
- Two-column layout: `.contact__grid`
  - Left: `.contact__info` — `<h2>Get In Touch</h2>`, address, phone, email (each escaped and conditionally rendered only if customizer value is not empty)
  - Right: `.contact__form` — inert form (no `action`, no `method`, all fields `disabled`), plus note about Contact Form 7
- JSON-LD `LocalBusiness` schema in `<script type="application/ld+json">` — use `wp_json_encode()` to generate the JSON; omit empty fields
- Business hours: static hardcoded text (e.g., "Mon–Fri: 9am–6pm EET")

---

## Output Escaping Reference

| Context | Function |
|---|---|
| Plain text output | `esc_html()` |
| HTML attribute values | `esc_attr()` |
| URLs (href, src) | `esc_url()` |
| Inline CSS values | `esc_attr()` |
| JSON-LD content | `wp_json_encode()` / `esc_js()` |
| Customizer URL settings (on save) | `esc_url_raw()` (sanitize_callback) |

---

## Verification Checklist

After implementation, verify:

- [ ] Homepage loads at site root with all 6 sections visible
- [ ] Hero title and subtitle reflect customizer values (test by changing in Customizer)
- [ ] Hero background image renders from customizer; falls back to bundled asset when cleared
- [ ] Products grid shows up to 6 newest published products
- [ ] Products grid shows placeholder message when no products are published
- [ ] All 6 feature cards render in why-choose-us section
- [ ] "Request a Quote" links to `/contact/`, "View Products" to `/products/`, "Learn More" to `/about/`
- [ ] Contact section shows phone, email, address from customizer
- [ ] Mini form fields are visibly disabled and cannot be submitted
- [ ] Page passes W3C HTML validator (no heading hierarchy errors, no missing alt attributes)
- [ ] Schema.org JSON-LD is present in page source for contact section
- [ ] `wp_reset_postdata()` called after products WP_Query loop (verify no global `$post` corruption)
