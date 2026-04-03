<?php
/**
 * Theme Customizer
 *
 * Registers the "Theme Options" customizer section with eight settings
 * for hero content, contact details, and footer text. All settings use
 * 'refresh' transport and appropriate sanitization callbacks.
 *
 * @package EgyptianLimestones
 * @version 1.0.0
 */

/**
 * Registers customizer settings, controls, and section.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 * @return void
 */
function egyptian_limestones_customize_register( $wp_customize ) {

	// Add Theme Options section.
	$wp_customize->add_section(
		'egyptian_limestones_options',
		array(
			'title'    => __( 'Theme Options', 'egyptian-limestones' ),
			'priority' => 130,
		)
	);

	// --- Hero Settings ---

	// Hero Title.
	$wp_customize->add_setting(
		'hero_title',
		array(
			'default'           => __( 'Premium Egyptian Limestone', 'egyptian-limestones' ),
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_title',
		array(
			'label'   => __( 'Hero Title', 'egyptian-limestones' ),
			'section' => 'egyptian_limestones_options',
			'type'    => 'text',
		)
	);

	// Hero Subtitle.
	$wp_customize->add_setting(
		'hero_subtitle',
		array(
			'default'           => __( 'Direct from the Quarries of Egypt', 'egyptian-limestones' ),
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_subtitle',
		array(
			'label'   => __( 'Hero Subtitle', 'egyptian-limestones' ),
			'section' => 'egyptian_limestones_options',
			'type'    => 'text',
		)
	);

	// Hero Button Text.
	$wp_customize->add_setting(
		'hero_button_text',
		array(
			'default'           => __( 'View Products', 'egyptian-limestones' ),
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_button_text',
		array(
			'label'   => __( 'Hero Button Text', 'egyptian-limestones' ),
			'section' => 'egyptian_limestones_options',
			'type'    => 'text',
		)
	);

	// Hero Button URL.
	$wp_customize->add_setting(
		'hero_button_url',
		array(
			'default'           => '',
			'transport'         => 'refresh',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'hero_button_url',
		array(
			'label'   => __( 'Hero Button URL', 'egyptian-limestones' ),
			'section' => 'egyptian_limestones_options',
			'type'    => 'url',
		)
	);

	// Hero Background Image.
	$wp_customize->add_setting(
		'hero_background_image',
		array(
			'default'           => '',
			'transport'         => 'refresh',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'hero_background_image',
			array(
				'label'   => __( 'Hero Background Image', 'egyptian-limestones' ),
				'section' => 'egyptian_limestones_options',
			)
		)
	);

	// --- Contact Settings ---

	// Contact Phone.
	$wp_customize->add_setting(
		'contact_phone',
		array(
			'default'           => '',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'contact_phone',
		array(
			'label'   => __( 'Contact Phone', 'egyptian-limestones' ),
			'section' => 'egyptian_limestones_options',
			'type'    => 'text',
		)
	);

	// Contact Email.
	$wp_customize->add_setting(
		'contact_email',
		array(
			'default'           => '',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'contact_email',
		array(
			'label'   => __( 'Contact Email', 'egyptian-limestones' ),
			'section' => 'egyptian_limestones_options',
			'type'    => 'email',
		)
	);

	// Contact Address.
	$wp_customize->add_setting(
		'contact_address',
		array(
			'default'           => '',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'contact_address',
		array(
			'label'   => __( 'Contact Address', 'egyptian-limestones' ),
			'section' => 'egyptian_limestones_options',
			'type'    => 'text',
		)
	);

	// --- Footer Settings ---

	// Footer Text.
	$wp_customize->add_setting(
		'footer_text',
		array(
			'default'           => '',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'footer_text',
		array(
			'label'   => __( 'Footer Text', 'egyptian-limestones' ),
			'section' => 'egyptian_limestones_options',
			'type'    => 'text',
		)
	);
}
add_action( 'customize_register', 'egyptian_limestones_customize_register' );
