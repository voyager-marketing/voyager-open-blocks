#!/usr/bin/env node
/**
 * Stage the release zip as a wordpress.org SVN tree. Dry run only.
 *
 *   node scripts/svn-stage.mjs --zip voyager-open-blocks.zip --out stage \
 *     [--assets .wordpress-org] [--tag v1.2.3]
 *
 * Writes <out>/trunk/, <out>/tags/<version>/ and <out>/assets/, then prints
 * every file it would commit. It never calls svn and reads no secret: the
 * plugin is not on wordpress.org yet, so there is no repo to check out and the
 * stage is diffed against an empty tree.
 *
 * REQUIRED and FORBIDDEN hold the same zip rules as the "Check the zip" step
 * in release-please.yml and release.yml. Change all three together.
 *
 * Exit codes: 0 staged, 1 the zip or its files break a rule, 2 bad arguments.
 */
import { spawnSync } from 'node:child_process';
import {
	cpSync,
	existsSync,
	mkdirSync,
	mkdtempSync,
	readFileSync,
	readdirSync,
	rmSync,
	statSync,
	writeFileSync,
} from 'node:fs';
import { tmpdir } from 'node:os';
import { join, relative } from 'node:path';
import { fileURLToPath } from 'node:url';

export const SLUG = 'voyager-open-blocks';
export const REQUIRED = [
	'build/blocks-manifest.php',
	'inc/',
	'assets/',
	'patterns/',
	'skills/',
	'blueprints/',
	'DESIGN.md',
	'LICENSE',
	'README.md',
	'readme.txt',
	'voyager-open-blocks.php',
];
export const FORBIDDEN = [
	'node_modules',
	'scripts',
	'tests',
	'src',
	'playground',
];
const MARKER = /^Release marker: x-release-please-(start-version|end)\s*$/;

class StageError extends Error {}

/**
 * Check the zip's entry names against the rules.
 *
 * @param {string[]} entries Names from `unzip -Z1`.
 * @return {string[]} One message per broken rule.
 */
export function checkEntries( entries ) {
	const problems = [];
	const tops = new Set( entries.map( ( e ) => e.split( '/' )[ 0 ] ) );
	if ( tops.size !== 1 || ! tops.has( SLUG ) ) {
		problems.push( `top-level folder must be only ${ SLUG }/` );
	}
	for ( const entry of entries ) {
		const parts = entry.split( '/' );
		if ( entry.startsWith( '/' ) || parts.includes( '..' ) ) {
			problems.push( `unsafe path ${ entry }` );
		}
		if ( parts.slice( 1 ).some( ( p ) => FORBIDDEN.includes( p ) ) ) {
			problems.push( `forbidden path ${ entry }` );
		}
	}
	for ( const path of REQUIRED ) {
		if (
			! entries.some( ( e ) => e.startsWith( `${ SLUG }/${ path }` ) )
		) {
			problems.push( `zip is missing ${ path }` );
		}
	}
	return problems;
}

/**
 * Drop the release-please marker lines from a readme.txt.
 *
 * @param {string} text readme.txt contents.
 * @return {string} The text without marker lines.
 */
export function stripMarkers( text ) {
	return text
		.split( '\n' )
		.filter( ( line ) => ! MARKER.test( line ) )
		.join( '\n' );
}

function list( dir ) {
	const out = [];
	const walk = ( d ) => {
		for ( const name of readdirSync( d ).sort() ) {
			const p = join( d, name );
			if ( statSync( p ).isDirectory() ) {
				walk( p );
			} else {
				out.push( relative( dir, p ).split( '\\' ).join( '/' ) );
			}
		}
	};
	if ( existsSync( dir ) ) {
		walk( dir );
	}
	return out;
}

function stage( zip, out, assets, tag ) {
	if ( ! existsSync( zip ) ) {
		throw new StageError( `no zip at ${ zip }` );
	}
	const listing = spawnSync( 'unzip', [ '-Z1', zip ], { encoding: 'utf8' } );
	if ( listing.status !== 0 ) {
		throw new StageError( `cannot read ${ zip }: ${ listing.stderr }` );
	}
	const entries = listing.stdout.split( '\n' ).filter( Boolean );
	const problems = checkEntries( entries );
	if ( problems.length ) {
		throw new StageError( problems.join( '\n' ) );
	}

	const scratch = mkdtempSync( join( tmpdir(), 'svn-stage-' ) );
	try {
		const unpack = spawnSync( 'unzip', [ '-q', zip, '-d', scratch ] );
		if ( unpack.status !== 0 ) {
			throw new StageError( `unzip failed: ${ unpack.stderr }` );
		}
		if ( existsSync( out ) && readdirSync( out ).length ) {
			throw new StageError( `${ out } is not empty, give a new folder` );
		}
		const trunk = join( out, 'trunk' );
		mkdirSync( out, { recursive: true } );
		cpSync( join( scratch, SLUG ), trunk, { recursive: true } );
	} finally {
		rmSync( scratch, { recursive: true, force: true } );
	}

	const trunk = join( out, 'trunk' );
	const header = readFileSync( join( trunk, `${ SLUG }.php` ), 'utf8' );
	const version = /^[ \t/*#@]*Version:[ \t]*(\S+)/m.exec( header )?.[ 1 ];
	if ( ! version || ! /^\d+\.\d+\.\d+(-[\w.]+)?$/.test( version ) ) {
		throw new StageError( `bad Version header: ${ version }` );
	}
	if ( tag && tag.replace( /^v/, '' ) !== version ) {
		throw new StageError(
			`tag ${ tag } does not equal Version ${ version }`
		);
	}
	const readmeFile = join( trunk, 'readme.txt' );
	const readme = stripMarkers( readFileSync( readmeFile, 'utf8' ) );
	const stable = /^Stable tag:[ \t]*(\S+)/m.exec( readme )?.[ 1 ];
	if ( stable !== version ) {
		throw new StageError(
			`Stable tag ${ stable } does not equal Version ${ version }`
		);
	}
	writeFileSync( readmeFile, readme );
	cpSync( trunk, join( out, 'tags', version ), { recursive: true } );

	let note = 'no assets';
	if ( assets && existsSync( assets ) ) {
		cpSync( assets, join( out, 'assets' ), { recursive: true } );
		note = `assets from ${ assets }`;
	}
	return { version, note };
}

function main() {
	const args = process.argv.slice( 2 );
	const opt = ( name ) => {
		const i = args.indexOf( name );
		return i === -1 ? undefined : args[ i + 1 ];
	};
	const zip = opt( '--zip' );
	const out = opt( '--out' );
	if ( ! zip || ! out ) {
		console.error(
			'usage: svn-stage.mjs --zip <file> --out <dir> [--assets <dir>] [--tag <tag>]'
		);
		process.exit( 2 );
	}
	try {
		const { version, note } = stage(
			zip,
			out,
			opt( '--assets' ),
			opt( '--tag' )
		);
		const files = list( out );
		console.log( `Staged ${ version }: ${ note }.` );
		console.log(
			`Would commit ${ files.length } files (dry run, nothing sent to SVN):`
		);
		for ( const f of files ) {
			console.log( f );
		}
	} catch ( e ) {
		if ( ! ( e instanceof StageError ) ) {
			throw e;
		}
		console.error( `svn-stage: ${ e.message }` );
		process.exit( 1 );
	}
}

if ( process.argv[ 1 ] === fileURLToPath( import.meta.url ) ) {
	main();
}
