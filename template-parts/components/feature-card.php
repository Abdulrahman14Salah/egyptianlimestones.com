<?php
/**
 * Template part: Feature card component.
 *
 * @package Egyptian_Limestones
 *
 * @var array $args {
 *     @type string $icon        CSS class string for the icon span (e.g. "icon-star"). Omitted if empty.
 *     @type string $title       Card heading (H3).
 *     @type string $description Body text (paragraph).
 * }
 */

$args = wp_parse_args(
	$args ?? [],
	array(
		'icon'        => '',
		'title'       => '',
		'description' => '',
	)
);
?>
<div class="feature-card">
	<?php if ( ! empty( $args['icon'] ) ) : ?>
		<span class="icon <?php echo esc_attr( $args['icon'] ); ?> feature-card__icon" aria-hidden="true"></span>
	<?php endif; ?>
	<h3 class="feature-card__title"><?php echo esc_html( $args['title'] ); ?></h3>
	<p class="feature-card__description"><?php echo esc_html( $args['description'] ); ?></p>
</div>
