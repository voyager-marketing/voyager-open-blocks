<?php
/**
 * Front-end render for voyager-open/animated-section.
 *
 * Dynamic block: the saved markup is the inner blocks, and this prints them
 * unchanged inside the section. The only thing it adds is the class of the
 * chosen entrance, which style.scss turns into a CSS animation on the scroll.
 * There is no script, and no content is hidden until an animation runs. An
 * animation the block does not know adds no class, so the content shows in
 * place.
 *
 * @package VoyagerOpenBlocks
 *
 * @var array{animation?: string} $attributes Block attributes (bindings already applied), typed by block.json.
 * @var string                    $content    Saved inner content, the inner blocks as rendered.
 * @var WP_Block|null             $block      Block instance.
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$voyager_open_as_preset = (string) ( $attributes['animation'] ?? 'fade' );
$voyager_open_as_class  = 'wp-block-voyager-open-animated-section__inner';

if ( in_array( $voyager_open_as_preset, array( 'fade', 'slide-up', 'scale' ), true ) ) {
	$voyager_open_as_class .= ' is-animation-' . $voyager_open_as_preset;
}

printf(
	'<div %1$s><div class="%2$s">%3$s</div></div>',
	get_block_wrapper_attributes(), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes.
	esc_attr( $voyager_open_as_class ),
	$content // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inner blocks, already rendered and escaped by their own render.
);
