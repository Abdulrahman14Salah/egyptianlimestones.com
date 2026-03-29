<?php
/**
 * Enqueue Scripts and Styles
 *
 * Loads Google Fonts (with preconnect hints), the main stylesheet,
 * the responsive stylesheet, and the main JavaScript file for the
 * Egyptian Limestones Theme. All assets are versioned with
 * EGYPTIAN_LIMESTONES_VERSION for cache-busting.
 *
 * @package EgyptianLimestones
 * @version 1.0.0
 */

/**
 * Outputs preconnect link tags for Google Fonts in <head>.
 * Priority 1 ensures these appear before the Google Fonts stylesheet link.
 *
 * @return void
 */
function egyptian_limestones_preconnect_fonts() {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action( 'wp_head', 'egyptian_limestones_preconnect_fonts', 1 );

/**
 * Enqueues theme stylesheets and scripts.
 *
 * Load order enforced via dependency array:
 *   fonts → main.css → responsive.css
 *   main.js (no deps, footer, defer)
 *
 * @return void
 */
function egyptian_limestones_scripts() {
	// Google Fonts — Playfair Display + Montserrat, combined single request.
	wp_enqueue_style(
		'egyptian-limestones-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Montserrat:wght@400;500;600;700&display=swap',
		array(),
		false
	);

	// Main stylesheet — depends on Google Fonts.
	wp_enqueue_style(
		'egyptian-limestones-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'egyptian-limestones-fonts' ),
		EGYPTIAN_LIMESTONES_VERSION
	);

	// Responsive stylesheet — depends on main stylesheet.
	wp_enqueue_style(
		'egyptian-limestones-responsive',
		get_template_directory_uri() . '/assets/css/responsive.css',
		array( 'egyptian-limestones-main' ),
		EGYPTIAN_LIMESTONES_VERSION
	);

	// Main script — no jQuery dependency, footer placement, defer strategy.
	wp_enqueue_script(
		'egyptian-limestones-script',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		EGYPTIAN_LIMESTONES_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'egyptian_limestones_scripts' );
