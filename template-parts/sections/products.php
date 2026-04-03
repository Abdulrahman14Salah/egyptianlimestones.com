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
			?>
		</div>
	<?php else : ?>
		<p class="products-section__empty"><?php esc_html_e( 'Products coming soon. Please check back later.', 'egyptian-limestones' ); ?></p>
	<?php endif; ?>
	<?php wp_reset_postdata(); ?>

	<div class="section-products__footer">
		<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>" class="button button--primary">
			<?php esc_html_e( 'View All Products', 'egyptian-limestones' ); ?>
		</a>
	</div>
</section>
