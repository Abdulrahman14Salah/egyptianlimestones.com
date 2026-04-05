<?php
/**
 * 404 error page template.
 *
 * Renders a branded 404 page with a helpful message, search form,
 * and a Back to Home button. No WordPress query — entirely static.
 *
 * @package Egyptian_Limestones
 */
get_header();
?>
<main id="main" class="site-main">
	<div class="page-404">
		<p class="page-404__code" aria-hidden="true">404</p>
		<h1 class="page-404__title">
			<?php esc_html_e( 'Page Not Found', 'egyptian-limestones' ); ?>
		</h1>
		<p class="page-404__message">
			<?php esc_html_e( 'Sorry, the page you are looking for does not exist. Try searching for what you need, or return to the homepage.', 'egyptian-limestones' ); ?>
		</p>
		<?php get_search_form(); ?>
		<?php
		get_template_part(
			'template-parts/components/button',
			null,
			array(
				'text'  => __( 'Back to Home', 'egyptian-limestones' ),
				'url'   => home_url( '/' ),
				'style' => 'secondary',
				'size'  => 'md',
			)
		);
		?>
	</div>
</main>
<?php get_footer(); ?>
