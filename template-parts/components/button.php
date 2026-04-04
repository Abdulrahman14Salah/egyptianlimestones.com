<?php
/**
 * Template part: Button component.
 *
 * Renders an anchor element styled as a button. Never renders a <button> element.
 *
 * @package Egyptian_Limestones
 *
 * @var array $args {
 *     @type string $text  Button label text.
 *     @type string $url   Href URL. Defaults to '#' if absent or empty.
 *     @type string $style BEM style modifier (e.g. 'primary', 'secondary'). Default: 'primary'.
 *     @type string $size  BEM size modifier (e.g. 'sm', 'md', 'lg'). Default: 'md'.
 *     @type string $icon  CSS class string for an icon span (e.g. 'icon-arrow'). Omitted if empty.
 * }
 */

$args = wp_parse_args(
	$args ?? [],
	array(
		'text'  => '',
		'url'   => '#',
		'style' => 'primary',
		'size'  => 'md',
		'icon'  => '',
	)
);

$url = ! empty( $args['url'] ) ? $args['url'] : '#';
?>
<a class="btn btn--<?php echo esc_attr( $args['style'] ); ?> btn--<?php echo esc_attr( $args['size'] ); ?>" href="<?php echo esc_url( $url ); ?>">
	<?php if ( ! empty( $args['icon'] ) ) : ?>
		<span class="icon <?php echo esc_attr( $args['icon'] ); ?>" aria-hidden="true"></span>
	<?php endif; ?>
	<?php echo esc_html( $args['text'] ); ?>
</a>
