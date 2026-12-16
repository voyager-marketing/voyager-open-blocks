/**
 * Known-answer test for the pack-block stand-ins in scripts/lib/pack-blocks.mjs,
 * which npm run patterns:build puts in an intent for Block Runner to assemble
 * and takes out of the markup again.
 *
 *   node --test scripts/test-pack-blocks.mjs
 *
 * It runs the real Block Runner on the stood-in intent, so what it checks is
 * the markup the build writes. A pack block that holds inner blocks stands in
 * as a core/group carrying its children, and its comments go back in place of
 * the group's, however deep the groups inside it go. A pack block that lists
 * no inner blocks still takes no children, and a stand-in that is not found
 * is reported.
 */
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { test } from 'node:test';

import { restorePackBlocks, standInPackBlocks } from './lib/pack-blocks.mjs';

const root = fileURLToPath( new URL( '..', import.meta.url ) );
const cli = join( root, 'node_modules', 'block-runner', 'dist', 'cli.js' );

const WRAPPER = {
	name: 'voyager-open/test-wrapper',
	attributes: { mode: { type: 'string', default: 'a' } },
	example: { innerBlocks: [ { name: 'core/paragraph' } ] },
};
const LEAF = {
	name: 'voyager-open/test-leaf',
	attributes: { label: { type: 'string', default: '' } },
};
const byName = new Map( [
	[ WRAPPER.name, WRAPPER ],
	[ LEAF.name, LEAF ],
] );

/**
 * Assemble nodes through the stand-ins, as scripts/build-patterns.mjs does.
 *
 * @param {Object[]} blocks Intent nodes.
 * @return {{standIn: Object, markup: string, restored: Object}} The stand-in result, the assembled markup, and what restorePackBlocks() gave.
 */
function build( blocks ) {
	const standIn = standInPackBlocks( blocks, byName );
	assert.deepEqual( standIn.problems, [] );
	const dir = mkdtempSync( join( tmpdir(), 'pack-blocks-test-' ) );
	try {
		const input = join( dir, 'intent.json' );
		writeFileSync( input, JSON.stringify( { blocks: standIn.nodes } ) );
		const report = JSON.parse(
			execFileSync(
				process.execPath,
				[ cli, 'assemble', input, '--json' ],
				{
					encoding: 'utf8',
				}
			)
		);
		const markup = report.output.trim();
		return {
			standIn,
			markup,
			restored: restorePackBlocks( markup, standIn.placed ),
		};
	} finally {
		rmSync( dir, { recursive: true, force: true } );
	}
}

test( 'a pack block with no children is a self-closing comment, as before', () => {
	const { restored } = build( [
		{ block: LEAF.name, attrs: { label: 'x' } },
	] );

	assert.deepEqual( restored.problems, [] );
	assert.equal(
		restored.markup,
		'<!-- wp:voyager-open/test-leaf {"label":"x"} /-->'
	);
} );

test( 'a pack block that holds inner blocks gets its comments around its children', () => {
	const { standIn, restored } = build( [
		{
			block: WRAPPER.name,
			attrs: { mode: 'b' },
			children: [
				{ block: 'core/paragraph', text: 'One' },
				{ block: 'core/paragraph', text: 'Two' },
			],
		},
	] );

	assert.equal(
		standIn.nodes[ 0 ].block,
		'core/group',
		'a group carries the children'
	);
	assert.equal( standIn.nodes[ 0 ].children.length, 2 );
	assert.deepEqual( restored.problems, [] );
	assert.equal(
		restored.markup,
		'<!-- wp:voyager-open/test-wrapper {"mode":"b"} -->\n' +
			'<!-- wp:paragraph -->\n<p>One</p>\n<!-- /wp:paragraph -->\n\n' +
			'<!-- wp:paragraph -->\n<p>Two</p>\n<!-- /wp:paragraph -->\n' +
			'<!-- /wp:voyager-open/test-wrapper -->'
	);
} );

test( 'groups, a leaf and another wrapper inside a wrapper all come through', () => {
	const { restored } = build( [
		{
			block: 'core/group',
			children: [
				{
					block: WRAPPER.name,
					children: [
						{
							block: 'core/group',
							children: [
								{ block: 'core/paragraph', text: 'Deep' },
							],
						},
						{ block: LEAF.name },
						{
							block: WRAPPER.name,
							attrs: { mode: 'c' },
							children: [
								{ block: 'core/paragraph', text: 'Inner' },
							],
						},
					],
				},
				{ block: 'core/paragraph', text: 'After' },
			],
		},
	] );

	assert.deepEqual( restored.problems, [] );
	const m = restored.markup;
	assert.equal(
		m.split( '<!-- wp:voyager-open/test-wrapper' ).length - 1,
		2
	);
	assert.equal(
		m.split( '<!-- /wp:voyager-open/test-wrapper -->' ).length - 1,
		2
	);
	assert.ok( m.includes( '<!-- wp:voyager-open/test-leaf /-->' ) );
	assert.ok(
		! m.includes( 'voyager-open-pack-block' ),
		'no marker is left behind'
	);
	// Groups balance: the stand-in groups are gone, the real ones are not.
	assert.equal(
		m.split( '<!-- wp:group' ).length,
		m.split( '<!-- /wp:group -->' ).length
	);
	assert.equal(
		m.split( '<!-- wp:group' ).length - 1,
		2,
		'the outer group and the one holding Deep'
	);
	// The block after the outer wrapper's closing comment is still inside the outer group.
	assert.ok(
		m.indexOf(
			'<!-- /wp:voyager-open/test-wrapper -->\n\n<!-- wp:paragraph -->\n<p>After'
		) > 0
	);
} );

test( 'a pack block that lists no inner blocks still takes no children or text', () => {
	const withChildren = standInPackBlocks(
		[
			{
				block: LEAF.name,
				children: [ { block: 'core/paragraph', text: 'x' } ],
			},
		],
		byName
	);
	const withText = standInPackBlocks(
		[ { block: WRAPPER.name, text: 'x' } ],
		byName
	);

	assert.equal( withChildren.problems.length, 1 );
	assert.match( withChildren.problems[ 0 ], /takes no children or text/ );
	assert.equal( withText.problems.length, 1 );
} );

test( 'a wrapper stand-in missing from the markup is reported, and so is a closing comment that is not where it should be', () => {
	const standIn = standInPackBlocks(
		[
			{
				block: WRAPPER.name,
				children: [ { block: 'core/paragraph', text: 'x' } ],
			},
		],
		byName
	);

	const missing = restorePackBlocks(
		'<!-- wp:paragraph -->\n<p>x</p>\n<!-- /wp:paragraph -->',
		standIn.placed
	);
	assert.equal( missing.problems.length, 1 );
	assert.match(
		missing.problems[ 0 ],
		/not in the assembled markup exactly once/
	);

	const marker = standIn.placed[ 0 ].marker;
	const open = `<!-- wp:group {"metadata":{"name":"${ marker }"}} -->\n<div class="wp-block-group">`;
	const torn = restorePackBlocks(
		open + '<!-- wp:paragraph -->\n<p>x</p>\n<!-- /wp:paragraph -->',
		standIn.placed
	);
	assert.equal( torn.problems.length, 1 );
	assert.match( torn.problems[ 0 ], /no closing comment/ );
} );
