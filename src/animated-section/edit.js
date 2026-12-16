/**
 * voyager-open/animated-section: the editor.
 *
 * Inner blocks, and one select for the animation. The editor never plays the
 * animation, so what an editor sees is the content as a visitor reads it.
 */
import { __ } from '@wordpress/i18n';
import {
	InnerBlocks,
	InspectorControls,
	useBlockProps,
} from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';

import metadata from './block.json';

const PRESETS = [
	{ value: 'fade', label: __( 'Fade in', 'voyager-open-blocks' ) },
	{ value: 'slide-up', label: __( 'Slide up', 'voyager-open-blocks' ) },
	{ value: 'scale', label: __( 'Scale in', 'voyager-open-blocks' ) },
];

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps();
	const { animation } = attributes;

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Animation', 'voyager-open-blocks' ) }>
					<SelectControl
						label={ __( 'Entrance', 'voyager-open-blocks' ) }
						value={
							animation || metadata.attributes.animation.default
						}
						options={ PRESETS }
						onChange={ ( value ) =>
							setAttributes( { animation: value } )
						}
						help={ __(
							'Plays once as the section scrolls into view. Visitors who have turned motion off see the section in place.',
							'voyager-open-blocks'
						) }
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<InnerBlocks />
			</div>
		</>
	);
}
