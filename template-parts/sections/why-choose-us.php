<?php
/**
 * Template part: Why Choose Us features section.
 *
 * @package Egyptian_Limestones
 */

$features = array(
	array(
		'title'       => __( 'Premium Quality', 'egyptian-limestones' ),
		'description' => __( 'Every slab meets stringent quality standards, hand-selected from Egypt\'s finest quarries for consistent colour, density, and finish.', 'egyptian-limestones' ),
	),
	array(
		'title'       => __( 'Direct from Quarry', 'egyptian-limestones' ),
		'description' => __( 'We own and operate our quarries, eliminating middlemen and passing the savings — and traceability — directly to you.', 'egyptian-limestones' ),
	),
	array(
		'title'       => __( 'Global Shipping', 'egyptian-limestones' ),
		'description' => __( 'We ship to over 50 countries. Our logistics team manages export documentation, crating, and last-mile delivery worldwide.', 'egyptian-limestones' ),
	),
	array(
		'title'       => __( 'Competitive Pricing', 'egyptian-limestones' ),
		'description' => __( 'Direct sourcing means honest pricing. Request a quote and compare — we are consistently below market rates for equivalent grades.', 'egyptian-limestones' ),
	),
	array(
		'title'       => __( 'Custom Cuts', 'egyptian-limestones' ),
		'description' => __( 'Need a specific dimension, edge profile, or finish? Our on-site cutting and polishing facility fulfils bespoke orders at scale.', 'egyptian-limestones' ),
	),
	array(
		'title'       => __( 'Expert Support', 'egyptian-limestones' ),
		'description' => __( 'Our stone specialists are on hand to advise on material selection, quantities, and installation requirements for any project type.', 'egyptian-limestones' ),
	),
);
?>
<section id="why-choose-us" class="section-features" aria-label="<?php esc_attr_e( 'Why Choose Us', 'egyptian-limestones' ); ?>">
	<div class="section-features__header">
		<p class="eyebrow"><?php esc_html_e( 'Why Choose Us', 'egyptian-limestones' ); ?></p>
		<h2 class="section-features__title"><?php esc_html_e( 'The Egyptian Limestones Difference', 'egyptian-limestones' ); ?></h2>
	</div>
	<div class="features__grid">
		<?php foreach ( $features as $feature ) : ?>
			<div class="features__card">
				<div class="features__icon" aria-hidden="true"></div>
				<h3 class="features__card-title"><?php echo esc_html( $feature['title'] ); ?></h3>
				<p class="features__card-body"><?php echo esc_html( $feature['description'] ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>
