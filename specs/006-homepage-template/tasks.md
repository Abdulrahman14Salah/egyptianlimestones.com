# Tasks: Homepage Template (Phase 5)

**Input**: Design documents from `/specs/006-homepage-template/`
**Branch**: `006-homepage-template`
**Generated**: 2026-04-03

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story. No test tasks are included (not requested in spec).

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies on incomplete tasks)
- **[Story]**: Which user story this task belongs to (US1, US2, US3, US4)
- All file paths are relative to the theme root: `/Applications/MAMP/htdocs/wordpress/wp-content/themes/new-limestone/`

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Confirm directory prerequisites are in place before any template files are written.

- [ ] T001 Verify that directories `template-parts/sections/`, `template-parts/components/`, and `assets/images/` all exist at the theme root; create any that are missing using `mkdir -p`

**Checkpoint**: All required directories confirmed present. Implementation can begin.

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Infrastructure that MUST be complete before any user story section can render correctly.

**⚠️ CRITICAL**: Do not begin Phase 3+ until all three tasks here are done.

- [ ] T002 Add the `hero_background_image` customizer setting and control to `inc/customizer.php`

  Open `inc/customizer.php`. Inside the function `egyptian_limestones_customize_register( $wp_customize )`, locate the block that registers `hero_button_url` and insert the following block **immediately after** it (before the function closing brace):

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

  Do not alter any other code in the file.

- [ ] T003 [P] Create the bundled fallback hero image placeholder at `assets/images/hero-fallback.jpg`

  Create a solid-colour JPEG file (any limestone-like texture or plain beige/grey solid, 1920×1080 px) and save it as `assets/images/hero-fallback.jpg`. This file must exist so that `hero.php` never produces a broken image reference. If you cannot generate a real image, copy any existing JPEG from the theme's `assets/images/` directory and rename it `hero-fallback.jpg` — the real image will be replaced by the site owner via the customizer.

- [ ] T004 Create `front-page.php` at the theme root

  Create the file `front-page.php` with exactly this content (logic-free orchestrator — no PHP beyond get_header/get_footer and get_template_part calls):

  ```php
  <?php
  /**
   * The template for the homepage (static front page).
   *
   * @package Egyptian_Limestones
   */

  get_header();
  ?>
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
  <?php
  get_footer();
  ```

  Use tabs for indentation. No other logic goes in this file.

**Checkpoint**: Foundational tasks complete. The homepage shell is live; each section file can now be created independently.

---

## Phase 3: User Story 1 — First-time Visitor Discovers the Business (Priority: P1) 🎯 MVP

**Goal**: The visitor lands on the homepage and sees a hero section with value proposition + CTA buttons, and a products grid showing up to 6 published products (or a placeholder when none exist).

**Independent Test**: Visit the homepage URL. Verify:
1. Hero renders with title "Premium Egyptian Limestone" (or customizer override), subtitle, two buttons ("View Products" → `/products/`, "Contact Us" → `/contact/`), and a scroll-indicator arrow.
2. A background image covers the hero (customizer image or the bundled fallback).
3. The products section shows up to 6 product cards (or the "Products coming soon" message if no products are published).
4. A "View All Products" button links to `/products/`.

### Implementation for User Story 1

- [ ] T005 [US1] Create `template-parts/sections/hero.php`

  Create the file with the following complete implementation. Replace nothing — use this verbatim:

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
  ?>
  <section id="hero" class="section-hero" style="background-image: url('<?php echo esc_url( $hero_bg ); ?>');" aria-label="<?php esc_attr_e( 'Hero', 'egyptian-limestones' ); ?>">
  	<div class="hero__overlay"></div>
  	<div class="hero__content">
  		<h1 class="hero__title"><?php echo esc_html( $hero_title ); ?></h1>
  		<p class="hero__subtitle"><?php echo esc_html( $hero_subtitle ); ?></p>
  		<div class="hero__ctas">
  			<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>" class="button button--primary">
  				<?php esc_html_e( 'View Products', 'egyptian-limestones' ); ?>
  			</a>
  			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="button button--secondary">
  				<?php esc_html_e( 'Contact Us', 'egyptian-limestones' ); ?>
  			</a>
  		</div>
  	</div>
  	<div class="hero__scroll-indicator" aria-hidden="true">
  		<span class="hero__scroll-arrow">&#8595;</span>
  	</div>
  </section>
  ```

  Rules enforced:
  - Section ID is `hero` (FR-013).
  - Background image sourced from customizer with bundled fallback (FR-002a).
  - H1 used only here — no other section uses H1 (FR-014).
  - Both URLs escaped with `esc_url()` (FR-016).
  - Text escaped with `esc_html()` (FR-016).
  - Scroll indicator present with `aria-hidden="true"` (FR-004).

- [ ] T006 [US1] Create `template-parts/sections/products.php`

  Create the file with the following complete implementation:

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
  	<div class="section-products__header">
  		<p class="eyebrow"><?php esc_html_e( 'Our Products', 'egyptian-limestones' ); ?></p>
  		<h2 class="section-products__title"><?php esc_html_e( 'Premium Limestone Collection', 'egyptian-limestones' ); ?></h2>
  		<p class="section-products__subtitle"><?php esc_html_e( 'Sourced directly from Egyptian quarries, cut to your specifications.', 'egyptian-limestones' ); ?></p>
  	</div>

  	<?php if ( $products_query->have_posts() ) : ?>
  		<div class="products-section__grid">
  			<?php
  			while ( $products_query->have_posts() ) :
  				$products_query->the_post();
  				get_template_part( 'template-parts/components/product-card' );
  			endwhile;
  			wp_reset_postdata();
  			?>
  		</div>
  	<?php else : ?>
  		<p class="products-section__empty"><?php esc_html_e( 'Products coming soon. Please check back later.', 'egyptian-limestones' ); ?></p>
  	<?php endif; ?>

  	<div class="section-products__footer">
  		<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>" class="button button--primary">
  			<?php esc_html_e( 'View All Products', 'egyptian-limestones' ); ?>
  		</a>
  	</div>
  </section>
  ```

  Rules enforced:
  - Section ID is `products` (FR-013).
  - H2 for section title (FR-014); eyebrow is a `<p>` not a heading.
  - Uses `WP_Query` (not `query_posts()`) — WordPress Coding Standards compliant (research Decision 2).
  - `wp_reset_postdata()` called immediately after the loop ends (research Decision 2).
  - Empty state message when no products published (FR-007, data-model empty state).
  - Product card delegated to `template-parts/components/product-card` via `get_template_part()` (FR-006).
  - "View All Products" URL escaped with `esc_url()` (FR-008, FR-016).

**Checkpoint**: User Story 1 is complete. The homepage hero and products sections are independently testable.

---

## Phase 4: User Story 2 — Visitor Learns About the Company (Priority: P2)

**Goal**: Visitor scrolls to the About section and sees a two-column layout with company copy, 3 stats, and a "Learn More" link to `/about/`.

**Independent Test**: Visit the homepage. Scroll to `#about`. Verify:
1. Two-column layout: image placeholder on left, content on right.
2. Stats row shows "25+ Years", "50+ Countries", "1000+ Projects".
3. "Learn More" link goes to `/about/`.
4. Section heading is H2 (not H1).

### Implementation for User Story 2

- [ ] T007 [US2] Create `template-parts/sections/about.php`

  Create the file with the following complete implementation:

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
  				<div class="about__stat">
  					<span class="about__stat-value"><?php esc_html_e( '25+', 'egyptian-limestones' ); ?></span>
  					<span class="about__stat-label"><?php esc_html_e( 'Years', 'egyptian-limestones' ); ?></span>
  				</div>
  				<div class="about__stat">
  					<span class="about__stat-value"><?php esc_html_e( '50+', 'egyptian-limestones' ); ?></span>
  					<span class="about__stat-label"><?php esc_html_e( 'Countries', 'egyptian-limestones' ); ?></span>
  				</div>
  				<div class="about__stat">
  					<span class="about__stat-value"><?php esc_html_e( '1000+', 'egyptian-limestones' ); ?></span>
  					<span class="about__stat-label"><?php esc_html_e( 'Projects', 'egyptian-limestones' ); ?></span>
  				</div>
  			</div>
  			<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="button button--secondary">
  				<?php esc_html_e( 'Learn More', 'egyptian-limestones' ); ?>
  			</a>
  		</div>
  	</div>
  </section>
  ```

  Rules enforced:
  - Section ID is `about` (FR-013).
  - H2 for section title — not H1 (FR-014).
  - Eyebrow "About Us" is a `<p>`, not a heading (research Decision 6).
  - Two-column grid markup: `.about__grid` > `.about__image` + `.about__content` (FR-005).
  - Stats row with exact values "25+ Years", "50+ Countries", "1000+ Projects" (spec US2).
  - "Learn More" links to `/about/` via `esc_url( home_url( '/about/' ) )` (FR-016).
  - All text output via `esc_html_e()` (FR-016).
  - No dynamic data — fully static/hardcoded (data-model entity 3).

**Checkpoint**: User Story 2 complete. About section renders independently.

---

## Phase 5: User Story 3 — Visitor Evaluates Value Propositions (Priority: P3)

**Goal**: Visitor sees the "Why Choose Us" section with exactly 6 feature cards, each containing an icon placeholder, H3 title, and descriptive paragraph.

**Independent Test**: Visit the homepage. Scroll to `#why-choose-us`. Verify exactly 6 `.features__card` elements render, each with an icon div, H3, and paragraph.

### Implementation for User Story 3

- [ ] T008 [US3] Create `template-parts/sections/why-choose-us.php`

  Create the file with the following complete implementation (all 6 cards hardcoded per spec):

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
  	<div class="section-features__header">
  		<p class="eyebrow"><?php esc_html_e( 'Why Choose Us', 'egyptian-limestones' ); ?></p>
  		<h2 class="section-features__title"><?php esc_html_e( 'The Egyptian Limestones Difference', 'egyptian-limestones' ); ?></h2>
  	</div>
  	<div class="features__grid">
  		<?php foreach ( $features as $feature ) : ?>
  			<div class="features__card">
  				<div class="features__icon" aria-hidden="true"></div>
  				<h3 class="features__card-title"><?php echo esc_html( $feature['title'] ); ?></h3>
  				<p class="features__card-body"><?php echo esc_html( $feature['description'] ); ?></p>
  			</div>
  		<?php endforeach; ?>
  	</div>
  </section>
  ```

  Rules enforced:
  - Section ID is `why-choose-us` (FR-013).
  - H2 for section title, H3 for card titles (FR-009, FR-014).
  - Eyebrow "Why Choose Us" is a `<p>`, not a heading (research Decision 6).
  - Exactly 6 cards in the array — count is enforced by the hardcoded `$features` array (FR-009).
  - Each card contains `.features__icon` (placeholder, `aria-hidden`), `<h3>`, `<p>` (FR-009).
  - All text via `esc_html()` (FR-016).
  - Data is fully static — no database queries (data-model entity 3).

**Checkpoint**: User Story 3 complete. Features section renders independently.

---

## Phase 6: User Story 4 — Visitor Initiates Contact from the Homepage (Priority: P4)

**Goal**: Visitor can use the CTA banner ("Request a Quote" → `/contact/`) and see the contact preview section showing customizer address/phone/email plus a visually inert mini form.

**Independent Test**: Visit the homepage. Scroll to `#cta` — verify "Request a Quote" button links to `/contact/`. Scroll to `#contact` — verify address, phone, email render (or are absent when not set in customizer). Verify form fields are `disabled` and form has no `action`/`method`. View page source and confirm `<script type="application/ld+json">` block with `LocalBusiness` is present.

### Implementation for User Story 4

- [ ] T009 [P] [US4] Create `template-parts/sections/cta.php`

  Create the file with the following complete implementation:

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
  		<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="button button--primary">
  			<?php esc_html_e( 'Request a Quote', 'egyptian-limestones' ); ?>
  		</a>
  	</div>
  </section>
  ```

  Rules enforced:
  - Section ID is `cta` (FR-013).
  - H2 for section title (FR-014).
  - "Request a Quote" button links to `/contact/` via `esc_url( home_url( '/contact/' ) )` (FR-010, FR-016).
  - No dynamic data — fully static (data-model entity 3).

- [ ] T010 [US4] Create `template-parts/sections/contact-preview.php`

  Create the file with the following complete implementation:

  ```php
  <?php
  /**
   * Template part: Contact preview section with schema.org LocalBusiness markup.
   *
   * @package Egyptian_Limestones
   */

  $contact_address = get_theme_mod( 'contact_address', '' );
  $contact_phone   = get_theme_mod( 'contact_phone', '' );
  $contact_email   = get_theme_mod( 'contact_email', 'info@egyptianlimestones.com' );

  // Build schema.org data — omit empty fields.
  $schema = array(
  	'@context' => 'https://schema.org',
  	'@type'    => 'LocalBusiness',
  	'name'     => 'Egyptian Limestones',
  );
  if ( ! empty( $contact_email ) ) {
  	$schema['email'] = $contact_email;
  }
  if ( ! empty( $contact_phone ) ) {
  	$schema['telephone'] = $contact_phone;
  }
  if ( ! empty( $contact_address ) ) {
  	$schema['address'] = array(
  		'@type'         => 'PostalAddress',
  		'streetAddress' => $contact_address,
  	);
  }
  ?>
  <section id="contact" class="section-contact-preview" aria-label="<?php esc_attr_e( 'Contact Preview', 'egyptian-limestones' ); ?>">
  	<div class="contact__grid">

  		<div class="contact__info">
  			<h2 class="contact__title"><?php esc_html_e( 'Get In Touch', 'egyptian-limestones' ); ?></h2>

  			<?php if ( ! empty( $contact_address ) ) : ?>
  				<p class="contact__detail contact__address">
  					<strong><?php esc_html_e( 'Address:', 'egyptian-limestones' ); ?></strong>
  					<?php echo esc_html( $contact_address ); ?>
  				</p>
  			<?php endif; ?>

  			<?php if ( ! empty( $contact_phone ) ) : ?>
  				<p class="contact__detail contact__phone">
  					<strong><?php esc_html_e( 'Phone:', 'egyptian-limestones' ); ?></strong>
  					<a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $contact_phone ) ); ?>">
  						<?php echo esc_html( $contact_phone ); ?>
  					</a>
  				</p>
  			<?php endif; ?>

  			<?php if ( ! empty( $contact_email ) ) : ?>
  				<p class="contact__detail contact__email">
  					<strong><?php esc_html_e( 'Email:', 'egyptian-limestones' ); ?></strong>
  					<a href="mailto:<?php echo esc_attr( $contact_email ); ?>">
  						<?php echo esc_html( $contact_email ); ?>
  					</a>
  				</p>
  			<?php endif; ?>

  			<p class="contact__hours">
  				<strong><?php esc_html_e( 'Business Hours:', 'egyptian-limestones' ); ?></strong>
  				<?php esc_html_e( 'Mon–Fri: 9am–6pm EET', 'egyptian-limestones' ); ?>
  			</p>
  		</div>

  		<div class="contact__form">
  			<form class="contact-form contact-form--inert">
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

  <script type="application/ld+json">
  <?php echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ); ?>
  </script>
  ```

  Rules enforced:
  - Section ID is `contact` (FR-013).
  - H2 for section title (FR-014).
  - Address, phone, email sourced from customizer via `get_theme_mod()` (FR-011).
  - Each contact field is conditionally rendered — only output when the customizer value is non-empty (data-model validation rules).
  - Form has **no `action` attribute** and **no `method` attribute** (FR-012, research Decision 3).
  - All form fields carry `disabled` attribute (FR-012, research Decision 3). No nonce required.
  - All text escaped with `esc_html()` / `esc_attr()` / `esc_html_e()` (FR-016).
  - Phone `href="tel:"` uses `preg_replace` to strip non-numeric characters — not a security concern, just formatting.
  - Schema.org `LocalBusiness` JSON-LD emitted via `wp_json_encode()` — empty fields omitted (FR-017, data-model entity 4, research Decision 4).

**Checkpoint**: User Story 4 complete. CTA and contact sections render independently.

---

## Phase 7: Polish & Cross-Cutting Concerns

**Purpose**: Final verification that all sections integrate correctly as a complete homepage.

- [ ] T011 Run the quickstart.md verification checklist against the live homepage

  Open `specs/006-homepage-template/quickstart.md` and work through every item in the **Verification Checklist** section (the 12 checkbox items). For each item:
  1. Perform the action described.
  2. Record whether it passes or fails.
  3. Fix any failures before marking this task complete.

  The checklist items cover: all 6 sections visible, hero customizer integration, background image fallback, products grid (with and without published products), all 6 feature cards, all three CTA link destinations, contact section customizer values, disabled form fields, W3C HTML validation (no heading hierarchy errors, no missing `alt` attributes), schema.org JSON-LD in page source, and `wp_reset_postdata()` not corrupting the global `$post`.

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies — can start immediately.
- **Foundational (Phase 2)**: Depends on Phase 1 completion. BLOCKS all user story phases. T002, T003, T004 can start once Phase 1 is complete; T003 runs in parallel with T002 and T004.
- **User Stories (Phase 3–6)**: All depend on Foundational phase completion (T002, T003, T004 all done).
  - Phase 3 (US1): Start immediately after Foundational.
  - Phase 4 (US2): Can start immediately after Foundational — no dependency on Phase 3.
  - Phase 5 (US3): Can start immediately after Foundational — no dependency on Phase 3 or 4.
  - Phase 6 (US4): T009 [P] can start immediately after Foundational. T010 must follow T009 (same section area, review for consistency).
- **Polish (Phase 7)**: Depends on all six section files being created (T005–T010 all complete).

### User Story Dependencies

- **US1 (P1)**: Depends only on Foundational. No dependency on US2, US3, US4.
- **US2 (P2)**: Depends only on Foundational. No dependency on US1, US3, US4.
- **US3 (P3)**: Depends only on Foundational. No dependency on US1, US2, US4.
- **US4 (P4)**: Depends only on Foundational. T009 (cta.php) can run in parallel with US1, US2, US3.

### Parallel Opportunities

After Phase 2 (Foundational) is complete, the following tasks can all run simultaneously (different files, no shared dependencies):

```
T005 [US1] hero.php
T006 [US1] products.php
T007 [US2] about.php
T008 [US3] why-choose-us.php
T009 [US4] cta.php
```

T010 (contact-preview.php) can run in parallel with the above as well.

---

## Parallel Execution Example: After Foundational Phase

```
Parallel batch (all different files):
  Task T005: Create template-parts/sections/hero.php
  Task T006: Create template-parts/sections/products.php
  Task T007: Create template-parts/sections/about.php
  Task T008: Create template-parts/sections/why-choose-us.php
  Task T009: Create template-parts/sections/cta.php
  Task T010: Create template-parts/sections/contact-preview.php
```

---

## Implementation Strategy

### MVP First (User Story 1 Only)

1. Complete Phase 1: Setup (T001).
2. Complete Phase 2: Foundational — T002, T003, T004 (CRITICAL).
3. Complete Phase 3: User Story 1 — T005 (hero.php), T006 (products.php).
4. **STOP and VALIDATE**: Visit the homepage. The hero and products sections should be fully functional.
5. Proceed to Phase 4 (US2) once US1 is validated.

### Full Sequential Delivery

1. T001 → T002, T003, T004 → T005, T006 → T007 → T008 → T009, T010 → T011.
2. Each section added incrementally, each independently testable via the homepage URL.

### Parallel Delivery (Single Developer, Multiple Files Open)

1. T001 (setup check).
2. T002 + T003 + T004 in parallel (customizer, fallback image, front-page.php).
3. T005 + T006 + T007 + T008 + T009 + T010 all in parallel (independent files).
4. T011 (polish verification).

---

## Notes

- **No CSS or JS in scope**: Do not add `<style>` blocks or `<script>` tags (other than the JSON-LD `<script type="application/ld+json">` in contact-preview.php). Styling is Phase 9; JS behaviour is Phase 11.
- **Heading hierarchy is critical**: H1 appears only in hero.php. Every other section uses H2 for its title, H3 for sub-items. Violation causes W3C validation failure (SC-006).
- **All outputs must be escaped**: `esc_html()` for text, `esc_url()` for URLs, `esc_attr()` for attribute values. Never echo raw customizer values or query results.
- **`wp_reset_postdata()` after every WP_Query loop**: Omitting this corrupts the global `$post` object and can break `get_header()`, `get_footer()`, and any downstream template.
- **Inert form requirements**: The `<form>` element in contact-preview.php must have neither `action` nor `method` attributes. Every `<input>`, `<textarea>`, and `<button>` inside it must have `disabled`. No WordPress nonce is required or appropriate.
- **[P] tasks** = different files, no incomplete-task dependencies — safe to implement simultaneously.
- **[Story] label** maps each task to its user story for traceability.
- Commit after each task or logical group for clean rollback if needed.
