<?php
/**
 * Demo content for a throwaway site: Playground blueprints and local setup.
 *
 * Run inside a loaded WordPress (`wp eval-file playground/seed.php`, or a
 * blueprint runPHP step after wp-load.php). Safe to run twice: pages are
 * found by path and updated in place.
 *
 * Every value here is fictional (example.com, the 555-01xx range). Do not
 * point this at a real site: it overwrites the site title and the
 * voyager_site_* options.
 *
 * No strict_types declaration: `wp eval-file` evals this file, and eval'd
 * code cannot declare it.
 *
 * @package VoyagerOpenBlocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$voyager_open_seed = static function (): void {
	update_option( 'blogname', 'Example Co.' );
	update_option( 'blogdescription', 'Demo site for Voyager Open Blocks' );
	update_option( 'blog_public', '0' );
	update_option( 'permalink_structure', '/%postname%/' );

	$site_data = [
		'voyager_site_phone'            => '(555) 010-0199',
		'voyager_site_email'            => 'hello@example.com',
		'voyager_site_address'          => '42 Example Avenue',
		'voyager_site_address_city'     => 'Springfield',
		'voyager_site_address_state'    => 'ST',
		'voyager_site_address_zip'      => '00042',
		'voyager_site_hours'            => 'Monday to Friday, 8am to 6pm',
		'voyager_site_social_facebook'  => 'https://facebook.com/example',
		'voyager_site_social_instagram' => 'https://instagram.com/example',
		'voyager_site_social_linkedin'  => 'https://www.linkedin.com/company/example',
		'voyager_site_social_x'         => 'https://x.com/example',
		'voyager_site_services'         => "Drain cleaning\nWater heater repair\nLeak detection",
		'voyager_site_service_area'     => "Springfield\nRiverside\nFairview",
		// Not the proof strip facts layout's stand-ins, so its demo shows the binding resolve. Still no claim.
		'voyager_site_credentials'      => "First credential, from Site Data\nSecond credential, from Site Data\nThird credential, from Site Data",
	];
	foreach ( $site_data as $option => $value ) {
		update_option( $option, $value );
	}

	// Demo bindable meta lives in an mu-plugin so the pack itself ships none.
	$mu_dir = WP_CONTENT_DIR . '/mu-plugins';
	if ( ! is_dir( $mu_dir ) ) {
		wp_mkdir_p( $mu_dir );
	}
	copy( __DIR__ . '/demo-fields.php', $mu_dir . '/voyager-open-blocks-demo-fields.php' );

	$upsert = static function ( string $path, string $title, string $content, int $parent = 0 ): int {
		$existing = get_page_by_path( $path );
		$postarr  = [
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => basename( $path ),
			'post_content' => $content,
			'post_parent'  => $parent,
		];
		if ( $existing ) {
			$postarr['ID'] = $existing->ID;
		}
		return (int) wp_insert_post( wp_slash( $postarr ) );
	};

	$hub = $upsert( 'voyager-open', 'Voyager Open Blocks', '' );

	// The pack's own placeholder pictures, for the slider's two images and the video lightbox's picture.
	$assets = plugins_url( 'assets/', VOYAGER_OPEN_BLOCKS_FILE );

	$demos = [
		// The hero in both layouts: image beside text, then text over a background.
		'hero'            => [ 'Hero', '<!-- wp:pattern {"slug":"voyager-open/hero"} /-->' . "\n\n" . '<!-- wp:pattern {"slug":"voyager-open/hero-cover"} /-->' ],
		// The services section in both layouts: cards in a row, then rows.
		'services'        => [ 'Services', '<!-- wp:pattern {"slug":"voyager-open/services"} /-->' . "\n\n" . '<!-- wp:pattern {"slug":"voyager-open/services-list"} /-->' ],
		// The reviews section in both layouts: cards in a row, then one large quote.
		'reviews'         => [ 'Reviews', '<!-- wp:pattern {"slug":"voyager-open/reviews"} /-->' . "\n\n" . '<!-- wp:pattern {"slug":"voyager-open/reviews-single"} /-->' ],
		// The process steps in both layouts: side by side, then one under another.
		'process-steps'   => [ 'Process steps', '<!-- wp:pattern {"slug":"voyager-open/process-steps"} /-->' . "\n\n" . '<!-- wp:pattern {"slug":"voyager-open/process-steps-list"} /-->' ],
		// The stats section in both layouts: figures in a row, then beside a heading.
		// The seed sets no figure, so each shows its own text until Site Data has it.
		'stats'           => [ 'Stats', '<!-- wp:paragraph --><p>Each figure below is the year founded, the rating or the review count from Site Data, never typed in. Until those fields are filled in under Settings, Site Data, each figure shows its own text, which names the field.</p><!-- /wp:paragraph -->' . "\n\n" . '<!-- wp:pattern {"slug":"voyager-open/stats"} /-->' . "\n\n" . '<!-- wp:pattern {"slug":"voyager-open/stats-band"} /-->' ],
		// The FAQ in both layouts: questions one under another, then beside the heading.
		'faq'             => [ 'FAQ', '<!-- wp:pattern {"slug":"voyager-open/faq"} /-->' . "\n\n" . '<!-- wp:pattern {"slug":"voyager-open/faq-split"} /-->' ],
		// The service area in both layouts: a list, then beside an image. Both show the Site Data service area.
		'service-area'    => [ 'Service area', '<!-- wp:pattern {"slug":"voyager-open/service-area"} /-->' . "\n\n" . '<!-- wp:pattern {"slug":"voyager-open/service-area-split"} /-->' ],
		// The CTA band in both layouts: on the section's background, then over a background image.
		'cta-band'        => [ 'CTA band', '<!-- wp:pattern {"slug":"voyager-open/cta-band"} /-->' . "\n\n" . '<!-- wp:pattern {"slug":"voyager-open/cta-band-cover"} /-->' ],
		// The proof strip in both layouts: credentials typed in, then the Credentials from Site Data.
		'proof-strip'     => [ 'Proof strip', '<!-- wp:pattern {"slug":"voyager-open/proof-strip"} /-->' . "\n\n" . '<!-- wp:pattern {"slug":"voyager-open/proof-strip-facts"} /-->' ],
		// The logo marquee in both layouts: a row that drifts when it is wider than the screen, then a still grid.
		'logo-marquee'    => [ 'Logo marquee', '<!-- wp:pattern {"slug":"voyager-open/logo-marquee"} /-->' . "\n\n" . '<!-- wp:pattern {"slug":"voyager-open/logo-marquee-grid"} /-->' ],
		// The closing CTA in both layouts: centred, then beside an image.
		'closing-cta'     => [ 'Closing CTA', '<!-- wp:pattern {"slug":"voyager-open/closing-cta"} /-->' . "\n\n" . '<!-- wp:pattern {"slug":"voyager-open/closing-cta-split"} /-->' ],
		// The contact section in both layouts: the details beside the form slot, then one column, the form slot under the details.
		'contact-section' => [ 'Contact section', '<!-- wp:pattern {"slug":"voyager-open/contact-section"} /-->' . "\n\n" . '<!-- wp:pattern {"slug":"voyager-open/contact-section-stacked"} /-->' ],
		'icon'            => [
			'Icon',
			implode(
				"\n\n",
				[
					'<!-- wp:paragraph --><p>Decorative, linked and bound icons. The last one takes its label from voyager/site-data and its link from the X profile URL.</p><!-- /wp:paragraph -->',
					'<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} --><div class="wp-block-group">',
					'<!-- wp:voyager-open/icon {"icon":"rocket-launch","size":48} /-->',
					'<!-- wp:voyager-open/icon {"icon":"check-circle","size":48,"animation":"pulse","animationTrigger":"always"} /-->',
					'<!-- wp:voyager-open/icon {"icon":"heart","size":48,"animation":"bounce","animationTrigger":"hover","label":"Favourite"} /-->',
					'<!-- wp:voyager-open/icon {"icon":"chat-bubble","size":48,"linkUrl":"/contact/","label":"Contact us"} /-->',
					'<!-- wp:voyager-open/icon {"icon":"globe","size":48,"linkUrl":"https://example.com/","label":"Company","metadata":{"bindings":{"label":{"source":"voyager/site-data","args":{"key":"company"}},"linkUrl":{"source":"voyager/site-data","args":{"key":"social_x"}}}}} /-->',
					'</div><!-- /wp:group -->',
				]
			),
		],
		// The before and after slider on its own, then in both layouts: heading above it, then a caption under it.
		'comparison-slider' => [
			'Before and after slider',
			implode(
				"\n\n",
				[
					'<!-- wp:paragraph --><p>The block on its own. Drag the divider, or focus it and use the arrow keys.</p><!-- /wp:paragraph -->',
					'<!-- wp:voyager-open/comparison-slider {"align":"wide","beforeImageUrl":"' . $assets . 'placeholders/image-16x9.svg","beforeImageAlt":"The space before the work","afterImageUrl":"' . $assets . 'placeholders/image-4x3.svg","afterImageAlt":"The space after the work"} /-->',
					'<!-- wp:pattern {"slug":"voyager-open/before-after"} /-->',
					'<!-- wp:pattern {"slug":"voyager-open/before-after-caption"} /-->',
				]
			),
		],
		// The video lightbox on its own, then in both layouts: above the text, then beside it. Self-hosted, so nothing leaves the site. The seed has no video file, so the dialog opens on an empty player until a clip is set.
		'video-lightbox'  => [
			'Video lightbox',
			implode(
				"\n\n",
				[
					'<!-- wp:paragraph --><p>The block on its own. The page makes no request to YouTube or Vimeo until a visitor presses play. Set a YouTube, Vimeo or video file address in the block to try it.</p><!-- /wp:paragraph -->',
					'<!-- wp:voyager-open/video-lightbox {"align":"wide","videoSource":"self-hosted","videoUrl":"' . $assets . 'placeholders/image-16x9.svg","thumbnailUrl":"' . $assets . 'placeholders/image-16x9.svg","thumbnailAlt":"The team at work"} /-->',
					'<!-- wp:pattern {"slug":"voyager-open/video-feature"} /-->',
					'<!-- wp:pattern {"slug":"voyager-open/video-feature-split"} /-->',
				]
			),
		],
		// The animated section three times, one entrance each, then the pattern. Spacers a screen tall put each one below the fold, so scrolling plays it. Nothing is hidden until it plays: with motion off the content is in place.
		'animated-section' => [
			'Animated section',
			implode(
				"\n\n",
				[
					'<!-- wp:paragraph --><p>Scroll down. Each section below eases into place as it enters the screen: fade, slide up, then scale. With motion turned off in your system settings, or with JavaScript off, the same content is already in place.</p><!-- /wp:paragraph -->',
					'<!-- wp:spacer {"height":"80vh"} --><div style="height:80vh" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->',
					'<!-- wp:voyager-open/animated-section {"animation":"fade","align":"wide"} --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Fade</h2><!-- /wp:heading --><!-- wp:paragraph --><p>The section fades in as it enters the screen.</p><!-- /wp:paragraph --><!-- /wp:voyager-open/animated-section -->',
					'<!-- wp:spacer {"height":"80vh"} --><div style="height:80vh" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->',
					'<!-- wp:voyager-open/animated-section {"animation":"slide-up","align":"wide"} --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Slide up</h2><!-- /wp:heading --><!-- wp:paragraph --><p>The section fades in and lifts into place.</p><!-- /wp:paragraph --><!-- /wp:voyager-open/animated-section -->',
					'<!-- wp:spacer {"height":"80vh"} --><div style="height:80vh" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->',
					'<!-- wp:voyager-open/animated-section {"animation":"scale","align":"wide"} --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Scale</h2><!-- /wp:heading --><!-- wp:paragraph --><p>The section fades in as it grows to full size.</p><!-- /wp:paragraph --><!-- /wp:voyager-open/animated-section -->',
					'<!-- wp:spacer {"height":"80vh"} --><div style="height:80vh" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->',
					'<!-- wp:pattern {"slug":"voyager-open/animated-section"} /-->',
					'<!-- wp:spacer {"height":"80vh"} --><div style="height:80vh" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->',
					'<!-- wp:pattern {"slug":"voyager-open/animated-section-split"} /-->',
				]
			),
		],
		'facts'           => [
			'Facts',
			implode(
				"\n\n",
				[
					'<!-- wp:paragraph --><p>Each list is a facts block. The first three show a voyager/site-data list, one item per line: the services, the service area and, in the Ticks style, the credentials. The last one shows items of its own. Change the lists under Settings, Site Data.</p><!-- /wp:paragraph -->',
					'<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Services</h3><!-- /wp:heading -->',
					'<!-- wp:voyager-open/facts {"items":"Your first service\nYour second service","metadata":{"bindings":{"items":{"source":"voyager/site-data","args":{"key":"services"}}}}} /-->',
					'<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Service area</h3><!-- /wp:heading -->',
					'<!-- wp:voyager-open/facts {"items":"Your town","metadata":{"bindings":{"items":{"source":"voyager/site-data","args":{"key":"service_area"}}}}} /-->',
					'<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Credentials</h3><!-- /wp:heading -->',
					'<!-- wp:voyager-open/facts {"items":"Your credential","className":"is-style-voyager-open-ticks","metadata":{"bindings":{"items":{"source":"voyager/site-data","args":{"key":"credentials"}}}}} /-->',
					'<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Its own items</h3><!-- /wp:heading -->',
					'<!-- wp:voyager-open/facts {"items":"Free estimates\nWeekend appointments\nNo call-out fee"} /-->',
				]
			),
		],
		'contact-details' => [
			'Contact details',
			implode(
				"\n\n",
				[
					'<!-- wp:paragraph --><p>Each block below is a contact details block. The first shows the voyager/site-data contact fields: the street, the city line, the phone and the email, which dial and open a new message when tapped, and the hours. The second shows details of its own, with an email link and no phone link. Change the fields under Settings, Site Data.</p><!-- /wp:paragraph -->',
					'<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">From Site Data</h3><!-- /wp:heading -->',
					'<!-- wp:voyager-open/contact-details {"phone":"Phone number","email":"Email address","address":"Street address","addressLocality":"City, state, postal code","hours":"Business hours","metadata":{"bindings":{"phone":{"source":"voyager/site-data","args":{"key":"phone"}},"phoneLink":{"source":"voyager/site-data","args":{"key":"phone_link"}},"email":{"source":"voyager/site-data","args":{"key":"email"}},"emailLink":{"source":"voyager/site-data","args":{"key":"email_link"}},"address":{"source":"voyager/site-data","args":{"key":"address"}},"addressLocality":{"source":"voyager/site-data","args":{"key":"address_locality"}},"hours":{"source":"voyager/site-data","args":{"key":"hours"}}}}} /-->',
					'<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Its own details</h3><!-- /wp:heading -->',
					'<!-- wp:voyager-open/contact-details {"phone":"Phone number","email":"Email address","emailLink":"mailto:hello@example.com","address":"Street address","addressLocality":"City, state, postal code","hours":"Business hours"} /-->',
				]
			),
		],
		'site-data'       => [
			'Site data',
			implode(
				"\n\n",
				[
					'<!-- wp:paragraph --><p>Each line below is a paragraph bound to one voyager/site-data key. Change the values under Settings, Site Data.</p><!-- /wp:paragraph -->',
					'<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"voyager/site-data","args":{"key":"company"}}}}} --><p>Company</p><!-- /wp:paragraph -->',
					'<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"voyager/site-data","args":{"key":"phone"}}}}} --><p>Phone</p><!-- /wp:paragraph -->',
					'<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"voyager/site-data","args":{"key":"address_locality"}}}}} --><p>City, State Postal code</p><!-- /wp:paragraph -->',
					'<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"voyager/site-data","args":{"key":"copyright"}}}}} --><p>Copyright</p><!-- /wp:paragraph -->',
					'<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"metadata":{"bindings":{"text":{"source":"voyager/site-data","args":{"key":"phone"}},"url":{"source":"voyager/site-data","args":{"key":"phone_link"}}}}} --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">Call us</a></div><!-- /wp:button --></div><!-- /wp:buttons -->',
				]
			),
		],
		'post-meta-text'  => [
			'Post meta text',
			implode(
				"\n\n",
				[
					'<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"voyager/post-meta-text","args":{"key":"demo_eyebrow"}}}}} --><p>Eyebrow</p><!-- /wp:paragraph -->',
					'<!-- wp:heading --><h2 class="wp-block-heading">Bound to this page\'s own fields</h2><!-- /wp:heading -->',
					'<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"voyager/post-meta-text","args":{"key":"demo_summary"}}}}} --><p>Summary</p><!-- /wp:paragraph -->',
					'<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"voyager/post-meta-text","args":{"key":"demo_stats.0.value"}}}}} --><p>Stat value</p><!-- /wp:paragraph -->',
					'<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"voyager/post-meta-text","args":{"key":"demo_stats.0.label"}}}}} --><p>Stat label</p><!-- /wp:paragraph -->',
				]
			),
		],
	];

	$links = [];
	foreach ( $demos as $slug => [ $title, $content ] ) {
		$id = $upsert( 'voyager-open/' . $slug, $title, $content, $hub );
		if ( 'post-meta-text' === $slug ) {
			update_post_meta( $id, 'demo_eyebrow', 'Field demo' );
			update_post_meta( $id, 'demo_summary', 'This paragraph reads the demo_summary field of the page it sits on.' );
			update_post_meta( $id, 'demo_stats', wp_json_encode( [ [ 'value' => '98%', 'label' => 'Bound from a JSON field with a dot path' ] ] ) );
		}
		$links[] = sprintf( '<li><a href="%s">%s</a></li>', esc_url( home_url( '/voyager-open/' . $slug . '/' ) ), esc_html( $title ) );
	}

	$upsert(
		'voyager-open',
		'Voyager Open Blocks',
		'<!-- wp:paragraph --><p>One page per block, binding source and pattern in the pack.</p><!-- /wp:paragraph -->' . "\n\n"
			. '<!-- wp:list --><ul class="wp-block-list">' . implode( '', array_map( static fn ( $li ) => str_replace( '<li>', '<!-- wp:list-item --><li>', $li ) . '<!-- /wp:list-item -->', $links ) ) . '</ul><!-- /wp:list -->'
	);

	flush_rewrite_rules( false );
};

$voyager_open_seed();
