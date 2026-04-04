# Tasks: Page Templates (Phase 7)

**Input**: Design documents from `/specs/008-page-templates/`  
**Branch**: `008-page-templates`  
**Tech stack**: PHP 8.0+ / WordPress 6.0+ core only — `get_template_part()`, `wp_parse_args()`, `get_theme_mod()`, `WP_Query`, `get_terms()`, `paginate_links()`, `sanitize_title()`, `wp_unslash()`, no plugins  
**Prerequisites**: Phase 6 (007-reusable-components) complete — all six components in `template-parts/components/` exist and function

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel with other [P] tasks in the same phase (touches different files)
- **[Story]**: Maps to user stories US1–US5 from spec.md
- All paths are relative to theme root: `/Applications/MAMP/htdocs/wordpress/wp-content/themes/new-limestone/`

---

## Phase 1: Setup

**Purpose**: Create the directory structure that will hold all new template parts.

- [ ] T001 Create the page template parts directory tree. Run: `mkdir -p template-parts/pages/about template-parts/pages/services template-parts/pages/contact template-parts/pages/products`. Verify: `ls template-parts/pages/` shows four subdirectories (about, contact, products, services).

**Checkpoint**: `template-parts/pages/` and its four subdirectories exist on disk.

---

## Phase 2: Foundational (Blocking Prerequisite)

**Purpose**: Create the shared page hero template part. Every page template calls it — no page template can be tested without it.

**⚠️ CRITICAL**: Complete this before any Phase 3–7 task. Phases 3–6 are independent of each other once this is done.

- [ ] T002 Create `template-parts/pages/page-hero.php` with the following complete content:

  ```php
  <?php
  /**
   * Template part: Shared page hero.
   *
   * Used by all inner page templates. Reads background from customizer with
   * fallback to hero-fallback.jpg. Outputs H1 using the_title() and breadcrumbs
   * via the existing helper. No $args — reads entirely from WordPress context.
   *
   * @package Egyptian_Limestones
   */

  $hero_bg = get_theme_mod( 'hero_background_image', '' );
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

  **Verify**: File exists at `template-parts/pages/page-hero.php`.

**Checkpoint**: `template-parts/pages/page-hero.php` exists. All Phase 3–6 tasks may now begin in parallel.

---

## Phase 3: User Story 1 — Products Page (Priority: P1) 🎯 MVP

**Goal**: A visitor loads the Products page, sees a grid of product cards, can filter by category, and paginate through results.

**Independent test**: In WordPress admin, create a Page titled "Our Products", set its Template to "Products", publish it. Load the page URL. Verify: section header appears, product cards render (or fallback message), category filter links appear, pagination renders when >12 products exist. Enable `WP_DEBUG` — confirm zero PHP warnings.

- [ ] T003 [US1] Create `template-parts/pages/products/content-products.php` with the following complete content:

  ```php
  <?php
  /**
   * Template part: Products page content.
   *
   * Renders section header, category filter bar, product card grid with
   * server-side category filtering and pagination.
   *
   * Filter: ?product_category={slug}
   * Pagination: ?page={n} (uses 'page' query var, not 'paged', for static page templates)
   *
   * @package Egyptian_Limestones
   */

  // Read and sanitize query inputs.
  $active_category = sanitize_title( wp_unslash( $_GET['product_category'] ?? '' ) );
  $paged           = max( 1, get_query_var( 'page' ) );

  // Build WP_Query arguments.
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
  ?>

  <div class="products-page">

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

  	<?php
  	// Category filter bar.
  	$terms    = get_terms( array( 'taxonomy' => 'product_category', 'hide_empty' => true ) );
  	$page_url = get_permalink();
  	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) :
  		?>
  		<nav class="products-filter" aria-label="<?php esc_attr_e( 'Filter by product category', 'egyptian-limestones' ); ?>">
  			<?php
  			// "All Products" reset link — active when no category filter is set.
  			$all_active = empty( $active_category );
  			?>
  			<a
  				href="<?php echo esc_url( $page_url ); ?>"
  				class="products-filter__link<?php echo $all_active ? ' products-filter__link--active is-active' : ''; ?>"
  				<?php echo $all_active ? 'aria-current="true"' : ''; ?>
  			><?php esc_html_e( 'All Products', 'egyptian-limestones' ); ?></a>

  			<?php foreach ( $terms as $term ) : ?>
  				<?php $is_active = ( $active_category === $term->slug ); ?>
  				<a
  					href="<?php echo esc_url( add_query_arg( 'product_category', $term->slug, $page_url ) ); ?>"
  					class="products-filter__link<?php echo $is_active ? ' products-filter__link--active is-active' : ''; ?>"
  					<?php echo $is_active ? 'aria-current="true"' : ''; ?>
  				><?php echo esc_html( $term->name ); ?></a>
  			<?php endforeach; ?>
  		</nav>
  	<?php endif; ?>

  	<?php if ( $products_query->have_posts() ) : ?>
  		<div class="products-page__grid">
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
  			wp_reset_postdata();
  			?>
  		</div>

  		<?php if ( $products_query->max_num_pages > 1 ) : ?>
  			<nav class="products-page__pagination" aria-label="<?php esc_attr_e( 'Products pagination', 'egyptian-limestones' ); ?>">
  				<?php
  				echo paginate_links(
  					array(
  						'base'      => trailingslashit( $page_url ) . '%_%',
  						'format'    => 'page/%#%',
  						'current'   => $paged,
  						'total'     => $products_query->max_num_pages,
  						'prev_text' => __( '&laquo; Previous', 'egyptian-limestones' ),
  						'next_text' => __( 'Next &raquo;', 'egyptian-limestones' ),
  					)
  				);
  				?>
  			</nav>
  		<?php endif; ?>

  	<?php else : ?>
  		<p class="products-page__empty">
  			<?php esc_html_e( 'No products found. Please check back later or browse a different category.', 'egyptian-limestones' ); ?>
  		</p>
  	<?php endif; ?>

  </div>
  ```

- [ ] T004 [US1] Create `page-products.php` at the theme root with the following complete content:

  ```php
  <?php
  /**
   * Template Name: Products
   *
   * Page template for the Products listing page. Displays the page hero,
   * then delegates to the products content template part.
   *
   * Admin setup: Create a WordPress Page, assign this template, publish.
   * Note: The CPT archive at /products/ is a separate URL (Phase 8).
   *
   * @package Egyptian_Limestones
   */

  get_header();
  ?>
  <main id="main" class="site-main">
  	<div class="page-wrapper">
  		<?php get_template_part( 'template-parts/pages/page-hero' ); ?>
  		<?php get_template_part( 'template-parts/pages/products/content-products' ); ?>
  	</div>
  </main>
  <?php
  get_footer();
  ```

  **Verify**: `page-products.php` is at the theme root (same directory as `front-page.php`). In WordPress admin, create a Page and confirm "Products" appears in the Template dropdown.

**Checkpoint**: Products page fully functional. Assign template to a page and test all acceptance scenarios from spec.md US1 before continuing.

---

## Phase 4: User Story 2 — About Page (Priority: P2)

**Goal**: A visitor loads the About page and sees: company story, Mission & Vision cards, Our Values cards, and shared CTA.

**Independent test**: In WordPress admin, create a Page titled "About Us", set Template to "About", publish. Load the URL. Verify: page hero renders with correct `<h1>` and breadcrumbs, all four sections render in correct order, six feature-card components are present (2 mission/vision + 4 values), shared CTA section appears at bottom. `WP_DEBUG` — zero warnings.

- [ ] T005 [P] [US2] Create `template-parts/pages/about/content-about.php` with the following complete content:

  ```php
  <?php
  /**
   * Template part: About page content.
   *
   * Sections: Company Story → Mission & Vision → Our Values → CTA.
   * Mission/Vision and Values cards use the feature-card component.
   *
   * @package Egyptian_Limestones
   */
  ?>

  <div class="about-page">

  	<!-- Company Story -->
  	<section class="about-story" aria-label="<?php esc_attr_e( 'Company Story', 'egyptian-limestones' ); ?>">
  		<div class="about-story__grid">
  			<div class="about-story__image" aria-hidden="true"></div>
  			<div class="about-story__content">
  				<?php
  				get_template_part(
  					'template-parts/components/section-header',
  					null,
  					array(
  						'eyebrow'   => __( 'Our Story', 'egyptian-limestones' ),
  						'title'     => __( 'Supplying Premium Egyptian Limestone Since 1995', 'egyptian-limestones' ),
  						'alignment' => 'left',
  					)
  				);
  				?>
  				<p class="about-story__body"><?php esc_html_e( 'Egyptian Limestones was founded in 1995 with a singular mission: to bring the finest limestone from Egypt\'s ancient quarries to architects, designers, and builders across the world. What began as a small family operation has grown into an internationally recognised supplier trusted on six continents.', 'egyptian-limestones' ); ?></p>
  				<p class="about-story__body"><?php esc_html_e( 'Over nearly three decades we have developed deep expertise in every stage of the process — from geological survey and quarry management to precision cutting, finishing, and global logistics. Our stone has graced luxury hotels, private residences, heritage restorations, and landmark public spaces.', 'egyptian-limestones' ); ?></p>
  				<p class="about-story__body"><?php esc_html_e( 'Today, Egyptian Limestones employs over 200 skilled craftspeople across three quarry sites and maintains distribution partnerships in more than 50 countries. We remain family-owned and committed to the craftsmanship and integrity that defined us from day one.', 'egyptian-limestones' ); ?></p>
  			</div>
  		</div>
  	</section>

  	<!-- Mission & Vision -->
  	<section class="mission-vision" aria-label="<?php esc_attr_e( 'Mission and Vision', 'egyptian-limestones' ); ?>">
  		<?php
  		get_template_part(
  			'template-parts/components/section-header',
  			null,
  			array(
  				'eyebrow'   => __( 'What Drives Us', 'egyptian-limestones' ),
  				'title'     => __( 'Mission &amp; Vision', 'egyptian-limestones' ),
  				'alignment' => 'center',
  			)
  		);
  		?>
  		<div class="mission-vision__grid">
  			<?php
  			get_template_part(
  				'template-parts/components/feature-card',
  				null,
  				array(
  					'icon'        => '',
  					'title'       => __( 'Our Mission', 'egyptian-limestones' ),
  					'description' => __( 'To deliver premium Egyptian limestone directly from our quarries to projects worldwide, combining uncompromising quality with honest pricing and exceptional service at every step.', 'egyptian-limestones' ),
  				)
  			);
  			get_template_part(
  				'template-parts/components/feature-card',
  				null,
  				array(
  					'icon'        => '',
  					'title'       => __( 'Our Vision', 'egyptian-limestones' ),
  					'description' => __( 'To be the world\'s most trusted source of Egyptian limestone — recognised not just for the beauty of our stone, but for the transparency, sustainability, and craftsmanship of our entire operation.', 'egyptian-limestones' ),
  				)
  			);
  			?>
  		</div>
  	</section>

  	<!-- Our Values -->
  	<section class="values" aria-label="<?php esc_attr_e( 'Our Values', 'egyptian-limestones' ); ?>">
  		<?php
  		get_template_part(
  			'template-parts/components/section-header',
  			null,
  			array(
  				'eyebrow'   => __( 'What We Stand For', 'egyptian-limestones' ),
  				'title'     => __( 'Our Values', 'egyptian-limestones' ),
  				'alignment' => 'center',
  			)
  		);
  		?>
  		<div class="values__grid">
  			<?php
  			$values = array(
  				array(
  					'title'       => __( 'Quality', 'egyptian-limestones' ),
  					'description' => __( 'Every block, slab, and tile we ship meets stringent quality standards. We hand-select material and reject anything that does not meet our benchmark — before it ever leaves the quarry.', 'egyptian-limestones' ),
  				),
  				array(
  					'title'       => __( 'Integrity', 'egyptian-limestones' ),
  					'description' => __( 'We believe in transparent pricing, honest lead times, and straightforward communication. What we quote is what you pay. What we promise is what we deliver.', 'egyptian-limestones' ),
  				),
  				array(
  					'title'       => __( 'Innovation', 'egyptian-limestones' ),
  					'description' => __( 'We continuously invest in our cutting and finishing technology to offer new profiles, textures, and formats — keeping our clients ahead of design trends without sacrificing the timelessness of natural stone.', 'egyptian-limestones' ),
  				),
  				array(
  					'title'       => __( 'Customer Focus', 'egyptian-limestones' ),
  					'description' => __( 'From sample request to final delivery, our team treats every project as if it were their own. We have a dedicated account manager for every client, regardless of order size.', 'egyptian-limestones' ),
  				),
  			);
  			foreach ( $values as $value ) :
  				get_template_part(
  					'template-parts/components/feature-card',
  					null,
  					array(
  						'icon'        => '',
  						'title'       => $value['title'],
  						'description' => $value['description'],
  					)
  				);
  			endforeach;
  			?>
  		</div>
  	</section>

  	<!-- CTA (shared section) -->
  	<?php get_template_part( 'template-parts/sections/cta' ); ?>

  </div>
  ```

- [ ] T006 [P] [US2] Create `page-about.php` at the theme root with the following complete content:

  ```php
  <?php
  /**
   * Template Name: About
   *
   * @package Egyptian_Limestones
   */

  get_header();
  ?>
  <main id="main" class="site-main">
  	<div class="page-wrapper">
  		<?php get_template_part( 'template-parts/pages/page-hero' ); ?>
  		<?php get_template_part( 'template-parts/pages/about/content-about' ); ?>
  	</div>
  </main>
  <?php
  get_footer();
  ```

**Checkpoint**: About page fully functional. "About" appears in the Template dropdown. All sections render correctly.

---

## Phase 5: User Story 3 — Contact Page (Priority: P3)

**Goal**: A visitor loads the Contact page and sees: contact-info component output, a static placeholder form with "coming soon" notice, and a map embed placeholder.

**Independent test**: In WordPress admin, create a Page titled "Contact Us", set Template to "Contact", publish. Load the URL. Verify: page hero with `<h1>` and breadcrumbs, contact details rendered by the contact-info component (address, phone as `tel:` link, email as `mailto:` link), inert form visible with "coming soon" notice (no broken shortcodes), map placeholder div present. `WP_DEBUG` — zero warnings.

- [ ] T007 [P] [US3] Create `template-parts/pages/contact/content-contact.php` with the following complete content:

  ```php
  <?php
  /**
   * Template part: Contact page content.
   *
   * Two sections:
   * 1. Contact grid: static placeholder form (left) + contact-info component (right).
   * 2. Map embed placeholder (full-width).
   *
   * The form uses HTML 'inert' attribute and disabled fields — it is a visual
   * placeholder only. Full functionality is deferred to a later phase.
   *
   * @package Egyptian_Limestones
   */
  ?>

  <div class="contact-page">

  	<!-- Contact section: form + info -->
  	<section class="contact-page__section" aria-label="<?php esc_attr_e( 'Contact Us', 'egyptian-limestones' ); ?>">
  		<div class="contact-page__grid">

  			<!-- Left: Contact form placeholder -->
  			<div class="contact-page__form">
  				<h2 class="contact-page__form-title"><?php esc_html_e( 'Send Us a Message', 'egyptian-limestones' ); ?></h2>
  				<form class="contact-form contact-form--inert" inert>
  					<p class="contact-form__field">
  						<label for="contact-name"><?php esc_html_e( 'Name', 'egyptian-limestones' ); ?></label>
  						<input
  							type="text"
  							id="contact-name"
  							name="contact-name"
  							disabled
  							autocomplete="name"
  							placeholder="<?php esc_attr_e( 'Your full name', 'egyptian-limestones' ); ?>"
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
  							rows="6"
  							disabled
  							placeholder="<?php esc_attr_e( 'How can we help you?', 'egyptian-limestones' ); ?>"
  						></textarea>
  					</p>
  					<p class="contact-form__field">
  						<button type="submit" class="btn btn--primary btn--md" disabled>
  							<?php esc_html_e( 'Send Message', 'egyptian-limestones' ); ?>
  						</button>
  					</p>
  				</form>
  				<p class="contact-form__note">
  					<?php esc_html_e( 'Full contact form functionality will be available soon. In the meantime, please reach us directly using the contact details provided.', 'egyptian-limestones' ); ?>
  				</p>
  			</div>

  			<!-- Right: Contact info + hours -->
  			<div class="contact-page__info">
  				<h2 class="contact-page__info-title"><?php esc_html_e( 'Get In Touch', 'egyptian-limestones' ); ?></h2>
  				<?php get_template_part( 'template-parts/components/contact-info' ); ?>
  				<p class="contact-page__hours">
  					<strong><?php esc_html_e( 'Business Hours:', 'egyptian-limestones' ); ?></strong><br />
  					<?php esc_html_e( 'Monday – Friday: 9:00 am – 6:00 pm EET', 'egyptian-limestones' ); ?><br />
  					<?php esc_html_e( 'Saturday: 10:00 am – 2:00 pm EET', 'egyptian-limestones' ); ?>
  				</p>
  				<p class="contact-page__response">
  					<?php esc_html_e( 'We aim to respond to all enquiries within one business day.', 'egyptian-limestones' ); ?>
  				</p>
  			</div>

  		</div>
  	</section>

  	<!-- Map embed placeholder -->
  	<section class="map-section" aria-label="<?php esc_attr_e( 'Location map', 'egyptian-limestones' ); ?>">
  		<div
  			class="map-section__embed-placeholder"
  			role="img"
  			aria-label="<?php esc_attr_e( 'Map placeholder — interactive map coming soon', 'egyptian-limestones' ); ?>"
  		></div>
  		<?php
  		$address = get_theme_mod( 'contact_address', '' );
  		if ( ! empty( $address ) ) :
  			?>
  			<p class="map-section__address"><?php echo nl2br( esc_html( $address ) ); ?></p>
  		<?php endif; ?>
  	</section>

  </div>
  ```

- [ ] T008 [P] [US3] Create `page-contact.php` at the theme root with the following complete content:

  ```php
  <?php
  /**
   * Template Name: Contact
   *
   * @package Egyptian_Limestones
   */

  get_header();
  ?>
  <main id="main" class="site-main">
  	<div class="page-wrapper">
  		<?php get_template_part( 'template-parts/pages/page-hero' ); ?>
  		<?php get_template_part( 'template-parts/pages/contact/content-contact' ); ?>
  	</div>
  </main>
  <?php
  get_footer();
  ```

**Checkpoint**: Contact page fully functional. Contact-info component renders correctly on this page.

---

## Phase 6: User Story 4 — Services Page (Priority: P4)

**Goal**: A visitor loads the Services page and sees: six service cards, four-step process section, five-item FAQ accordion.

**Independent test**: In WordPress admin, create a Page titled "Services", set Template to "Services", publish. Load the URL. Verify: page hero with `<h1>` and breadcrumbs, six service cards each with a link to `/contact/`, four process steps visible, at least five FAQ items present. Inspect source: FAQ `<button>` elements have `aria-expanded="false"` and panels have `hidden` attribute. `WP_DEBUG` — zero warnings.

- [ ] T009 [P] [US4] Create `template-parts/pages/services/content-services.php` with the following complete content:

  ```php
  <?php
  /**
   * Template part: Services page content.
   *
   * Sections: Services overview → Services grid → How We Work → FAQ.
   * Service card links all point to the Contact page (/contact/).
   * FAQ markup uses BEM accordion structure with aria attributes for
   * future JavaScript activation in Phase 11 (no inline JS here).
   *
   * @package Egyptian_Limestones
   */

  $services = array(
  	array(
  		'title'       => __( 'Limestone Supply', 'egyptian-limestones' ),
  		'description' => __( 'We supply premium Egyptian limestone in a full range of grades, finishes, and dimensions directly from our quarries. Whether you need tiles, slabs, blocks, or pavers, we have the inventory and the expertise to match your project requirements.', 'egyptian-limestones' ),
  	),
  	array(
  		'title'       => __( 'Custom Cutting & Finishing', 'egyptian-limestones' ),
  		'description' => __( 'Our on-site cutting and polishing facility handles bespoke orders at scale. Specify your required dimensions, edge profiles, surface finishes, and tolerances — we manufacture to your exact drawings.', 'egyptian-limestones' ),
  	),
  	array(
  		'title'       => __( 'Project Consultation', 'egyptian-limestones' ),
  		'description' => __( 'Not sure which grade or finish suits your project? Our stone specialists provide free technical consultations, helping architects and contractors select the right material for structural, cladding, or decorative applications.', 'egyptian-limestones' ),
  	),
  	array(
  		'title'       => __( 'International Shipping', 'egyptian-limestones' ),
  		'description' => __( 'We ship to over 50 countries. Our dedicated logistics team manages export documentation, protective crating, port handling, and last-mile delivery coordination — so your stone arrives safely and on schedule.', 'egyptian-limestones' ),
  	),
  	array(
  		'title'       => __( 'Installation Support', 'egyptian-limestones' ),
  		'description' => __( 'We provide detailed installation guides, mortar and adhesive recommendations, and technical support throughout your project. For large commercial projects, on-site supervision can be arranged.', 'egyptian-limestones' ),
  	),
  	array(
  		'title'       => __( 'Sample Service', 'egyptian-limestones' ),
  		'description' => __( 'We ship material samples worldwide so you can assess colour, texture, and finish in your actual project conditions before committing to a full order. Request samples directly from any product listing.', 'egyptian-limestones' ),
  	),
  );

  $process_steps = array(
  	array(
  		'title'       => __( 'Consultation', 'egyptian-limestones' ),
  		'description' => __( 'Speak with our stone specialists to define your project needs, quantities, and timeline. We advise on grade, finish, and logistics based on your specific requirements.', 'egyptian-limestones' ),
  	),
  	array(
  		'title'       => __( 'Selection', 'egyptian-limestones' ),
  		'description' => __( 'Browse our product range, request samples, and confirm your material choice. We reserve stock upon receipt of your confirmed order and deposit.', 'egyptian-limestones' ),
  	),
  	array(
  		'title'       => __( 'Processing', 'egyptian-limestones' ),
  		'description' => __( 'Our quarry team cuts, finishes, and inspects every piece to your specifications. Quality control is performed at the quarry before packing — not at destination.', 'egyptian-limestones' ),
  	),
  	array(
  		'title'       => __( 'Delivery', 'egyptian-limestones' ),
  		'description' => __( 'Your order is professionally crated and shipped via your chosen freight method. We provide full documentation, tracking information, and are on hand to assist with customs clearance.', 'egyptian-limestones' ),
  	),
  );

  $faqs = array(
  	array(
  		'question' => __( 'What is the minimum order quantity?', 'egyptian-limestones' ),
  		'answer'   => __( 'There is no formal minimum order quantity for standard stock items. For custom-cut orders we typically require a minimum of 20 m² to make production economical. Contact us with your project details and we will advise accordingly.', 'egyptian-limestones' ),
  	),
  	array(
  		'question' => __( 'How long does international shipping take?', 'egyptian-limestones' ),
  		'answer'   => __( 'Transit times vary by destination and shipping method. Sea freight typically takes 2–6 weeks door-to-door. Air freight is available for urgent or small orders and typically takes 3–7 business days. We provide tracking information for all shipments.', 'egyptian-limestones' ),
  	),
  	array(
  		'question' => __( 'Can I request samples before placing an order?', 'egyptian-limestones' ),
  		'answer'   => __( 'Yes. We ship representative material samples to anywhere in the world. Samples are provided at a nominal cost that is credited against your first order. Delivery time for samples is typically 5–10 business days.', 'egyptian-limestones' ),
  	),
  	array(
  		'question' => __( 'How do you ensure consistent colour and quality across a large order?', 'egyptian-limestones' ),
  		'answer'   => __( 'All material for a single order is cut from the same quarry block batch where possible, ensuring colour consistency. Each piece undergoes visual inspection before packing. We can also provide photographic documentation of your order prior to shipment on request.', 'egyptian-limestones' ),
  	),
  	array(
  		'question' => __( 'Do you offer installation services?', 'egyptian-limestones' ),
  		'answer'   => __( 'We do not provide direct installation services, but we offer comprehensive technical support — including detailed installation guides, adhesive and mortar recommendations, and on-call specialist advice throughout your project. For large commercial projects, we can arrange on-site supervision.', 'egyptian-limestones' ),
  	),
  	array(
  		'question' => __( 'What payment methods do you accept?', 'egyptian-limestones' ),
  		'answer'   => __( 'We accept bank transfer (SWIFT/SEPA), letters of credit, and major credit cards for smaller orders. Standard payment terms are 50% deposit on order confirmation with the balance due prior to shipment. Credit terms are available for established clients.', 'egyptian-limestones' ),
  	),
  );
  ?>

  <div class="services-page">

  	<!-- Services Overview -->
  	<section class="services-overview" aria-label="<?php esc_attr_e( 'Services overview', 'egyptian-limestones' ); ?>">
  		<?php
  		get_template_part(
  			'template-parts/components/section-header',
  			null,
  			array(
  				'eyebrow'   => __( 'What We Offer', 'egyptian-limestones' ),
  				'title'     => __( 'Our Services', 'egyptian-limestones' ),
  				'subtitle'  => __( 'From quarry to project site — we handle every stage of the process so you can focus on building.', 'egyptian-limestones' ),
  				'alignment' => 'center',
  			)
  		);
  		?>
  		<div class="services__grid">
  			<?php foreach ( $services as $service ) : ?>
  				<div class="service-card">
  					<span class="service-card__icon" aria-hidden="true"></span>
  					<h3 class="service-card__title"><?php echo esc_html( $service['title'] ); ?></h3>
  					<p class="service-card__description"><?php echo esc_html( $service['description'] ); ?></p>
  					<?php
  					get_template_part(
  						'template-parts/components/button',
  						null,
  						array(
  							'text'  => __( 'Get in Touch', 'egyptian-limestones' ),
  							'url'   => home_url( '/contact/' ),
  							'style' => 'secondary',
  							'size'  => 'sm',
  						)
  					);
  					?>
  				</div>
  			<?php endforeach; ?>
  		</div>
  	</section>

  	<!-- How We Work -->
  	<section class="process" aria-label="<?php esc_attr_e( 'How We Work', 'egyptian-limestones' ); ?>">
  		<?php
  		get_template_part(
  			'template-parts/components/section-header',
  			null,
  			array(
  				'eyebrow'   => __( 'The Process', 'egyptian-limestones' ),
  				'title'     => __( 'How We Work', 'egyptian-limestones' ),
  				'alignment' => 'center',
  			)
  		);
  		?>
  		<ol class="process__steps">
  			<?php foreach ( $process_steps as $index => $step ) : ?>
  				<li class="process__step">
  					<span class="process__step-number" aria-hidden="true"><?php echo esc_html( $index + 1 ); ?></span>
  					<h3 class="process__step-title"><?php echo esc_html( $step['title'] ); ?></h3>
  					<p class="process__step-description"><?php echo esc_html( $step['description'] ); ?></p>
  				</li>
  			<?php endforeach; ?>
  		</ol>
  	</section>

  	<!-- FAQ -->
  	<section class="faq-section" aria-label="<?php esc_attr_e( 'Frequently Asked Questions', 'egyptian-limestones' ); ?>">
  		<?php
  		get_template_part(
  			'template-parts/components/section-header',
  			null,
  			array(
  				'eyebrow'   => __( 'Questions &amp; Answers', 'egyptian-limestones' ),
  				'title'     => __( 'Frequently Asked Questions', 'egyptian-limestones' ),
  				'alignment' => 'center',
  			)
  		);
  		?>
  		<div class="faq">
  			<?php foreach ( $faqs as $index => $faq ) : ?>
  				<div class="faq__item">
  					<button
  						class="faq__trigger"
  						type="button"
  						aria-expanded="false"
  						aria-controls="faq-<?php echo esc_attr( $index + 1 ); ?>"
  					>
  						<?php echo esc_html( $faq['question'] ); ?>
  					</button>
  					<div
  						class="faq__panel"
  						id="faq-<?php echo esc_attr( $index + 1 ); ?>"
  						hidden
  					>
  						<p class="faq__answer"><?php echo esc_html( $faq['answer'] ); ?></p>
  					</div>
  				</div>
  			<?php endforeach; ?>
  		</div>
  	</section>

  </div>
  ```

- [ ] T010 [P] [US4] Create `page-services.php` at the theme root with the following complete content:

  ```php
  <?php
  /**
   * Template Name: Services
   *
   * @package Egyptian_Limestones
   */

  get_header();
  ?>
  <main id="main" class="site-main">
  	<div class="page-wrapper">
  		<?php get_template_part( 'template-parts/pages/page-hero' ); ?>
  		<?php get_template_part( 'template-parts/pages/services/content-services' ); ?>
  	</div>
  </main>
  <?php
  get_footer();
  ```

**Checkpoint**: Services page fully functional. Six service cards, four process steps, and six FAQ items render correctly.

---

## Phase 7: Polish & Cross-Cutting Concerns

**Purpose**: Final validation pass across all four new page templates.

- [ ] T011 Enable `WP_DEBUG` and `WP_DEBUG_LOG` in `wp-config.php` (if not already enabled), then load each of the four new page templates in a browser. Confirm zero PHP warnings, notices, or errors appear on screen or in `wp-content/debug.log`. Disable debug after verification if needed.

  To enable temporarily, ensure `wp-config.php` contains:
  ```php
  define( 'WP_DEBUG', true );
  define( 'WP_DEBUG_LOG', true );
  define( 'WP_DEBUG_DISPLAY', true );
  ```

- [ ] T012 Verify SC-004 (no hardcoded `<a class="btn ...">` or `<a class="button ...">` patterns) by running a text search across all new files: `grep -r 'class="btn\|class="button' template-parts/pages/ page-about.php page-services.php page-contact.php page-products.php`. Expected result: zero matches — all CTA buttons must go through the `button` component.

- [ ] T013 Verify SC-005 (page hero on all four pages): load each page template in a browser, inspect the `<h1>` element and confirm it contains the page title set in WordPress admin (via `the_title()`), and confirm the breadcrumb `<nav class="breadcrumbs">` element is present with correct items.

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies — can start immediately
- **Foundational (Phase 2)**: Depends on Phase 1 — BLOCKS all page-specific work
- **US1 Products (Phase 3)**: Depends on Phase 2 — highest priority, implement first
- **US2 About (Phase 4)**: Depends on Phase 2 — independent of US1, can start after Phase 2
- **US3 Contact (Phase 5)**: Depends on Phase 2 — independent of US1/US2
- **US4 Services (Phase 6)**: Depends on Phase 2 — independent of all other user stories
- **Polish (Phase 7)**: Depends on all phases being complete

### User Story Dependencies

- **US1 Products (P1)**: T003 and T004 are independent files but must BOTH exist to test. Neither depends on other user stories.
- **US2 About (P2)**: T005 and T006 are independent files. Depends on `feature-card` (Phase 6) and `section-header` (Phase 6) components.
- **US3 Contact (P3)**: T007 and T008 are independent files. Depends on `contact-info` (Phase 6) component.
- **US4 Services (P4)**: T009 and T010 are independent files. Depends on `section-header`, `button` (Phase 6) components.

### Parallel Opportunities (within each phase)

- **Phase 3**: T003 and T004 touch different files — can be written in parallel
- **Phase 4**: T005 and T006 touch different files — can be written in parallel
- **Phase 5**: T007 and T008 touch different files — can be written in parallel
- **Phase 6**: T009 and T010 touch different files — can be written in parallel
- **Phases 3–6**: All four user story phases touch completely different files — can be implemented in parallel if multiple agents are available

---

## Parallel Example: All user stories

```
# After completing T001 + T002 (setup + page-hero), all four story pairs can proceed in parallel:

Phase 3 (US1): T003 content-products.php + T004 page-products.php
Phase 4 (US2): T005 content-about.php   + T006 page-about.php
Phase 5 (US3): T007 content-contact.php + T008 page-contact.php
Phase 6 (US4): T009 content-services.php + T010 page-services.php
```

---

## Implementation Strategy

### MVP First (US1 Only)

1. Complete Phase 1: Setup (T001)
2. Complete Phase 2: Foundational (T002 — page-hero)
3. Complete Phase 3: US1 Products (T003 + T004)
4. **STOP and VALIDATE**: Test Products page — cards, filter, pagination, fallback message
5. Continue to Phase 4+ once MVP confirmed working

### Incremental Delivery

1. T001 → T002 → Foundation ready
2. T003 + T004 → Products page working (MVP)
3. T005 + T006 → About page working
4. T007 + T008 → Contact page working
5. T009 + T010 → Services page working
6. T011–T013 → Final validation

---

## Notes

- All theme root page template files (`page-*.php`) go in the SAME directory as `front-page.php`, `functions.php`, etc. — i.e., `/Applications/MAMP/htdocs/wordpress/wp-content/themes/new-limestone/`
- WordPress auto-discovers `Template Name:` comments — no registration in `functions.php` needed
- `template-parts/pages/` is a NEW directory — ensure T001 runs first
- The `contact-info` component returns nothing if all three customizer fields are empty — the Contact page still renders correctly (form and map remain)
- Products page uses `get_query_var( 'page' )` NOT `get_query_var( 'paged' )` — this is intentional for static page templates
- FAQ `<button>` elements are `type="button"` to prevent accidental form submission if ever wrapped in a `<form>` element
- Do NOT add inline JavaScript to the FAQ section — accordion behaviour is Phase 11
