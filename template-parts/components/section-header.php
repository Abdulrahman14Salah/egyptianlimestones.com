<?php
/**
 * Template part: Section header component.
 *
 * @package Egyptian_Limestones
 *
 * @var array $args {
 *     @type string $eyebrow   Short label above the title (omitted if empty).
 *     @type string $title     Section heading (H2).
 *     @type string $subtitle  Paragraph below the title (omitted if empty).
 *     @type string $alignment One of: left, center, right. Default: center.
 * }
 */

$args = wp_parse_args(
	$args ?? [],
	array(
		'eyebrow'   => '',
		'title'     => '',
		'subtitle'  => '',
		'alignment' => 'center',
	)
);
?>
<div class="section-header section-header--<?php echo esc_attr( $args['alignment'] ); ?>">
	<?php if ( ! empty( $args['eyebrow'] ) ) : ?>
		<span class="section-header__eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></span>
	<?php endif; ?>
	<h2 class="section-header__title"><?php echo esc_html( $args['title'] ); ?></h2>
	<?php if ( ! empty( $args['subtitle'] ) ) : ?>
		<p class="section-header__subtitle"><?php echo esc_html( $args['subtitle'] ); ?></p>
	<?php endif; ?>
</div>
