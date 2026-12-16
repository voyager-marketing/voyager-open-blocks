#!/usr/bin/env node
/**
 * Promotion condition 2, no Voyager endpoint: the pack's code names no Voyager
 * host.
 *
 *   node scripts/check-promotion-endpoint.mjs [--root <dir>]
 *
 * `npm run check` runs it (CONTRIBUTING.md, "Promoting a block from
 * voyager-blocks"). It reads the PHP, JavaScript, JSON and CSS under src/,
 * inc/ and build/, plus the plugin's main file and uninstall.php, and fails
 * when any of them holds a Voyager host name: the Voyager MCP server, the
 * Portal or voyagermark.com. The plugin file's header docblock is skipped,
 * because its Author URI is a link, not a request.
 *
 * It cannot see a URL a block builds at run time, so a reviewer still reads
 * the block's outbound requests. A scan that reads no file at all fails too,
 * so a moved folder cannot turn this into a pass.
 *
 * Exit codes: 0 clean, 1 findings, 2 the check itself broke.
 */
import { readdirSync, readFileSync, statSync } from 'node:fs';
import { join, relative } from 'node:path';
import { fileURLToPath } from 'node:url';

/** Voyager host names. Case does not matter in a host. */
export const HOSTS =
	/voyagermark\.com|voyager\.website|voyager-mcp-server|ben-f3a\.workers\.dev/i;

/** Folders read in full, and files read on their own, under the root. */
export const FOLDERS = [ 'src', 'inc', 'build' ];
export const FILES = [ 'voyager-open-blocks.php', 'uninstall.php' ];
export const EXTENSIONS = /\.(?:php|js|mjs|cjs|json|css|scss|html)$/;

/**
 * Every file under a folder that this check reads.
 *
 * @param {string} dir Absolute folder path.
 * @return {string[]} Absolute file paths; empty when the folder is missing.
 */
function walk( dir ) {
	let entries;
	try {
		entries = readdirSync( dir );
	} catch ( error ) {
		if ( error.code === 'ENOENT' ) {
			return [];
		}
		throw error;
	}
	return entries.flatMap( ( name ) => {
		const path = join( dir, name );
		if ( statSync( path ).isDirectory() ) {
			return name === 'node_modules' || name === 'vendor'
				? []
				: walk( path );
		}
		return EXTENSIONS.test( name ) ? [ path ] : [];
	} );
}

/**
 * A file's text with its first docblock blanked, line for line, so the line
 * numbers of what follows stay true. Only the plugin's main file gets this.
 *
 * @param {string} text A PHP file.
 * @return {string} The same text with the header comment's lines emptied.
 */
export function withoutHeader( text ) {
	const header = text.match( /^[\s\S]*?\/\*\*[\s\S]*?\*\//m );
	if ( ! header ) {
		return text;
	}
	return text.replace( header[ 0 ], header[ 0 ].replace( /[^\n]/g, '' ) );
}

/**
 * Where the code under a root names a Voyager host.
 *
 * @param {string} root The repo root, or a copy of its shape.
 * @return {{files: number, findings: string[]}} Files read, and one
 *                                               `path:line: text` per hit.
 */
export function scan( root ) {
	const files = [
		...FOLDERS.flatMap( ( folder ) => walk( join( root, folder ) ) ),
		...FILES.map( ( file ) => join( root, file ) ).filter( ( path ) => {
			try {
				return statSync( path ).isFile();
			} catch ( error ) {
				if ( error.code === 'ENOENT' ) {
					return false;
				}
				throw error;
			}
		} ),
	];
	const findings = [];
	for ( const path of files ) {
		const name = relative( root, path ).split( '\\' ).join( '/' );
		let text = readFileSync( path, 'utf8' );
		if ( name === FILES[ 0 ] ) {
			text = withoutHeader( text );
		}
		text.split( /\r?\n/ ).forEach( ( line, index ) => {
			const hit = line.match( HOSTS );
			if ( hit ) {
				findings.push( `${ name }:${ index + 1 }: ${ hit[ 0 ] }` );
			}
		} );
	}
	return { files: files.length, findings };
}

/**
 * The verdict and the lines to print, for a root.
 *
 * @param {string} root The repo root.
 * @return {{code: number, lines: string[]}} Exit code and output.
 */
export function run( root ) {
	try {
		const { files, findings } = scan( root );
		if ( files === 0 ) {
			return { code: 1, lines: [ 'no file read: nothing was checked' ] };
		}
		if ( findings.length ) {
			return { code: 1, lines: findings };
		}
		return { code: 0, lines: [ `${ files } files, no Voyager host` ] };
	} catch ( error ) {
		return { code: 2, lines: [ `the check broke: ${ error.message }` ] };
	}
}

if ( process.argv[ 1 ] === fileURLToPath( import.meta.url ) ) {
	const at = process.argv.indexOf( '--root' );
	const root =
		at > 0
			? process.argv[ at + 1 ]
			: fileURLToPath( new URL( '..', import.meta.url ) );
	const { code, lines } = run( root );
	for ( const line of lines ) {
		( code === 0 ? console.log : console.error )( line );
	}
	process.exit( code );
}
