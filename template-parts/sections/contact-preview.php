<?php
/**
 * Template part: Contact preview section with schema.org LocalBusiness markup.
 *
 * @package Egyptian_Limestones
 */

$contact_address = get_theme_mod( 'contact_address', '' );
$contact_phone   = get_theme_mod( 'contact_phone', '' );
$contact_email   = get_theme_mod( 'contact_email', '' );
?>
<section id="contact" class="section-contact-preview" aria-label="<?php esc_attr_e( 'Contact Preview', 'egyptian-limestones' ); ?>">
	<div class="contact__grid">

		<div class="contact__info">
			<h2 class="contact__title"><?php esc_html_e( 'Get In Touch', 'egyptian-limestones' ); ?></h2>

			<?php if ( ! empty( $contact_address ) ) : ?>
				<p class="contact__detail contact__address">
					<strong><?php esc_html_e( 'Address:', 'egyptian-limestones' ); ?></strong>
					<?php echo esc_html( $contact_address ); ?>
				</p>
			<?php endif; ?>

			<?php if ( ! empty( $contact_phone ) ) : ?>
				<p class="contact__detail contact__phone">
					<strong><?php esc_html_e( 'Phone:', 'egyptian-limestones' ); ?></strong>
					<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^+\d]/', '', $contact_phone ) ); ?>">
						<?php echo esc_html( $contact_phone ); ?>
					</a>
				</p>
			<?php endif; ?>

			<?php if ( ! empty( $contact_email ) ) : ?>
				<p class="contact__detail contact__email">
					<strong><?php esc_html_e( 'Email:', 'egyptian-limestones' ); ?></strong>
					<a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>">
						<?php echo esc_html( $contact_email ); ?>
					</a>
				</p>
			<?php endif; ?>

			<p class="contact__hours">
				<strong><?php esc_html_e( 'Business Hours:', 'egyptian-limestones' ); ?></strong>
				<?php esc_html_e( 'Mon–Fri: 9am–6pm EET', 'egyptian-limestones' ); ?>
			</p>
		</div>

		<div class="contact__form">
			<form class="contact-form contact-form--inert" inert>
				<p class="contact-form__field">
					<label for="contact-name"><?php esc_html_e( 'Name', 'egyptian-limestones' ); ?></label>
					<input
						type="text"
						id="contact-name"
						name="contact-name"
						disabled
						autocomplete="name"
						placeholder="<?php esc_attr_e( 'Your name', 'egyptian-limestones' ); ?>"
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
						rows="5"
						disabled
						placeholder="<?php esc_attr_e( 'How can we help you?', 'egyptian-limestones' ); ?>"
					></textarea>
				</p>
				<p class="contact-form__field">
					<button type="submit" class="button button--primary" disabled>
						<?php esc_html_e( 'Send Message', 'egyptian-limestones' ); ?>
					</button>
				</p>
			</form>
			<p class="contact-form__note">
				<?php esc_html_e( 'Full contact form functionality will be available soon.', 'egyptian-limestones' ); ?>
			</p>
		</div>

	</div>
</section>
