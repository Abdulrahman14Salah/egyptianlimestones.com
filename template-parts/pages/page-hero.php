<?php
/**
 * Template part: Shared page hero.
 *
 * Used by all inner page templates. Reads background from customizer with
 * fallback to hero-fallback.jpg. Outputs H1 using the_title() and breadcrumbs
 * via the existing helper. No $args — reads entirely from WordPress context.
 *
 * @package Egyptian_Limestones
 */

$hero_bg = get_theme_mod( 'hero_background_image', '' );
if ( empty( $hero_bg ) ) {
	$hero_bg = get_template_directory_uri() . '/assets/images/hero-fallback.jpg';
}
?>
<section
	class="section-page-hero"
	style="background-image: url('<?php echo esc_url( $hero_bg ); ?>');"
	aria-label="<?php echo esc_attr( get_the_title() ); ?>"
>
	<div class="section-page-hero__overlay"></div>
	<div class="section-page-hero__content">
		<h1 class="section-page-hero__title"><?php echo esc_html( get_the_title() ); ?></h1>
		<?php egyptian_limestones_breadcrumbs(); ?>
	</div>
</section>
