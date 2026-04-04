<?php
/**
 * Template part: About preview section.
 *
 * @package Egyptian_Limestones
 */
?>
<section id="about" class="section-about" aria-label="<?php esc_attr_e( 'About Egyptian Limestones', 'egyptian-limestones' ); ?>">
	<div class="about__grid">
		<div class="about__image">
			<div class="about__image-placeholder" aria-hidden="true"></div>
		</div>
		<div class="about__content">
			<p class="eyebrow"><?php esc_html_e( 'About Us', 'egyptian-limestones' ); ?></p>
			<h2 class="about__title"><?php esc_html_e( 'Supplying Premium Egyptian Limestone Since 1995', 'egyptian-limestones' ); ?></h2>
			<p class="about__body"><?php esc_html_e( 'Egyptian Limestones is a leading supplier and exporter of premium limestone directly sourced from the ancient quarries of Egypt. Our stone is prized worldwide for its unique warm tones, durability, and timeless beauty.', 'egyptian-limestones' ); ?></p>
			<p class="about__body"><?php esc_html_e( 'We work directly with architects, designers, contractors, and developers across the globe, delivering consistent quality and tailored solutions for residential and commercial projects of any scale.', 'egyptian-limestones' ); ?></p>
			<div class="about__stats">
				<?php
				get_template_part( 'template-parts/components/stat-item', null, array( 'number' => '25+', 'label' => __( 'Years', 'egyptian-limestones' ) ) );
				get_template_part( 'template-parts/components/stat-item', null, array( 'number' => '50+', 'label' => __( 'Countries', 'egyptian-limestones' ) ) );
				get_template_part( 'template-parts/components/stat-item', null, array( 'number' => '1000+', 'label' => __( 'Projects', 'egyptian-limestones' ) ) );
				?>
			</div>
			<?php
			get_template_part(
				'template-parts/components/button',
				null,
				array(
					'text'  => __( 'Learn More', 'egyptian-limestones' ),
					'url'   => home_url( '/about/' ),
					'style' => 'secondary',
					'size'  => 'md',
				)
			);
			?>
		</div>
	</div>
</section>
