<?php
/**
 * Egyptian Limestones Theme Functions
 *
 * Core bootstrapper: defines theme constants and loads Phase 2 sub-modules
 * from the inc/ directory. All require_once calls are guarded with
 * file_exists() so the theme activates cleanly before Phase 2 files exist.
 *
 * @package EgyptianLimestones
 * @version 1.0.0
 */

// Theme version constant — used for asset cache-busting in later phases.
if ( ! defined( 'EGYPTIAN_LIMESTONES_VERSION' ) ) {
	define( 'EGYPTIAN_LIMESTONES_VERSION', '1.0.0' );
}

// Theme root directory constant — used to build absolute paths for require_once.
if ( ! defined( 'EGYPTIAN_LIMESTONES_DIR' ) ) {
	define( 'EGYPTIAN_LIMESTONES_DIR', get_template_directory() );
}

// Load sub-modules (Phase 2 files — guarded with file_exists() so Phase 1
// activates without fatal errors when these files do not yet exist).
if ( file_exists( EGYPTIAN_LIMESTONES_DIR . '/inc/setup.php' ) ) {
	require_once EGYPTIAN_LIMESTONES_DIR . '/inc/setup.php';
}

if ( file_exists( EGYPTIAN_LIMESTONES_DIR . '/inc/enqueue.php' ) ) {
	require_once EGYPTIAN_LIMESTONES_DIR . '/inc/enqueue.php';
}

if ( file_exists( EGYPTIAN_LIMESTONES_DIR . '/inc/custom-post-types.php' ) ) {
	require_once EGYPTIAN_LIMESTONES_DIR . '/inc/custom-post-types.php';
}

if ( file_exists( EGYPTIAN_LIMESTONES_DIR . '/inc/helpers.php' ) ) {
	require_once EGYPTIAN_LIMESTONES_DIR . '/inc/helpers.php';
}

if ( file_exists( EGYPTIAN_LIMESTONES_DIR . '/inc/customizer.php' ) ) {
	require_once EGYPTIAN_LIMESTONES_DIR . '/inc/customizer.php';
}

if ( file_exists( EGYPTIAN_LIMESTONES_DIR . '/inc/widgets.php' ) ) {
	require_once EGYPTIAN_LIMESTONES_DIR . '/inc/widgets.php';
}
