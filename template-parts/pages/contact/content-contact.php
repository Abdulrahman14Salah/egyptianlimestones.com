<?php
/**
 * Template part: Contact page content.
 *
 * Two sections:
 * 1. Contact grid: static placeholder form (left) + contact-info component (right).
 * 2. Map embed placeholder (full-width).
 *
 * The form uses HTML 'inert' attribute and disabled fields — it is a visual
 * placeholder only. Full functionality is deferred to a later phase.
 *
 * @package Egyptian_Limestones
 */
?>

<div class="contact-page">

	<section class="contact-page__section" aria-label="<?php esc_attr_e( 'Contact Us', 'egyptian-limestones' ); ?>">
		<div class="contact-page__grid">

			<div class="contact-page__form">
				<h2 class="contact-page__form-title"><?php esc_html_e( 'Send Us a Message', 'egyptian-limestones' ); ?></h2>
				<form class="contact-form contact-form--inert" inert>
					<p class="contact-form__field">
						<label for="contact-name"><?php esc_html_e( 'Name', 'egyptian-limestones' ); ?></label>
						<input
							type="text"
							id="contact-name"
							name="contact-name"
							disabled
							autocomplete="name"
							placeholder="<?php esc_attr_e( 'Your full name', 'egyptian-limestones' ); ?>"
						/>
					</p>
					<p class="contact-form__field">
						<label for="contact-email"><?php esc_html_e( 'Email', 'egyptian-limestones' ); ?></label>
						<input
							type="email"
							id="contact-email"
							name="contact-email"
							disabled
							autocomplete="email"
							placeholder="<?php esc_attr_e( 'your@email.com', 'egyptian-limestones' ); ?>"
						/>
					</p>
					<p class="contact-form__field">
						<label for="contact-message"><?php esc_html_e( 'Message', 'egyptian-limestones' ); ?></label>
						<textarea
							id="contact-message"
							name="contact-message"
							rows="6"
							disabled
							placeholder="<?php esc_attr_e( 'How can we help you?', 'egyptian-limestones' ); ?>"
						></textarea>
					</p>
					<p class="contact-form__field">
						<button type="submit" class="btn btn--primary btn--md" disabled>
							<?php esc_html_e( 'Send Message', 'egyptian-limestones' ); ?>
						</button>
					</p>
				</form>
				<p class="contact-form__note">
					<?php esc_html_e( 'Full contact form functionality will be available soon. In the meantime, please reach us directly using the contact details provided.', 'egyptian-limestones' ); ?>
				</p>
			</div>

			<div class="contact-page__info">
				<h2 class="contact-page__info-title"><?php esc_html_e( 'Get In Touch', 'egyptian-limestones' ); ?></h2>
				<?php get_template_part( 'template-parts/components/contact-info' ); ?>
				<p class="contact-page__hours">
					<strong><?php esc_html_e( 'Business Hours:', 'egyptian-limestones' ); ?></strong><br />
					<?php esc_html_e( 'Monday – Friday: 9:00 am – 6:00 pm EET', 'egyptian-limestones' ); ?><br />
					<?php esc_html_e( 'Saturday: 10:00 am – 2:00 pm EET', 'egyptian-limestones' ); ?>
				</p>
				<p class="contact-page__response">
					<?php esc_html_e( 'We aim to respond to all enquiries within one business day.', 'egyptian-limestones' ); ?>
				</p>
			</div>

		</div>
	</section>

	<section class="map-section" aria-label="<?php esc_attr_e( 'Location map', 'egyptian-limestones' ); ?>">
		<div
			class="map-section__embed-placeholder"
			role="img"
			aria-label="<?php esc_attr_e( 'Map placeholder — interactive map coming soon', 'egyptian-limestones' ); ?>"
		></div>
		<?php
		$address = get_theme_mod( 'contact_address', '' );
		if ( ! empty( $address ) ) :
			?>
			<p class="map-section__address"><?php echo nl2br( esc_html( $address ) ); ?></p>
		<?php endif; ?>
	</section>

</div>
