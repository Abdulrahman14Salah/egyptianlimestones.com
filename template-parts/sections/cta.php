<?php
/**
 * Template part: CTA banner section.
 *
 * @package Egyptian_Limestones
 */
?>
<section id="cta" class="section-cta" aria-label="<?php esc_attr_e( 'Call to Action', 'egyptian-limestones' ); ?>">
	<div class="cta__content">
		<h2 class="cta__title"><?php esc_html_e( 'Ready to Transform Your Project?', 'egyptian-limestones' ); ?></h2>
		<p class="cta__subtitle"><?php esc_html_e( 'Get in touch with our experts for a free consultation.', 'egyptian-limestones' ); ?></p>
		<?php
		get_template_part(
			'template-parts/components/button',
			null,
			array(
				'text'  => __( 'Request a Quote', 'egyptian-limestones' ),
				'url'   => home_url( '/contact/' ),
				'style' => 'primary',
				'size'  => 'md',
			)
		);
		?>
	</div>
</section>
