/**
 * The promotion rule in CONTRIBUTING.md names only commands that exist.
 *
 *   node --test scripts/test-promotion-rule-contributing.mjs
 *
 * CONTRIBUTING.md's "Promoting a block from voyager-blocks" section lists the
 * conditions a block from the voyager-blocks plugin meets before it moves into
 * this pack. This test reads that section and checks that:
 *
 * - it lists exactly ten conditions, numbered 1 to 10;
 * - each condition names a command;
 * - every command the section names is an npm script in package.json, run as
 *   `npm run <script>`, or a Composer script in composer.json, run as
 *   `composer <script>`. A command that starts like any other (npx, node,
 *   block-runner, wp, vendor/bin/ and the rest) fails, so a check the repo
 *   does not ship can't be named. The section is read three ways: code spans,
 *   fenced code blocks, and plain prose, where `npm run`, `composer`, `npx`,
 *   `node <file>` and `vendor/bin/` followed by a name count as a command;
 * - it says a promoted block is rewritten, not copied, and that the lab's copy
 *   is deprecated afterwards.
 *
 * Each rule also runs on a planted fault, so each is shown to fail.
 */
import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';
import assert from 'node:assert/strict';
import { test } from 'node:test';

const root = fileURLToPath( new URL( '..', import.meta.url ) );

export const HEADING = 'Promoting a block from voyager-blocks';
export const CONDITIONS = 10;

/**
 * First words of a code span that reads as a command. Only `npm run` and
 * `composer` with a script the repo defines are allowed; the rest fail.
 */
const COMMAND_START =
	/^(?:(?:npm|npx|pnpm|yarn|composer|node|php|phpunit|phpstan|wp|wp-scripts|git|bash|sh|block-runner|wesper)(?:\s|$)|(?:\.\/)?vendor\/bin\/\S)/;

/**
 * A command written in plain prose, outside any backticks or fence. Narrower
 * than COMMAND_START, because words like "node", "wp" and "git" are English:
 * a package manager and its subcommand, `node` and a file, or `vendor/bin/`
 * and a name. Lower case only, so "a Composer script" is not a command.
 */
const PROSE_COMMAND =
	/(?<![\w/.-])(?:npm run [\w:-]+|(?:npx|pnpm|yarn|composer) [a-z][\w:-]*|node [\w./-]+\.[cm]?js\b|(?:\.\/)?vendor\/bin\/[\w.-]+)/g;

/**
 * The text of the section under a level-two heading, up to the next one.
 *
 * @param {string} markdown The whole file.
 * @param {string} heading  The heading text, without the hashes.
 * @return {string|null} The section's body, or null when there is none.
 */
export function section( markdown, heading ) {
	const lines = markdown.split( /\r?\n/ );
	const at = lines.findIndex( ( line ) => line.trim() === `## ${ heading }` );
	if ( at < 0 ) {
		return null;
	}
	const rest = lines.slice( at + 1 );
	const end = rest.findIndex( ( line ) => /^#{1,2}\s/.test( line ) );
	return ( end < 0 ? rest : rest.slice( 0, end ) ).join( '\n' );
}

/**
 * The top-level numbered list of a section, one entry per item, each with its
 * continuation lines. The list ends at a line that is neither an item, an
 * indented line nor a line straight after the item's own text.
 *
 * @param {string} body A section's text.
 * @return {Array<{number: number, text: string}>} The items, in order.
 */
export function items( body ) {
	const found = [];
	let current = null;
	let blank = false;
	for ( const line of body.split( '\n' ) ) {
		const start = line.match( /^(\d+)\.\s+(.*)$/ );
		if ( start ) {
			current = { number: Number( start[ 1 ] ), text: start[ 2 ] };
			found.push( current );
			blank = false;
		} else if ( current && line.trim() === '' ) {
			blank = true;
		} else if ( current && ( /^\s+\S/.test( line ) || ! blank ) ) {
			current.text += `\n${ line.trim() }`;
			blank = false;
		} else if ( current ) {
			break;
		}
	}
	return found;
}

/**
 * Splits fenced code blocks (three backticks or three tildes)
 * out of Markdown. An unclosed fence runs to the end of the text.
 *
 * @param {string} text Markdown.
 * @return {{fenced: string[], rest: string}} Lines inside fences, and the rest.
 */
export function fences( text ) {
	const fenced = [];
	const rest = [];
	let marker = null;
	for ( const line of text.split( '\n' ) ) {
		const open = line.match( /^\s*(`{3,}|~{3,})/ );
		if ( marker === null && open ) {
			marker = open[ 1 ][ 0 ];
		} else if ( marker !== null && open && open[ 1 ][ 0 ] === marker ) {
			marker = null;
		} else if ( marker !== null ) {
			fenced.push( line.trim() );
		} else {
			rest.push( line );
		}
	}
	return { fenced, rest: rest.join( '\n' ) };
}

/**
 * Every code span in a piece of Markdown, without its backticks. Fenced code
 * blocks are not spans: see fences().
 *
 * @param {string} text Markdown.
 * @return {string[]} The spans' contents.
 */
export function codeSpans( text ) {
	return [ ...fences( text ).rest.matchAll( /`([^`\n]+)`/g ) ].map( ( m ) =>
		m[ 1 ].trim()
	);
}

/**
 * Every command a piece of Markdown names: in code spans, in fenced blocks
 * (a leading `$ ` is dropped) and in plain prose.
 *
 * @param {string} text    Markdown.
 * @param {Object} scripts `{ npm: string[], composer: string[] }`.
 * @return {Array<{command: string, ok: boolean}>} Each command once.
 */
export function commands( text, scripts ) {
	const { fenced, rest } = fences( text );
	const prose = rest.replace( /`[^`\n]*`/g, ' ' );
	const spans = [
		...codeSpans( text ),
		...fenced.map( ( line ) => line.replace( /^\$\s+/, '' ) ),
		...( prose.match( PROSE_COMMAND ) || [] ),
	];
	const named = spans.map( ( span ) => command( span, scripts ) );
	return [
		...new Map(
			named.filter( Boolean ).map( ( n ) => [ n.command, n ] )
		).values(),
	];
}

/**
 * What a code span names, when it reads as a command.
 *
 * @param {string} span    A code span's contents.
 * @param {Object} scripts `{ npm: string[], composer: string[] }`.
 * @return {null|{command: string, ok: boolean}} null when it is no command.
 */
export function command( span, scripts ) {
	if ( ! COMMAND_START.test( span ) ) {
		return null;
	}
	const npm = span.match( /^npm run ([^\s]+)/ );
	if ( npm ) {
		return { command: span, ok: scripts.npm.includes( npm[ 1 ] ) };
	}
	const composer = span.match( /^composer ([^\s-][^\s]*)/ );
	if ( composer ) {
		return {
			command: span,
			ok: scripts.composer.includes( composer[ 1 ] ),
		};
	}
	return { command: span, ok: false };
}

/**
 * Everything wrong with the promotion rule in a CONTRIBUTING.md.
 *
 * @param {string} markdown The file.
 * @param {Object} scripts  `{ npm: string[], composer: string[] }`.
 * @return {string[]} One line per problem; empty when the section is right.
 */
export function problems( markdown, scripts ) {
	const body = section( markdown, HEADING );
	if ( body === null ) {
		return [ `no "## ${ HEADING }" section` ];
	}
	const found = [];
	const list = items( body );
	const numbers = list.map( ( item ) => item.number );
	const expected = Array.from( { length: CONDITIONS }, ( _, i ) => i + 1 );
	if ( JSON.stringify( numbers ) !== JSON.stringify( expected ) ) {
		found.push(
			`the conditions are numbered ${ JSON.stringify(
				numbers
			) }, not 1 to ${ CONDITIONS }`
		);
	}
	for ( const item of list ) {
		if ( ! commands( item.text, scripts ).length ) {
			found.push( `condition ${ item.number } names no command` );
		}
	}
	for ( const named of commands( body, scripts ) ) {
		if ( ! named.ok ) {
			found.push(
				`\`${ named.command }\` is not an npm or Composer script this repo defines`
			);
		}
	}
	if ( ! /\bnot copied\b/.test( body ) ) {
		found.push(
			'it does not say a promoted block is rewritten, not copied'
		);
	}
	if ( ! /\bdeprecated\b/.test( body ) ) {
		found.push( "it does not say the lab's copy is deprecated" );
	}
	return found;
}

const read = ( file ) => readFileSync( join( root, file ), 'utf8' );
const scripts = {
	npm: Object.keys( JSON.parse( read( 'package.json' ) ).scripts || {} ),
	composer: Object.keys(
		JSON.parse( read( 'composer.json' ) ).scripts || {}
	),
};
const contributing = read( 'CONTRIBUTING.md' );

/**
 * CONTRIBUTING.md with its promotion rule section's body changed.
 *
 * @param {(body: string) => string} change Takes the body, returns the new one.
 * @return {string} The changed file.
 */
function planted( change ) {
	const body = section( contributing, HEADING );
	assert.notEqual( body, null, 'the section exists to plant a fault in' );
	return contributing.replace( body, change( body ) );
}

test( 'CONTRIBUTING.md has the promotion rule, ten conditions, each with a command that exists', () => {
	assert.ok( scripts.npm.length > 0, 'package.json lists npm scripts' );
	assert.ok( scripts.composer.length > 0, 'composer.json lists scripts' );
	assert.deepEqual( problems( contributing, scripts ), [] );
	assert.equal(
		items( section( contributing, HEADING ) ).length,
		CONDITIONS
	);
} );

test( 'plant: no section', () => {
	const markdown = contributing.replace(
		`## ${ HEADING }`,
		'## Something else'
	);
	assert.deepEqual( problems( markdown, scripts ), [
		`no "## ${ HEADING }" section`,
	] );
} );

test( 'plant: nine conditions', () => {
	const markdown = planted( ( body ) => body.replace( /^10\.\s.*\n/m, '' ) );
	assert.ok(
		problems( markdown, scripts ).includes(
			'the conditions are numbered [1,2,3,4,5,6,7,8,9], not 1 to 10'
		),
		problems( markdown, scripts ).join( '\n' )
	);
} );

test( 'plant: a condition with no command', () => {
	const markdown = planted( ( body ) =>
		body.replace(
			/^4\.\s.*$/m,
			'4. **Accessible.** The reviewer looks at it.'
		)
	);
	assert.ok(
		problems( markdown, scripts ).includes(
			'condition 4 names no command'
		),
		problems( markdown, scripts ).join( '\n' )
	);
} );

test( 'plant: a script that does not exist, in plain prose', () => {
	const markdown = planted( ( body ) =>
		body.replace(
			'A promoted block is rewritten',
			'Run npm run ghost-check first. A promoted block is rewritten'
		)
	);
	assert.deepEqual( problems( markdown, scripts ), [
		'`npm run ghost-check` is not an npm or Composer script this repo defines',
	] );
} );

test( 'plant: a Composer script that does not exist, in plain prose', () => {
	const markdown = planted( ( body ) =>
		body.replace(
			'A promoted block is rewritten',
			'Then composer ghost-lint reports it. A promoted block is rewritten'
		)
	);
	assert.deepEqual( problems( markdown, scripts ), [
		'`composer ghost-lint` is not an npm or Composer script this repo defines',
	] );
} );

test( 'plant: a script that does not exist, in a fenced code block', () => {
	const markdown = planted( ( body ) =>
		body.replace(
			'A promoted block is rewritten',
			'```sh\n$ npm run ghost-check\n```\n\nA promoted block is rewritten'
		)
	);
	assert.deepEqual( problems( markdown, scripts ), [
		'`npm run ghost-check` is not an npm or Composer script this repo defines',
	] );
} );

test( 'plant: a command that is no script, in a fenced code block', () => {
	const markdown = planted( ( body ) =>
		body.replace(
			'A promoted block is rewritten',
			'~~~\nnode scripts/ghost.mjs\n~~~\n\nA promoted block is rewritten'
		)
	);
	assert.deepEqual( problems( markdown, scripts ), [
		'`node scripts/ghost.mjs` is not an npm or Composer script this repo defines',
	] );
} );

test( 'plant: a condition whose only command sits in a fence still names one', () => {
	const markdown = planted( ( body ) =>
		body.replace(
			/^4\.\s.*$/m,
			'4. **Accessible.**\n   ```sh\n   npm run design-check\n   ```'
		)
	);
	assert.deepEqual( problems( markdown, scripts ), [] );
} );

test( 'prose that only sounds like a command is not one', () => {
	const none = { npm: [], composer: [] };
	const prose =
		'Use a Composer script, an npm or Composer script in composer.json, node and git and wp as words.';
	assert.deepEqual( commands( prose, none ), [] );
	assert.deepEqual(
		commands( 'Run `npm run x` or npm run y.', none ).map(
			( c ) => c.command
		),
		[ 'npm run x', 'npm run y' ]
	);
} );

test( 'plant: a vendor/bin command', () => {
	const markdown = planted( ( body ) =>
		body.replace( '`composer phpstan`', '`vendor/bin/phpstan analyse`' )
	);
	assert.ok(
		problems( markdown, scripts ).includes(
			'`vendor/bin/phpstan analyse` is not an npm or Composer script this repo defines'
		),
		problems( markdown, scripts ).join( '\n' )
	);
} );

test( 'plant: a script package.json does not define', () => {
	const markdown = planted( ( body ) =>
		body.replace( '`npm run design-check`', '`npm run a11y-check`' )
	);
	assert.ok(
		problems( markdown, scripts ).includes(
			'`npm run a11y-check` is not an npm or Composer script this repo defines'
		),
		problems( markdown, scripts ).join( '\n' )
	);
} );

test( 'plant: a Composer script composer.json does not define', () => {
	const markdown = planted( ( body ) =>
		body.replace( '`composer phpstan`', '`composer lint`' )
	);
	assert.ok(
		problems( markdown, scripts ).includes(
			'`composer lint` is not an npm or Composer script this repo defines'
		),
		problems( markdown, scripts ).join( '\n' )
	);
} );

test( 'plant: a command that is not an npm or Composer script', () => {
	const markdown = planted( ( body ) =>
		body.replace(
			'`npm run patterns:validate`',
			'`npx block-runner validate patterns/*.html --strict`'
		)
	);
	assert.ok(
		problems( markdown, scripts ).includes(
			'`npx block-runner validate patterns/*.html --strict` is not an npm or Composer script this repo defines'
		),
		problems( markdown, scripts ).join( '\n' )
	);
} );

test( 'plant: copied, not rewritten', () => {
	const markdown = planted( ( body ) =>
		body.replace( /\bnot copied\b/g, 'copied over' )
	);
	assert.ok(
		problems( markdown, scripts ).includes(
			'it does not say a promoted block is rewritten, not copied'
		),
		problems( markdown, scripts ).join( '\n' )
	);
} );

test( 'plant: the lab copy is kept', () => {
	const markdown = planted( ( body ) =>
		body.replace( /\bdeprecated\b/g, 'kept' )
	);
	assert.ok(
		problems( markdown, scripts ).includes(
			"it does not say the lab's copy is deprecated"
		),
		problems( markdown, scripts ).join( '\n' )
	);
} );

test( 'a code span that is no command, such as a path or a function, is not checked', () => {
	const none = { npm: [], composer: [] };
	assert.equal( command( 'blueprints/<name>.json', none ), null );
	assert.equal( command( 'wp_register_ability()', none ), null );
	assert.equal( command( 'voyager-orbit/*', none ), null );
	assert.equal( command( '--strict', none ), null );
	for ( const span of [
		'wp plugin list',
		'vendor/bin/phpunit',
		'./vendor/bin/phpstan analyse',
		'phpunit --testsuite Unit',
		'wp-scripts lint-js',
		'bash scripts/x.sh',
	] ) {
		assert.deepEqual( command( span, none ), { command: span, ok: false } );
	}
	assert.deepEqual(
		command( 'npm run playground -- blueprint <name>', {
			npm: [ 'playground' ],
			composer: [],
		} ),
		{ command: 'npm run playground -- blueprint <name>', ok: true }
	);
} );
