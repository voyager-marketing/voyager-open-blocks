/**
 * CLAUDE.md names how the pack relates to the Voyager design system.
 *
 *   node --test scripts/test-claude-md-design-system.mjs
 *
 * The pack is public and has no design-system dependency, but it ships a
 * role map for the Voyager palette. CLAUDE.md says where that map lives and
 * what checks it, so an agent does not add a dependency or rename a slug
 * blind. This asserts the paragraph names the files, that the repo files
 * it names exist, and that the map still has a `voyager` entry.
 */
import assert from 'node:assert/strict';
import { existsSync, readFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { test } from 'node:test';

const root = join( dirname( fileURLToPath( import.meta.url ) ), '..' );
const claude = readFileSync( join( root, 'CLAUDE.md' ), 'utf8' ).replace(
	/\r\n/g,
	'\n'
);

test( 'CLAUDE.md has a design system paragraph', () => {
	assert.match( claude, /^#+ Design system$/m );
	assert.match( claude, /no dependency/i );
	assert.match( claude, /nothing to sync/i );
} );

test( 'CLAUDE.md names the map, the slug fixture and the design system test', () => {
	for ( const name of [
		'inc/section-styles.php',
		'tests/fixtures/palette-slugs.json',
		'open-blocks-roles.test.mjs',
	] ) {
		assert.ok(
			claude.includes( name ),
			`CLAUDE.md does not name ${ name }`
		);
	}
} );

test( 'the repo files it names exist', () => {
	for ( const file of [
		'inc/section-styles.php',
		'tests/fixtures/palette-slugs.json',
	] ) {
		assert.ok( existsSync( join( root, file ) ), `${ file } is missing` );
	}
} );

test( 'the section styles map still has a voyager entry', () => {
	const php = readFileSync( join( root, 'inc/section-styles.php' ), 'utf8' );
	assert.match( php, /'voyager'\s*=>\s*\[/ );
} );
