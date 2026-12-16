/**
 * voyager-open/comparison-slider: front end.
 *
 * The divider is a native range input, so dragging and the keyboard already
 * work. This keeps the picture in step with the input and plays the optional
 * intro, which the Web Animations API runs and reduced motion switches off.
 */
const STAGE = '.wp-block-voyager-open-comparison-slider__stage';
const POSITION = '--voyager-open-position';
const INTRO_MS = 1200;

const prefersReducedMotion = () =>
	globalThis.matchMedia?.( '(prefers-reduced-motion: reduce)' ).matches ??
	false;

function setPosition( stage, value ) {
	stage.style.setProperty( POSITION, String( value ) );
}

function playIntro( stage, range, target ) {
	const intro = stage.animate(
		[ { [ POSITION ]: 0 }, { [ POSITION ]: target } ],
		{ duration: INTRO_MS, easing: 'ease-in-out' }
	);
	const settle = () => {
		setPosition( stage, range.value );
		range.removeEventListener( 'pointerdown', stop );
		range.removeEventListener( 'keydown', stop );
	};
	function stop() {
		// A visitor who takes hold of the divider ends the intro where it is.
		const current = Number.parseFloat(
			globalThis.getComputedStyle( stage ).getPropertyValue( POSITION )
		);
		range.value = String( current );
		setPosition( stage, current );
		intro.cancel();
	}

	range.addEventListener( 'pointerdown', stop, { once: true } );
	range.addEventListener( 'keydown', stop, { once: true } );
	intro.addEventListener( 'finish', settle );
	intro.addEventListener( 'cancel', settle );
}

function init( stage ) {
	const range = stage.querySelector( 'input[type="range"]' );

	if ( ! range ) {
		return;
	}

	range.addEventListener( 'input', () => setPosition( stage, range.value ) );

	if ( stage.dataset.autoplay !== 'true' || prefersReducedMotion() ) {
		return;
	}

	const target = Number( range.value );
	setPosition( stage, 0 );
	range.value = '0';

	if ( ! ( 'IntersectionObserver' in globalThis ) ) {
		setPosition( stage, target );
		range.value = String( target );
		return;
	}

	const observer = new globalThis.IntersectionObserver(
		( entries ) => {
			if ( ! entries.some( ( entry ) => entry.isIntersecting ) ) {
				return;
			}
			observer.disconnect();
			range.value = String( target );
			playIntro( stage, range, target );
		},
		{ rootMargin: '0px 0px -20% 0px' }
	);
	observer.observe( stage );
}

function start() {
	document.querySelectorAll( STAGE ).forEach( init );
}

if ( document.readyState === 'loading' ) {
	document.addEventListener( 'DOMContentLoaded', start );
} else {
	start();
}
