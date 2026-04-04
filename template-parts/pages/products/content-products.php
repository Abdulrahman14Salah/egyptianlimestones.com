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
