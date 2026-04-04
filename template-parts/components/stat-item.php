<?php
/**
 * Template part: Stat item component.
 *
 * @package Egyptian_Limestones
 *
 * @var array $args {
 *     @type string $number Stat value string (e.g. "25+").
 *     @type string $label  Stat label (e.g. "Years").
 * }
 */

$args = wp_parse_args(
	$args ?? [],
	array(
		'number' => '',
		'label'  => '',
	)
);
?>
<div class="stat-item">
	<span class="stat-item__number"><?php echo esc_html( $args['number'] ); ?></span>
	<span class="stat-item__label"><?php echo esc_html( $args['label'] ); ?></span>
</div>
