# Feature Specification: Products Custom Post Type & Taxonomy

**Feature Branch**: `005-product-cpt-taxonomy`
**Created**: 2026-03-30
**Status**: Draft
**Input**: User description: "Read PLAN.md and create a specification for the phase 4: Foundation and Architecture page ONLY."

## User Scenarios & Testing *(mandatory)*

### User Story 1 — Product Management in WordPress Admin (Priority: P1)

A site administrator logs into the WordPress dashboard to manage product listings. A "Products" entry appears in the admin sidebar menu. The admin can create a new product entry with a title, rich text description, featured image, excerpt, and custom field values. Existing products can be edited, searched, and deleted. The admin can also view all products in a list with a "Product Categories" column.

**Why this priority**: Without the Product post type registered, no product content can be managed at all. Every other product-related feature (archives, categories, detail pages) depends on this existing first.

**Independent Test**: After theme activation, log into the WordPress admin. Navigate to the sidebar — "Products" with a store icon must be present at menu position 5. Click "Add New Product" — confirm the editor supports: Title, body content editor, Featured Image, Excerpt, and Custom Fields meta boxes. Create and publish a test product — it must save without errors.

**Acceptance Scenarios**:

1. **Given** the theme is active, **When** an admin views the WordPress dashboard sidebar, **Then** a "Products" menu entry with a store icon appears at position 5, showing "All Products" and "Add New Product" sub-items.
2. **Given** the admin opens "Add New Product", **When** the edit screen loads, **Then** the following content areas are available: Title field, body content editor, Featured Image meta box, Excerpt meta box, Custom Fields meta box.
3. **Given** the admin publishes a product, **When** viewing "All Products", **Then** the product appears in the list with its title, date, and Product Category column visible.
4. **Given** the admin searches for a product by keyword, **When** the search runs, **Then** only products with that keyword in their title or content are returned.
5. **Given** the admin moves a product to trash, **When** viewing "All Products", **Then** the product no longer appears in the main list.

---

### User Story 2 — Product Category Organisation (Priority: P2)

A site administrator organises products into hierarchical categories (e.g., parent: "Natural Stone", children: "Tiles", "Paving"). A "Categories" sub-menu appears under the Products section. The admin can add, rename, and nest categories. When viewing the product list, a "Product Categories" column shows which categories each product belongs to. The five default categories (Tiles, Paving, Blocks, Slabs, Custom Cuts) are available immediately after theme activation.

**Why this priority**: Categories are essential for the product archive filtering and navigation that site visitors use. The taxonomy must exist before any category-filtering template can be built.

**Independent Test**: Navigate to Products → Categories. Confirm the full category management screen is present (name, slug, parent dropdown, description). Create a parent and a child category under it. Assign a category to a test product. Return to "All Products" — verify the "Product Categories" column shows the assigned categories.

**Acceptance Scenarios**:

1. **Given** the theme is active, **When** an admin navigates to Products → Categories, **Then** the full category management interface is available with name, slug, parent dropdown, and description fields.
2. **Given** the admin creates a category with a parent category selected, **When** viewing the category list, **Then** the child category is indented under its parent, confirming hierarchical support.
3. **Given** the admin assigns a product to a category, **When** viewing "All Products", **Then** the "Product Categories" column shows the assigned category name as a clickable filter link.
4. **Given** the theme has just been activated, **When** an admin navigates to Products → Categories, **Then** five default categories are already present: Tiles, Paving, Blocks, Slabs, Custom Cuts.
5. **Given** the admin activates the theme a second time (e.g., re-activates after switching away), **When** viewing Products → Categories, **Then** exactly five default categories still exist — no duplicates are created.

---

### User Story 3 — Public Product Archive and Category Pages (Priority: P3)

A site visitor navigates to `https://egyptianlimestones.com/products/` and sees the product archive page. Clicking a category link navigates to `https://egyptianlimestones.com/product-category/tiles/` showing only products in that category. Individual product permalinks follow the pattern `https://egyptianlimestones.com/products/[product-slug]/`. All URLs are clean — no `?post_type=product` query strings.

**Why this priority**: The public URLs are the primary way visitors browse products. They must be registered and functional before any frontend template can be built in Phase 5+.

**Independent Test**: Publish a test product. Visit `[siteurl]/products/` — the page must load with HTTP 200 (not a 404). Visit `[siteurl]/products/[test-product-slug]/` — single product page must load with HTTP 200. Visit `[siteurl]/product-category/tiles/` — the taxonomy archive must load with HTTP 200.

**Acceptance Scenarios**:

1. **Given** a product is published, **When** a visitor navigates to `/products/`, **Then** the page loads with HTTP 200, serving the WordPress archive context for the `product` post type.
2. **Given** a product is published, **When** a visitor navigates to `/products/[product-slug]/`, **Then** the page loads with HTTP 200, serving the WordPress single post context for that product.
3. **Given** a product is assigned to the "Tiles" category, **When** a visitor navigates to `/product-category/tiles/`, **Then** the page loads with HTTP 200, serving the WordPress taxonomy archive context.
4. **Given** the theme is first activated, **When** the activation hook fires, **Then** permalink rewrite rules are flushed automatically so all URL patterns resolve immediately without the admin manually re-saving Permalinks.
5. **Given** a visitor uses a URL with the WordPress front-page prefix (e.g., `/blog/products/`), **When** WordPress resolves the URL, **Then** the URL returns 404 — clean archive slugs do not inherit the site's front prefix.

---

### User Story 4 — REST API and Block Editor Compatibility (Priority: P4)

A site administrator opens a product in the WordPress block editor (Gutenberg). The editor loads without errors and all standard blocks are available. The product content type is also accessible via the WordPress REST API, enabling future headless or API-driven integrations.

**Why this priority**: Gutenberg compatibility is required for the editor to function on WordPress 6.0+. REST API exposure ensures the CPT is future-proof.

**Independent Test**: Open a product in the block editor — no "post type not compatible" warning should appear. Make a GET request to `[siteurl]/wp-json/wp/v2/products/` — the response must be JSON with HTTP 200. Make a GET request to `[siteurl]/wp-json/wp/v2/product_category/` — the response must be JSON with HTTP 200.

**Acceptance Scenarios**:

1. **Given** a product is created, **When** the admin opens it in the block editor, **Then** the full block editor interface loads without post-type incompatibility warnings.
2. **Given** the REST API is enabled, **When** a request is made to `[siteurl]/wp-json/wp/v2/products/`, **Then** the response is valid JSON with HTTP 200.
3. **Given** the REST API is enabled, **When** a request is made to `[siteurl]/wp-json/wp/v2/product_category/`, **Then** the response is valid JSON with HTTP 200.

---

### Edge Cases

- What happens if the theme is deactivated and reactivated? The `after_switch_theme` hook must flush rewrite rules again so permalinks work without manual admin action.
- What happens when a product has no featured image? The CPT registration does not enforce this — template files (Phase 5+) must guard with `has_post_thumbnail()`.
- What happens if the `/products/` slug conflicts with an existing static page? WordPress resolves CPT-vs-page slug conflicts per its standard rules; the site admin must ensure no static page uses the reserved slug.
- What happens if the taxonomy `product_category` is already registered by a plugin? `register_taxonomy()` is idempotent and will log a notice but not cause a fatal error.
- What happens when no products are published? `/products/` must still return HTTP 200 — the WordPress archive loop simply has no posts to iterate.
- What happens if the five default categories are created via the seed function on every page load? The `term_exists()` check before each `wp_insert_term()` must prevent duplicate creation.

## Requirements *(mandatory)*

### Functional Requirements

**Product Custom Post Type Registration**

- **FR-001**: The theme MUST register a custom post type with the slug `product` on the WordPress `init` hook.
- **FR-002**: The CPT MUST be publicly accessible: `public: true`, `publicly_queryable: true`, `show_ui: true`, `show_in_menu: true`.
- **FR-003**: The CPT MUST appear in the admin sidebar at menu position `5` with the `dashicons-store` menu icon.
- **FR-004**: The CPT MUST support the following content features: `title`, `editor`, `thumbnail`, `excerpt`, `custom-fields`.
- **FR-005**: The CPT MUST have an archive enabled with the URL slug `products` and `with_front: false`.
- **FR-006**: The CPT MUST have `show_in_rest: true` to enable block editor (Gutenberg) and REST API access.
- **FR-007**: The CPT MUST use `capability_type: post` (standard WordPress post capability model).
- **FR-008**: All CPT admin labels MUST be wrapped in translation functions with the `egyptian-limestones` text domain. Required labels: `name` ("Products"), `singular_name` ("Product"), `menu_name` ("Products"), `add_new` ("Add New Product"), `add_new_item` ("Add New Product"), `edit_item` ("Edit Product"), `new_item` ("New Product"), `view_item` ("View Product"), `search_items` ("Search Products"), `not_found` ("No products found"), `not_found_in_trash` ("No products found in trash"), `all_items` ("All Products"), `archives` ("Product Archives").

**Product Category Taxonomy Registration**

- **FR-009**: The theme MUST register a hierarchical taxonomy with the slug `product_category` attached to the `product` post type on the WordPress `init` hook.
- **FR-010**: The taxonomy MUST be publicly accessible: `public: true`, `show_ui: true`, `show_in_nav_menus: true`.
- **FR-011**: The taxonomy MUST display a column in the Products admin list: `show_admin_column: true`.
- **FR-012**: The taxonomy MUST have `show_in_rest: true` to enable block editor and REST API access.
- **FR-013**: The taxonomy MUST use the URL slug `product-category` with `with_front: false`.
- **FR-014**: All taxonomy admin labels MUST be wrapped in translation functions with the `egyptian-limestones` text domain. Required labels: `name` ("Product Categories"), `singular_name` ("Product Category"), `search_items` ("Search Categories"), `all_items` ("All Categories"), `parent_item` ("Parent Category"), `parent_item_colon` ("Parent Category:"), `edit_item` ("Edit Category"), `update_item` ("Update Category"), `add_new_item` ("Add New Category"), `new_item_name` ("New Category Name"), `menu_name` ("Categories").

**Default Category Seeding**

- **FR-015**: The theme MUST create the following five default `product_category` terms: Tiles, Paving, Blocks, Slabs, Custom Cuts.
- **FR-016**: Default category creation MUST be idempotent — each term MUST only be created when it does not already exist, using `term_exists()` before `wp_insert_term()`.

**Permalink Flush**

- **FR-017**: The theme MUST call `flush_rewrite_rules()` on the `after_switch_theme` hook to register product and taxonomy permalinks automatically upon theme activation.

**File Organisation**

- **FR-018**: All registration and seeding functions MUST reside in `/inc/custom-post-types.php` — the file already declared in the Phase 1 `functions.php` bootstrap with a `file_exists()` guard and `require_once`.

### Key Entities

- **Product** (Custom Post Type, slug: `product`): A single Egyptian limestone product. Key attributes: title (product name), body content (full description), featured image (product photo), excerpt (short description), arbitrary custom fields. Public URL: `/products/[slug]/`. Archive URL: `/products/`.
- **Product Category** (Taxonomy, slug: `product_category`): Hierarchical classification of products. Key attributes: name, slug, optional parent category, description. Public URL: `/product-category/[term-slug]/`. Default terms: Tiles, Paving, Blocks, Slabs, Custom Cuts. A product may belong to multiple categories.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: The "Products" admin menu entry is present on 100% of admin page loads after theme activation, with zero PHP errors in the debug log.
- **SC-002**: A site admin can create, publish, and edit a product using all five supported content areas (title, body, featured image, excerpt, custom fields) in a single session with zero errors.
- **SC-003**: The five default product categories are available for assignment on 100% of product creation sessions immediately after theme activation — zero manual category setup required.
- **SC-004**: The product archive at `/products/` returns HTTP 200 on the first page load after theme activation — zero manual Permalink re-save steps required.
- **SC-005**: Individual product pages at `/products/[slug]/` and category archives at `/product-category/[term]/` return HTTP 200 for published content, not 404.
- **SC-006**: The block editor loads without post-type incompatibility warnings on 100% of product editing sessions.
- **SC-007**: Zero PHP errors, warnings, or notices are produced by the CPT and taxonomy registration code in a standard WordPress 6.0+ / PHP 8.0+ environment.

## Assumptions

- `functions.php` already contains a `file_exists()`-guarded `require_once` for `/inc/custom-post-types.php` (put in place in Phase 1) — creating the file is sufficient to activate all registered functions.
- Product display templates (`archive-product.php`, `single-product.php`, `taxonomy-product_category.php`) are NOT part of this phase — WordPress will fall back to `archive.php`, `single.php`, or `index.php` until those dedicated templates are built in Phase 5+.
- Default category seeding uses `term_exists()` before `wp_insert_term()` — no plugin or external tool is needed.
- No custom capabilities or roles are introduced — the CPT uses WordPress's standard `post` capability type.
- The WordPress block editor (Gutenberg) is active — the Classic Editor plugin is not installed.
- The site permalink structure is set to anything other than "Plain" — clean URLs require a non-plain permalink setting, which is standard on any properly configured WordPress site.
- This phase registers data types and URLs only — no front-end visual output is produced by this phase's code.
