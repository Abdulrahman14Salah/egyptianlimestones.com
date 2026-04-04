<?php
/**
 * Template part: Hero section.
 *
 * @package Egyptian_Limestones
 */

$hero_bg = get_theme_mod( 'hero_background_image' );
if ( empty( $hero_bg ) ) {
	$hero_bg = get_template_directory_uri() . '/assets/images/hero-fallback.jpg';
}

$hero_title    = get_theme_mod( 'hero_title', __( 'Premium Egyptian Limestone', 'egyptian-limestones' ) );
$hero_subtitle = get_theme_mod( 'hero_subtitle', __( 'Direct from the Quarries of Egypt', 'egyptian-limestones' ) );
$hero_cta_text = get_theme_mod( 'hero_button_text', __( 'View Products', 'egyptian-limestones' ) );
$hero_cta_url  = get_theme_mod( 'hero_button_url', '' );

if ( empty( $hero_cta_url ) ) {
	$hero_cta_url = home_url( '/products/' );
}
?>
<section id="hero" class="section-hero" style="background-image: url('<?php echo esc_url( $hero_bg ); ?>');" aria-label="<?php esc_attr_e( 'Hero', 'egyptian-limestones' ); ?>">
	<div class="hero__overlay"></div>
	<div class="hero__content">
		<h1 class="hero__title"><?php echo esc_html( $hero_title ); ?></h1>
		<p class="hero__subtitle"><?php echo esc_html( $hero_subtitle ); ?></p>
		<div class="hero__ctas">
			<?php
			get_template_part(
				'template-parts/components/button',
				null,
				array(
					'text'  => $hero_cta_text,
					'url'   => $hero_cta_url,
					'style' => 'primary',
					'size'  => 'md',
				)
			);
			get_template_part(
				'template-parts/components/button',
				null,
				array(
					'text'  => __( 'Contact Us', 'egyptian-limestones' ),
					'url'   => home_url( '/contact/' ),
					'style' => 'secondary',
					'size'  => 'md',
				)
			);
			?>
		</div>
	</div>
	<div class="hero__scroll-indicator" aria-hidden="true">
		<span class="hero__scroll-arrow">&#8595;</span>
	</div>
</section>
