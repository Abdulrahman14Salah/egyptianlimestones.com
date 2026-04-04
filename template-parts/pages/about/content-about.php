<?php
/**
 * Template part: About page content.
 *
 * Sections: Company Story → Mission & Vision → Our Values → CTA.
 * Mission/Vision and Values cards use the feature-card component.
 *
 * @package Egyptian_Limestones
 */
?>

<div class="about-page">

	<section class="about-story" aria-label="<?php esc_attr_e( 'Company Story', 'egyptian-limestones' ); ?>">
		<div class="about-story__grid">
			<div class="about-story__image" aria-hidden="true"></div>
			<div class="about-story__content">
				<?php
				get_template_part(
					'template-parts/components/section-header',
					null,
					array(
						'eyebrow'   => __( 'Our Story', 'egyptian-limestones' ),
						'title'     => __( 'Supplying Premium Egyptian Limestone Since 1995', 'egyptian-limestones' ),
						'alignment' => 'left',
					)
				);
				?>
				<p class="about-story__body"><?php esc_html_e( 'Egyptian Limestones was founded in 1995 with a singular mission: to bring the finest limestone from Egypt\'s ancient quarries to architects, designers, and builders across the world. What began as a small family operation has grown into an internationally recognised supplier trusted on six continents.', 'egyptian-limestones' ); ?></p>
				<p class="about-story__body"><?php esc_html_e( 'Over nearly three decades we have developed deep expertise in every stage of the process — from geological survey and quarry management to precision cutting, finishing, and global logistics. Our stone has graced luxury hotels, private residences, heritage restorations, and landmark public spaces.', 'egyptian-limestones' ); ?></p>
				<p class="about-story__body"><?php esc_html_e( 'Today, Egyptian Limestones employs over 200 skilled craftspeople across three quarry sites and maintains distribution partnerships in more than 50 countries. We remain family-owned and committed to the craftsmanship and integrity that defined us from day one.', 'egyptian-limestones' ); ?></p>
			</div>
		</div>
	</section>

	<section class="mission-vision" aria-label="<?php esc_attr_e( 'Mission and Vision', 'egyptian-limestones' ); ?>">
		<?php
		get_template_part(
			'template-parts/components/section-header',
			null,
			array(
				'eyebrow'   => __( 'What Drives Us', 'egyptian-limestones' ),
				'title'     => __( 'Mission & Vision', 'egyptian-limestones' ),
				'alignment' => 'center',
			)
		);
		?>
		<div class="mission-vision__grid">
			<?php
			get_template_part(
				'template-parts/components/feature-card',
				null,
				array(
					'icon'        => '',
					'title'       => __( 'Our Mission', 'egyptian-limestones' ),
					'description' => __( 'To deliver premium Egyptian limestone directly from our quarries to projects worldwide, combining uncompromising quality with honest pricing and exceptional service at every step.', 'egyptian-limestones' ),
				)
			);
			get_template_part(
				'template-parts/components/feature-card',
				null,
				array(
					'icon'        => '',
					'title'       => __( 'Our Vision', 'egyptian-limestones' ),
					'description' => __( 'To be the world\'s most trusted source of Egyptian limestone — recognised not just for the beauty of our stone, but for the transparency, sustainability, and craftsmanship of our entire operation.', 'egyptian-limestones' ),
				)
			);
			?>
		</div>
	</section>

	<section class="values" aria-label="<?php esc_attr_e( 'Our Values', 'egyptian-limestones' ); ?>">
		<?php
		get_template_part(
			'template-parts/components/section-header',
			null,
			array(
				'eyebrow'   => __( 'What We Stand For', 'egyptian-limestones' ),
				'title'     => __( 'Our Values', 'egyptian-limestones' ),
				'alignment' => 'center',
			)
		);
		?>
		<div class="values__grid">
			<?php
			$values = array(
				array(
					'title'       => __( 'Quality', 'egyptian-limestones' ),
					'description' => __( 'Every block, slab, and tile we ship meets stringent quality standards. We hand-select material and reject anything that does not meet our benchmark — before it ever leaves the quarry.', 'egyptian-limestones' ),
				),
				array(
					'title'       => __( 'Integrity', 'egyptian-limestones' ),
					'description' => __( 'We believe in transparent pricing, honest lead times, and straightforward communication. What we quote is what you pay. What we promise is what we deliver.', 'egyptian-limestones' ),
				),
				array(
					'title'       => __( 'Innovation', 'egyptian-limestones' ),
					'description' => __( 'We continuously invest in our cutting and finishing technology to offer new profiles, textures, and formats — keeping our clients ahead of design trends without sacrificing the timelessness of natural stone.', 'egyptian-limestones' ),
				),
				array(
					'title'       => __( 'Customer Focus', 'egyptian-limestones' ),
					'description' => __( 'From sample request to final delivery, our team treats every project as if it were their own. We have a dedicated account manager for every client, regardless of order size.', 'egyptian-limestones' ),
				),
			);
			foreach ( $values as $value ) :
				get_template_part(
					'template-parts/components/feature-card',
					null,
					array(
						'icon'        => '',
						'title'       => $value['title'],
						'description' => $value['description'],
					)
				);
			endforeach;
			?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/sections/cta' ); ?>

</div>
