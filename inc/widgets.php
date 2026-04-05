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
		$orderby = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : 'date';

		if ( 'title' === $orderby ) {
			$query->set( 'orderby', 'title' );
			$query->set( 'order', 'ASC' );
		} else {
			$query->set( 'orderby', 'date' );
			$query->set( 'order', 'DESC' );
		}
	}
}
