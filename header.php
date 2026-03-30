<?php
/**
 * Header Template
 *
 * Outputs the opening HTML document structure, WordPress head and body
 * hooks, skip-to-content link, and the site header with top bar
 * (contact info, social placeholders), site branding (custom logo or
 * site title fallback), primary desktop navigation, mobile hamburger
 * toggle button, and mobile navigation container.
 *
 * @package EgyptianLimestones
 * @version 1.0.0
 */

$contact_phone = get_theme_mod( 'contact_phone', '' );
$contact_email = get_theme_mod( 'contact_email', 'info@egyptianlimestones.com' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main-content">
	<?php echo esc_html__( 'Skip to content', 'egyptian-limestones' ); ?>
</a>

<header class="site-header" id="masthead">

	<div class="header-top-bar">
		<div class="container">
			<div class="header-top-bar__contact">
				<?php if ( $contact_phone ) : ?>
					<a href="<?php echo esc_url( 'tel:' . $contact_phone ); ?>" class="header-top-bar__phone">
						<?php echo egyptian_limestones_get_svg_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php echo esc_html( $contact_phone ); ?>
					</a>
				<?php endif; ?>
				<?php if ( $contact_email ) : ?>
					<a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>" class="header-top-bar__email">
						<?php echo egyptian_limestones_get_svg_icon( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php echo esc_html( $contact_email ); ?>
					</a>
				<?php endif; ?>
			</div><!-- .header-top-bar__contact -->

			<div class="header-top-bar__social">
				<a href="#" class="social-link" aria-label="<?php echo esc_attr__( 'Facebook', 'egyptian-limestones' ); ?>">
					<span aria-hidden="true">f</span>
				</a>
				<a href="#" class="social-link" aria-label="<?php echo esc_attr__( 'Instagram', 'egyptian-limestones' ); ?>">
					<span aria-hidden="true">ig</span>
				</a>
				<a href="#" class="social-link" aria-label="<?php echo esc_attr__( 'LinkedIn', 'egyptian-limestones' ); ?>">
					<span aria-hidden="true">in</span>
				</a>
			</div><!-- .header-top-bar__social -->
		</div><!-- .container -->
	</div><!-- .header-top-bar -->

	<div class="header-main">
		<div class="container">

			<div class="site-branding">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<?php if ( is_front_page() ) : ?>
						<h1 class="site-title">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
								<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
							</a>
						</h1>
					<?php else : ?>
						<p class="site-title">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
								<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
							</a>
						</p>
					<?php endif; ?>
					<?php
					$description = get_bloginfo( 'description' );
					if ( $description ) :
					?>
						<p class="site-description"><?php echo esc_html( $description ); ?></p>
					<?php endif; ?>
				<?php endif; ?>
			</div><!-- .site-branding -->

			<nav class="main-navigation" aria-label="<?php echo esc_attr__( 'Primary Navigation', 'egyptian-limestones' ); ?>">
				<?php
					wp_nav_menu(
						array(
							'theme_location'  => 'primary',
							'container'       => 'div',
							'container_class' => 'nav-menu-wrapper',
							'menu_class'      => 'nav-menu',
							'fallback_cb'     => false,
						)
					);
				?>
			</nav><!-- .main-navigation -->

			<button class="menu-toggle" aria-controls="mobile-navigation" aria-expanded="false">
				<span class="menu-toggle__bar"></span>
				<span class="menu-toggle__bar"></span>
				<span class="menu-toggle__bar"></span>
				<span class="screen-reader-text"><?php echo esc_html__( 'Open menu', 'egyptian-limestones' ); ?></span>
			</button><!-- .menu-toggle -->

		</div><!-- .container -->
	</div><!-- .header-main -->

	<div class="mobile-nav-container" id="mobile-navigation">
		<?php
			wp_nav_menu(
				array(
					'theme_location' => 'mobile',
					'container'      => false,
					'menu_class'     => 'mobile-menu',
					'fallback_cb'    => false,
				)
			);
		?>
	</div><!-- .mobile-nav-container -->

</header><!-- .site-header -->
