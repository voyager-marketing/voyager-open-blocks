/**
 * voyager-open/animated-section: editor registration.
 *
 * Dynamic block with inner blocks. save() returns the inner blocks, which
 * render.php receives as $content and prints inside the section unchanged.
 */
import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';

import metadata from './block.json';
import Edit from './edit';
import './style.scss';
import './editor.scss';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => <InnerBlocks.Content />,
} );
