<?php
/**
 * Template part: Contact preview section.
 *
 * @package Egyptian_Limestones
 */
?>
<section id="contact" class="section-contact-preview" aria-label="<?php esc_attr_e( 'Contact Preview', 'egyptian-limestones' ); ?>">
	<div class="contact__grid">

		<div class="contact__info">
			<h2 class="contact__title"><?php esc_html_e( 'Get In Touch', 'egyptian-limestones' ); ?></h2>
			<?php get_template_part( 'template-parts/components/contact-info' ); ?>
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
					<button type="submit" class="btn btn--primary btn--md" disabled>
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
