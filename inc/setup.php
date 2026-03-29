<?php
/**
 * Theme Setup
 *
 * Registers theme supports, navigation menus, custom image sizes,
 * and content width for the Egyptian Limestones Theme.
 *
 * @package EgyptianLimestones
 * @version 1.0.0
 */

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * @return void
 */
function egyptian_limestones_setup() {
	// Allow WordPress to manage the document title.
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails on posts and pages.
	add_theme_support( 'post-thumbnails' );

	// Switch default core markup to output valid HTML5.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Add support for a custom logo.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 250,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	// Enable selective refresh for widgets in customizer.
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Register navigation menu locations.
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'egyptian-limestones' ),
			'footer'  => __( 'Footer Menu', 'egyptian-limestones' ),
			'mobile'  => __( 'Mobile Menu', 'egyptian-limestones' ),
		)
	);

	// Add custom image sizes.
	add_image_size( 'product-thumbnail', 400, 300, true );
	add_image_size( 'product-large', 800, 600, true );
	add_image_size( 'hero-image', 1920, 800, true );

	// Set content width.
	global $content_width;
	if ( ! isset( $content_width ) ) {
		$content_width = 1200;
	}
}
add_action( 'after_setup_theme', 'egyptian_limestones_setup', 10 );
