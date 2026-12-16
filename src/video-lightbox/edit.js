/**
 * voyager-open/video-lightbox: editor UI.
 *
 * The editor shows the picture and the play button. It never loads the video,
 * so editing a page makes no request to YouTube or Vimeo either.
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
	SelectControl,
	TextControl,
} from '@wordpress/components';

const BASE = 'wp-block-voyager-open-video-lightbox';

const SOURCES = [
	{ label: __( 'YouTube', 'voyager-open-blocks' ), value: 'youtube' },
	{ label: __( 'Vimeo', 'voyager-open-blocks' ), value: 'vimeo' },
	{
		label: __( 'A video file on this site', 'voyager-open-blocks' ),
		value: 'self-hosted',
	},
];

const RATIOS = [
	{ label: '16:9', value: '16-9' },
	{ label: '4:3', value: '4-3' },
	{ label: '1:1', value: '1-1' },
	{ label: '21:9', value: '21-9' },
];

function ThumbnailPicker( { id, url, onSelect } ) {
	return (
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
						{ url
							? __( 'Replace picture', 'voyager-open-blocks' )
							: __( 'Choose picture', 'voyager-open-blocks' ) }
					</Button>
				) }
			/>
		</MediaUploadCheck>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const {
		videoSource,
		videoUrl,
		thumbnailId,
		thumbnailUrl,
		thumbnailAlt,
		playLabel,
		aspectRatio,
	} = attributes;
	const blockProps = useBlockProps( {
		className: `is-ratio-${ aspectRatio }`,
	} );

	const pick = ( media ) =>
		setAttributes( {
			thumbnailId: media.id,
			thumbnailUrl: media.url,
			thumbnailAlt: thumbnailAlt || media.alt || '',
		} );

	const urlHelp =
		videoSource === 'self-hosted'
			? __(
					'The address of a video file in your media library.',
					'voyager-open-blocks'
				)
			: __(
					'The video page address. The page makes no request to the provider until a visitor presses play.',
					'voyager-open-blocks'
				);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Video', 'voyager-open-blocks' ) }>
					<SelectControl
						label={ __(
							'Where the video is',
							'voyager-open-blocks'
						) }
						value={ videoSource }
						options={ SOURCES }
						onChange={ ( value ) =>
							setAttributes( { videoSource: value } )
						}
					/>
					<TextControl
						label={ __( 'Video address', 'voyager-open-blocks' ) }
						help={ urlHelp }
						type="url"
						value={ videoUrl }
						onChange={ ( value ) =>
							setAttributes( { videoUrl: value } )
						}
					/>
					{ videoSource === 'self-hosted' && (
						<MediaUploadCheck>
							<MediaUpload
								onSelect={ ( media ) =>
									setAttributes( { videoUrl: media.url } )
								}
								allowedTypes={ [ 'video' ] }
								render={ ( { open } ) => (
									<Button
										onClick={ open }
										variant="secondary"
									>
										{ __(
											'Choose from media library',
											'voyager-open-blocks'
										) }
									</Button>
								) }
							/>
						</MediaUploadCheck>
					) }
				</PanelBody>
				<PanelBody title={ __( 'Picture', 'voyager-open-blocks' ) }>
					<ThumbnailPicker
						id={ thumbnailId }
						url={ thumbnailUrl }
						onSelect={ pick }
					/>
					<TextControl
						label={ __(
							'Picture description',
							'voyager-open-blocks'
						) }
						help={ __(
							'What the video is about. It follows "Play video" in the button name.',
							'voyager-open-blocks'
						) }
						value={ thumbnailAlt }
						onChange={ ( value ) =>
							setAttributes( { thumbnailAlt: value } )
						}
					/>
					<TextControl
						label={ __( 'Button name', 'voyager-open-blocks' ) }
						help={ __(
							'Leave empty for "Play video".',
							'voyager-open-blocks'
						) }
						value={ playLabel }
						onChange={ ( value ) =>
							setAttributes( { playLabel: value } )
						}
					/>
					<SelectControl
						label={ __( 'Shape', 'voyager-open-blocks' ) }
						value={ aspectRatio }
						options={ RATIOS }
						onChange={ ( value ) =>
							setAttributes( { aspectRatio: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				{ thumbnailUrl ? (
					<div className={ `${ BASE }__trigger` }>
						<img
							className={ `${ BASE }__thumbnail` }
							src={ thumbnailUrl }
							alt={ thumbnailAlt }
						/>
						<span
							className={ `${ BASE }__play` }
							aria-hidden="true"
						>
							<svg viewBox="0 0 24 24" fill="currentColor">
								<polygon points="8,5 20,12 8,19" />
							</svg>
						</span>
					</div>
				) : (
					<div className={ `${ BASE }__placeholder` }>
						<p>
							{ __(
								'Choose the picture visitors see before they press play.',
								'voyager-open-blocks'
							) }
						</p>
						<ThumbnailPicker
							id={ thumbnailId }
							url={ thumbnailUrl }
							onSelect={ pick }
						/>
					</div>
				) }
			</div>
		</>
	);
}
