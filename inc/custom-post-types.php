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
 * immediately without admin manually re-saving Permalinks.
 *
 * @return void
 */
function egyptian_limestones_flush_rewrite_rules() {
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'egyptian_limestones_flush_rewrite_rules' );
