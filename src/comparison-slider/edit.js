/**
 * voyager-open/comparison-slider: editor UI.
 */
import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	RangeControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';

const BASE = 'wp-block-voyager-open-comparison-slider';

function ImagePicker( { title, id, url, onSelect, replace, upload } ) {
	return (
		<div className={ `${ BASE }__picker` }>
			<p className={ `${ BASE }__picker-title` }>{ title }</p>
			<MediaUploadCheck>
				<MediaUpload
					onSelect={ onSelect }
					allowedTypes={ [ 'image' ] }
					value={ id }
					render={ ( { open } ) => (
						<Button
							onClick={ open }
							variant={ url ? 'secondary' : 'primary' }
						>
							{ url ? replace : upload }
						</Button>
					) }
				/>
			</MediaUploadCheck>
		</div>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const {
		beforeImageId,
		beforeImageUrl,
		beforeImageAlt,
		afterImageId,
		afterImageUrl,
		afterImageAlt,
		initialPosition,
		showLabels,
		beforeLabel,
		afterLabel,
		autoPlay,
	} = attributes;
	const blockProps = useBlockProps();
	const hasImages = beforeImageUrl && afterImageUrl;

	const pick = ( prefix ) => ( media ) =>
		setAttributes( {
			[ `${ prefix }ImageId` ]: media.id,
			[ `${ prefix }ImageUrl` ]: media.url,
			[ `${ prefix }ImageAlt` ]: media.alt || '',
		} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Images', 'voyager-open-blocks' ) }>
					<ImagePicker
						title={ __( 'Before image', 'voyager-open-blocks' ) }
						id={ beforeImageId }
						url={ beforeImageUrl }
						onSelect={ pick( 'before' ) }
						replace={ __(
							'Replace before image',
							'voyager-open-blocks'
						) }
						upload={ __(
							'Choose before image',
							'voyager-open-blocks'
						) }
					/>
					<TextControl
						label={ __(
							'Before image description',
							'voyager-open-blocks'
						) }
						value={ beforeImageAlt }
						onChange={ ( value ) =>
							setAttributes( { beforeImageAlt: value } )
						}
					/>
					<ImagePicker
						title={ __( 'After image', 'voyager-open-blocks' ) }
						id={ afterImageId }
						url={ afterImageUrl }
						onSelect={ pick( 'after' ) }
						replace={ __(
							'Replace after image',
							'voyager-open-blocks'
						) }
						upload={ __(
							'Choose after image',
							'voyager-open-blocks'
						) }
					/>
					<TextControl
						label={ __(
							'After image description',
							'voyager-open-blocks'
						) }
						value={ afterImageAlt }
						onChange={ ( value ) =>
							setAttributes( { afterImageAlt: value } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Slider', 'voyager-open-blocks' ) }
					initialOpen={ false }
				>
					<RangeControl
						label={ __(
							'Start position (%)',
							'voyager-open-blocks'
						) }
						value={ initialPosition }
						onChange={ ( value ) =>
							setAttributes( { initialPosition: value ?? 50 } )
						}
						min={ 0 }
						max={ 100 }
					/>
					<ToggleControl
						label={ __(
							'Play once when scrolled into view',
							'voyager-open-blocks'
						) }
						help={ __(
							'The divider sweeps in from the left. Off for visitors who ask for reduced motion.',
							'voyager-open-blocks'
						) }
						checked={ autoPlay }
						onChange={ ( value ) =>
							setAttributes( { autoPlay: value } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Labels', 'voyager-open-blocks' ) }
					initialOpen={ false }
				>
					<ToggleControl
						label={ __( 'Show labels', 'voyager-open-blocks' ) }
						checked={ showLabels }
						onChange={ ( value ) =>
							setAttributes( { showLabels: value } )
						}
					/>
					{ showLabels && (
						<>
							<TextControl
								label={ __(
									'Before label',
									'voyager-open-blocks'
								) }
								value={ beforeLabel }
								onChange={ ( value ) =>
									setAttributes( { beforeLabel: value } )
								}
							/>
							<TextControl
								label={ __(
									'After label',
									'voyager-open-blocks'
								) }
								value={ afterLabel }
								onChange={ ( value ) =>
									setAttributes( { afterLabel: value } )
								}
							/>
						</>
					) }
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				{ hasImages ? (
					<div
						className={ `${ BASE }__stage` }
						style={ { '--voyager-open-position': initialPosition } }
					>
						<img
							className={ `${ BASE }__image is-after` }
							src={ afterImageUrl }
							alt={ afterImageAlt }
						/>
						<img
							className={ `${ BASE }__image is-before` }
							src={ beforeImageUrl }
							alt={ beforeImageAlt }
						/>
						<span
							className={ `${ BASE }__divider` }
							aria-hidden="true"
						>
							<span className={ `${ BASE }__handle` } />
						</span>
						{ showLabels && (
							<>
								<span
									className={ `${ BASE }__label is-before` }
								>
									{ beforeLabel }
								</span>
								<span className={ `${ BASE }__label is-after` }>
									{ afterLabel }
								</span>
							</>
						) }
					</div>
				) : (
					<div className={ `${ BASE }__placeholder` }>
						<ImagePicker
							title={ __(
								'Before image',
								'voyager-open-blocks'
							) }
							id={ beforeImageId }
							url={ beforeImageUrl }
							onSelect={ pick( 'before' ) }
							replace={ __(
								'Replace before image',
								'voyager-open-blocks'
							) }
							upload={ __(
								'Choose before image',
								'voyager-open-blocks'
							) }
						/>
						<ImagePicker
							title={ __( 'After image', 'voyager-open-blocks' ) }
							id={ afterImageId }
							url={ afterImageUrl }
							onSelect={ pick( 'after' ) }
							replace={ __(
								'Replace after image',
								'voyager-open-blocks'
							) }
							upload={ __(
								'Choose after image',
								'voyager-open-blocks'
							) }
						/>
					</div>
				) }
			</div>
		</>
	);
}
