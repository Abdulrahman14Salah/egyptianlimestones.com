<?php
/**
 * Template part: Contact info component.
 *
 * Reads contact details directly from theme customizer settings.
 * Outputs nothing if all three fields (address, phone, email) are empty.
 * Renders inline schema.org LocalBusiness microdata.
 *
 * @package Egyptian_Limestones
 */

$address = get_theme_mod( 'contact_address', '' );
$phone   = get_theme_mod( 'contact_phone', '' );
$email   = get_theme_mod( 'contact_email', '' );

// Output nothing if all fields are empty.
if ( empty( $address ) && empty( $phone ) && empty( $email ) ) {
	return;
}
?>
<div class="contact-info" itemscope itemtype="https://schema.org/LocalBusiness">
	<?php if ( ! empty( $address ) ) : ?>
		<p class="contact-info__address" itemprop="address">
			<?php echo nl2br( esc_html( $address ) ); ?>
		</p>
	<?php endif; ?>

	<?php if ( ! empty( $phone ) ) : ?>
		<p class="contact-info__phone">
			<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^+\d]/', '', $phone ) ); ?>" itemprop="telephone">
				<?php echo esc_html( $phone ); ?>
			</a>
		</p>
	<?php endif; ?>

	<?php if ( ! empty( $email ) ) : ?>
		<p class="contact-info__email">
			<a href="<?php echo esc_url( 'mailto:' . $email ); ?>" itemprop="email">
				<?php echo esc_html( $email ); ?>
			</a>
		</p>
	<?php endif; ?>
</div>
