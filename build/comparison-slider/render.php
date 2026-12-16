<?php
/**
 * Front-end render for voyager-open/comparison-slider.
 *
 * Dynamic block: the saved markup is the comment delimiter only. The divider
 * is a native range input laid over the images, so a drag, the arrow keys,
 * Home and End all move it with no script. view.js only keeps the picture in
 * step with the input and plays the optional intro.
 *
 * @package VoyagerOpenBlocks
 *
 * @var array{beforeImageUrl?: string, beforeImageAlt?: string, afterImageUrl?: string, afterImageAlt?: string, initialPosition?: int|float, showLabels?: bool, beforeLabel?: string, afterLabel?: string, autoPlay?: bool} $attributes Block attributes (bindings already applied), typed by block.json.
 * @var string                                                                                                                                                                                                     $content    Saved inner content (empty).
 * @var WP_Block|null                                                                                                                                                                                              $block      Block instance.
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$voyager_open_cs_before = esc_url( (string) ( $attributes['beforeImageUrl'] ?? '' ) );
$voyager_open_cs_after  = esc_url( (string) ( $attributes['afterImageUrl'] ?? '' ) );

// Two images or nothing: one image alone is not a comparison.
if ( '' === $voyager_open_cs_before || '' === $voyager_open_cs_after ) {
	return;
}

$voyager_open_cs_position = max( 0, min( 100, (int) round( (float) ( $attributes['initialPosition'] ?? 50 ) ) ) );
$voyager_open_cs_autoplay = ! empty( $attributes['autoPlay'] );

printf(
	'<div %1$s><div class="wp-block-voyager-open-comparison-slider__stage" style="--voyager-open-position:%2$s"%3$s>',
	get_block_wrapper_attributes(), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes.
	esc_attr( (string) $voyager_open_cs_position ),
	$voyager_open_cs_autoplay ? ' data-autoplay="true"' : ''
);

printf(
	'<img class="wp-block-voyager-open-comparison-slider__image is-after" src="%1$s" alt="%2$s" loading="lazy" decoding="async" />',
	$voyager_open_cs_after, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_url() above.
	esc_attr( (string) ( $attributes['afterImageAlt'] ?? '' ) )
);

printf(
	'<img class="wp-block-voyager-open-comparison-slider__image is-before" src="%1$s" alt="%2$s" loading="lazy" decoding="async" />',
	$voyager_open_cs_before, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_url() above.
	esc_attr( (string) ( $attributes['beforeImageAlt'] ?? '' ) )
);

printf(
	'<input class="wp-block-voyager-open-comparison-slider__range" type="range" min="0" max="100" step="1" value="%1$s" aria-label="%2$s" />',
	esc_attr( (string) $voyager_open_cs_position ),
	esc_attr( __( 'Comparison position', 'voyager-open-blocks' ) )
);

echo '<span class="wp-block-voyager-open-comparison-slider__divider" aria-hidden="true"><span class="wp-block-voyager-open-comparison-slider__handle"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" focusable="false"><polyline points="9,6 4,12 9,18"/><polyline points="15,6 20,12 15,18"/></svg></span></span>';

if ( ! array_key_exists( 'showLabels', $attributes ) || ! empty( $attributes['showLabels'] ) ) {
	printf(
		'<span class="wp-block-voyager-open-comparison-slider__label is-before">%1$s</span><span class="wp-block-voyager-open-comparison-slider__label is-after">%2$s</span>',
		esc_html( (string) ( $attributes['beforeLabel'] ?? __( 'Before', 'voyager-open-blocks' ) ) ),
		esc_html( (string) ( $attributes['afterLabel'] ?? __( 'After', 'voyager-open-blocks' ) ) )
	);
}

echo '</div></div>';
