<?php
/**
 * Product CPT archive template.
 *
 * Handles the CPT archive at /products/. Sort is applied via the
 * pre_get_posts hook in inc/widgets.php. Pagination uses
 * the_posts_pagination().
 *
 * @package Egyptian_Limestones
 */
get_header();

$active_orderby = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : 'date';
$queried_object = get_queried_object();
$is_tax         = is_tax( 'product_category' );
?>
<main id="main" class="site-main">
	<div class="product-archive">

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
					<?php $cat_active = $is_tax && $queried_object instanceof WP_Term && (int) $queried_object->term_id === (int) $cat->term_id; ?>
					<a
						class="archive-filter__link<?php echo $cat_active ? ' is-active' : ''; ?>"
						href="<?php echo esc_url( get_term_link( $cat ) ); ?>"
						<?php echo $cat_active ? 'aria-current="true"' : ''; ?>
					><?php echo esc_html( $cat->name ); ?></a>
				<?php endforeach; ?>
			<?php endif; ?>
		</nav>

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
			><?php esc_html_e( 'A → Z', 'egyptian-limestones' ); ?></a>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="archive-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php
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
					?>
				<?php endwhile; ?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'prev_text' => __( '« Previous', 'egyptian-limestones' ),
					'next_text' => __( 'Next »', 'egyptian-limestones' ),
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
