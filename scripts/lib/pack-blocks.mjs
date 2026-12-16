/**
 * The pack's own blocks, read from every block.json under build/, for the
 * offline checks that run Block Runner.
 *
 * Block Runner 1.0.0 knows only the blocks of the WordPress it pins. Two of
 * its commands meet the pack's blocks in pattern markup:
 *
 * - `validate` reports a block it does not know as `unregistered-block`, a
 *   strict warning, unless a Wesper site context that lists the block reaches
 *   it (`--context`). Then the item is `info` and does not count. That is all
 *   validate reads from a context (`blocks.types[].name`), so a context of the
 *   pack's blocks changes no other result.
 * - `assemble` refuses an intent node whose block it does not know, with or
 *   without a context: "Registering custom block types remains outside the
 *   public API" (its CHANGELOG, 0.9.10). So scripts/build-patterns.mjs hands
 *   it a core block in each pack block's place and writes the pack block's own
 *   comment there afterwards.
 *
 * The context is tests/fixtures/pack.context.json, a Wesper site context
 * (site-context-v1, collector "fixture") that lists the pack's blocks and
 * nothing else. It is written from every block.json under build/: `npm run
 * patterns:build` rewrites it, and `npm run check` fails while it differs
 * from what build/ gives, so a block added to src/ and built needs no list
 * edited by hand. It is committed so the Block Check workflow can pass it to
 * Block Runner as a manifest too.
 */
import { createHash } from 'node:crypto';
import { readdirSync, readFileSync } from 'node:fs';
import { join, relative } from 'node:path';

/** The committed site context of the pack's blocks, from the repo root. */
export const PACK_CONTEXT = 'tests/fixtures/pack.context.json';

/**
 * A fixture is not collected from a site, so its collection time is fixed:
 * the file changes only when the blocks do.
 */
const COLLECTED_AT = '1970-01-01T00:00:00Z';

/** The Wesper surfaces the context does not hold: all but site and blocks. */
const UNCOLLECTED = [
	'wordpress',
	'theme',
	'plugins',
	'bindings',
	'contentModel',
	'patterns',
	'media',
];

/**
 * Every block.json under a folder, at any depth.
 *
 * @param {string} dir Folder.
 * @return {string[]} Paths, sorted.
 */
function blockJsonFiles( dir ) {
	const out = [];
	for ( const entry of readdirSync( dir, { withFileTypes: true } ) ) {
		const path = join( dir, entry.name );
		if ( entry.isDirectory() ) {
			out.push( ...blockJsonFiles( path ) );
		} else if ( entry.name === 'block.json' ) {
			out.push( path );
		}
	}
	return out.sort();
}

/**
 * The pack's blocks, one per block.json under build/.
 *
 * @param {string} root The repo root.
 * @return {{name: string, file: string, json: Object}[]} Sorted by name. Throws on a block.json that is not JSON or has no name.
 */
export function packBlocks( root ) {
	const blocks = blockJsonFiles( join( root, 'build' ) ).map( ( file ) => {
		const json = JSON.parse( readFileSync( file, 'utf8' ) );
		if ( typeof json?.name !== 'string' || ! json.name.includes( '/' ) ) {
			throw new Error( `${ relative( root, file ) } has no block name` );
		}
		return { name: json.name, file: relative( root, file ), json };
	} );
	return blocks.sort( ( a, b ) => a.name.localeCompare( b.name ) );
}

/**
 * The site context of the pack's blocks, as the text of PACK_CONTEXT: a
 * Wesper site context (contextVersion 1) whose blocks are written the way
 * `wesper collect` writes a plugin's block (name, API version, title,
 * category, attributes and supports, source "plugin"). It is partial, since
 * it lists the pack's blocks and none of core's. The source hash covers each
 * block.json's path and content.
 *
 * @param {{name: string, file: string, json: Object}[]} blocks The pack's blocks.
 * @return {string} JSON, tab-indented, with a final newline.
 */
export function packContextText( blocks ) {
	const hash = createHash( 'sha256' );
	for ( const { file, json } of blocks ) {
		hash.update(
			`${ file.split( '\\' ).join( '/' ) }\0${ JSON.stringify( json ) }\0`
		);
	}
	const types = blocks.map( ( { name, json } ) => ( {
		name,
		apiVersion: json.apiVersion ?? 1,
		title: json.title ?? name,
		category: json.category ?? null,
		attributes: json.attributes ?? {},
		supports: json.supports ?? {},
		source: 'plugin',
		parent: json.parent ?? null,
		ancestor: json.ancestor ?? null,
	} ) );
	const context = {
		contextVersion: 1,
		site: {
			name: "Voyager Open Blocks: the pack's own blocks",
			environment: 'unknown',
			isMultisite: false,
		},
		provenance: {
			collectedAt: COLLECTED_AT,
			collector: 'fixture',
			collectorVersion: 'scripts/lib/pack-blocks.mjs',
			sourceHash: `sha256:${ hash.digest( 'hex' ) }`,
			partial: true,
		},
		// Every surface but the blocks is declared unavailable, at info, so
		// `wesper validate` reads the gaps as known and exits 0.
		warnings: UNCOLLECTED.map( ( surface ) => ( {
			code: `${ surface }.absent_evidence`,
			severity: 'info',
			surface,
			message:
				"This context lists the pack's own blocks only. It was not collected from a site.",
			coverage: 'unavailable',
		} ) ),
		blocks: { types },
	};
	return `${ JSON.stringify( context, null, '\t' ) }\n`;
}

/**
 * Attributes every block can carry that block.json does not declare: the
 * ones core adds for metadata, locking and the supports the pack's blocks
 * opt into.
 */
const SUPPORT_ATTRIBUTES = new Set( [
	'metadata',
	'lock',
	'className',
	'anchor',
	'align',
	'style',
	'textColor',
	'backgroundColor',
	'fontSize',
] );

const TYPES = {
	string: ( value ) => typeof value === 'string',
	number: ( value ) => typeof value === 'number' && Number.isFinite( value ),
	integer: ( value ) => Number.isInteger( value ),
	boolean: ( value ) => typeof value === 'boolean',
	object: ( value ) =>
		value !== null && typeof value === 'object' && ! Array.isArray( value ),
	array: ( value ) => Array.isArray( value ),
};

/**
 * What is wrong with an intent node's attributes for a pack block. WordPress
 * drops a value outside an attribute's type or enum without a word, so an
 * icon name that is not in the set renders the default star: this says so
 * at build time instead.
 *
 * @param {Object} json  The block's block.json.
 * @param {Object} attrs The node's attributes.
 * @return {string[]} One line per problem, none when the attributes fit.
 */
export function attributeProblems( json, attrs ) {
	const declared = json.attributes || {};
	const problems = [];
	for ( const [ key, value ] of Object.entries( attrs || {} ) ) {
		const schema = declared[ key ];
		if ( ! schema ) {
			if ( ! SUPPORT_ATTRIBUTES.has( key ) ) {
				problems.push(
					`"${ key }" is not an attribute of ${ json.name }`
				);
			}
			continue;
		}
		if ( schema.source !== undefined ) {
			problems.push(
				`"${ key }" is read from saved HTML, which ${ json.name } does not save`
			);
		}
		const types = [ schema.type ].flat().filter( Boolean );
		if (
			types.length &&
			! types.some( ( type ) => TYPES[ type ]?.( value ) )
		) {
			problems.push(
				`"${ key }" is ${ JSON.stringify( value ) }, not a ${ types.join( ' or ' ) }`
			);
		}
		if ( Array.isArray( schema.enum ) && ! schema.enum.includes( value ) ) {
			problems.push(
				`"${ key }" is ${ JSON.stringify( value ) }, which is not one of ${ schema.enum
					.map( ( item ) => JSON.stringify( item ) )
					.join( ', ' ) }`
			);
		}
	}
	return problems;
}

/**
 * A block comment's attributes, written as serializeAttributes() in
 * `@wordpress/blocks` 17.0.0 (src/api/serializer.tsx) writes them, so the
 * markup reads the same as the editor's.
 *
 * @param {Object} attrs Attributes.
 * @return {string} JSON safe to put inside an HTML comment.
 */
function serializeAttributes( attrs ) {
	return JSON.stringify( attrs )
		.replaceAll( '\\\\', '\\u005c' )
		.replaceAll( '--', '\\u002d\\u002d' )
		.replaceAll( '<', '\\u003c' )
		.replaceAll( '>', '\\u003e' )
		.replaceAll( '&', '\\u0026' )
		.replaceAll( '\\"', '\\u0022' );
}

/**
 * A pack block's markup: a dynamic block saves its comment and nothing else.
 * As getCommentAttributes() in the same file does, the attributes block.json
 * declares come first in its order, and one equal to its default, read from
 * saved HTML (`source`) or local to the editor (`role: local`) is left out.
 *
 * @param {Object} json  The block's block.json.
 * @param {Object} attrs The node's attributes.
 * @return {string} `<!-- wp:<name> {...} /-->`.
 */
export function packBlockMarkup( json, attrs = {} ) {
	return `<!-- wp:${ json.name }${ packBlockComment( json, attrs ) } /-->`;
}

/**
 * The attributes part of a pack block's comment, with its leading space, or
 * an empty string when it has none. packBlockMarkup() and packBlockWrapper()
 * share it.
 *
 * @param {Object} json  The block's block.json.
 * @param {Object} attrs The node's attributes.
 * @return {string} ` {...}` or ``.
 */
function packBlockComment( json, attrs = {} ) {
	const declared = json.attributes || {};
	const ordered = {};
	for ( const [ key, schema ] of Object.entries( declared ) ) {
		if (
			! Object.hasOwn( attrs, key ) ||
			schema.source !== undefined ||
			schema.role === 'local'
		) {
			continue;
		}
		if (
			Object.hasOwn( schema, 'default' ) &&
			JSON.stringify( schema.default ) === JSON.stringify( attrs[ key ] )
		) {
			continue;
		}
		ordered[ key ] = attrs[ key ];
	}
	for ( const [ key, value ] of Object.entries( attrs ) ) {
		if ( ! Object.hasOwn( declared, key ) ) {
			ordered[ key ] = value;
		}
	}
	return Object.keys( ordered ).length
		? ` ${ serializeAttributes( ordered ) }`
		: '';
}

/**
 * The opening and closing comments of a pack block that holds inner blocks,
 * which a dynamic block saving `<InnerBlocks.Content />` writes: the comment
 * pair around its children and nothing else.
 *
 * @param {Object} json  The block's block.json.
 * @param {Object} attrs The node's attributes.
 * @return {{open: string, close: string}} `<!-- wp:<name> {...} -->` and `<!-- /wp:<name> -->`.
 */
export function packBlockWrapper( json, attrs = {} ) {
	return {
		open: `<!-- wp:${ json.name }${ packBlockComment( json, attrs ) } -->`,
		close: `<!-- /wp:${ json.name } -->`,
	};
}

/**
 * Whether a pack block holds inner blocks. block.json says so with
 * `example.innerBlocks`, the field WordPress reads to preview a block's inner
 * blocks, so a block that lists none takes no children.
 *
 * @param {Object} json The block's block.json.
 * @return {boolean} True when the block lists inner blocks in its example.
 */
export function holdsInnerBlocks( json ) {
	return (
		Array.isArray( json?.example?.innerBlocks ) &&
		json.example.innerBlocks.length > 0
	);
}

/** The core block that stands in for a pack block while Block Runner assembles. */
const STAND_IN = 'core/latest-posts';

/** The core block that stands in for a pack block that holds inner blocks. */
const WRAPPER_STAND_IN = 'core/group';

/**
 * Put a stand-in in each pack block's place in an intent tree, for
 * `block-runner assemble`, which refuses a block it does not know.
 *
 * The stand-in is a dynamic core block, which saves its comment alone, as a
 * pack block does, labelled with a marker no intent uses. restorePackBlocks()
 * swaps each one's comment for the pack block's own. A pack block that holds
 * inner blocks (holdsInnerBlocks()) is stood in by a `core/group` carrying
 * its children instead, and restorePackBlocks() swaps the group's opening and
 * closing comments.
 *
 * @param {Object[]}            nodes  Intent nodes.
 * @param {Map<string, Object>} byName Pack block name => its block.json.
 * @return {{nodes: Object[], placed: {marker: string, markup?: string, wrapper?: {open: string, close: string}}[], problems: string[]}} The tree to assemble, what goes back where, and anything wrong with a pack node.
 */
export function standInPackBlocks( nodes, byName ) {
	const placed = [];
	const problems = [];
	const walk = ( list, path ) =>
		( list || [] ).map( ( node, index ) => {
			const at = `${ path }[${ index }]`;
			const json = byName.get( node?.block );
			if ( ! json ) {
				return node?.children
					? {
							...node,
							children: walk( node.children, `${ at }.children` ),
						}
					: node;
			}
			const wraps =
				holdsInnerBlocks( json ) && Boolean( node.children?.length );
			if (
				node.text !== undefined ||
				( node.children?.length && ! wraps )
			) {
				problems.push(
					`${ at }: ${ node.block } is dynamic and saves no content, so it takes no children or text`
				);
			}
			for ( const problem of attributeProblems( json, node.attrs ) ) {
				problems.push( `${ at }: ${ problem }` );
			}
			const marker = `voyager-open-pack-block-${ placed.length }`;
			if ( wraps ) {
				placed.push( {
					marker,
					wrapper: packBlockWrapper( json, node.attrs ),
				} );
				return {
					block: WRAPPER_STAND_IN,
					attrs: { metadata: { name: marker } },
					children: walk( node.children, `${ at }.children` ),
				};
			}
			placed.push( {
				marker,
				markup: packBlockMarkup( json, node.attrs ),
			} );
			return { block: STAND_IN, attrs: { metadata: { name: marker } } };
		} );
	return { nodes: walk( nodes, 'blocks' ), placed, problems };
}

/**
 * Swap a wrapper stand-in's comments for its pack block's, in assembled
 * markup. The stand-in is a `core/group` labelled with the marker. Its
 * opening comment and `<div>` are replaced by the pack block's opening
 * comment, and the `</div>` and closing comment that match it, found by
 * counting the groups inside it, by the pack block's closing comment. The
 * children stay as assembled.
 *
 * @param {string}                        markup  Assembled markup.
 * @param {string}                        marker  The stand-in's label.
 * @param {{open: string, close: string}} wrapper The pack block's comments.
 * @return {{markup: string, problem: string|null}} The markup, and what went wrong when it is unchanged.
 */
function restoreWrapper( markup, marker, wrapper ) {
	const open = `<!-- wp:group ${ serializeAttributes( {
		metadata: { name: marker },
	} ) } -->\n<div class="wp-block-group">`;
	const start = markup.indexOf( open );
	if ( start < 0 || markup.indexOf( open, start + 1 ) >= 0 ) {
		return {
			markup,
			problem: `the stand-in for ${ wrapper.open } is not in the assembled markup exactly once`,
		};
	}
	const tag = /<!-- (\/?)wp:group[ >{]/g;
	tag.lastIndex = start + open.length;
	let depth = 1;
	let match;
	while ( ( match = tag.exec( markup ) ) !== null ) {
		depth += match[ 1 ] ? -1 : 1;
		if ( depth === 0 ) {
			break;
		}
	}
	const end = '</div>\n<!-- /wp:group -->';
	const closeAt = match ? match.index - '</div>\n'.length : -1;
	if ( ! match || markup.slice( closeAt, closeAt + end.length ) !== end ) {
		return {
			markup,
			problem: `the stand-in for ${ wrapper.open } has no closing comment where its group ends`,
		};
	}
	return {
		markup:
			markup.slice( 0, start ) +
			wrapper.open +
			'\n' +
			markup.slice( start + open.length, closeAt ) +
			'\n' +
			wrapper.close +
			markup.slice( closeAt + end.length ),
		problem: null,
	};
}

/**
 * Swap each stand-in's comment for its pack block's, which for a pack block
 * that holds inner blocks means its opening and closing comments around the
 * children (see restoreWrapper()).
 *
 * @param {string}                                                                       markup Assembled markup.
 * @param {{marker: string, markup?: string, wrapper?: {open: string, close: string}}[]} placed What standInPackBlocks() put in.
 * @return {{markup: string, problems: string[]}} The markup, and a line for each stand-in not found exactly once.
 */
export function restorePackBlocks( markup, placed ) {
	const problems = [];
	let out = markup;
	// Outer first, in the order standInPackBlocks() placed them. A wrapper's
	// closing comment is found by counting the groups inside it, and a wrapper
	// inside it is a group whether or not it is restored yet.
	for ( const { marker, markup: block, wrapper } of placed ) {
		if ( wrapper ) {
			const done = restoreWrapper( out, marker, wrapper );
			if ( done.problem ) {
				problems.push( done.problem );
				continue;
			}
			out = done.markup;
			continue;
		}
		const comment = `<!-- wp:${ STAND_IN.replace( /^core\//, '' ) } ${ serializeAttributes(
			{ metadata: { name: marker } }
		) } /-->`;
		const count = out.split( comment ).length - 1;
		if ( count !== 1 ) {
			problems.push(
				`the stand-in for ${ block } is in the assembled markup ${ count } times, not once`
			);
			continue;
		}
		out = out.replace( comment, () => block );
	}
	return { markup: out, problems };
}
