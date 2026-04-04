# Tasks: Reusable Component Library (Phase 6)

**Input**: Design documents from `/specs/007-reusable-components/`  
**Branch**: `007-reusable-components`  
**Tech stack**: PHP 8.0+ / WordPress 6.0+ core only — `get_template_part()`, `wp_parse_args()`, `get_theme_mod()`, no plugins  
**Prerequisites**: Phase 5 (006-homepage-template) complete — all six section template parts exist and function

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel with other [P] tasks in the same phase (touches different files)
- **[Story]**: Maps to user stories US1–US5 from spec.md
- All paths are relative to theme root: `/Applications/MAMP/htdocs/wordpress/wp-content/themes/new-limestone/`

---

## Phase 1: Setup

**Purpose**: Provide the new binary asset required before any component can use it.

- [ ] T001 Add placeholder image: copy or create a JPEG at `assets/images/product-placeholder.jpg`. It must be a different file from `assets/images/hero-fallback.jpg`. Dimensions should be square or 4:3 landscape to suit a card thumbnail. A solid grey or neutral-texture JPEG is acceptable. This file must exist on disk before T012 can be tested.

**Checkpoint**: `assets/images/product-placeholder.jpg` exists and is a valid JPEG.

---

## Phase 2: Foundational

**Purpose**: No new shared infrastructure required — WordPress core APIs are already bootstrapped by earlier phases. This phase is intentionally empty.  
**Note**: All component files are self-contained; no shared base class or helper registration is needed in `functions.php` or `inc/`.

**⚠️ Dependency rule**: Complete Phase 1 before starting any Phase 3–7 task. Phases 3–6 are independent of each other and can be implemented in parallel. Phase 7 requires ALL of Phases 3–6 to be complete.

---

## Phase 3: User Story 1 — Product Card (Priority: P1) 🎯 MVP

**Goal**: Refactor `template-parts/components/product-card.php` so it accepts all product data via `$args` and uses the dedicated placeholder image.

**Independent test**: Load the homepage. The Products section must render product cards. Each card must: (a) show the featured image or `product-placeholder.jpg` (not `hero-fallback.jpg`), (b) show category badges, (c) show title and excerpt, (d) have an entire-card clickable area. Enable `WP_DEBUG true` and confirm zero PHP warnings.

- [ ] T002 [US1] Rewrite `template-parts/components/product-card.php` completely. The current file uses loop-dependent functions (`get_permalink()`, `get_the_title()`, etc.) — remove all of these. Replace with an `$args`-driven implementation using the exact spec below.

  **Full file content to write**:
  ```php
  <?php
  /**
   * Template part: Product card component.
   *
   * Accepts all data via $args (get_template_part() third parameter, WP 5.5+).
   *
   * @package Egyptian_Limestones
   *
   * @var array $args {
   *     @type int    $id            Post ID.
   *     @type string $title         Product title.
   *     @type string $excerpt       Short description (may be empty).
   *     @type string $permalink     Product single page URL.
   *     @type string $thumbnail_url Featured image URL (empty string if none).
   *     @type string $thumbnail_alt Image alt text.
   *     @type array  $terms         Array of WP_Term objects for product_category (may be empty array).
   * }
   */

  $args = wp_parse_args(
      $args ?? [],
      array(
          'id'            => 0,
          'title'         => '',
          'excerpt'       => '',
          'permalink'     => '#',
          'thumbnail_url' => '',
          'thumbnail_alt' => '',
          'terms'         => array(),
      )
  );

  $placeholder_url = get_template_directory_uri() . '/assets/images/product-placeholder.jpg';
  $image_url       = ! empty( $args['thumbnail_url'] ) ? $args['thumbnail_url'] : $placeholder_url;
  $is_placeholder  = empty( $args['thumbnail_url'] );
  ?>
  <article class="product-card product-card--linked">
      <div class="product-card__image-wrapper">
          <img
              class="product-card__image<?php echo $is_placeholder ? ' product-card__image--placeholder' : ''; ?>"
              src="<?php echo esc_url( $image_url ); ?>"
              alt="<?php echo esc_attr( $args['thumbnail_alt'] ); ?>"
          />
      </div>

      <div class="product-card__content">
          <?php if ( ! empty( $args['terms'] ) && ! is_wp_error( $args['terms'] ) ) : ?>
              <div class="product-card__badges">
                  <?php foreach ( $args['terms'] as $term ) : ?>
                      <span class="product-card__badge"><?php echo esc_html( $term->name ); ?></span>
                  <?php endforeach; ?>
              </div>
          <?php endif; ?>

          <h3 class="product-card__title">
              <a class="product-card__title-link" href="<?php echo esc_url( $args['permalink'] ); ?>">
                  <?php echo esc_html( $args['title'] ); ?>
              </a>
          </h3>

          <?php if ( ! empty( $args['excerpt'] ) ) : ?>
              <p class="product-card__excerpt"><?php echo esc_html( $args['excerpt'] ); ?></p>
          <?php endif; ?>

          <span class="product-card__cta"><?php esc_html_e( 'Learn More', 'egyptian-limestones' ); ?></span>
      </div>
  </article>
  ```

  **Key changes from the old file**:
  - Removed `get_permalink()`, `get_the_title()`, `get_the_excerpt()`, `get_the_terms()`, `has_post_thumbnail()`, `the_post_thumbnail()` — all called from the loop
  - Removed the outer `<a class="product-card__link">` wrapper (invalid HTML for stretched-link pattern)
  - Added `product-card--linked` class on `<article>` (CSS hook for Phase 9 stretched-link)
  - Added `product-card__title-link` class on the title `<a>` (CSS hook for `::after` pseudo-element)
  - Placeholder now uses `assets/images/product-placeholder.jpg` not `hero-fallback.jpg`
  - Removed `<span class="product-card__overlay">` (was inside old outer `<a>`, no longer needed)

- [ ] T003 [US1] Update `template-parts/sections/products.php` to pass `$args` to the product card. In the `while ( $products_query->have_posts() )` loop, replace the bare `get_template_part( 'template-parts/components/product-card' )` call with:

  ```php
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
          'terms'         => get_the_terms( get_the_ID(), 'product_category' ) ?: array(),
      )
  );
  ```

  The rest of `products.php` is unchanged at this point (header and footer button are refactored later in T022 and T023).

---

## Phase 4: User Story 2 — Section Header, Feature Card, Stat Item (Priority: P2)

**Goal**: Create three new component files. These components are independent of each other and can be written in parallel.

**Independent test**: After completing Phase 7 (section refactors), load the homepage. The "Why Choose Us" section must render with a centred `<div class="section-header section-header--center">` containing an eyebrow `<span>` and `<h2>`. Feature cards must each have `<div class="feature-card">` with `feature-card__icon`, `feature-card__title`, `feature-card__description`. The About section must render `<div class="stat-item">` elements with `stat-item__number` and `stat-item__label` spans.

- [ ] T004 [P] [US2] Create `template-parts/components/section-header.php` with the following exact content:

  ```php
  <?php
  /**
   * Template part: Section header component.
   *
   * @package Egyptian_Limestones
   *
   * @var array $args {
   *     @type string $eyebrow   Short label above the title (omitted if empty).
   *     @type string $title     Section heading (H2).
   *     @type string $subtitle  Paragraph below the title (omitted if empty).
   *     @type string $alignment One of: left, center, right. Default: center.
   * }
   */

  $args = wp_parse_args(
      $args ?? [],
      array(
          'eyebrow'   => '',
          'title'     => '',
          'subtitle'  => '',
          'alignment' => 'center',
      )
  );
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

- [ ] T005 [P] [US2] Create `template-parts/components/feature-card.php` with the following exact content:

  ```php
  <?php
  /**
   * Template part: Feature card component.
   *
   * @package Egyptian_Limestones
   *
   * @var array $args {
   *     @type string $icon        CSS class string for the icon span (e.g. "icon-star"). Omitted if empty.
   *     @type string $title       Card heading (H3).
   *     @type string $description Body text (paragraph).
   * }
   */

  $args = wp_parse_args(
      $args ?? [],
      array(
          'icon'        => '',
          'title'       => '',
          'description' => '',
      )
  );
  ?>
  <div class="feature-card">
      <?php if ( ! empty( $args['icon'] ) ) : ?>
          <span class="icon <?php echo esc_attr( $args['icon'] ); ?> feature-card__icon" aria-hidden="true"></span>
      <?php endif; ?>
      <h3 class="feature-card__title"><?php echo esc_html( $args['title'] ); ?></h3>
      <p class="feature-card__description"><?php echo esc_html( $args['description'] ); ?></p>
  </div>
  ```

- [ ] T006 [P] [US2] Create `template-parts/components/stat-item.php` with the following exact content:

  ```php
  <?php
  /**
   * Template part: Stat item component.
   *
   * @package Egyptian_Limestones
   *
   * @var array $args {
   *     @type string $number Stat value string (e.g. "25+").
   *     @type string $label  Stat label (e.g. "Years").
   * }
   */

  $args = wp_parse_args(
      $args ?? [],
      array(
          'number' => '',
          'label'  => '',
      )
  );
  ?>
  <div class="stat-item">
      <span class="stat-item__number"><?php echo esc_html( $args['number'] ); ?></span>
      <span class="stat-item__label"><?php echo esc_html( $args['label'] ); ?></span>
  </div>
  ```

---

## Phase 5: User Story 3 — Button Component (Priority: P3)

**Goal**: Create the button component that all CTA anchors will delegate to.

**Independent test**: After Phase 7 refactors, inspect homepage HTML source. Every CTA anchor must carry the class pattern `btn btn--{style} btn--{size}`. Zero instances of `class="button` must remain in section template parts.

- [ ] T007 [US3] Create `template-parts/components/button.php` with the following exact content:

  ```php
  <?php
  /**
   * Template part: Button component.
   *
   * Renders an anchor element styled as a button. Never renders a <button> element.
   *
   * @package Egyptian_Limestones
   *
   * @var array $args {
   *     @type string $text  Button label text.
   *     @type string $url   Href URL. Defaults to '#' if absent or empty.
   *     @type string $style BEM style modifier (e.g. 'primary', 'secondary'). Default: 'primary'.
   *     @type string $size  BEM size modifier (e.g. 'sm', 'md', 'lg'). Default: 'md'.
   *     @type string $icon  CSS class string for an icon span (e.g. 'icon-arrow'). Omitted if empty.
   * }
   */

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

  $url = ! empty( $args['url'] ) ? $args['url'] : '#';
  ?>
  <a class="btn btn--<?php echo esc_attr( $args['style'] ); ?> btn--<?php echo esc_attr( $args['size'] ); ?>" href="<?php echo esc_url( $url ); ?>">
      <?php if ( ! empty( $args['icon'] ) ) : ?>
          <span class="icon <?php echo esc_attr( $args['icon'] ); ?>" aria-hidden="true"></span>
      <?php endif; ?>
      <?php echo esc_html( $args['text'] ); ?>
  </a>
  ```

---

## Phase 6: User Story 4 — Contact Info Component (Priority: P4)

**Goal**: Create the contact-info component that reads theme mods and renders schema.org microdata.

**Independent test**: After T025 (contact-preview refactor), load the homepage contact section. Inspect HTML source and confirm: (a) `itemscope itemtype="https://schema.org/LocalBusiness"` on the wrapper div, (b) phone renders as `<a href="tel:...">` with `itemprop="telephone"`, (c) email renders as `<a href="mailto:...">` with `itemprop="email"`, (d) if all three customizer fields are empty, the component outputs nothing at all.

- [ ] T008 [US4] Create `template-parts/components/contact-info.php` with the following exact content:

  ```php
  <?php
  /**
   * Template part: Contact info component.
   *
   * Reads contact details directly from theme customizer settings.
   * Outputs nothing if all three fields (address, phone, email) are empty.
   * Renders inline schema.org LocalBusiness microdata.
   *
   * @package Egyptian_Limestones
   */

  $address = get_theme_mod( 'contact_address', '' );
  $phone   = get_theme_mod( 'contact_phone', '' );
  $email   = get_theme_mod( 'contact_email', '' );

  // Output nothing if all fields are empty.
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

---

## Phase 7: User Story 5 — Section Template Part Refactors (Priority: P5)

**Goal**: Update all six homepage section template parts to delegate UI rendering to the new components. No visible content regression is permitted; CSS class names may change (standardisation allowed per SC-003).

**⚠️ PREREQUISITE**: T002–T008 must ALL be complete before starting this phase.

**Independent test**: Load the homepage with `WP_DEBUG true`. Zero PHP warnings. Run: `grep -r 'class="button' template-parts/sections/` — must return no matches. Inspect each section in browser — all content renders correctly.

- [ ] T009 [US5] Refactor `template-parts/sections/hero.php`. Replace the two hardcoded anchor tags with button component calls. The full updated file content:

  ```php
  <?php
  /**
   * Template part: Hero section.
   *
   * @package Egyptian_Limestones
   */

  $hero_bg = get_theme_mod( 'hero_background_image' );
  if ( empty( $hero_bg ) ) {
      $hero_bg = get_template_directory_uri() . '/assets/images/hero-fallback.jpg';
  }

  $hero_title    = get_theme_mod( 'hero_title', __( 'Premium Egyptian Limestone', 'egyptian-limestones' ) );
  $hero_subtitle = get_theme_mod( 'hero_subtitle', __( 'Direct from the Quarries of Egypt', 'egyptian-limestones' ) );
  $hero_cta_text = get_theme_mod( 'hero_button_text', __( 'View Products', 'egyptian-limestones' ) );
  $hero_cta_url  = get_theme_mod( 'hero_button_url', '' );

  if ( empty( $hero_cta_url ) ) {
      $hero_cta_url = home_url( '/products/' );
  }
  ?>
  <section id="hero" class="section-hero" style="background-image: url('<?php echo esc_url( $hero_bg ); ?>');" aria-label="<?php esc_attr_e( 'Hero', 'egyptian-limestones' ); ?>">
      <div class="hero__overlay"></div>
      <div class="hero__content">
          <h1 class="hero__title"><?php echo esc_html( $hero_title ); ?></h1>
          <p class="hero__subtitle"><?php echo esc_html( $hero_subtitle ); ?></p>
          <div class="hero__ctas">
              <?php
              get_template_part(
                  'template-parts/components/button',
                  null,
                  array(
                      'text'  => $hero_cta_text,
                      'url'   => $hero_cta_url,
                      'style' => 'primary',
                      'size'  => 'md',
                  )
              );
              get_template_part(
                  'template-parts/components/button',
                  null,
                  array(
                      'text'  => __( 'Contact Us', 'egyptian-limestones' ),
                      'url'   => home_url( '/contact/' ),
                      'style' => 'secondary',
                      'size'  => 'md',
                  )
              );
              ?>
          </div>
      </div>
      <div class="hero__scroll-indicator" aria-hidden="true">
          <span class="hero__scroll-arrow">&#8595;</span>
      </div>
  </section>
  ```

  **What changed**: Two `<a class="button button--primary">` / `<a class="button button--secondary">` replaced with two `get_template_part()` calls to `button` component. All other markup identical.

- [ ] T010 [US5] Refactor `template-parts/sections/about.php`. Replace the three inline stat divs and the one inline button anchor with component calls. Full updated file:

  ```php
  <?php
  /**
   * Template part: About preview section.
   *
   * @package Egyptian_Limestones
   */
  ?>
  <section id="about" class="section-about" aria-label="<?php esc_attr_e( 'About Egyptian Limestones', 'egyptian-limestones' ); ?>">
      <div class="about__grid">
          <div class="about__image">
              <div class="about__image-placeholder" aria-hidden="true"></div>
          </div>
          <div class="about__content">
              <p class="eyebrow"><?php esc_html_e( 'About Us', 'egyptian-limestones' ); ?></p>
              <h2 class="about__title"><?php esc_html_e( 'Supplying Premium Egyptian Limestone Since 1995', 'egyptian-limestones' ); ?></h2>
              <p class="about__body"><?php esc_html_e( 'Egyptian Limestones is a leading supplier and exporter of premium limestone directly sourced from the ancient quarries of Egypt. Our stone is prized worldwide for its unique warm tones, durability, and timeless beauty.', 'egyptian-limestones' ); ?></p>
              <p class="about__body"><?php esc_html_e( 'We work directly with architects, designers, contractors, and developers across the globe, delivering consistent quality and tailored solutions for residential and commercial projects of any scale.', 'egyptian-limestones' ); ?></p>
              <div class="about__stats">
                  <?php
                  get_template_part( 'template-parts/components/stat-item', null, array( 'number' => '25+', 'label' => __( 'Years', 'egyptian-limestones' ) ) );
                  get_template_part( 'template-parts/components/stat-item', null, array( 'number' => '50+', 'label' => __( 'Countries', 'egyptian-limestones' ) ) );
                  get_template_part( 'template-parts/components/stat-item', null, array( 'number' => '1000+', 'label' => __( 'Projects', 'egyptian-limestones' ) ) );
                  ?>
              </div>
              <?php
              get_template_part(
                  'template-parts/components/button',
                  null,
                  array(
                      'text'  => __( 'Learn More', 'egyptian-limestones' ),
                      'url'   => home_url( '/about/' ),
                      'style' => 'secondary',
                      'size'  => 'md',
                  )
              );
              ?>
          </div>
      </div>
  </section>
  ```

  **What changed**: Three `<div class="about__stat">` blocks replaced with `stat-item` component calls. One `<a class="button button--secondary">` replaced with `button` component call. The eyebrow `<p>` and `<h2 class="about__title">` are intentionally kept inline (not delegated to section-header — incompatible grid layout).

- [ ] T011 [US5] Refactor `template-parts/sections/why-choose-us.php`. Replace the inline section header block and the `foreach` feature card loop with component calls. Full updated file:

  ```php
  <?php
  /**
   * Template part: Why Choose Us features section.
   *
   * @package Egyptian_Limestones
   */

  $features = array(
      array(
          'title'       => __( 'Premium Quality', 'egyptian-limestones' ),
          'description' => __( 'Every slab meets stringent quality standards, hand-selected from Egypt\'s finest quarries for consistent colour, density, and finish.', 'egyptian-limestones' ),
      ),
      array(
          'title'       => __( 'Direct from Quarry', 'egyptian-limestones' ),
          'description' => __( 'We own and operate our quarries, eliminating middlemen and passing the savings — and traceability — directly to you.', 'egyptian-limestones' ),
      ),
      array(
          'title'       => __( 'Global Shipping', 'egyptian-limestones' ),
          'description' => __( 'We ship to over 50 countries. Our logistics team manages export documentation, crating, and last-mile delivery worldwide.', 'egyptian-limestones' ),
      ),
      array(
          'title'       => __( 'Competitive Pricing', 'egyptian-limestones' ),
          'description' => __( 'Direct sourcing means honest pricing. Request a quote and compare — we are consistently below market rates for equivalent grades.', 'egyptian-limestones' ),
      ),
      array(
          'title'       => __( 'Custom Cuts', 'egyptian-limestones' ),
          'description' => __( 'Need a specific dimension, edge profile, or finish? Our on-site cutting and polishing facility fulfils bespoke orders at scale.', 'egyptian-limestones' ),
      ),
      array(
          'title'       => __( 'Expert Support', 'egyptian-limestones' ),
          'description' => __( 'Our stone specialists are on hand to advise on material selection, quantities, and installation requirements for any project type.', 'egyptian-limestones' ),
      ),
  );
  ?>
  <section id="why-choose-us" class="section-features" aria-label="<?php esc_attr_e( 'Why Choose Us', 'egyptian-limestones' ); ?>">
      <?php
      get_template_part(
          'template-parts/components/section-header',
          null,
          array(
              'eyebrow'   => __( 'Why Choose Us', 'egyptian-limestones' ),
              'title'     => __( 'The Egyptian Limestones Difference', 'egyptian-limestones' ),
              'alignment' => 'center',
          )
      );
      ?>
      <div class="features__grid">
          <?php foreach ( $features as $feature ) : ?>
              <?php
              get_template_part(
                  'template-parts/components/feature-card',
                  null,
                  array(
                      'icon'        => '',
                      'title'       => $feature['title'],
                      'description' => $feature['description'],
                  )
              );
              ?>
          <?php endforeach; ?>
      </div>
  </section>
  ```

  **What changed**: `<div class="section-features__header">` block (eyebrow `<p>` + `<h2>`) replaced with `section-header` component. Each `<div class="features__card">` inside the `foreach` replaced with `feature-card` component. The `$features` data array is unchanged. Class `features__card`, `features__icon`, `features__card-title`, `features__card-body` are replaced by the component's own BEM classes.

- [ ] T012 [US5] Refactor `template-parts/sections/cta.php`. Replace the one inline button anchor with a component call. Full updated file:

  ```php
  <?php
  /**
   * Template part: CTA banner section.
   *
   * @package Egyptian_Limestones
   */
  ?>
  <section id="cta" class="section-cta" aria-label="<?php esc_attr_e( 'Call to Action', 'egyptian-limestones' ); ?>">
      <div class="cta__content">
          <h2 class="cta__title"><?php esc_html_e( 'Ready to Transform Your Project?', 'egyptian-limestones' ); ?></h2>
          <p class="cta__subtitle"><?php esc_html_e( 'Get in touch with our experts for a free consultation.', 'egyptian-limestones' ); ?></p>
          <?php
          get_template_part(
              'template-parts/components/button',
              null,
              array(
                  'text'  => __( 'Request a Quote', 'egyptian-limestones' ),
                  'url'   => home_url( '/contact/' ),
                  'style' => 'primary',
                  'size'  => 'md',
              )
          );
          ?>
      </div>
  </section>
  ```

  **What changed**: `<a href="..." class="button button--primary">` replaced with `button` component call. All other markup unchanged.

- [ ] T013 [US5] Refactor `template-parts/sections/contact-preview.php`. Replace the inline address/phone/email block in `contact__info` div with the `contact-info` component. The contact form half of the section is untouched. Full updated file:

  ```php
  <?php
  /**
   * Template part: Contact preview section.
   *
   * @package Egyptian_Limestones
   */
  ?>
  <section id="contact" class="section-contact-preview" aria-label="<?php esc_attr_e( 'Contact Preview', 'egyptian-limestones' ); ?>">
      <div class="contact__grid">

          <div class="contact__info">
              <h2 class="contact__title"><?php esc_html_e( 'Get In Touch', 'egyptian-limestones' ); ?></h2>
              <?php get_template_part( 'template-parts/components/contact-info' ); ?>
              <p class="contact__hours">
                  <strong><?php esc_html_e( 'Business Hours:', 'egyptian-limestones' ); ?></strong>
                  <?php esc_html_e( 'Mon–Fri: 9am–6pm EET', 'egyptian-limestones' ); ?>
              </p>
          </div>

          <div class="contact__form">
              <form class="contact-form contact-form--inert" inert>
                  <p class="contact-form__field">
                      <label for="contact-name"><?php esc_html_e( 'Name', 'egyptian-limestones' ); ?></label>
                      <input
                          type="text"
                          id="contact-name"
                          name="contact-name"
                          disabled
                          autocomplete="name"
                          placeholder="<?php esc_attr_e( 'Your name', 'egyptian-limestones' ); ?>"
                      />
                  </p>
                  <p class="contact-form__field">
                      <label for="contact-email"><?php esc_html_e( 'Email', 'egyptian-limestones' ); ?></label>
                      <input
                          type="email"
                          id="contact-email"
                          name="contact-email"
                          disabled
                          autocomplete="email"
                          placeholder="<?php esc_attr_e( 'your@email.com', 'egyptian-limestones' ); ?>"
                      />
                  </p>
                  <p class="contact-form__field">
                      <label for="contact-message"><?php esc_html_e( 'Message', 'egyptian-limestones' ); ?></label>
                      <textarea
                          id="contact-message"
                          name="contact-message"
                          rows="5"
                          disabled
                          placeholder="<?php esc_attr_e( 'How can we help you?', 'egyptian-limestones' ); ?>"
                      ></textarea>
                  </p>
                  <p class="contact-form__field">
                      <button type="submit" class="button button--primary" disabled>
                          <?php esc_html_e( 'Send Message', 'egyptian-limestones' ); ?>
                      </button>
                  </p>
              </form>
              <p class="contact-form__note">
                  <?php esc_html_e( 'Full contact form functionality will be available soon.', 'egyptian-limestones' ); ?>
              </p>
          </div>

      </div>
  </section>
  ```

  **What changed**: The three `<p class="contact__detail ...">` blocks (address, phone, email) and their surrounding logic removed. Replaced with a single `get_template_part( 'template-parts/components/contact-info' )` call. The `<h2>`, business hours paragraph, and entire form are unchanged. Note: The `<button type="submit">` inside the inert form is a form submit button (not a CTA anchor) — it is NOT replaced by the button component (which renders `<a>` only).

- [ ] T014 [US5] Refactor `template-parts/sections/products.php`. Replace the inline section header block and the footer button anchor with component calls. Also update the product card call (already done in T003, but confirm it passes `$args`). Full updated file:

  ```php
  <?php
  /**
   * Template part: Products section.
   *
   * @package Egyptian_Limestones
   */

  $products_query = new WP_Query(
      array(
          'post_type'      => 'product',
          'post_status'    => 'publish',
          'posts_per_page' => 6,
          'orderby'        => 'date',
          'order'          => 'DESC',
      )
  );
  ?>
  <section id="products" class="section-products" aria-label="<?php esc_attr_e( 'Featured Products', 'egyptian-limestones' ); ?>">
      <?php
      get_template_part(
          'template-parts/components/section-header',
          null,
          array(
              'eyebrow'   => __( 'Our Products', 'egyptian-limestones' ),
              'title'     => __( 'Premium Limestone Collection', 'egyptian-limestones' ),
              'subtitle'  => __( 'Sourced directly from Egyptian quarries, cut to your specifications.', 'egyptian-limestones' ),
              'alignment' => 'center',
          )
      );
      ?>

      <?php if ( $products_query->have_posts() ) : ?>
          <div class="products-section__grid">
              <?php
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
                          'terms'         => get_the_terms( get_the_ID(), 'product_category' ) ?: array(),
                      )
                  );
              endwhile;
              ?>
          </div>
      <?php else : ?>
          <p class="products-section__empty"><?php esc_html_e( 'Products coming soon. Please check back later.', 'egyptian-limestones' ); ?></p>
      <?php endif; ?>
      <?php wp_reset_postdata(); ?>

      <div class="section-products__footer">
          <?php
          get_template_part(
              'template-parts/components/button',
              null,
              array(
                  'text'  => __( 'View All Products', 'egyptian-limestones' ),
                  'url'   => home_url( '/products/' ),
                  'style' => 'primary',
                  'size'  => 'md',
              )
          );
          ?>
      </div>
  </section>
  ```

  **What changed**: `<div class="section-products__header">` block replaced with `section-header` component. `get_template_part( 'template-parts/components/product-card' )` updated to pass full `$args`. Footer `<a class="button button--primary">` replaced with `button` component.

---

## Final Phase: Polish & Verification

**Purpose**: Confirm zero regressions, no legacy button classes remain, no PHP warnings.

- [ ] T015 Run `grep -r 'class="button' template-parts/sections/` from the theme root. Expected output: no matches. If any matches are found, locate the file and replace the hardcoded `<a class="button ...">` with a `button` component call.

- [ ] T016 With `WP_DEBUG true` and `WP_DEBUG_LOG true` set in `wp-config.php`, load the homepage. Check `wp-content/debug.log` for any PHP warnings, notices, or fatal errors. Fix any issues found before marking this task complete.

- [ ] T017 Inspect the rendered HTML source of the homepage (browser View Source or curl). Confirm all of the following:
  - At least one element with `class="btn btn--primary btn--md"` or similar `btn btn--` pattern exists
  - A `<div class="section-header section-header--center">` exists in the Why Choose Us section
  - `<div class="feature-card">` elements exist in the Why Choose Us section
  - `<div class="stat-item">` elements exist in the About section
  - `<div class="contact-info" itemscope itemtype="https://schema.org/LocalBusiness">` exists in the Contact section
  - `<article class="product-card product-card--linked">` exists in the Products section
  - No `<img src="...hero-fallback.jpg"` appears inside a `.product-card` element

---

## Dependencies

```
T001 (image asset)
  └── T002, T003 (product-card — can read from T001 for placeholder path)

T004, T005, T006, T007, T008 — independent of each other, can run in parallel
  └── T009, T010, T011, T012, T013, T014 (section refactors — need all components)
        └── T015, T016, T017 (verification)
```

**Parallel execution within Phase 7** (all touch different files):
- T009 (`hero.php`) ∥ T010 (`about.php`) ∥ T011 (`why-choose-us.php`) ∥ T012 (`cta.php`) ∥ T013 (`contact-preview.php`) ∥ T014 (`products.php`)

---

## Implementation Strategy

**MVP scope (US1 only)**: Complete T001, T002, T003. Product cards on the homepage render from `$args` with the correct placeholder. Verify before proceeding.

**Full delivery order**:
1. T001 — image asset (blocking for T002 test)
2. T002, T003 — product-card refactor (US1, P1)
3. T004, T005, T006 in parallel — section-header, feature-card, stat-item (US2, P2)
4. T007 — button component (US3, P3)
5. T008 — contact-info component (US4, P4)
6. T009–T014 in parallel — all six section refactors (US5, P5)
7. T015, T016, T017 — verification

**Total tasks**: 17  
**New files**: 6 (5 component PHP files + 1 image asset)  
**Modified files**: 7 (product-card.php refactor + 6 section template parts)
