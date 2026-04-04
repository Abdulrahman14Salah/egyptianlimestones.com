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

	<?php if ( $products_query->have_posts() ) : ?>
		<div class="products-section__grid">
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
			?>
		</div>
	<?php else : ?>
		<p class="products-section__empty"><?php esc_html_e( 'Products coming soon. Please check back later.', 'egyptian-limestones' ); ?></p>
	<?php endif; ?>
	<?php wp_reset_postdata(); ?>

	<div class="section-products__footer">
		<?php
		get_template_part(
			'template-parts/components/button',
			null,
			array(
				'text'  => __( 'View All Products', 'egyptian-limestones' ),
				'url'   => home_url( '/products/' ),
				'style' => 'primary',
				'size'  => 'md',
			)
		);
		?>
	</div>
</section>
