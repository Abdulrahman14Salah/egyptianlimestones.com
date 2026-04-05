<?php
/**
 * Sidebar template.
 *
 * Called by get_sidebar() in single.php and archive.php.
 * Renders the Main Sidebar widget area inside an <aside> element.
 * Returns early if no widgets are active — outputs nothing.
 *
 * @package Egyptian_Limestones
 */
if ( ! is_active_sidebar( 'main-sidebar' ) ) {
	return;
}
?>
<aside class="sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'egyptian-limestones' ); ?>">
	<?php dynamic_sidebar( 'main-sidebar' ); ?>
</aside>
