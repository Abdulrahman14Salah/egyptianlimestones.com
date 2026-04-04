<?php
/**
 * Template part: Product card component.
 *
 * Accepts all data via $args (get_template_part() third parameter, WP 5.5+).
 *
 * @package Egyptian_Limestones
 *
 * @var array $args {
 *     @type int    $id            Post ID.
 *     @type string $title         Product title.
 *     @type string $excerpt       Short description (may be empty).
 *     @type string $permalink     Product single page URL.
 *     @type string $thumbnail_url Featured image URL (empty string if none).
 *     @type string $thumbnail_alt Image alt text.
 *     @type array  $terms         Array of WP_Term objects for product_category (may be empty array).
 * }
 */

$args = wp_parse_args(
	$args ?? [],
	array(
		'id'            => 0,
		'title'         => '',
		'excerpt'       => '',
		'permalink'     => '#',
		'thumbnail_url' => '',
		'thumbnail_alt' => '',
		'terms'         => array(),
	)
);

$placeholder_url = get_template_directory_uri() . '/assets/images/product-placeholder.jpg';
$image_url       = ! empty( $args['thumbnail_url'] ) ? $args['thumbnail_url'] : $placeholder_url;
$is_placeholder  = empty( $args['thumbnail_url'] );
?>
<article class="product-card product-card--linked">
	<div class="product-card__image-wrapper">
		<img
			class="product-card__image<?php echo $is_placeholder ? ' product-card__image--placeholder' : ''; ?>"
			src="<?php echo esc_url( $image_url ); ?>"
			alt="<?php echo esc_attr( $args['thumbnail_alt'] ); ?>"
		/>
	</div>

	<div class="product-card__content">
		<?php if ( ! empty( $args['terms'] ) && ! is_wp_error( $args['terms'] ) ) : ?>
			<div class="product-card__badges">
				<?php foreach ( $args['terms'] as $term ) : ?>
					<span class="product-card__badge"><?php echo esc_html( $term->name ); ?></span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<h3 class="product-card__title">
			<a class="product-card__title-link" href="<?php echo esc_url( $args['permalink'] ); ?>">
				<?php echo esc_html( $args['title'] ); ?>
			</a>
		</h3>

		<?php if ( ! empty( $args['excerpt'] ) ) : ?>
			<p class="product-card__excerpt"><?php echo esc_html( $args['excerpt'] ); ?></p>
		<?php endif; ?>

		<span class="product-card__cta"><?php esc_html_e( 'Learn More', 'egyptian-limestones' ); ?></span>
	</div>
</article>
