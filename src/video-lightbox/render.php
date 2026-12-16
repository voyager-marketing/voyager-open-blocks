<?php
/**
 * Front-end render for voyager-open/video-lightbox.
 *
 * Dynamic block: the saved markup is the comment delimiter only. The server
 * prints a picture on a play button and a closed dialog, and nothing else:
 * no iframe, no video element and no YouTube or Vimeo address in a src
 * attribute. view.js builds the player when a visitor presses play, so the
 * page makes no request to YouTube or Vimeo before then. The provider and the
 * video's ID, or the file's address, sit in data attributes.
 *
 * @package VoyagerOpenBlocks
 *
 * @var array{videoSource?: string, videoUrl?: string, thumbnailUrl?: string, thumbnailAlt?: string, playLabel?: string, aspectRatio?: string} $attributes Block attributes (bindings already applied), typed by block.json.
 * @var string                                                                                                                                  $content    Saved inner content (empty).
 * @var WP_Block|null                                                                                                                           $block      Block instance.
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$voyager_open_vl_thumb = esc_url( (string) ( $attributes['thumbnailUrl'] ?? '' ) );
$voyager_open_vl_url   = trim( (string) ( $attributes['videoUrl'] ?? '' ) );
$voyager_open_vl_kind  = (string) ( $attributes['videoSource'] ?? 'youtube' );

// The player is described by one data attribute: a video ID for YouTube and
// Vimeo, which view.js turns into the embed address, or a file's own address.
$voyager_open_vl_data = '';

if ( 'youtube' === $voyager_open_vl_kind ) {
	if ( 1 === preg_match( '#(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:[^\#]*&)?v=|embed/|v/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})(?![A-Za-z0-9_-])#', $voyager_open_vl_url, $voyager_open_vl_match ) ) {
		$voyager_open_vl_data = sprintf( 'data-provider="youtube" data-video-id="%s"', esc_attr( $voyager_open_vl_match[1] ) );
	}
} elseif ( 'vimeo' === $voyager_open_vl_kind ) {
	if ( 1 === preg_match( '#vimeo\.com/(?:video/)?([0-9]+)(?![0-9])#', $voyager_open_vl_url, $voyager_open_vl_match ) ) {
		$voyager_open_vl_data = sprintf( 'data-provider="vimeo" data-video-id="%s"', esc_attr( $voyager_open_vl_match[1] ) );
	}
} elseif ( 'self-hosted' === $voyager_open_vl_kind ) {
	$voyager_open_vl_file = esc_url( $voyager_open_vl_url );

	if ( '' !== $voyager_open_vl_file ) {
		$voyager_open_vl_data = sprintf( 'data-provider="self-hosted" data-video-src="%s"', esc_attr( $voyager_open_vl_file ) );
	}
}

// A picture and a video it can play, or nothing: a play button on nothing is a dead control.
if ( '' === $voyager_open_vl_thumb || '' === $voyager_open_vl_data ) {
	return;
}

$voyager_open_vl_ratio = (string) ( $attributes['aspectRatio'] ?? '16-9' );

if ( ! in_array( $voyager_open_vl_ratio, array( '16-9', '4-3', '1-1', '21-9' ), true ) ) {
	$voyager_open_vl_ratio = '16-9';
}

$voyager_open_vl_alt   = trim( (string) ( $attributes['thumbnailAlt'] ?? '' ) );
$voyager_open_vl_label = trim( (string) ( $attributes['playLabel'] ?? '' ) );

if ( '' === $voyager_open_vl_label ) {
	$voyager_open_vl_label = __( 'Play video', 'voyager-open-blocks' );
}

// The button's name says what plays: "Play video: the team at work".
$voyager_open_vl_name = '' === $voyager_open_vl_alt ? $voyager_open_vl_label : $voyager_open_vl_label . ': ' . $voyager_open_vl_alt;

printf(
	'<div %1$s %2$s>',
	get_block_wrapper_attributes( array( 'class' => 'is-ratio-' . $voyager_open_vl_ratio ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes.
	$voyager_open_vl_data // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from esc_attr() values.
);

printf(
	'<button class="wp-block-voyager-open-video-lightbox__trigger" type="button" aria-haspopup="dialog" aria-label="%1$s"><img class="wp-block-voyager-open-video-lightbox__thumbnail" src="%2$s" alt="" loading="lazy" decoding="async" /><span class="wp-block-voyager-open-video-lightbox__play" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor" focusable="false"><polygon points="8,5 20,12 8,19"/></svg></span></button>',
	esc_attr( $voyager_open_vl_name ),
	$voyager_open_vl_thumb // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_url() above.
);

printf(
	'<dialog class="wp-block-voyager-open-video-lightbox__dialog" aria-label="%1$s"><button class="wp-block-voyager-open-video-lightbox__close" type="button" aria-label="%2$s"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" focusable="false"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button><div class="wp-block-voyager-open-video-lightbox__player"></div></dialog>',
	esc_attr( __( 'Video player', 'voyager-open-blocks' ) ),
	esc_attr( __( 'Close video', 'voyager-open-blocks' ) )
);

echo '</div>';
