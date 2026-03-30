# Research: Products Custom Post Type & Taxonomy

**Branch**: `005-product-cpt-taxonomy` | **Date**: 2026-03-30

---

## Decision 1: Single file for CPT + taxonomy + seeding — `inc/custom-post-types.php`

**Decision**: Place all CPT registration, taxonomy registration, default category seeding, and permalink flush in one file: `inc/custom-post-types.php`.
**Rationale**: `functions.php` already declares a `file_exists()` / `require_once` for exactly this path (Phase 1 bootstrap). The file is cohesive — all code relates to the `product` data type. Splitting into multiple files would add complexity with no benefit at this scale (1 CPT, 1 taxonomy, 3 functions).
**Alternatives considered**: Separate `inc/taxonomies.php` — rejected; the taxonomy is inseparable from the CPT it is attached to. Inline in `functions.php` — rejected; Phase 1 explicitly created the include guard to keep `functions.php` clean.

---

## Decision 2: CPT registered on `init` hook — standard WordPress action

**Decision**: Hook `egyptian_limestones_register_product_cpt()` to the `init` action with no priority argument (defaults to 10).
**Rationale**: `init` is the canonical WordPress action for CPT registration. It fires after WordPress has finished loading, giving all core systems a chance to initialize before custom post types are added. No priority adjustment is needed because no other code depends on the CPT being registered at a specific moment within `init`.
**Alternatives considered**: `after_setup_theme` — fires before `init` and is not the correct hook for CPT registration; using it causes issues with some WordPress internals. Priority 1 — unnecessary micro-optimization.

---

## Decision 3: CPT slug `product` — no namespace prefix

**Decision**: Use `product` (not `el_product` or `egyptianlimestones_product`) as the CPT slug.
**Rationale**: PLAN.md explicitly specifies slug `product`. The WordPress CPT slug appears in URLs (`/products/`) and REST API endpoints (`/wp/v2/products/`) — a prefixed slug would produce ugly URLs. There is no conflicting `product` CPT in this installation (no WooCommerce or other e-commerce plugin is used).
**Alternatives considered**: `el_product` — cleaner from a collision-avoidance perspective but produces ugly URLs; rejected because this is a single-purpose site with no plugin CPT conflicts.

---

## Decision 4: `has_archive: true` with rewrite slug `products` and `with_front: false`

**Decision**: Register the CPT with `'has_archive' => true` and `'rewrite' => array( 'slug' => 'products', 'with_front' => false )`.
**Rationale**: `has_archive: true` enables the `/products/` archive URL. Using a distinct `rewrite` slug (`products`) decouples the CPT registration name (`product`) from its public URL. `with_front: false` prevents the archive URL from inheriting the site's front-page prefix (e.g., `/blog/products/`), ensuring clean URLs regardless of how WordPress's "Blog pages show at most" setting is configured.
**Alternatives considered**: `has_archive: 'products'` (string form) — functionally equivalent; array form is more explicit. `with_front: true` — would break clean URLs if the site uses a blog prefix.

---

## Decision 5: Taxonomy slug `product_category` with rewrite slug `product-category`

**Decision**: Use `product_category` (underscore) as the taxonomy registration name and `product-category` (hyphen) as the public URL slug via `'rewrite' => array( 'slug' => 'product-category', 'with_front' => false )`.
**Rationale**: WordPress taxonomy registration names conventionally use underscores (as with `post_tag`, `product_cat`). Public URLs use hyphens per web conventions. Using `with_front: false` applies the same clean-URL principle as the CPT rewrite (Decision 4).
**Alternatives considered**: `product-category` as the registration name — technically valid but violates WordPress convention; underscores in registration names are the standard.

---

## Decision 6: `show_in_rest: true` on both CPT and taxonomy

**Decision**: Set `show_in_rest: true` on both the `product` CPT and the `product_category` taxonomy.
**Rationale**: `show_in_rest: true` is required for the WordPress block editor (Gutenberg) to manage the post type. Without it, the block editor cannot be used to create/edit products, and the REST API endpoints (`/wp/v2/products/`, `/wp/v2/product_category/`) are not registered. This satisfies FR-006, FR-012, and all User Story 4 acceptance criteria.
**Alternatives considered**: `show_in_rest: false` — would lock the CPT out of Gutenberg; incompatible with the spec's block editor requirement.

---

## Decision 7: `capability_type: 'post'` — standard capability model

**Decision**: Use `'capability_type' => 'post'` for the CPT registration.
**Rationale**: This maps the CPT to WordPress's built-in post capabilities (`edit_posts`, `publish_posts`, etc.), meaning any user with standard editor or administrator capabilities can manage products immediately without additional role configuration. The spec explicitly states no custom capabilities are introduced (Assumption 4).
**Alternatives considered**: `capability_type: 'product'` — would require creating and assigning custom capabilities to all relevant roles; unnecessary complexity with no benefit for this site.

---

## Decision 8: Default category seeding — `term_exists()` guard before `wp_insert_term()`

**Decision**: For each of the five default categories, call `term_exists( $name, 'product_category' )` before `wp_insert_term()`. Only create the term if `term_exists()` returns falsy.
**Rationale**: The seeding function will be attached to the `after_switch_theme` hook, which fires on every theme activation. Without the idempotency guard, re-activating the theme (e.g., after switching away and back) would create duplicate terms. `term_exists()` checks by name and taxonomy, which is the correct uniqueness criterion here.
**Alternatives considered**: Running seeding via a one-time `add_option()` flag — more complex; the `term_exists()` guard is simpler and equally robust. Running without a guard — creates duplicates on repeated activation; explicitly ruled out by FR-016.

---

## Decision 9: Permalink flush — `flush_rewrite_rules()` on `after_switch_theme`

**Decision**: Hook a dedicated function `egyptian_limestones_flush_rewrite_rules()` to `after_switch_theme` that calls `flush_rewrite_rules()`.
**Rationale**: Without a permalink flush after CPT registration, WordPress has not written the new rewrite rules for `/products/` and `/product-category/[term]/` to the `.htaccess` file or the options table. Visiting those URLs would return 404 until the admin manually re-saves Permalinks. The `after_switch_theme` hook fires exactly once on activation — the correct moment to flush.
**Alternatives considered**: Calling `flush_rewrite_rules()` inside the CPT registration function — wrong; `init` fires on every page load, making this extremely expensive. Using `register_activation_hook()` — intended for plugins; not available for themes (themes use `after_switch_theme`). Hard-coding a notice to re-save Permalinks — user-hostile; spec explicitly requires zero manual steps (SC-004).

---

## Decision 10: Function naming — `egyptian_limestones_` prefix on all functions

**Decision**: All three functions are named with the `egyptian_limestones_` prefix: `egyptian_limestones_register_product_cpt()`, `egyptian_limestones_register_product_taxonomy()`, `egyptian_limestones_seed_product_categories()`, `egyptian_limestones_flush_rewrite_rules()`.
**Rationale**: WordPress Coding Standards require prefixed function names to prevent collisions with other plugins/themes in the global namespace. The `egyptian_limestones_` prefix is established in Phase 2 (`inc/setup.php`, `inc/helpers.php`) and is consistent across all theme code.
**Alternatives considered**: Namespaced PHP classes — valid for PHP 8.0+ but inconsistent with the existing functional (non-OOP) style in this theme; YAGNI for a single-file feature.

---

## Decision 11: Text domain `egyptian-limestones` — consistent with all prior phases

**Decision**: Wrap all CPT and taxonomy labels in `__( 'label', 'egyptian-limestones' )`.
**Rationale**: All translatable strings in this theme use the `egyptian-limestones` text domain (established in Phase 2 `style.css` header and all prior PHP files). Consistency is required for `.po`/`.mo` translation files to work correctly.
**Alternatives considered**: `_x()` for labels with context disambiguation — not required here; all labels are unambiguous within the Products domain.
