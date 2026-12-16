<?php
// This file is generated. Do not modify it manually.
return array(
	'animated-section' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'voyager-open/animated-section',
		'version' => '0.1.0',
		'title' => 'Animated section',
		'category' => 'design',
		'icon' => 'image-flip-vertical',
		'description' => 'A section that fades, slides up or scales into place as it scrolls into view. CSS only, with no script. The content shows in full with JavaScript off and when a visitor has asked for less motion.',
		'keywords' => array(
			'animation',
			'animated',
			'reveal',
			'scroll',
			'fade',
			'section'
		),
		'textdomain' => 'voyager-open-blocks',
		'attributes' => array(
			'animation' => array(
				'type' => 'string',
				'default' => 'fade',
				'enum' => array(
					'fade',
					'slide-up',
					'scale'
				)
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'color' => array(
				'background' => true,
				'text' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'animation' => 'slide-up'
			),
			'innerBlocks' => array(
				array(
					'name' => 'core/heading',
					'attributes' => array(
						'content' => 'A section that moves into place'
					)
				),
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'content' => 'Its content is on the page whether or not the animation runs.'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'comparison-slider' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'voyager-open/comparison-slider',
		'version' => '0.1.0',
		'title' => 'Before and after slider',
		'category' => 'media',
		'icon' => 'image-flip-horizontal',
		'description' => 'Two images of the same scene, one over the other. A divider reveals the before image on one side and the after image on the other. Drag it, or focus it and use the arrow keys.',
		'keywords' => array(
			'before',
			'after',
			'comparison',
			'slider',
			'image',
			'reveal'
		),
		'textdomain' => 'voyager-open-blocks',
		'attributes' => array(
			'beforeImageId' => array(
				'type' => 'number'
			),
			'beforeImageUrl' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'beforeImageAlt' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'afterImageId' => array(
				'type' => 'number'
			),
			'afterImageUrl' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'afterImageAlt' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'initialPosition' => array(
				'type' => 'number',
				'default' => 50
			),
			'showLabels' => array(
				'type' => 'boolean',
				'default' => true
			),
			'beforeLabel' => array(
				'type' => 'string',
				'default' => 'Before',
				'role' => 'content'
			),
			'afterLabel' => array(
				'type' => 'string',
				'default' => 'After',
				'role' => 'content'
			),
			'autoPlay' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'beforeImageUrl' => 'https://example.com/before.jpg',
				'beforeImageAlt' => 'The room before the work',
				'afterImageUrl' => 'https://example.com/after.jpg',
				'afterImageAlt' => 'The room after the work'
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'contact-details' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'voyager-open/contact-details',
		'version' => '0.1.0',
		'title' => 'Contact details',
		'category' => 'text',
		'icon' => 'location',
		'description' => 'Your address, phone, email and hours. The phone dials and the email opens a new message when tapped. Bind each part to Site Data to show your details.',
		'keywords' => array(
			'contact',
			'address',
			'phone',
			'email',
			'hours'
		),
		'textdomain' => 'voyager-open-blocks',
		'attributes' => array(
			'phone' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'phoneLink' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'email' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'emailLink' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'address' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'addressLocality' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'hours' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'color' => array(
				'text' => true,
				'background' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'address' => 'Street address',
				'addressLocality' => 'City, state, postal code',
				'phone' => 'Phone number',
				'phoneLink' => 'tel:5550100100',
				'email' => 'Email address',
				'emailLink' => 'mailto:hello@example.com',
				'hours' => 'Business hours'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'facts' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'voyager-open/facts',
		'version' => '0.1.0',
		'title' => 'Facts',
		'category' => 'text',
		'icon' => 'editor-ul',
		'description' => 'A list of short facts, one item per line. Bind it to a Site Data list, such as your services, service area or credentials, to show that list.',
		'keywords' => array(
			'list',
			'facts',
			'services',
			'service area',
			'credentials'
		),
		'textdomain' => 'voyager-open-blocks',
		'attributes' => array(
			'items' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'color' => array(
				'text' => true,
				'background' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'items' => 'Your first fact
Your second fact
Your third fact'
			)
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'icon' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'voyager-open/icon',
		'version' => '0.2.0',
		'title' => 'Icon',
		'category' => 'design',
		'icon' => 'star-filled',
		'description' => 'An outline SVG icon from a fixed set, with an optional link and a CSS-only animation.',
		'keywords' => array(
			'icon',
			'svg',
			'symbol',
			'heroicons'
		),
		'textdomain' => 'voyager-open-blocks',
		'attributes' => array(
			'icon' => array(
				'type' => 'string',
				'enum' => array(
					'arrow-down',
					'arrow-left',
					'arrow-right',
					'arrow-up',
					'bolt',
					'building-office',
					'chart-bar',
					'chat-bubble',
					'check-circle',
					'chevron-down',
					'chevron-right',
					'clock',
					'cog',
					'cursor-arrow-click',
					'document',
					'envelope',
					'exclamation-triangle',
					'globe',
					'heart',
					'home',
					'information-circle',
					'light-bulb',
					'link',
					'map-pin',
					'phone',
					'photo',
					'play-circle',
					'rocket-launch',
					'shield-check',
					'sparkles',
					'star',
					'users',
					'video-camera',
					'wrench',
					'x-circle'
				),
				'default' => 'star'
			),
			'size' => array(
				'type' => 'number',
				'default' => 48
			),
			'label' => array(
				'type' => 'string',
				'default' => ''
			),
			'linkUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'linkTarget' => array(
				'type' => 'boolean',
				'default' => false
			),
			'animation' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'bounce',
					'pulse',
					'spin',
					'float',
					'wiggle',
					'fade-in',
					'zoom-in'
				),
				'default' => ''
			),
			'animationTrigger' => array(
				'type' => 'string',
				'enum' => array(
					'hover',
					'scroll',
					'always'
				),
				'default' => 'hover'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'left',
				'center',
				'right'
			),
			'color' => array(
				'text' => true,
				'background' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'icon' => 'rocket-launch',
				'size' => 64
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => array(
			'file:./index.css',
			'voyager-open-icon-animation-bounce',
			'voyager-open-icon-animation-pulse',
			'voyager-open-icon-animation-spin',
			'voyager-open-icon-animation-float',
			'voyager-open-icon-animation-wiggle',
			'voyager-open-icon-animation-fade-in',
			'voyager-open-icon-animation-zoom-in'
		),
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'video-lightbox' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'voyager-open/video-lightbox',
		'version' => '0.1.0',
		'title' => 'Video lightbox',
		'category' => 'media',
		'icon' => 'format-video',
		'description' => 'A picture with a play button. The video opens in a dialog when a visitor presses play, and the page makes no request to YouTube or Vimeo before that. Plays YouTube, Vimeo or a video file on your own site.',
		'keywords' => array(
			'video',
			'lightbox',
			'modal',
			'youtube',
			'vimeo',
			'play'
		),
		'textdomain' => 'voyager-open-blocks',
		'attributes' => array(
			'videoSource' => array(
				'type' => 'string',
				'default' => 'youtube',
				'enum' => array(
					'youtube',
					'vimeo',
					'self-hosted'
				)
			),
			'videoUrl' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'thumbnailId' => array(
				'type' => 'number'
			),
			'thumbnailUrl' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'thumbnailAlt' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'playLabel' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'aspectRatio' => array(
				'type' => 'string',
				'default' => '16-9',
				'enum' => array(
					'16-9',
					'4-3',
					'1-1',
					'21-9'
				)
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'videoSource' => 'self-hosted',
				'videoUrl' => 'https://example.com/video.mp4',
				'thumbnailUrl' => 'https://example.com/thumbnail.jpg',
				'thumbnailAlt' => 'The team at work on a kitchen remodel'
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js',
		'render' => 'file:./render.php'
	)
);
