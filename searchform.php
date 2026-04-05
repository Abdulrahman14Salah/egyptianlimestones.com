<?php
/**
 * Custom search form template.
 *
 * WordPress auto-uses this file when get_search_form() is called anywhere
 * in the theme. The form must use name="s" and method="get" to work with
 * WordPress's built-in search routing.
 *
 * A unique ID is generated once and reused for both the <label> and <input>
 * to correctly associate them for accessibility.
 *
 * @package Egyptian_Limestones
 */
$search_uid = esc_attr( uniqid( 'search-', true ) );
?>
<form
	role="search"
	method="get"
	class="search-form"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
>
	<label class="screen-reader-text" for="<?php echo $search_uid; ?>">
		<?php esc_html_e( 'Search for:', 'egyptian-limestones' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo $search_uid; ?>"
		class="search-form__input"
		name="s"
		placeholder="<?php esc_attr_e( 'Search…', 'egyptian-limestones' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
	/>
	<button type="submit" class="search-form__submit btn btn--primary btn--md">
		<?php esc_html_e( 'Search', 'egyptian-limestones' ); ?>
	</button>
</form>
