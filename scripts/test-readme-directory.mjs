/**
 * Directory-readiness test for readme.txt.
 *
 *   node --test scripts/test-readme-directory.mjs
 *
 * The WordPress.org plugin directory reads readme.txt, so a site owner
 * installs from Plugins > Add New, and the readme says what the plugin
 * sends out and how it was checked for accessibility. This asserts the three
 * parts: the first installation step, a no-external-service sentence, and an
 * accessibility section that names WCAG 2.1.
 */
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { test } from 'node:test';

const root = join( dirname( fileURLToPath( import.meta.url ) ), '..' );
const readme = readFileSync( join( root, 'readme.txt' ), 'utf8' ).replace(
	/\r\n/g,
	'\n'
);

/**
 * The body of a `== Name ==` section, up to the next one.
 * @param {string} name The section's title, such as `Installation`.
 * @return {string|null} The section's text, or null when there is none.
 */
function section( name ) {
	const parts = readme.split( /^== (.+?) ==$/m );
	for ( let i = 1; i < parts.length; i += 2 ) {
		if ( parts[ i ].trim() === name ) {
			return parts[ i + 1 ];
		}
	}
	return null;
}

test( 'Installation first step names Plugins, not GitHub or Composer', () => {
	const body = section( 'Installation' );
	assert.ok( body, 'readme.txt has an == Installation == section' );
	const first = body.split( '\n' ).find( ( line ) => /^1\.\s/.test( line ) );
	assert.ok( first, 'Installation has a numbered first step' );
	assert.match( first, /Plugins/, 'the first step names Plugins' );
	assert.doesNotMatch(
		first,
		/github|composer/i,
		'the first step names neither GitHub nor Composer'
	);
} );

test( 'a no-external-service sentence exists', () => {
	for ( const phrase of [
		/no external service/i,
		/no outbound request/i,
		/no tracking/i,
	] ) {
		assert.match( readme, phrase, `readme says ${ phrase }` );
	}
} );

test( 'an accessibility section names WCAG 2.1', () => {
	const found = readme.match(
		/^= Accessibility[^=\n]* =$\n([\s\S]*?)(?=^=|^==)/m
	);
	assert.ok( found, 'readme has an Accessibility heading' );
	assert.match(
		found[ 1 ],
		/WCAG 2\.1/,
		'the accessibility section names WCAG 2.1'
	);
} );
