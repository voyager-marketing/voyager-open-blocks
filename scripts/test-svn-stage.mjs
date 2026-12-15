/**
 * Known-answer test for scripts/svn-stage.mjs.
 *
 *   node --test scripts/test-svn-stage.mjs
 *
 * The zip is built here from tests/fixtures/svn-stage/plugin/ with a small
 * stored-entry writer, so no binary is committed and no zip tool is needed to
 * build it. The script reads it with `unzip`, as the release workflows do.
 */
import { spawnSync } from 'node:child_process';
import {
	existsSync,
	mkdtempSync,
	readFileSync,
	readdirSync,
	statSync,
	writeFileSync,
} from 'node:fs';
import { tmpdir } from 'node:os';
import { join, relative } from 'node:path';
import { crc32 } from 'node:zlib';
import { fileURLToPath, pathToFileURL } from 'node:url';
import assert from 'node:assert/strict';
import { test } from 'node:test';

const root = fileURLToPath( new URL( '..', import.meta.url ) );
const script = join( root, 'scripts', 'svn-stage.mjs' );
const fixture = join( root, 'tests', 'fixtures', 'svn-stage' );

function walk( dir ) {
	return readdirSync( dir ).flatMap( ( name ) => {
		const p = join( dir, name );
		return statSync( p ).isDirectory() ? walk( p ) : [ p ];
	} );
}

/**
 * Build a stored (uncompressed) zip from name/data pairs.
 * @param {Array<[string, Buffer]>} files Name and data pairs.
 * @return {Buffer} The zip.
 */
function makeZip( files ) {
	const locals = [];
	const centrals = [];
	let offset = 0;
	for ( const [ name, data ] of files ) {
		const n = Buffer.from( name );
		const crc = crc32( data );
		const local = Buffer.alloc( 30 );
		local.writeUInt32LE( 0x04034b50, 0 );
		local.writeUInt16LE( 20, 4 );
		local.writeUInt32LE( crc, 14 );
		local.writeUInt32LE( data.length, 18 );
		local.writeUInt32LE( data.length, 22 );
		local.writeUInt16LE( n.length, 26 );
		const central = Buffer.alloc( 46 );
		central.writeUInt32LE( 0x02014b50, 0 );
		central.writeUInt16LE( 20, 4 );
		central.writeUInt16LE( 20, 6 );
		central.writeUInt32LE( crc, 16 );
		central.writeUInt32LE( data.length, 20 );
		central.writeUInt32LE( data.length, 24 );
		central.writeUInt16LE( n.length, 28 );
		central.writeUInt32LE( offset, 42 );
		locals.push( local, n, data );
		centrals.push( central, n );
		offset += 30 + n.length + data.length;
	}
	const cd = Buffer.concat( centrals );
	const end = Buffer.alloc( 22 );
	end.writeUInt32LE( 0x06054b50, 0 );
	end.writeUInt16LE( files.length, 8 );
	end.writeUInt16LE( files.length, 10 );
	end.writeUInt32LE( cd.length, 12 );
	end.writeUInt32LE( offset, 16 );
	return Buffer.concat( [ ...locals, cd, end ] );
}

function fixtureFiles() {
	const base = join( fixture, 'plugin' );
	return walk( base ).map( ( p ) => [
		relative( base, p ).split( '\\' ).join( '/' ),
		readFileSync( p ),
	] );
}

function run( files, extra = [] ) {
	const dir = mkdtempSync( join( tmpdir(), 'svn-stage-test-' ) );
	const zip = join( dir, 'plugin.zip' );
	const out = join( dir, 'out' );
	writeFileSync( zip, makeZip( files ) );
	const result = spawnSync(
		process.execPath,
		[ script, '--zip', zip, '--out', out, ...extra ],
		{ encoding: 'utf8' }
	);
	return { ...result, out };
}

test( 'trunk and tags/<version> match, markers are gone, Stable tag equals Version', () => {
	const r = run( fixtureFiles() );
	assert.equal( r.status, 0, r.stderr );
	const trunk = walk( join( r.out, 'trunk' ) ).map( ( p ) =>
		relative( join( r.out, 'trunk' ), p )
	);
	const tag = walk( join( r.out, 'tags', '1.2.3' ) ).map( ( p ) =>
		relative( join( r.out, 'tags', '1.2.3' ), p )
	);
	assert.deepEqual( trunk, tag );
	assert.ok( trunk.length > 10 );
	const readme = readFileSync( join( r.out, 'trunk', 'readme.txt' ), 'utf8' );
	assert.ok( ! /Release marker/.test( readme ) );
	assert.match( readme, /^Stable tag: 1\.2\.3$/m );
	assert.equal(
		readme,
		readFileSync( join( r.out, 'tags', '1.2.3', 'readme.txt' ), 'utf8' )
	);
	for ( const dir of [
		'scripts',
		'tests',
		'src',
		'playground',
		'node_modules',
	] ) {
		assert.ok( ! existsSync( join( r.out, 'trunk', dir ) ), dir );
	}
	assert.match( r.stdout, /Would commit \d+ files/ );
	assert.match( r.stdout, /^trunk\/readme\.txt$/m );
	assert.match( r.stdout, /no assets/ );
} );

test( 'assets are staged from the folder when it exists', () => {
	const r = run( fixtureFiles(), [
		'--assets',
		join( fixture, 'wordpress-org' ),
	] );
	assert.equal( r.status, 0, r.stderr );
	assert.ok( existsSync( join( r.out, 'assets', 'screenshot-1.png' ) ) );
	assert.match( r.stdout, /^assets\/screenshot-1\.png$/m );
} );

test( 'a planted tests/ path makes the stage exit non-zero', () => {
	const files = [
		...fixtureFiles(),
		[ 'voyager-open-blocks/tests/leak.php', Buffer.from( '<?php' ) ],
	];
	const r = run( files );
	assert.equal( r.status, 1 );
	assert.match(
		r.stderr,
		/forbidden path voyager-open-blocks\/tests\/leak\.php/
	);
} );

test( 'a Stable tag that differs from Version exits non-zero', () => {
	const files = fixtureFiles().map( ( [ name, data ] ) =>
		name.endsWith( '/readme.txt' )
			? [
					name,
					Buffer.from(
						data.toString().replace( 'tag: 1.2.3', 'tag: 1.2.4' )
					),
				]
			: [ name, data ]
	);
	const r = run( files );
	assert.equal( r.status, 1 );
	assert.match(
		r.stderr,
		/Stable tag 1\.2\.4 does not equal Version 1\.2\.3/
	);
} );

test( 'a missing required file exits non-zero', () => {
	const files = fixtureFiles().filter(
		( [ n ] ) => ! n.endsWith( '/LICENSE' )
	);
	const r = run( files );
	assert.equal( r.status, 1 );
	assert.match( r.stderr, /zip is missing LICENSE/ );
} );

test( 'a tag that differs from the staged Version exits non-zero', () => {
	const bad = run( fixtureFiles(), [ '--tag', 'v1.2.3-rc.1' ] );
	assert.equal( bad.status, 1 );
	assert.match(
		bad.stderr,
		/tag v1\.2\.3-rc\.1 does not equal Version 1\.2\.3/
	);
	const ok = run( fixtureFiles(), [ '--tag', 'v1.2.3' ] );
	assert.equal( ok.status, 0, ok.stderr );
} );

/**
 * The zip rules from a release workflow's "Check the zip" step.
 *
 * @param {string} file Workflow file name in .github/workflows.
 * @return {{required: string[], forbidden: string[]}} The two lists.
 */
function workflowRules( file ) {
	const text = readFileSync(
		join( root, '.github', 'workflows', file ),
		'utf8'
	);
	const required = /for path in ([^;]+); do/.exec( text )?.[ 1 ].split( ' ' );
	const forbidden = /grep -c -E '([^']+)'/
		.exec( text )?.[ 1 ]
		.split( '|' )
		.map( ( p ) => p.replaceAll( '/', '' ) );
	return { required, forbidden };
}

test( 'the zip rules match release.yml and release-please.yml', async () => {
	const { REQUIRED, FORBIDDEN } = await import(
		pathToFileURL( script ).href
	);
	for ( const file of [ 'release.yml', 'release-please.yml' ] ) {
		const rules = workflowRules( file );
		assert.deepEqual( rules.required, REQUIRED, file );
		assert.deepEqual(
			[ ...rules.forbidden ].sort(),
			[ ...FORBIDDEN ].sort(),
			file
		);
	}
} );
