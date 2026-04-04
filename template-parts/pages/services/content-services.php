<?php
/**
 * Template part: Services page content.
 *
 * Sections: Services overview → Services grid → How We Work → FAQ.
 * Service card links all point to the Contact page (/contact/).
 * FAQ markup uses BEM accordion structure with aria attributes for
 * future JavaScript activation in Phase 11 (no inline JS here).
 *
 * @package Egyptian_Limestones
 */

$services = array(
	array(
		'title'       => __( 'Limestone Supply', 'egyptian-limestones' ),
		'description' => __( 'We supply premium Egyptian limestone in a full range of grades, finishes, and dimensions directly from our quarries. Whether you need tiles, slabs, blocks, or pavers, we have the inventory and the expertise to match your project requirements.', 'egyptian-limestones' ),
	),
	array(
		'title'       => __( 'Custom Cutting & Finishing', 'egyptian-limestones' ),
		'description' => __( 'Our on-site cutting and polishing facility handles bespoke orders at scale. Specify your required dimensions, edge profiles, surface finishes, and tolerances — we manufacture to your exact drawings.', 'egyptian-limestones' ),
	),
	array(
		'title'       => __( 'Project Consultation', 'egyptian-limestones' ),
		'description' => __( 'Not sure which grade or finish suits your project? Our stone specialists provide free technical consultations, helping architects and contractors select the right material for structural, cladding, or decorative applications.', 'egyptian-limestones' ),
	),
	array(
		'title'       => __( 'International Shipping', 'egyptian-limestones' ),
		'description' => __( 'We ship to over 50 countries. Our dedicated logistics team manages export documentation, protective crating, port handling, and last-mile delivery coordination — so your stone arrives safely and on schedule.', 'egyptian-limestones' ),
	),
	array(
		'title'       => __( 'Installation Support', 'egyptian-limestones' ),
		'description' => __( 'We provide detailed installation guides, mortar and adhesive recommendations, and technical support throughout your project. For large commercial projects, on-site supervision can be arranged.', 'egyptian-limestones' ),
	),
	array(
		'title'       => __( 'Sample Service', 'egyptian-limestones' ),
		'description' => __( 'We ship material samples worldwide so you can assess colour, texture, and finish in your actual project conditions before committing to a full order. Request samples directly from any product listing.', 'egyptian-limestones' ),
	),
);

$process_steps = array(
	array(
		'title'       => __( 'Consultation', 'egyptian-limestones' ),
		'description' => __( 'Speak with our stone specialists to define your project needs, quantities, and timeline. We advise on grade, finish, and logistics based on your specific requirements.', 'egyptian-limestones' ),
	),
	array(
		'title'       => __( 'Selection', 'egyptian-limestones' ),
		'description' => __( 'Browse our product range, request samples, and confirm your material choice. We reserve stock upon receipt of your confirmed order and deposit.', 'egyptian-limestones' ),
	),
	array(
		'title'       => __( 'Processing', 'egyptian-limestones' ),
		'description' => __( 'Our quarry team cuts, finishes, and inspects every piece to your specifications. Quality control is performed at the quarry before packing — not at destination.', 'egyptian-limestones' ),
	),
	array(
		'title'       => __( 'Delivery', 'egyptian-limestones' ),
		'description' => __( 'Your order is professionally crated and shipped via your chosen freight method. We provide full documentation, tracking information, and are on hand to assist with customs clearance.', 'egyptian-limestones' ),
	),
);

$faqs = array(
	array(
		'question' => __( 'What is the minimum order quantity?', 'egyptian-limestones' ),
		'answer'   => __( 'There is no formal minimum order quantity for standard stock items. For custom-cut orders we typically require a minimum of 20 m² to make production economical. Contact us with your project details and we will advise accordingly.', 'egyptian-limestones' ),
	),
	array(
		'question' => __( 'How long does international shipping take?', 'egyptian-limestones' ),
		'answer'   => __( 'Transit times vary by destination and shipping method. Sea freight typically takes 2–6 weeks door-to-door. Air freight is available for urgent or small orders and typically takes 3–7 business days. We provide tracking information for all shipments.', 'egyptian-limestones' ),
	),
	array(
		'question' => __( 'Can I request samples before placing an order?', 'egyptian-limestones' ),
		'answer'   => __( 'Yes. We ship representative material samples to anywhere in the world. Samples are provided at a nominal cost that is credited against your first order. Delivery time for samples is typically 5–10 business days.', 'egyptian-limestones' ),
	),
	array(
		'question' => __( 'How do you ensure consistent colour and quality across a large order?', 'egyptian-limestones' ),
		'answer'   => __( 'All material for a single order is cut from the same quarry block batch where possible, ensuring colour consistency. Each piece undergoes visual inspection before packing. We can also provide photographic documentation of your order prior to shipment on request.', 'egyptian-limestones' ),
	),
	array(
		'question' => __( 'Do you offer installation services?', 'egyptian-limestones' ),
		'answer'   => __( 'We do not provide direct installation services, but we offer comprehensive technical support — including detailed installation guides, adhesive and mortar recommendations, and on-call specialist advice throughout your project. For large commercial projects, we can arrange on-site supervision.', 'egyptian-limestones' ),
	),
	array(
		'question' => __( 'What payment methods do you accept?', 'egyptian-limestones' ),
		'answer'   => __( 'We accept bank transfer (SWIFT/SEPA), letters of credit, and major credit cards for smaller orders. Standard payment terms are 50% deposit on order confirmation with the balance due prior to shipment. Credit terms are available for established clients.', 'egyptian-limestones' ),
	),
);
?>

<div class="services-page">

	<section class="services-overview" aria-label="<?php esc_attr_e( 'Services overview', 'egyptian-limestones' ); ?>">
		<?php
		get_template_part(
			'template-parts/components/section-header',
			null,
			array(
				'eyebrow'   => __( 'What We Offer', 'egyptian-limestones' ),
				'title'     => __( 'Our Services', 'egyptian-limestones' ),
				'subtitle'  => __( 'From quarry to project site — we handle every stage of the process so you can focus on building.', 'egyptian-limestones' ),
				'alignment' => 'center',
			)
		);
		?>
		<div class="services__grid">
			<?php foreach ( $services as $service ) : ?>
				<div class="service-card">
					<span class="service-card__icon" aria-hidden="true"></span>
					<h3 class="service-card__title"><?php echo esc_html( $service['title'] ); ?></h3>
					<p class="service-card__description"><?php echo esc_html( $service['description'] ); ?></p>
					<?php
					get_template_part(
						'template-parts/components/button',
						null,
						array(
							'text'  => __( 'Get in Touch', 'egyptian-limestones' ),
							'url'   => home_url( '/contact/' ),
							'style' => 'secondary',
							'size'  => 'sm',
						)
					);
					?>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="process" aria-label="<?php esc_attr_e( 'How We Work', 'egyptian-limestones' ); ?>">
		<?php
		get_template_part(
			'template-parts/components/section-header',
			null,
			array(
				'eyebrow'   => __( 'The Process', 'egyptian-limestones' ),
				'title'     => __( 'How We Work', 'egyptian-limestones' ),
				'alignment' => 'center',
			)
		);
		?>
		<ol class="process__steps">
			<?php foreach ( $process_steps as $index => $step ) : ?>
				<li class="process__step">
					<span class="process__step-number" aria-hidden="true"><?php echo esc_html( $index + 1 ); ?></span>
					<h3 class="process__step-title"><?php echo esc_html( $step['title'] ); ?></h3>
					<p class="process__step-description"><?php echo esc_html( $step['description'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>

	<section class="faq-section" aria-label="<?php esc_attr_e( 'Frequently Asked Questions', 'egyptian-limestones' ); ?>">
		<?php
		get_template_part(
			'template-parts/components/section-header',
			null,
			array(
				'eyebrow'   => __( 'Questions & Answers', 'egyptian-limestones' ),
				'title'     => __( 'Frequently Asked Questions', 'egyptian-limestones' ),
				'alignment' => 'center',
			)
		);
		?>
		<div class="faq">
			<?php foreach ( $faqs as $index => $faq ) : ?>
				<div class="faq__item">
					<button
						class="faq__trigger"
						type="button"
						aria-expanded="false"
						aria-controls="faq-<?php echo esc_attr( $index + 1 ); ?>"
					>
						<?php echo esc_html( $faq['question'] ); ?>
					</button>
					<div
						class="faq__panel"
						id="faq-<?php echo esc_attr( $index + 1 ); ?>"
						hidden
					>
						<p class="faq__answer"><?php echo esc_html( $faq['answer'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

</div>
