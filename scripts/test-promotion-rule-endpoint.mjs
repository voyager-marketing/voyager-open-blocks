/**
 * The check behind promotion condition 2, no Voyager endpoint, finds a Voyager
 * host and nothing else.
 *
 *   node --test scripts/test-promotion-rule-endpoint.mjs
 *
 * scripts/check-promotion-endpoint.mjs reads the pack's code and fails when it
 * names a Voyager host. This test runs it on the real repo, which must pass,
 * and on small copies of the repo's shape with one host planted in each place
 * it reads, so each place is shown to fail. It also runs it where it must not
 * fail (the plugin header's link, a vendored folder) and where it must not
 * pass (no file read, a folder that cannot be read).
 */
import { spawnSync } from 'node:child_process';
import { mkdirSync, mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import assert from 'node:assert/strict';
import { test } from 'node:test';
import {
	HOSTS,
	run,
	scan,
	withoutHeader,
} from './check-promotion-endpoint.mjs';

const root = fileURLToPath( new URL( '..', import.meta.url ) );
const script = join( root, 'scripts', 'check-promotion-endpoint.mjs' );

/**
 * A temporary folder with the given files, removed when the test ends.
 *
 * @param {Object<string, string>} files Path under the folder to contents.
 * @param {(dir: string) => void}  body  Called with the folder's path.
 */
function within( files, body ) {
	const dir = mkdtempSync( join( tmpdir(), 'promotion-endpoint-' ) );
	try {
		for ( const [ name, text ] of Object.entries( files ) ) {
			mkdirSync( dirname( join( dir, name ) ), { recursive: true } );
			writeFileSync( join( dir, name ), text );
		}
		body( dir );
	} finally {
		rmSync( dir, { recursive: true, force: true } );
	}
}

const CLEAN = {
	'inc/a.php': "<?php\nreturn 'example.com';\n",
	'src/b.js': "fetch( '/wp-json/voyager-open-blocks/v1/x' );\n",
};

test( 'the real repo names no Voyager host, and the scan read its code', () => {
	const { files, findings } = scan( root );
	assert.ok( files > 20, `only ${ files } files read` );
	assert.deepEqual( findings, [] );
	assert.equal( run( root ).code, 0 );
} );

test( 'a clean copy passes', () => {
	within( CLEAN, ( dir ) => {
		assert.equal( run( dir ).code, 0 );
		assert.equal( scan( dir ).files, 2 );
	} );
} );

test( 'plant: a host in inc/, with its file and line', () => {
	within(
		{
			...CLEAN,
			'inc/c.php': "<?php\n$url = 'https://mcp.voyagermark.com/mcp';\n",
		},
		( dir ) => {
			assert.deepEqual( run( dir ), {
				code: 1,
				lines: [ 'inc/c.php:2: voyagermark.com' ],
			} );
		}
	);
} );

test( 'plant: a host in src/, in built output and in uninstall.php', () => {
	const planted = {
		'src/x/view.js': "fetch( 'https://portal.voyagermark.com/api' );",
		'build/x/block.json': '{ "url": "https://x.voyager.website" }',
		'uninstall.php':
			"<?php\nwp_remote_get( 'https://voyager-mcp-server.ben-f3a.workers.dev' );",
	};
	for ( const [ name, text ] of Object.entries( planted ) ) {
		within( { ...CLEAN, [ name ]: text }, ( dir ) => {
			const result = run( dir );
			assert.equal( result.code, 1, name );
			assert.ok( result.lines[ 0 ].startsWith( `${ name }:` ), name );
		} );
	}
} );

test( 'plant: a host in the plugin file after its header', () => {
	within(
		{
			...CLEAN,
			'voyager-open-blocks.php':
				"<?php\n/**\n * Author URI: https://voyagermark.com\n */\n\n$u = 'https://voyagermark.com/api';\n",
		},
		( dir ) => {
			assert.deepEqual( run( dir ).lines, [
				'voyager-open-blocks.php:6: voyagermark.com',
			] );
		}
	);
} );

test( "the plugin header's Author URI link is not a request", () => {
	within(
		{
			...CLEAN,
			'voyager-open-blocks.php':
				'<?php\n/**\n * Author URI: https://voyagermark.com\n */\n',
		},
		( dir ) => assert.equal( run( dir ).code, 0 )
	);
	const text = '<?php\n/**\n * a\n * b\n */\nx';
	assert.equal( withoutHeader( text ).split( '\n' ).length, 6 );
	assert.equal( withoutHeader( 'no docblock' ), 'no docblock' );
	// Only the docblock right after the opening tag is the header.
	const late = "<?php\n$u = 'voyagermark.com';\n/** later */";
	assert.equal( withoutHeader( late ), late );
} );

test( 'a host in a file outside what the check reads is left alone', () => {
	within(
		{
			...CLEAN,
			'README.md': 'See voyagermark.com',
			'src/node_modules/p/i.js': "'voyagermark.com'",
			'inc/vendor/p/i.php': "'voyagermark.com'",
			'src/notes.txt': 'voyagermark.com',
		},
		( dir ) => assert.equal( run( dir ).code, 0 )
	);
} );

test( 'the host match is case-insensitive and names the hosts it means', () => {
	assert.ok( HOSTS.test( 'https://MCP.VoyagerMark.com/' ) );
	assert.ok( HOSTS.test( 'voyager-mcp-server' ) );
	assert.ok( ! HOSTS.test( 'https://example.com/voyager' ) );
	assert.ok( ! HOSTS.test( 'voyager-open-blocks' ) );
} );

test( 'plant: nothing to read fails, it does not pass', () => {
	within( { 'README.md': 'x' }, ( dir ) => {
		assert.deepEqual( run( dir ), {
			code: 1,
			lines: [ 'no file read: nothing was checked' ],
		} );
	} );
} );

test( 'plant: a folder that cannot be read exits 2, not 0', () => {
	within(
		{
			'inc/a.php': CLEAN[ 'inc/a.php' ],
			src: 'a file where a folder belongs',
		},
		( dir ) => {
			// src is a file, so listing it as a folder throws.
			const result = run( dir );
			assert.equal( result.code, 2 );
			assert.match( result.lines[ 0 ], /^the check broke: / );
		}
	);
} );

test( 'the command exits 0 on a clean root and 1 on a planted one', () => {
	within( CLEAN, ( dir ) => {
		const clean = spawnSync( process.execPath, [ script, '--root', dir ], {
			encoding: 'utf8',
		} );
		assert.equal( clean.status, 0, clean.stderr );
		writeFileSync( join( dir, 'inc', 'bad.php' ), "'voyagermark.com'" );
		const bad = spawnSync( process.execPath, [ script, '--root', dir ], {
			encoding: 'utf8',
		} );
		assert.equal( bad.status, 1 );
		assert.match( bad.stderr, /inc\/bad\.php:1: voyagermark\.com/ );
	} );
	const real = spawnSync( process.execPath, [ script ], {
		encoding: 'utf8',
	} );
	assert.equal( real.status, 0, real.stderr );
} );
