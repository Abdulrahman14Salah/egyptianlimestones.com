<?php
/**
 * Single product template.
 *
 * WordPress template for single posts of the 'product' custom post type.
 * Renders: featured image / placeholder, thumbnail gallery strip,
 * category badges, h1 title, excerpt, Request a Quote button,
 * specification dl, full content, related products, CTA section.
 *
 * Schema.org Product microdata is applied inline on the <article> element.
 *
 * @package Egyptian_Limestones
 */
get_header();
?>
<main id="main" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<article
			class="product-single"
			itemscope
			itemtype="https://schema.org/Product"
		>

			<section class="product-gallery" aria-label="<?php esc_attr_e( 'Product images', 'egyptian-limestones' ); ?>">
				<div class="product-gallery__main">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php echo wp_get_attachment_image( get_post_thumbnail_id(), 'product-large', false, array( 'class' => 'product-gallery__featured-img', 'itemprop' => 'image' ) ); ?>
					<?php else : ?>
						<img
							class="product-gallery__featured-img product-gallery__featured-img--placeholder"
							src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/product-placeholder.jpg' ); ?>"
							alt="<?php esc_attr_e( 'No image available', 'egyptian-limestones' ); ?>"
							itemprop="image"
						/>
					<?php endif; ?>
				</div>

				<?php
				$gallery_images  = get_attached_media( 'image', get_the_ID() );
				$featured_img_id = (int) get_post_thumbnail_id();
				$extra_images    = array_filter(
					$gallery_images,
					function ( $attachment ) use ( $featured_img_id ) {
						return (int) $attachment->ID !== $featured_img_id;
					}
				);
				?>
				<?php if ( ! empty( $extra_images ) ) : ?>
					<ul class="product-gallery__strip">
						<?php foreach ( $extra_images as $attachment ) : ?>
							<?php
							$alt = get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true );
							if ( empty( $alt ) ) {
								$alt = get_the_title();
							}
							?>
							<li class="product-gallery__item">
								<a
									class="product-gallery__link product-gallery__link--lightbox"
									href="<?php echo esc_url( wp_get_attachment_image_url( $attachment->ID, 'full' ) ); ?>"
								>
									<?php echo wp_get_attachment_image( $attachment->ID, 'product-thumbnail', false, array( 'alt' => esc_attr( $alt ) ) ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</section>

			<div class="product-single__header">
				<?php
				$terms = get_the_terms( get_the_ID(), 'product_category' );
				if ( $terms && ! is_wp_error( $terms ) ) :
					?>
					<div class="product-single__categories">
						<?php foreach ( $terms as $term ) : ?>
							<a
								class="product-single__category-badge"
								href="<?php echo esc_url( get_term_link( $term ) ); ?>"
							><?php echo esc_html( $term->name ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<h1 class="product-single__title" itemprop="name">
					<?php echo esc_html( get_the_title() ); ?>
				</h1>

				<?php if ( has_excerpt() ) : ?>
					<div class="product-single__excerpt" itemprop="description">
						<?php the_excerpt(); ?>
					</div>
				<?php endif; ?>

				<?php
				get_template_part(
					'template-parts/components/button',
					null,
					array(
						'text'  => __( 'Request a Quote', 'egyptian-limestones' ),
						'url'   => home_url( '/contact/' ) . '?subject=' . urlencode( 'Enquiry: ' . get_the_title() ),
						'style' => 'primary',
						'size'  => 'md',
					)
				);
				?>
			</div>

			<div class="product-single__breadcrumbs">
				<?php egyptian_limestones_breadcrumbs(); ?>
			</div>

			<?php
			$specs = array(
				__( 'Material', 'egyptian-limestones' )         => get_post_meta( get_the_ID(), 'product_material', true ),
				__( 'Finish', 'egyptian-limestones' )           => get_post_meta( get_the_ID(), 'product_finish', true ),
				__( 'Dimensions', 'egyptian-limestones' )       => get_post_meta( get_the_ID(), 'product_dimensions', true ),
				__( 'Colour Variations', 'egyptian-limestones' ) => get_post_meta( get_the_ID(), 'product_color_variations', true ),
				__( 'Typical Usage', 'egyptian-limestones' )    => get_post_meta( get_the_ID(), 'product_usage', true ),
			);
			$has_specs = array_filter( $specs );
			?>
			<?php if ( ! empty( $has_specs ) ) : ?>
				<section class="product-specs">
					<h2 class="product-specs__heading">
						<?php esc_html_e( 'Specifications', 'egyptian-limestones' ); ?>
					</h2>
					<dl class="product-specs__list">
						<?php foreach ( $specs as $label => $value ) : ?>
							<?php if ( ! empty( $value ) ) : ?>
								<dt class="product-specs__label"><?php echo esc_html( $label ); ?></dt>
								<dd class="product-specs__value"><?php echo esc_html( $value ); ?></dd>
							<?php endif; ?>
						<?php endforeach; ?>
					</dl>
				</section>
			<?php endif; ?>

			<div class="product-single__content">
				<?php the_content(); ?>
			</div>

			<?php
			if ( $terms && ! is_wp_error( $terms ) ) :
				$term_ids = wp_list_pluck( $terms, 'term_id' );
				$related  = new WP_Query(
					array(
						'post_type'      => 'product',
						'post_status'    => 'publish',
						'posts_per_page' => 3,
						'post__not_in'   => array( get_the_ID() ),
						'orderby'        => 'rand',
						'tax_query'      => array(
							array(
								'taxonomy' => 'product_category',
								'field'    => 'term_id',
								'terms'    => $term_ids,
							),
						),
					)
				);
				if ( $related->have_posts() ) :
					?>
					<section class="product-related">
						<h2 class="product-related__heading">
							<?php esc_html_e( 'Related Products', 'egyptian-limestones' ); ?>
						</h2>
						<div class="product-related__grid">
							<?php while ( $related->have_posts() ) : $related->the_post(); ?>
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
					</section>
				<?php endif; ?>
				<?php wp_reset_postdata(); ?>
			<?php endif; ?>

		</article>
	<?php endwhile; ?>

	<?php get_template_part( 'template-parts/sections/cta' ); ?>
</main>
<?php get_footer(); ?>
