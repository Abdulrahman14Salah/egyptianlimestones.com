<?php
/**
 * Template part: Product card component.
 *
 * @package Egyptian_Limestones
 */

$product_permalink = get_permalink();
$product_title     = get_the_title();
$product_excerpt   = get_the_excerpt();
$product_terms     = get_the_terms( get_the_ID(), 'product_category' );
?>
<article class="product-card">
	<a class="product-card__link" href="<?php echo esc_url( $product_permalink ); ?>">
		<div class="product-card__image-wrapper">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'product-thumbnail', array( 'class' => 'product-card__image', 'alt' => $product_title ) ); ?>
			<?php else : ?>
				<img
					class="product-card__image product-card__image--placeholder"
					src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-fallback.jpg' ); ?>"
					alt="<?php esc_attr_e( 'Limestone product placeholder', 'egyptian-limestones' ); ?>"
				/>
			<?php endif; ?>
			<span class="product-card__overlay"><?php esc_html_e( 'View Product', 'egyptian-limestones' ); ?></span>
		</div>

		<div class="product-card__content">
			<?php if ( ! empty( $product_terms ) && ! is_wp_error( $product_terms ) ) : ?>
				<div class="product-card__badges">
					<?php foreach ( $product_terms as $term ) : ?>
						<span class="product-card__badge"><?php echo esc_html( $term->name ); ?></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<h3 class="product-card__title"><?php echo esc_html( $product_title ); ?></h3>

			<?php if ( ! empty( $product_excerpt ) ) : ?>
				<p class="product-card__excerpt"><?php echo esc_html( $product_excerpt ); ?></p>
			<?php endif; ?>

			<span class="product-card__cta"><?php esc_html_e( 'Learn More', 'egyptian-limestones' ); ?></span>
		</div>
	</a>
</article>
