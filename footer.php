<?php
/**
 * Footer Template
 *
 * Outputs the site footer with four widget columns (About/Logo, Quick
 * Links, Products, Contact Info), a bottom copyright bar, a back-to-top
 * button, the WordPress footer hook, and the closing </body></html> tags.
 * Loaded automatically by get_footer() in every page template.
 *
 * @package EgyptianLimestones
 * @version 1.0.0
 */

$contact_phone   = get_theme_mod( 'contact_phone', '' );
$contact_email   = get_theme_mod( 'contact_email', 'info@egyptianlimestones.com' );
$contact_address = get_theme_mod( 'contact_address', '' );
$footer_text     = get_theme_mod( 'footer_text', '' );
?>

<footer class="site-footer" id="colophon">

	<div class="footer-widgets">
		<div class="container">

			<div class="footer-col">
				<div class="footer-col__branding">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<p class="footer-col__site-name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
					<?php endif; ?>
					<p class="footer-col__description">
						<?php echo esc_html__( 'Premium Egyptian limestone supplier and exporter. Direct from the quarries of Egypt to your project.', 'egyptian-limestones' ); ?>
					</p>
				</div><!-- .footer-col__branding -->
			</div><!-- .footer-col (About) -->

			<div class="footer-col">
				<h3 class="footer-col__title"><?php echo esc_html__( 'Quick Links', 'egyptian-limestones' ); ?></h3>
				<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'footer-nav-list',
							'menu_id'        => 'footer-col-menu',
							'fallback_cb'    => false,
						)
					);
				?>
			</div><!-- .footer-col (Quick Links) -->

			<div class="footer-col">
				<h3 class="footer-col__title"><?php echo esc_html__( 'Products', 'egyptian-limestones' ); ?></h3>
				<ul class="footer-nav-list">
					<li>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<?php echo esc_html__( 'Limestone Tiles', 'egyptian-limestones' ); ?>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<?php echo esc_html__( 'Limestone Paving', 'egyptian-limestones' ); ?>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<?php echo esc_html__( 'Limestone Blocks', 'egyptian-limestones' ); ?>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<?php echo esc_html__( 'Limestone Slabs', 'egyptian-limestones' ); ?>
						</a>
					</li>
				</ul>
			</div><!-- .footer-col (Products) -->

			<div class="footer-col">
				<h3 class="footer-col__title"><?php echo esc_html__( 'Contact Info', 'egyptian-limestones' ); ?></h3>
				<ul class="footer-contact-list">
					<?php if ( $contact_phone ) : ?>
						<li class="footer-contact-list__item">
							<?php echo egyptian_limestones_get_svg_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<a href="<?php echo esc_url( 'tel:' . $contact_phone ); ?>">
								<?php echo esc_html( $contact_phone ); ?>
							</a>
						</li>
					<?php endif; ?>
					<?php if ( $contact_email ) : ?>
						<li class="footer-contact-list__item">
							<?php echo egyptian_limestones_get_svg_icon( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>">
								<?php echo esc_html( $contact_email ); ?>
							</a>
						</li>
					<?php endif; ?>
					<?php if ( $contact_address ) : ?>
						<li class="footer-contact-list__item">
							<?php echo egyptian_limestones_get_svg_icon( 'location' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php echo esc_html( $contact_address ); ?>
						</li>
					<?php endif; ?>
				</ul>
			</div><!-- .footer-col (Contact Info) -->

		</div><!-- .container -->
	</div><!-- .footer-widgets -->

	<div class="footer-bottom">
		<div class="container">
			<p class="footer-bottom__copyright">
				<?php
					if ( $footer_text ) {
						echo esc_html( $footer_text ) . ' ';
					}
					echo esc_html(
						sprintf(
							/* translators: 1: current year, 2: site name */
							__( 'Copyright %1$s %2$s. All rights reserved.', 'egyptian-limestones' ),
							gmdate( 'Y' ),
							get_bloginfo( 'name' )
						)
					);
				?>
			</p><!-- .footer-bottom__copyright -->

			<nav class="footer-bottom__nav" aria-label="<?php echo esc_attr__( 'Footer Navigation', 'egyptian-limestones' ); ?>">
				<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'footer-bottom-nav-list',
							'menu_id'        => 'footer-bottom-menu',
							'fallback_cb'    => false,
						)
					);
				?>
			</nav><!-- .footer-bottom__nav -->
		</div><!-- .container -->
	</div><!-- .footer-bottom -->

	<a class="back-to-top" href="#main-content" aria-label="<?php echo esc_attr__( 'Back to top', 'egyptian-limestones' ); ?>">
		<?php echo egyptian_limestones_get_svg_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</a><!-- .back-to-top -->

</footer><!-- .site-footer -->

<?php wp_footer(); ?>
</body>
</html>
