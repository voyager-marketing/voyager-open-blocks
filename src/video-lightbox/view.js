/**
 * voyager-open/video-lightbox: front end.
 *
 * The server prints a play button and a closed dialog. Nothing here runs a
 * request until a visitor presses play: the player is built then, inside the
 * dialog, and thrown away when the dialog closes so the video stops.
 *
 * The dialog is a native <dialog> opened with showModal(), so the browser
 * traps focus inside it, closes it on Escape and makes the page behind it
 * inert. This code adds what the browser leaves out: it builds the player,
 * closes on a click on the backdrop and puts focus back on the play button.
 */
const ROOT = '.wp-block-voyager-open-video-lightbox';
const BASE = 'wp-block-voyager-open-video-lightbox';

const YOUTUBE_ID = /^[A-Za-z0-9_-]{11}$/;
const VIMEO_ID = /^\d+$/;

/**
 * The address a provider's player loads from, or null for an ID that is not one.
 * YouTube goes through youtube-nocookie.com.
 *
 * @param {string} provider YouTube or Vimeo, as the data attribute names it.
 * @param {string} id       The video ID.
 * @return {string|null} The embed address.
 */
function embedUrl( provider, id ) {
	if ( provider === 'youtube' && YOUTUBE_ID.test( id ) ) {
		return `https://www.youtube-nocookie.com/embed/${ id }?autoplay=1&rel=0&playsinline=1`;
	}

	if ( provider === 'vimeo' && VIMEO_ID.test( id ) ) {
		return `https://player.vimeo.com/video/${ id }?autoplay=1&dnt=1`;
	}

	return null;
}

/**
 * The element that plays the video, not yet in the page.
 *
 * @param {HTMLElement} block The block's wrapper.
 * @return {HTMLElement|null} An iframe or a video, or null when the data holds no video.
 */
function buildPlayer( block ) {
	const { provider, videoId = '', videoSrc = '' } = block.dataset;

	if ( provider === 'self-hosted' ) {
		if ( ! videoSrc ) {
			return null;
		}
		const video = document.createElement( 'video' );
		video.controls = true;
		video.autoplay = true;
		video.playsInline = true;
		video.src = videoSrc;
		return video;
	}

	const src = embedUrl( provider, videoId );

	if ( ! src ) {
		return null;
	}

	const frame = document.createElement( 'iframe' );
	frame.src = src;
	frame.title = block.querySelector( 'dialog' )?.ariaLabel ?? '';
	frame.allow = 'autoplay; fullscreen; picture-in-picture; encrypted-media';
	frame.allowFullscreen = true;
	frame.referrerPolicy = 'strict-origin-when-cross-origin';
	return frame;
}

function init( block ) {
	const trigger = block.querySelector( `.${ BASE }__trigger` );
	const dialog = block.querySelector( 'dialog' );
	const holder = block.querySelector( `.${ BASE }__player` );

	if (
		! trigger ||
		! dialog ||
		! holder ||
		typeof dialog.showModal !== 'function'
	) {
		return;
	}

	const close = block.querySelector( `.${ BASE }__close` );

	trigger.addEventListener( 'click', () => {
		const player = buildPlayer( block );

		if ( ! player ) {
			return;
		}

		holder.replaceChildren( player );
		dialog.showModal();
		close?.focus();
	} );

	close?.addEventListener( 'click', () => dialog.close() );

	// A click on the backdrop lands on the dialog itself, not on what is inside it.
	// It counts only when the press started there too, so a drag on the video's
	// controls that ends on the backdrop does not close the dialog.
	let pressedBackdrop = false;
	dialog.addEventListener( 'pointerdown', ( event ) => {
		pressedBackdrop = event.target === dialog;
	} );
	dialog.addEventListener( 'click', ( event ) => {
		if ( event.target === dialog && pressedBackdrop ) {
			dialog.close();
		}
	} );

	// Escape, the close button and the backdrop all end here.
	dialog.addEventListener( 'close', () => {
		holder.replaceChildren();
		trigger.focus();
	} );
}

function start() {
	document.querySelectorAll( ROOT ).forEach( init );
}

if ( document.readyState === 'loading' ) {
	document.addEventListener( 'DOMContentLoaded', start );
} else {
	start();
}
