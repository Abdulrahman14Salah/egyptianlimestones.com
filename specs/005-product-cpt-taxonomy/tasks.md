# Tasks: Products Custom Post Type & Taxonomy

**Input**: Design documents from `/specs/005-product-cpt-taxonomy/`
**Prerequisites**: plan.md ✓, spec.md ✓, research.md ✓, data-model.md ✓

**Organization**: Tasks are grouped by user story. Each task provides the **complete file content** to write — no partial edits, no guessing where to insert code. Replace the entire file with the exact content shown.

**Critical rules for implementation**:
- Use **tabs** (not spaces) for all indentation — WordPress Coding Standards require tabs
- NO closing `?>` at the end of the PHP file
- Every file MUST end with a trailing newline character after the last line of code
- All string labels MUST be wrapped in `__( 'text', 'egyptian-limestones' )`
- Function names MUST use the `egyptian_limestones_` prefix
- There is exactly ONE file to create: `inc/custom-post-types.php`

---

## Phase 1: Setup

**Purpose**: Create the file stub with PHPDoc header. `functions.php` already has a `require_once` guard for this path — creating the file is enough to activate it.

- [X] T001 Create `inc/custom-post-types.php` stub with PHPDoc file header

  Write EXACTLY this content to `/inc/custom-post-types.php` (inside the `inc/` folder, same level as `setup.php`, `enqueue.php`, `customizer.php`, `helpers.php`):

  ```php
  <?php
  /**
   * Custom Post Types and Taxonomies
   *
   * Registers the Product custom post type, the Product Category
   * hierarchical taxonomy, seeds five default categories, and flushes
   * rewrite rules on theme activation so product URLs resolve immediately.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */
  ```

  ⚠️ File ends with a blank line after the closing `*/`. No closing `?>`.

---

## Phase 2: Foundational

**Purpose**: No separate foundational phase required — all four user stories write to the same single file and build on each other sequentially. Proceed directly to Phase 3.

---

## Phase 3: User Story 1 — Product Management in WordPress Admin (Priority: P1) 🎯 MVP

**Goal**: The `product` CPT is registered. The WordPress admin sidebar shows a "Products" menu entry with store icon at position 5. Admins can create, edit, and delete products using the standard block editor with title, body, featured image, excerpt, and custom fields.

**Independent Test**:
1. Activate (or re-activate) the theme.
2. Log into the WordPress admin → confirm "Products" appears in the sidebar at position 5 with a store icon.
3. Click "Add New Product" → confirm the block editor loads with: Title field, body editor, Featured Image meta box, Excerpt meta box, Custom Fields meta box.
4. Publish a test product → confirm it saves with no PHP errors in the debug log.
5. Visit "All Products" → confirm the product appears in the list with its title and date.

- [X] T002 [US1] Write CPT registration function into `inc/custom-post-types.php`

  Replace the entire content of `/inc/custom-post-types.php` with EXACTLY this:

  ```php
  <?php
  /**
   * Custom Post Types and Taxonomies
   *
   * Registers the Product custom post type, the Product Category
   * hierarchical taxonomy, seeds five default categories, and flushes
   * rewrite rules on theme activation so product URLs resolve immediately.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */

  /**
   * Register the Product custom post type.
   *
   * Hooked to 'init'. Registers a publicly accessible post type with a
   * store icon at admin menu position 5. Supports block editor (Gutenberg)
   * and REST API via show_in_rest. Archive URL: /products/.
   *
   * @return void
   */
  function egyptian_limestones_register_product_cpt() {
  	$labels = array(
  		'name'               => __( 'Products', 'egyptian-limestones' ),
  		'singular_name'      => __( 'Product', 'egyptian-limestones' ),
  		'menu_name'          => __( 'Products', 'egyptian-limestones' ),
  		'add_new'            => __( 'Add New Product', 'egyptian-limestones' ),
  		'add_new_item'       => __( 'Add New Product', 'egyptian-limestones' ),
  		'edit_item'          => __( 'Edit Product', 'egyptian-limestones' ),
  		'new_item'           => __( 'New Product', 'egyptian-limestones' ),
  		'view_item'          => __( 'View Product', 'egyptian-limestones' ),
  		'search_items'       => __( 'Search Products', 'egyptian-limestones' ),
  		'not_found'          => __( 'No products found', 'egyptian-limestones' ),
  		'not_found_in_trash' => __( 'No products found in trash', 'egyptian-limestones' ),
  		'all_items'          => __( 'All Products', 'egyptian-limestones' ),
  		'archives'           => __( 'Product Archives', 'egyptian-limestones' ),
  	);

  	$args = array(
  		'labels'             => $labels,
  		'public'             => true,
  		'publicly_queryable' => true,
  		'show_ui'            => true,
  		'show_in_menu'       => true,
  		'menu_position'      => 5,
  		'menu_icon'          => 'dashicons-store',
  		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
  		'has_archive'        => true,
  		'rewrite'            => array( 'slug' => 'products', 'with_front' => false ),
  		'show_in_rest'       => true,
  		'capability_type'    => 'post',
  	);

  	register_post_type( 'product', $args );
  }
  add_action( 'init', 'egyptian_limestones_register_product_cpt' );
  ```

  ⚠️ File ends with a trailing newline after the last line. No closing `?>`.

**Checkpoint**: After saving, re-activate the theme and verify the "Products" menu entry appears in wp-admin.

---

## Phase 4: User Story 2 — Product Category Organisation (Priority: P2)

**Goal**: The `product_category` hierarchical taxonomy is registered and attached to the `product` post type. Admins see "Products → Categories" in the sidebar. The "All Products" list has a "Product Categories" column. Five default categories (Tiles, Paving, Blocks, Slabs, Custom Cuts) are pre-seeded immediately after theme activation — no manual setup required.

**Independent Test**:
1. Activate (or re-activate) the theme.
2. Navigate to Products → Categories → confirm the management screen shows name, slug, parent dropdown, description fields.
3. Create a parent category and a child category under it → confirm child is indented under parent.
4. Assign a category to a product → visit "All Products" → confirm "Product Categories" column shows the category name.
5. Navigate to Products → Categories → confirm exactly these five categories exist: Tiles, Paving, Blocks, Slabs, Custom Cuts.
6. Re-activate the theme again → navigate to Products → Categories → confirm still exactly five categories (no duplicates).

- [X] T003 [US2] Add taxonomy registration and default category seeding functions to `inc/custom-post-types.php`

  Replace the entire content of `/inc/custom-post-types.php` with EXACTLY this:

  ```php
  <?php
  /**
   * Custom Post Types and Taxonomies
   *
   * Registers the Product custom post type, the Product Category
   * hierarchical taxonomy, seeds five default categories, and flushes
   * rewrite rules on theme activation so product URLs resolve immediately.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */

  /**
   * Register the Product custom post type.
   *
   * Hooked to 'init'. Registers a publicly accessible post type with a
   * store icon at admin menu position 5. Supports block editor (Gutenberg)
   * and REST API via show_in_rest. Archive URL: /products/.
   *
   * @return void
   */
  function egyptian_limestones_register_product_cpt() {
  	$labels = array(
  		'name'               => __( 'Products', 'egyptian-limestones' ),
  		'singular_name'      => __( 'Product', 'egyptian-limestones' ),
  		'menu_name'          => __( 'Products', 'egyptian-limestones' ),
  		'add_new'            => __( 'Add New Product', 'egyptian-limestones' ),
  		'add_new_item'       => __( 'Add New Product', 'egyptian-limestones' ),
  		'edit_item'          => __( 'Edit Product', 'egyptian-limestones' ),
  		'new_item'           => __( 'New Product', 'egyptian-limestones' ),
  		'view_item'          => __( 'View Product', 'egyptian-limestones' ),
  		'search_items'       => __( 'Search Products', 'egyptian-limestones' ),
  		'not_found'          => __( 'No products found', 'egyptian-limestones' ),
  		'not_found_in_trash' => __( 'No products found in trash', 'egyptian-limestones' ),
  		'all_items'          => __( 'All Products', 'egyptian-limestones' ),
  		'archives'           => __( 'Product Archives', 'egyptian-limestones' ),
  	);

  	$args = array(
  		'labels'             => $labels,
  		'public'             => true,
  		'publicly_queryable' => true,
  		'show_ui'            => true,
  		'show_in_menu'       => true,
  		'menu_position'      => 5,
  		'menu_icon'          => 'dashicons-store',
  		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
  		'has_archive'        => true,
  		'rewrite'            => array( 'slug' => 'products', 'with_front' => false ),
  		'show_in_rest'       => true,
  		'capability_type'    => 'post',
  	);

  	register_post_type( 'product', $args );
  }
  add_action( 'init', 'egyptian_limestones_register_product_cpt' );

  /**
   * Register the Product Category taxonomy.
   *
   * Hooked to 'init'. Registers a hierarchical taxonomy attached to the
   * 'product' post type. Displays an admin column and shows in nav menus.
   * Archive URL: /product-category/[slug]/.
   *
   * @return void
   */
  function egyptian_limestones_register_product_taxonomy() {
  	$labels = array(
  		'name'              => __( 'Product Categories', 'egyptian-limestones' ),
  		'singular_name'     => __( 'Product Category', 'egyptian-limestones' ),
  		'search_items'      => __( 'Search Categories', 'egyptian-limestones' ),
  		'all_items'         => __( 'All Categories', 'egyptian-limestones' ),
  		'parent_item'       => __( 'Parent Category', 'egyptian-limestones' ),
  		'parent_item_colon' => __( 'Parent Category:', 'egyptian-limestones' ),
  		'edit_item'         => __( 'Edit Category', 'egyptian-limestones' ),
  		'update_item'       => __( 'Update Category', 'egyptian-limestones' ),
  		'add_new_item'      => __( 'Add New Category', 'egyptian-limestones' ),
  		'new_item_name'     => __( 'New Category Name', 'egyptian-limestones' ),
  		'menu_name'         => __( 'Categories', 'egyptian-limestones' ),
  	);

  	$args = array(
  		'labels'            => $labels,
  		'hierarchical'      => true,
  		'public'            => true,
  		'show_ui'           => true,
  		'show_admin_column' => true,
  		'show_in_nav_menus' => true,
  		'show_in_rest'      => true,
  		'rewrite'           => array( 'slug' => 'product-category', 'with_front' => false ),
  	);

  	register_taxonomy( 'product_category', 'product', $args );
  }
  add_action( 'init', 'egyptian_limestones_register_product_taxonomy' );

  /**
   * Seed default product categories.
   *
   * Hooked to 'after_switch_theme'. Creates five default product_category
   * terms if they do not already exist. Uses term_exists() before each
   * wp_insert_term() call to ensure idempotency on repeated activations.
   *
   * @return void
   */
  function egyptian_limestones_seed_product_categories() {
  	$default_categories = array( 'Tiles', 'Paving', 'Blocks', 'Slabs', 'Custom Cuts' );

  	foreach ( $default_categories as $category ) {
  		if ( ! term_exists( $category, 'product_category' ) ) {
  			wp_insert_term( $category, 'product_category' );
  		}
  	}
  }
  add_action( 'after_switch_theme', 'egyptian_limestones_seed_product_categories' );
  ```

  ⚠️ File ends with a trailing newline after the last line. No closing `?>`.

**Checkpoint**: Re-activate the theme and verify: (1) Products → Categories management screen exists, (2) exactly five default categories are present, (3) "Product Categories" column appears in the Products list.

---

## Phase 5: User Story 3 — Public Product Archive and Category Pages (Priority: P3)

**Goal**: Clean public URLs are active immediately after theme activation with no manual admin action. `/products/` returns HTTP 200, `/products/[slug]/` returns HTTP 200 for published products, and `/product-category/tiles/` returns HTTP 200. No `?post_type=product` query strings appear in URLs.

**Independent Test**:
1. Re-activate the theme (triggers `after_switch_theme`).
2. Publish a test product with slug `test-product`.
3. Visit `[siteurl]/products/` → must return HTTP 200 (not 404).
4. Visit `[siteurl]/products/test-product/` → must return HTTP 200.
5. Visit `[siteurl]/product-category/tiles/` → must return HTTP 200.
6. Confirm none of the above URLs contain `?post_type=product`.

- [X] T004 [US3] Add permalink flush function to `inc/custom-post-types.php` — FINAL complete file

  Replace the entire content of `/inc/custom-post-types.php` with EXACTLY this:

  ```php
  <?php
  /**
   * Custom Post Types and Taxonomies
   *
   * Registers the Product custom post type, the Product Category
   * hierarchical taxonomy, seeds five default categories, and flushes
   * rewrite rules on theme activation so product URLs resolve immediately.
   *
   * @package EgyptianLimestones
   * @version 1.0.0
   */

  /**
   * Register the Product custom post type.
   *
   * Hooked to 'init'. Registers a publicly accessible post type with a
   * store icon at admin menu position 5. Supports block editor (Gutenberg)
   * and REST API via show_in_rest. Archive URL: /products/.
   *
   * @return void
   */
  function egyptian_limestones_register_product_cpt() {
  	$labels = array(
  		'name'               => __( 'Products', 'egyptian-limestones' ),
  		'singular_name'      => __( 'Product', 'egyptian-limestones' ),
  		'menu_name'          => __( 'Products', 'egyptian-limestones' ),
  		'add_new'            => __( 'Add New Product', 'egyptian-limestones' ),
  		'add_new_item'       => __( 'Add New Product', 'egyptian-limestones' ),
  		'edit_item'          => __( 'Edit Product', 'egyptian-limestones' ),
  		'new_item'           => __( 'New Product', 'egyptian-limestones' ),
  		'view_item'          => __( 'View Product', 'egyptian-limestones' ),
  		'search_items'       => __( 'Search Products', 'egyptian-limestones' ),
  		'not_found'          => __( 'No products found', 'egyptian-limestones' ),
  		'not_found_in_trash' => __( 'No products found in trash', 'egyptian-limestones' ),
  		'all_items'          => __( 'All Products', 'egyptian-limestones' ),
  		'archives'           => __( 'Product Archives', 'egyptian-limestones' ),
  	);

  	$args = array(
  		'labels'             => $labels,
  		'public'             => true,
  		'publicly_queryable' => true,
  		'show_ui'            => true,
  		'show_in_menu'       => true,
  		'menu_position'      => 5,
  		'menu_icon'          => 'dashicons-store',
  		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
  		'has_archive'        => true,
  		'rewrite'            => array( 'slug' => 'products', 'with_front' => false ),
  		'show_in_rest'       => true,
  		'capability_type'    => 'post',
  	);

  	register_post_type( 'product', $args );
  }
  add_action( 'init', 'egyptian_limestones_register_product_cpt' );

  /**
   * Register the Product Category taxonomy.
   *
   * Hooked to 'init'. Registers a hierarchical taxonomy attached to the
   * 'product' post type. Displays an admin column and shows in nav menus.
   * Archive URL: /product-category/[slug]/.
   *
   * @return void
   */
  function egyptian_limestones_register_product_taxonomy() {
  	$labels = array(
  		'name'              => __( 'Product Categories', 'egyptian-limestones' ),
  		'singular_name'     => __( 'Product Category', 'egyptian-limestones' ),
  		'search_items'      => __( 'Search Categories', 'egyptian-limestones' ),
  		'all_items'         => __( 'All Categories', 'egyptian-limestones' ),
  		'parent_item'       => __( 'Parent Category', 'egyptian-limestones' ),
  		'parent_item_colon' => __( 'Parent Category:', 'egyptian-limestones' ),
  		'edit_item'         => __( 'Edit Category', 'egyptian-limestones' ),
  		'update_item'       => __( 'Update Category', 'egyptian-limestones' ),
  		'add_new_item'      => __( 'Add New Category', 'egyptian-limestones' ),
  		'new_item_name'     => __( 'New Category Name', 'egyptian-limestones' ),
  		'menu_name'         => __( 'Categories', 'egyptian-limestones' ),
  	);

  	$args = array(
  		'labels'            => $labels,
  		'hierarchical'      => true,
  		'public'            => true,
  		'show_ui'           => true,
  		'show_admin_column' => true,
  		'show_in_nav_menus' => true,
  		'show_in_rest'      => true,
  		'rewrite'           => array( 'slug' => 'product-category', 'with_front' => false ),
  	);

  	register_taxonomy( 'product_category', 'product', $args );
  }
  add_action( 'init', 'egyptian_limestones_register_product_taxonomy' );

  /**
   * Seed default product categories.
   *
   * Hooked to 'after_switch_theme'. Creates five default product_category
   * terms if they do not already exist. Uses term_exists() before each
   * wp_insert_term() call to ensure idempotency on repeated activations.
   *
   * @return void
   */
  function egyptian_limestones_seed_product_categories() {
  	$default_categories = array( 'Tiles', 'Paving', 'Blocks', 'Slabs', 'Custom Cuts' );

  	foreach ( $default_categories as $category ) {
  		if ( ! term_exists( $category, 'product_category' ) ) {
  			wp_insert_term( $category, 'product_category' );
  		}
  	}
  }
  add_action( 'after_switch_theme', 'egyptian_limestones_seed_product_categories' );

  /**
   * Flush rewrite rules on theme activation.
   *
   * Hooked to 'after_switch_theme'. Writes updated rewrite rules to the
   * .htaccess file so /products/ and /product-category/[slug]/ resolve
   * immediately without the admin manually re-saving Permalinks.
   *
   * @return void
   */
  function egyptian_limestones_flush_rewrite_rules() {
  	flush_rewrite_rules();
  }
  add_action( 'after_switch_theme', 'egyptian_limestones_flush_rewrite_rules' );
  ```

  ⚠️ This is the FINAL complete file. It ends with a trailing newline after the last line. No closing `?>`.

**Checkpoint**: Re-activate the theme. Visit `/products/` — HTTP 200. Visit `/products/test-product/` — HTTP 200. Visit `/product-category/tiles/` — HTTP 200. No 404s, no manual Permalink re-save needed.

---

## Phase 6: User Story 4 — REST API and Block Editor Compatibility (Priority: P4)

**Goal**: Verify Gutenberg and REST API work correctly. No new code is needed — `show_in_rest: true` was already set on both the CPT (T002) and the taxonomy (T003).

**Independent Test**:
1. Open a product in the block editor → no "post type not compatible" warning.
2. Make a GET request to `[siteurl]/wp-json/wp/v2/products/` → response is JSON with HTTP 200.
3. Make a GET request to `[siteurl]/wp-json/wp/v2/product_category/` → response is JSON with HTTP 200.

**No implementation task** — US4 is fully satisfied by `show_in_rest => true` in T002 and T003.

**Checkpoint**: Confirm all three REST API checks above pass before proceeding to Polish.

---

## Phase 7: Polish & Cross-Cutting Concerns

**Purpose**: Code quality verification across the single file.

- [X] T005 Verify `inc/custom-post-types.php` passes WordPress Coding Standards

  Run PHPCS against the file:
  ```bash
  vendor/bin/phpcs --standard=WordPress inc/custom-post-types.php
  ```

  If PHPCS is not installed, manually verify these rules:
  1. All indentation uses **tabs** (not spaces)
  2. All strings inside `__()` use the text domain `egyptian-limestones`
  3. All function names begin with `egyptian_limestones_`
  4. No closing `?>` at end of file
  5. File ends with a trailing newline
  6. Each `add_action()` call is on its own line, immediately after the function it hooks
  7. Array syntax uses `array()` not `[]` (WordPress CS requires long array syntax)

  If any violations are found, fix them in `inc/custom-post-types.php` without changing the logic.

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies — start immediately
- **Foundational (Phase 2)**: Skipped — no separate foundational phase
- **Phase 3 (US1)**: Depends on Phase 1 completion
- **Phase 4 (US2)**: Depends on Phase 3 (taxonomy attaches to the CPT registered in US1)
- **Phase 5 (US3)**: Depends on Phase 4 (permalink flush runs after CPT + taxonomy are registered)
- **Phase 6 (US4)**: Depends on Phase 3 + Phase 4 (verifies show_in_rest set in both)
- **Polish (Phase 7)**: Depends on Phase 5 (file is complete)

### Task Dependencies

```
T001 (stub)
  └─► T002 (CPT registration — US1)
        └─► T003 (taxonomy + seeding — US2)
              └─► T004 (permalink flush — US3, FINAL file)
                    └─► T005 (PHPCS polish)
```

All tasks write to the same single file: `inc/custom-post-types.php`. They MUST be executed sequentially.

### Parallel Opportunities

None — all tasks write to the same file. Execute T001 → T002 → T003 → T004 → T005 in order.

---

## Implementation Strategy

### MVP (User Story 1 Only)

1. Complete Phase 1: T001 — create stub
2. Complete Phase 3: T002 — CPT registration
3. **STOP and VALIDATE**: "Products" in admin sidebar, block editor opens, products save
4. US1 is the minimum viable increment

### Full Delivery (All Stories)

1. T001 → T002 → T003 → T004 → T005 in strict order
2. Validate each checkpoint before proceeding to next task
3. Re-activate the theme after T004 to trigger `after_switch_theme` hooks (seeding + flush)

---

## Notes

- All four user stories write to ONE file: `inc/custom-post-types.php`
- Each task provides the COMPLETE file to write — copy/paste exactly, do not merge or diff
- `functions.php` already has `require_once` for this file — no changes to `functions.php` needed
- The `after_switch_theme` hook fires when you re-activate the theme in wp-admin → Appearance → Themes → Activate
- `show_in_rest: true` appears in BOTH the CPT args (T002) and taxonomy args (T003) — this is correct and required
- `with_front: false` appears in BOTH rewrite arrays — this is correct and intentional
- Array syntax uses `array()` throughout — WordPress Coding Standards do not permit short `[]` syntax in theme files
