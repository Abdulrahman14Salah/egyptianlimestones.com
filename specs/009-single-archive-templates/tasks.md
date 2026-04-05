# Tasks: Single & Archive Templates (Phase 8)

**Input**: Design documents from `/specs/009-single-archive-templates/`
**Branch**: `009-single-archive-templates`
**Tech stack**: PHP 8.0+ / WordPress 6.0+ core only — `get_attached_media()`, `get_post_meta()`, `wp_get_attachment_image()`, `wp_get_attachment_image_url()`, `the_posts_pagination()`, `dynamic_sidebar()`, `register_sidebar()`, `get_search_form()`, `get_search_query()`, `sanitize_key()`, `add_query_arg()`, `remove_query_arg()`, `wp_list_pluck()`, `pre_get_posts` hook, `widgets_init` hook — no plugins, no Composer
**Prerequisites**: Phase 7 (008-page-templates) complete — `template-parts/pages/page-hero.php` and `egyptian_limestones_breadcrumbs()` exist. Phase 6 (007-reusable-components) complete — `template-parts/components/product-card`, `button`, `section-header` components exist.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel with other [P] tasks in the same phase (touches different files)
- **[Story]**: Maps to user stories US1–US6 from spec.md
- All paths are relative to theme root: `/Applications/MAMP/htdocs/wordpress/wp-content/themes/new-limestone/`

---

## Phase 1: Setup

**Purpose**: Verify no new directories are required. All new files in this phase go to the theme root or existing `inc/` directory — both already exist.

- [ ] T001 Verify the theme root directory and `inc/` directory both exist. Run: `ls -1 /Applications/MAMP/htdocs/wordpress/wp-content/themes/new-limestone/inc/`. Confirm `setup.php`, `enqueue.php`, `custom-post-types.php`, `helpers.php`, `customizer.php` are present. No directories need to be created.

**Checkpoint**: Theme root and `inc/` directory confirmed present.

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Register the "Main Sidebar" widget area and install the `pre_get_posts` archive sort hook. Both are needed before any archive or sidebar template can function. This implements **US6** (sidebar registration) as infrastructure.

**⚠️ CRITICAL**: Complete T002 and T003 before any Phase 3–9 task. Phases 3–9 are independent of each other once this phase is complete.

- [ ] T002 Create `inc/widgets.php` with the following complete content:

  ```php
  <?php
  /**
   * Widget areas and archive query modifications.
   *
   * Registers the Main Sidebar widget area on widgets_init.
   * Also hooks pre_get_posts to apply sort parameters to the product
   * CPT archive and product_category taxonomy archive.
   *
   * @package Egyptian_Limestones
   */

  add_action( 'widgets_init', 'egyptian_limestones_register_sidebars' );
  /**
   * Register widget areas.
   */
  function egyptian_limestones_register_sidebars() {
  	register_sidebar(
  		array(
  			'name'          => __( 'Main Sidebar', 'egyptian-limestones' ),
  			'id'            => 'main-sidebar',
  			'description'   => __( 'Widgets in this area are shown on blog posts and archive pages.', 'egyptian-limestones' ),
  			'before_widget' => '<div id="%1$s" class="widget %2$s">',
  			'after_widget'  => '</div>',
  			'before_title'  => '<h2 class="widget__title">',
  			'after_title'   => '</h2>',
  		)
  	);
  }

  add_action( 'pre_get_posts', 'egyptian_limestones_sort_products_archive' );
  /**
   * Apply sort parameters to the product CPT and taxonomy archive main query.
   *
   * Reads ?orderby=title from the URL query string.
   * Default sort: date DESC (newest first).
   * Title sort: title ASC (A to Z).
   *
   * @param WP_Query $query The current query object.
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

  **Verify**: File exists at `inc/widgets.php`.

- [ ] T003 Modify `functions.php` to load `inc/widgets.php`. Open `functions.php`. After the last `if ( file_exists(...) )` block (the `customizer.php` block, currently at lines 41–43), add the following block on a new line:

  ```php
  if ( file_exists( EGYPTIAN_LIMESTONES_DIR . '/inc/widgets.php' ) ) {
  	require_once EGYPTIAN_LIMESTONES_DIR . '/inc/widgets.php';
  }
  ```

  The file should now end with:
  ```php
  if ( file_exists( EGYPTIAN_LIMESTONES_DIR . '/inc/customizer.php' ) ) {
  	require_once EGYPTIAN_LIMESTONES_DIR . '/inc/customizer.php';
  }

  if ( file_exists( EGYPTIAN_LIMESTONES_DIR . '/inc/widgets.php' ) ) {
  	require_once EGYPTIAN_LIMESTONES_DIR . '/inc/widgets.php';
  }
  ```

  **Verify**: In WordPress admin, navigate to Appearance > Widgets. A "Main Sidebar" widget area is visible. If not visible, check that `WP_DEBUG` is `true` and look for PHP errors in the debug log.

**Checkpoint**: `inc/widgets.php` exists. `functions.php` loads it. "Main Sidebar" appears in Appearance > Widgets. Phases 3–9 may now begin in parallel.

---

## Phase 3: User Story 1 — Single Product Page (Priority: P1) 🎯 MVP

**Goal**: A visitor loads a single product page and sees the gallery, title, excerpt, specifications, "Request a Quote" button, full content, and related products.

**Independent test**: Publish one product (`product` CPT) with:
- A featured image
- Two additional images attached to the post (via "Add Media" in the post editor)
- Category "Tiles" (create if needed)
- Excerpt filled in
- All 5 custom fields populated (add via Screen Options → Custom Fields in post editor):
  - `product_material` = "Limestone"
  - `product_finish` = "Honed"
  - `product_dimensions` = "600x600mm"
  - `product_color_variations` = "Cream, White, Beige"
  - `product_usage` = "Flooring, Cladding"

Load the product's URL. Verify: gallery renders featured image + 2 thumbnails with `product-gallery__link--lightbox` class, category badge visible, `<h1>` shows product title, excerpt present, all 5 spec rows render in `<dl>`, "Request a Quote" link URL contains `?subject=`, related products section absent (only one product in category). Enable `WP_DEBUG` and confirm zero PHP warnings.

- [ ] T004 [US1] Create `single-product.php` in the theme root with the following complete content:

  ```php
  <?php
  /**
   * Single product template.
   *
   * WordPress template for single posts of the 'product' custom post type.
   * Renders: featured image / placeholder, thumbnail gallery strip,
   * category badges, h1 title, excerpt, Request a Quote button,
   * specification dl, full content, related products, CTA section.
   *
   * Schema.org Product microdata is applied inline on the <article> element.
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

  		<!-- GALLERY --------------------------------------------------------- -->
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
  			// Get all images attached to this post. Exclude the featured image
  			// so it is not duplicated in the thumbnail strip.
  			$gallery_images  = get_attached_media( 'image', get_the_ID() );
  			$featured_img_id = (int) get_post_thumbnail_id();
  			$extra_images    = array_filter(
  				$gallery_images,
  				function ( $attachment ) use ( $featured_img_id ) {
  					return (int) $attachment->ID !== $featured_img_id;
  				}
  			);
  			?>
  			<?php if ( ! empty( $extra_images ) ) : ?>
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
  								<?php
  								echo wp_get_attachment_image(
  									$attachment->ID,
  									'product-thumbnail',
  									false,
  									array( 'alt' => esc_attr( $alt ) )
  								);
  								?>
  							</a>
  						</li>
  					<?php endforeach; ?>
  				</ul>
  			<?php endif; ?>
  		</section>

  		<!-- HEADER: CATEGORIES, TITLE, EXCERPT, CTA ------------------------- -->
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

  			<h1 class="product-single__title" itemprop="name">
  				<?php echo esc_html( get_the_title() ); ?>
  			</h1>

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
  					'url'   => home_url( '/contact/' ) . '?subject=' . urlencode( 'Enquiry: ' . get_the_title() ),
  					'style' => 'primary',
  					'size'  => 'md',
  				)
  			);
  			?>
  		</div>

  		<!-- BREADCRUMBS ------------------------------------------------------ -->
  		<div class="product-single__breadcrumbs">
  			<?php egyptian_limestones_breadcrumbs(); ?>
  		</div>

  		<!-- SPECIFICATIONS --------------------------------------------------- -->
  		<?php
  		$specs = array(
  			__( 'Material', 'egyptian-limestones' )         => get_post_meta( get_the_ID(), 'product_material', true ),
  			__( 'Finish', 'egyptian-limestones' )            => get_post_meta( get_the_ID(), 'product_finish', true ),
  			__( 'Dimensions', 'egyptian-limestones' )        => get_post_meta( get_the_ID(), 'product_dimensions', true ),
  			__( 'Colour Variations', 'egyptian-limestones' ) => get_post_meta( get_the_ID(), 'product_color_variations', true ),
  			__( 'Typical Usage', 'egyptian-limestones' )     => get_post_meta( get_the_ID(), 'product_usage', true ),
  		);
  		$has_specs = array_filter( $specs );
  		?>
  		<?php if ( ! empty( $has_specs ) ) : ?>
  			<section class="product-specs">
  				<h2 class="product-specs__heading">
  					<?php esc_html_e( 'Specifications', 'egyptian-limestones' ); ?>
  				</h2>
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

  		<!-- FULL CONTENT ----------------------------------------------------- -->
  		<div class="product-single__content">
  			<?php the_content(); ?>
  		</div>

  		<!-- RELATED PRODUCTS ------------------------------------------------- -->
  		<?php
  		if ( $terms && ! is_wp_error( $terms ) ) :
  			$term_ids = wp_list_pluck( $terms, 'term_id' );
  			$related  = new WP_Query(
  				array(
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
  				)
  			);
  			if ( $related->have_posts() ) : ?>
  				<section class="product-related">
  					<h2 class="product-related__heading">
  						<?php esc_html_e( 'Related Products', 'egyptian-limestones' ); ?>
  					</h2>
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

  **Verify**: Load a product URL. The page renders with no PHP errors. The gallery, title, and "Request a Quote" button are visible.

**Checkpoint**: User Story 1 fully functional and independently testable.

---

## Phase 4: User Story 2 — Products Archive (Priority: P2)

**Goal**: A visitor loads `/products/` and `/product-category/{slug}/` and sees a filtered, sortable, paginated grid of products.

**Independent test**: Load `/products/` in the browser. Verify: `<h1>` "Our Products" present, product cards render, category filter and sort controls visible. Click "A → Z" → URL gets `?orderby=title` → products re-sort alphabetically. Click a category link → URL changes to `/product-category/{slug}/` → only products in that category show and `<h1>` shows the category name. Pagination renders when more than 12 products exist. Enable `WP_DEBUG` — zero PHP warnings.

- [ ] T005 [US2] Create `archive-product.php` in the theme root with the following complete content:

  ```php
  <?php
  /**
   * Product CPT archive template.
   *
   * Handles both the CPT archive at /products/ and product_category taxonomy
   * archives at /product-category/{slug}/. Uses the main WordPress query —
   * no custom WP_Query. Sort is applied via the pre_get_posts hook in
   * inc/widgets.php. Pagination uses the_posts_pagination().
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

  		<!-- ARCHIVE HERO ----------------------------------------------------- -->
  		<div class="archive-hero">
  			<h1 class="archive-hero__title">
  				<?php
  				if ( $is_tax && $queried_object instanceof WP_Term ) {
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

  		<!-- CATEGORY FILTER -------------------------------------------------- -->
  		<?php
  		$categories = get_terms(
  			array(
  				'taxonomy'   => 'product_category',
  				'hide_empty' => true,
  			)
  		);
  		?>
  		<nav class="archive-filter" aria-label="<?php esc_attr_e( 'Filter by category', 'egyptian-limestones' ); ?>">
  			<?php $all_active = ! $is_tax; ?>
  			<a
  				class="archive-filter__link<?php echo $all_active ? ' is-active' : ''; ?>"
  				href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>"
  				<?php echo $all_active ? 'aria-current="true"' : ''; ?>
  			><?php esc_html_e( 'All Products', 'egyptian-limestones' ); ?></a>

  			<?php if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) : ?>
  				<?php foreach ( $categories as $cat ) : ?>
  					<?php
  					$cat_active = $is_tax && $queried_object instanceof WP_Term && (int) $queried_object->term_id === (int) $cat->term_id;
  					?>
  					<a
  						class="archive-filter__link<?php echo $cat_active ? ' is-active' : ''; ?>"
  						href="<?php echo esc_url( get_term_link( $cat ) ); ?>"
  						<?php echo $cat_active ? 'aria-current="true"' : ''; ?>
  					><?php echo esc_html( $cat->name ); ?></a>
  				<?php endforeach; ?>
  			<?php endif; ?>
  		</nav>

  		<!-- SORT CONTROL ----------------------------------------------------- -->
  		<div class="archive-sort">
  			<a
  				class="archive-sort__option<?php echo 'date' === $active_orderby ? ' is-active' : ''; ?>"
  				href="<?php echo esc_url( remove_query_arg( 'orderby' ) ); ?>"
  				<?php echo 'date' === $active_orderby ? 'aria-current="true"' : ''; ?>
  			><?php esc_html_e( 'Newest', 'egyptian-limestones' ); ?></a>
  			<a
  				class="archive-sort__option<?php echo 'title' === $active_orderby ? ' is-active' : ''; ?>"
  				href="<?php echo esc_url( add_query_arg( 'orderby', 'title' ) ); ?>"
  				<?php echo 'title' === $active_orderby ? 'aria-current="true"' : ''; ?>
  			><?php esc_html_e( 'A &rarr; Z', 'egyptian-limestones' ); ?></a>
  		</div>

  		<!-- PRODUCTS GRID ---------------------------------------------------- -->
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

  			<?php
  			the_posts_pagination(
  				array(
  					'prev_text' => __( '&laquo; Previous', 'egyptian-limestones' ),
  					'next_text' => __( 'Next &raquo;', 'egyptian-limestones' ),
  				)
  			);
  			?>

  		<?php else : ?>
  			<p class="archive-empty">
  				<?php esc_html_e( 'No products found. Please check back soon.', 'egyptian-limestones' ); ?>
  			</p>
  		<?php endif; ?>

  	</div>
  </main>
  <?php get_footer(); ?>
  ```

  **Verify**: Load `/products/`. Grid renders with no PHP errors. Sort and filter links change the URL. `is-active` class appears on the currently active filter/sort option.

**Checkpoint**: User Story 2 fully functional and independently testable.

---

## Phase 5: User Story 3 — 404 Page (Priority: P3)

**Goal**: Any non-existent URL shows a branded 404 page with a search form and a "Back to Home" button.

**Independent test**: Navigate to `/this-page-does-not-exist-at-all/`. Verify: a large "404" text, `<h1>` "Page Not Found", an explanatory paragraph, a search form with a text input and submit button, and a "Back to Home" link that goes to the homepage are all present. Enable `WP_DEBUG` — zero PHP warnings.

- [ ] T006 [US3] Create `404.php` in the theme root with the following complete content:

  ```php
  <?php
  /**
   * 404 error page template.
   *
   * Renders a branded 404 page with a helpful message, search form,
   * and a Back to Home button. No WordPress query — entirely static.
   *
   * @package Egyptian_Limestones
   */
  get_header();
  ?>
  <main id="main" class="site-main">
  	<div class="page-404">
  		<p class="page-404__code" aria-hidden="true">404</p>
  		<h1 class="page-404__title">
  			<?php esc_html_e( 'Page Not Found', 'egyptian-limestones' ); ?>
  		</h1>
  		<p class="page-404__message">
  			<?php esc_html_e( 'Sorry, the page you are looking for does not exist. Try searching for what you need, or return to the homepage.', 'egyptian-limestones' ); ?>
  		</p>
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

  **Verify**: Navigate to any non-existent URL. The 404 page renders with no PHP errors.

**Checkpoint**: User Story 3 fully functional and independently testable.

---

## Phase 6: User Story 4 — Site Search (Priority: P4)

**Goal**: Visitors can use a search form and see escaped, paginated results. The form appears on 404, search results, and wherever `get_search_form()` is called.

**Independent test**: Use the search form to search for a known product name. Verify: results page shows the product card, the `<h1>` contains the search term (properly escaped), a result count is visible, and the search form is pre-populated. Then search for `<script>alert(1)</script>` — verify the query is visible as literal text in the `<h1>` and in the input value (no JS runs). Search for a nonsense term — verify the "no results" message and search form appear.

- [ ] T007 [P] [US4] Create `searchform.php` in the theme root with the following complete content:

  ```php
  <?php
  /**
   * Custom search form template.
   *
   * WordPress auto-uses this file when get_search_form() is called anywhere
   * in the theme. The form must use name="s" and method="get" to work with
   * WordPress's built-in search routing.
   *
   * A unique ID is generated once and reused for both the <label> and <input>
   * to correctly associate them for accessibility.
   *
   * @package Egyptian_Limestones
   */
  $search_uid = esc_attr( uniqid( 'search-', true ) );
  ?>
  <form
  	role="search"
  	method="get"
  	class="search-form"
  	action="<?php echo esc_url( home_url( '/' ) ); ?>"
  >
  	<label class="screen-reader-text" for="<?php echo $search_uid; ?>">
  		<?php esc_html_e( 'Search for:', 'egyptian-limestones' ); ?>
  	</label>
  	<input
  		type="search"
  		id="<?php echo $search_uid; ?>"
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

  **Verify**: `searchform.php` exists at theme root. The 404 page search form (T006) now renders correctly using this template.

- [ ] T008 [P] [US4] Create `search.php` in the theme root with the following complete content:

  ```php
  <?php
  /**
   * Search results template.
   *
   * Renders: h1 with escaped query, result count, search form (pre-populated),
   * paginated list of matching items as cards, or a no-results message.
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
  			printf(
  				/* translators: %s: search query wrapped in a span */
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
  							<a class="search-card__link" href="<?php echo esc_url( get_permalink() ); ?>">
  								<?php echo esc_html( get_the_title() ); ?>
  							</a>
  						</h2>
  						<p class="search-card__excerpt">
  							<?php echo esc_html( get_the_excerpt() ); ?>
  						</p>
  					</article>
  				<?php endwhile; ?>
  			</div>

  			<?php
  			the_posts_pagination(
  				array(
  					'prev_text' => __( '&laquo; Previous', 'egyptian-limestones' ),
  					'next_text' => __( 'Next &raquo;', 'egyptian-limestones' ),
  				)
  			);
  			?>

  		<?php else : ?>
  			<p class="search-results__empty">
  				<?php esc_html_e( 'No results found. Try a different search term.', 'egyptian-limestones' ); ?>
  			</p>
  			<?php get_search_form(); ?>
  		<?php endif; ?>

  	</div>
  </main>
  <?php get_footer(); ?>
  ```

  **Verify**: Search for a known product title. Results page shows the product, the result count, and the pre-populated search form.

**Checkpoint**: User Story 4 fully functional and independently testable.

---

## Phase 7: User Story 5 — Standard WordPress Content + User Story 6 — Sidebar (Priority: P5/P6)

**Goal**: Default fallback templates cover standard WordPress posts, pages, and archives. The sidebar widget area (registered in Phase 2) is rendered by `sidebar.php` and consumed by `single.php` and `archive.php`.

**Independent test**:
- Publish a standard WordPress Post (not a product). Load its URL. Verify: `single.php` renders with title, date, author, content, and the sidebar (with the test widget from Phase 2 verification).
- Load a WordPress category archive. Verify: `archive.php` renders with archive title, post list, and sidebar.
- Assign no template to a Page and load it. Verify: `page.php` renders title and content with no sidebar.

All four tasks in this phase can be created in parallel since they are separate files.

- [ ] T009 [P] [US5] Create `sidebar.php` in the theme root with the following complete content:

  ```php
  <?php
  /**
   * Sidebar template.
   *
   * Called by get_sidebar() in single.php and archive.php.
   * Renders the Main Sidebar widget area inside an <aside> element.
   * Returns early if no widgets are active — outputs nothing.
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

  **Verify**: With a widget active in "Main Sidebar", loading a post or archive shows the widget in the `<aside>` element.

- [ ] T010 [P] [US5] Create `archive.php` in the theme root with the following complete content:

  ```php
  <?php
  /**
   * Default archive template.
   *
   * Fallback for category, tag, author, and date archives — anything not
   * matched by a more specific template. Renders: archive title, description,
   * breadcrumbs, paginated post card list, sidebar.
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
  								<a
  									class="post-card__image-link"
  									href="<?php echo esc_url( get_permalink() ); ?>"
  									tabindex="-1"
  									aria-hidden="true"
  								>
  									<?php the_post_thumbnail( 'medium', array( 'class' => 'post-card__image' ) ); ?>
  								</a>
  							<?php endif; ?>
  							<div class="post-card__body">
  								<h2 class="post-card__title">
  									<a class="post-card__title-link" href="<?php echo esc_url( get_permalink() ); ?>">
  										<?php echo esc_html( get_the_title() ); ?>
  									</a>
  								</h2>
  								<p class="post-card__meta">
  									<time
  										class="post-card__date"
  										datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"
  									><?php echo esc_html( get_the_date() ); ?></time>
  									<span class="post-card__author"><?php echo esc_html( get_the_author() ); ?></span>
  								</p>
  								<p class="post-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
  								<a
  									class="post-card__more btn btn--secondary btn--sm"
  									href="<?php echo esc_url( get_permalink() ); ?>"
  								><?php esc_html_e( 'Read More', 'egyptian-limestones' ); ?></a>
  							</div>
  						</article>
  					<?php endwhile; ?>
  				</div>

  				<?php
  				the_posts_pagination(
  					array(
  						'prev_text' => __( '&laquo; Previous', 'egyptian-limestones' ),
  						'next_text' => __( 'Next &raquo;', 'egyptian-limestones' ),
  					)
  				);
  				?>

  			<?php else : ?>
  				<p class="post-archive__empty">
  					<?php esc_html_e( 'No posts found.', 'egyptian-limestones' ); ?>
  				</p>
  			<?php endif; ?>

  		</div>
  		<?php get_sidebar(); ?>
  	</div>
  </main>
  <?php get_footer(); ?>
  ```

  **Verify**: Load a WordPress category archive. Post cards render with the sidebar present.

- [ ] T011 [P] [US5] Create `single.php` in the theme root with the following complete content:

  ```php
  <?php
  /**
   * Default single post template.
   *
   * Fallback for any single post not matched by a type-specific template
   * (e.g. single-product.php handles the 'product' CPT). Renders: breadcrumbs,
   * h1 title, date + author meta, featured image, content, tag list,
   * previous/next post navigation, comments, sidebar.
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

  					<h1 class="post-single__title">
  						<?php echo esc_html( get_the_title() ); ?>
  					</h1>

  					<p class="post-single__meta">
  						<time
  							class="post-single__date"
  							datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"
  						><?php echo esc_html( get_the_date() ); ?></time>
  						<span class="post-single__author">
  							<?php echo esc_html( get_the_author() ); ?>
  						</span>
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
  								<a
  									class="post-single__tag"
  									href="<?php echo esc_url( get_tag_link( $tag ) ); ?>"
  								><?php echo esc_html( $tag->name ); ?></a>
  							<?php endforeach; ?>
  						</div>
  					<?php endif; ?>

  					<nav
  						class="post-single__nav"
  						aria-label="<?php esc_attr_e( 'Post navigation', 'egyptian-limestones' ); ?>"
  					>
  						<?php
  						$prev = get_previous_post();
  						$next = get_next_post();
  						if ( $prev ) : ?>
  							<a
  								class="post-single__nav-link post-single__nav-link--prev"
  								href="<?php echo esc_url( get_permalink( $prev ) ); ?>"
  							><?php esc_html_e( '&laquo; Previous', 'egyptian-limestones' ); ?></a>
  						<?php endif; ?>
  						<?php if ( $next ) : ?>
  							<a
  								class="post-single__nav-link post-single__nav-link--next"
  								href="<?php echo esc_url( get_permalink( $next ) ); ?>"
  							><?php esc_html_e( 'Next &raquo;', 'egyptian-limestones' ); ?></a>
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

  **Verify**: Load a standard WordPress post. Title, date, author, content, and sidebar render. Tags appear when the post has tags.

- [ ] T012 [P] [US5] Create `page.php` in the theme root with the following complete content:

  ```php
  <?php
  /**
   * Default page template (minimal fallback — no sidebar).
   *
   * Used for any WordPress Page that does not have a specific template
   * assigned (e.g. page-about.php, page-contact.php from Phase 7).
   * Renders: breadcrumbs, h1 title, and full content. No sidebar.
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
  				<h1 class="post-page__title">
  					<?php echo esc_html( get_the_title() ); ?>
  				</h1>
  				<div class="post-page__content">
  					<?php the_content(); ?>
  				</div>
  			</article>
  		<?php endwhile; ?>
  	</div>
  </main>
  <?php get_footer(); ?>
  ```

  **Verify**: Create a WordPress Page with no template assigned. Load its URL. Title and content render. No sidebar appears.

**Checkpoint**: All default fallback templates functional. User Stories 5 and 6 complete and independently testable.

---

## Phase 8: Polish & Cross-Cutting Concerns

**Purpose**: Final validation across all new templates.

- [ ] T013 Enable `WP_DEBUG` and `WP_DEBUG_LOG` in `wp-config.php` (`define( 'WP_DEBUG', true ); define( 'WP_DEBUG_LOG', true );`). Load each of the following URLs and confirm zero PHP warnings or notices appear in `wp-content/debug.log`:
  - A single product URL (tests `single-product.php`)
  - `/products/` (tests `archive-product.php`)
  - A product category URL like `/product-category/tiles/` (tests `archive-product.php` taxonomy context)
  - A search results URL like `/?s=limestone` (tests `search.php`)
  - A non-existent URL (tests `404.php`)
  - A standard post URL (tests `single.php`)
  - A standard category archive URL (tests `archive.php`)
  - A default page URL (tests `page.php`)

- [ ] T014 Run the full testing checklist from `specs/009-single-archive-templates/quickstart.md`. Confirm each item passes. Pay particular attention to:
  - XSS test: search for `<script>alert(1)</script>` → must render as escaped text in `<h1>` and `<input>` value, not execute
  - Gallery exclusion: featured image must NOT appear in the thumbnail strip (`product-gallery__strip`)
  - Schema.org: view page source of a product — `itemscope itemtype="https://schema.org/Product"` must be present on `<article>`, `itemprop="name"` on `<h1>`, `itemprop="description"` on excerpt wrapper, `itemprop="image"` on the featured image wrapper
  - Spec omission: a product with no custom fields must show no `<dl>` and no "Specifications" heading
  - Related products omission: a product that is the only one in its category must show no "Related Products" section

---

## Dependencies & Execution Order

### Phase Dependencies

- **Phase 1 (Setup)**: No dependencies — start immediately
- **Phase 2 (Foundational)**: Depends on Phase 1 — **BLOCKS all user story phases**
- **Phase 3 (US1)**: Depends on Phase 2
- **Phase 4 (US2)**: Depends on Phase 2 (uses `pre_get_posts` hook registered in T002)
- **Phase 5 (US3)**: Depends on Phase 2 (uses `searchform.php` from T007, but T007 is in Phase 6 — 404 can use the default WordPress search form until T007 completes)
- **Phase 6 (US4)**: Depends on Phase 2
- **Phase 7 (US5+US6)**: Depends on Phase 2 (sidebar registration from T002 required by T009–T011)
- **Phase 8 (Polish)**: Depends on all previous phases

### User Story Dependencies

| User Story | Depends On | Blocks |
|------------|-----------|--------|
| US1 (P1) — Single Product | Phase 2 | Nothing |
| US2 (P2) — Archive | Phase 2 (T002 for sort hook) | Nothing |
| US3 (P3) — 404 | Phase 2 | Benefits from US4 (search form) |
| US4 (P4) — Search | Phase 2 | US3 gets better search form |
| US5 (P5) — Standard Content | Phase 2 (T002 for sidebar) | Nothing |
| US6 (P6) — Sidebar | Phase 2 (T002 registers it) | US5 renders it via T009–T011 |

### Within Each Phase

- All tasks marked [P] within the same phase can be executed in parallel
- Phase 7 tasks T009–T012 are all [P] — all four files are independent of each other

### Parallel Opportunities

```
# After Phase 2 completes, all of these can start simultaneously:
T004 [US1] single-product.php
T005 [US2] archive-product.php
T006 [US3] 404.php
T007 [US4] searchform.php  ← parallel with T008
T008 [US4] search.php       ← parallel with T007
T009 [US5] sidebar.php      ← parallel with T010, T011, T012
T010 [US5] archive.php      ← parallel with T009, T011, T012
T011 [US5] single.php       ← parallel with T009, T010, T012
T012 [US5] page.php         ← parallel with T009, T010, T011
```

---

## Implementation Strategy

### MVP First (User Story 1 Only)

1. Complete Phase 1: Setup (T001)
2. Complete Phase 2: Foundational (T002 + T003) — CRITICAL
3. Complete Phase 3: User Story 1 (T004)
4. **STOP and VALIDATE**: Test `single-product.php` independently
5. Demo the single product page

### Incremental Delivery

1. Phase 1 + Phase 2 → Foundation ready
2. Phase 3 (T004) → Single product page live — MVP
3. Phase 4 (T005) → Product archive + category filtering live
4. Phase 5 (T006) → Branded 404 live
5. Phase 6 (T007 + T008) → Site search live (also improves 404 search form)
6. Phase 7 (T009–T012) → All default templates + sidebar live
7. Phase 8 (T013 + T014) → All templates validated, debug log clean

---

## Notes

- **No `query_posts()` anywhere** — sort on `archive-product.php` is handled by the `pre_get_posts` hook in `inc/widgets.php` (T002). `the_posts_pagination()` on archive templates works because the main query is preserved.
- **`paginate_links()` vs `the_posts_pagination()`** — `the_posts_pagination()` is correct on `archive-product.php`, `archive.php`, and `search.php` (all use the main query). `paginate_links()` with explicit args was used in Phase 7's `page-products.php` because that template uses a custom `WP_Query`.
- **Featured image in gallery** — `get_attached_media()` may return the featured image. The `array_filter()` in `single-product.php` (T004) explicitly excludes it using `get_post_thumbnail_id()` comparison.
- **`searchform.php` unique ID** — `$search_uid` is assigned once and reused in both `for=` and `id=` attributes to correctly associate the `<label>` with its `<input>`.
- **`sidebar.php` early return** — `is_active_sidebar()` check prevents an empty `<aside>` from rendering when no widgets are active.
- **`page.php` vs Phase 7 page templates** — `page.php` is a minimal fallback only. The Phase 7 templates (`page-about.php`, `page-services.php`, etc.) take precedence for any Page with those templates assigned.
- [P] tasks = different files, no file-level dependencies between them
- [Story] label maps each task to a specific user story for traceability
- All output must be escaped: `esc_html()` for text, `esc_url()` for URLs, `esc_attr()` for attributes
