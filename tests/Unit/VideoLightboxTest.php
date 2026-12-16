<?php
/**
 * voyager-open/video-lightbox: its render file.
 *
 * The block's promise is that a page makes no request to YouTube or Vimeo
 * until a visitor presses play. The server markup is where that holds or
 * fails, so these tests read what render.php prints.
 *
 * @package VoyagerOpenBlocks
 */

declare(strict_types=1);

namespace VoyagerOpenBlocks\Tests\Unit;

use PHPUnit\Framework\AssertionFailedError;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once dirname( __DIR__ ) . '/icon-stubs.php';

final class VideoLightboxTest extends TestCase {

	private const WRAPPER = 'class="wp-block-voyager-open-video-lightbox"';

	protected function setUp(): void {
		parent::setUp();
		$GLOBALS['voyager_test_wrapper_attributes'] = self::WRAPPER;
	}

	/**
	 * What src/video-lightbox/render.php prints for these attributes.
	 *
	 * @param array<string, mixed> $attributes Block attributes, bindings already applied.
	 */
	private function render( array $attributes ): string {
		ob_start();
		( static function ( array $attributes ): void {
			$content = '';
			$block   = null;
			require dirname( __DIR__, 2 ) . '/src/video-lightbox/render.php';
		} )( $attributes );

		return (string) ob_get_clean();
	}


	/**
	 * Hostile text, and how esc_attr() and esc_html() return each.
	 *
	 * @return array<string, array{0: string, 1: string}>
	 */
	public static function hostile_text(): array {
		return [
			'script breakout'      => [ '"><script>alert(1)</script>', '&quot;&gt;&lt;script&gt;alert(1)&lt;/script&gt;' ],
			'single-quote handler' => [ "' onmouseover='x", '&#039; onmouseover=&#039;x' ],
			'javascript url'       => [ 'javascript:alert(1)', 'javascript:alert(1)' ],
			'5,000 characters'     => [ str_repeat( 'A', 5000 ), str_repeat( 'A', 5000 ) ],
		];
	}

	/**
	 * Hostile values for a URL attribute.
	 *
	 * @return array<string, array{string}>
	 */
	public static function hostile_urls(): array {
		return [
			'script breakout'      => [ '"><script>alert(1)</script>' ],
			'single-quote handler' => [ "https://example.com/a.jpg' onmouseover='x" ],
			'double-quote handler' => [ 'https://example.com/a.jpg" onmouseover="x' ],
			'javascript url'       => [ 'javascript:alert(1)' ],
			'javascript, cased'    => [ ' JaVaScRiPt:alert(1)' ],
			'data url'             => [ 'data:text/html,<script>alert(1)</script>' ],
			'5,000 characters'     => [ 'https://example.com/' . str_repeat( 'a', 5000 ) ],
		];
	}

	/**
	 * The markup holds no script element, no event handler attribute, and no
	 * address that runs script in an href, src or data-video-src.
	 *
	 * @param string $html Server markup.
	 */
	private static function assertMarkupIsSafe( string $html ): void {
		self::assertStringNotContainsString( '<script', strtolower( $html ) );
		self::assertDoesNotMatchRegularExpression( '/<[^>]*\son\w+\s*=/i', preg_replace( '/"[^"]*"/', '""', $html ) ?? '', 'no event handler attribute' );

		$previous = libxml_use_internal_errors( true );
		$dom      = new \DOMDocument();
		$dom->loadHTML( '<?xml encoding="utf-8"?><body>' . $html . '</body>' );
		libxml_clear_errors();
		libxml_use_internal_errors( $previous );

		foreach ( $dom->getElementsByTagName( '*' ) as $element ) {
			self::assertNotSame( 'script', strtolower( $element->tagName ), 'no script element' );

			foreach ( $element->attributes ?? [] as $attribute ) {
				self::assertStringStartsNotWith( 'on', strtolower( $attribute->name ), 'no event handler attribute: ' . $attribute->name );

				if ( in_array( strtolower( $attribute->name ), [ 'href', 'src', 'data-video-src' ], true ) ) {
					self::assertDoesNotMatchRegularExpression( '/^\s*(?:javascript|data|vbscript)\s*:/i', $attribute->value, $attribute->name . ' is not a script address' );
				}
			}
		}
	}

	/**
	 * Attributes for a YouTube video with its picture set.
	 *
	 * @param array<string, mixed> $extra Attributes that replace the defaults.
	 * @return array<string, mixed>
	 */
	private static function attributes( array $extra = [] ): array {
		return array_merge(
			[
				'videoSource'  => 'youtube',
				'videoUrl'     => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
				'thumbnailUrl' => 'https://example.com/thumbnail.jpg',
				'thumbnailAlt' => 'The team at work on a kitchen',
				'playLabel'    => '',
				'aspectRatio'  => '16-9',
			],
			$extra
		);
	}

	/**
	 * The three ways a page can reach a provider before play: a frame, a media
	 * element, or a provider address in a src attribute.
	 *
	 * @param string $html Server markup.
	 */
	private static function assertNoRequestBeforePlay( string $html ): void {
		self::assertDoesNotMatchRegularExpression( '/<iframe\b/i', $html, 'the server prints no iframe' );
		self::assertDoesNotMatchRegularExpression( '/<(?:video|audio|embed|object|source)\b/i', $html, 'the server prints no media element' );
		self::assertDoesNotMatchRegularExpression( '/\ssrc(?:set)?\s*=\s*["\'][^"\']*(?:youtube|youtu\.be|vimeo)/i', $html, 'no provider address in a src attribute' );
	}

	/**
	 * @return array<string, array{0: array<string, mixed>}>
	 */
	public static function providers(): array {
		return [
			'youtube'     => [ self::attributes() ],
			'vimeo'       => [ self::attributes( [ 'videoSource' => 'vimeo', 'videoUrl' => 'https://vimeo.com/76979871' ] ) ],
			'self-hosted' => [ self::attributes( [ 'videoSource' => 'self-hosted', 'videoUrl' => 'https://example.com/clip.mp4' ] ) ],
		];
	}

	/**
	 * @dataProvider providers
	 *
	 * @param array<string, mixed> $attributes Block attributes.
	 */
	public function test_the_server_markup_holds_no_player_and_no_provider_src( array $attributes ): void {
		$html = $this->render( $attributes );

		$this->assertNotSame( '', $html );
		self::assertNoRequestBeforePlay( $html );
	}

	public function test_the_check_fails_on_a_page_that_does_load_a_player(): void {
		$planted = $this->render( self::attributes() ) . '<iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ"></iframe>';

		$this->expectException( AssertionFailedError::class );
		self::assertNoRequestBeforePlay( $planted );
	}

	public function test_the_check_fails_on_a_provider_address_in_a_src_attribute(): void {
		$planted = $this->render( self::attributes() ) . '<img src="https://i.vimeocdn.com/video/1.jpg" alt="" />';

		$this->expectException( AssertionFailedError::class );
		self::assertNoRequestBeforePlay( $planted );
	}

	public function test_the_picture_is_the_only_thing_the_page_loads(): void {
		$html = $this->render( self::attributes() );

		preg_match_all( '/\ssrc="([^"]*)"/', $html, $found );

		$this->assertSame( [ 'https://example.com/thumbnail.jpg' ], $found[1] );
	}

	public function test_the_button_has_an_accessible_name_that_says_what_plays(): void {
		$html = $this->render( self::attributes() );

		$this->assertMatchesRegularExpression( '/<button[^>]*class="[^"]*__trigger"[^>]*aria-label="Play video: The team at work on a kitchen"/', $html );
		$this->assertStringContainsString( 'alt=""', $html, 'the picture is decorative, the button names it' );
	}

	public function test_the_button_name_falls_back_to_play_video_with_no_description(): void {
		$html = $this->render( self::attributes( [ 'thumbnailAlt' => '' ] ) );

		$this->assertMatchesRegularExpression( '/<button[^>]*__trigger"[^>]*aria-label="Play video"/', $html );
	}

	public function test_a_set_button_name_replaces_play_video(): void {
		$html = $this->render( self::attributes( [ 'playLabel' => 'Watch the tour', 'thumbnailAlt' => '' ] ) );

		$this->assertMatchesRegularExpression( '/<button[^>]*__trigger"[^>]*aria-label="Watch the tour"/', $html );
	}

	public function test_the_dialog_and_its_close_button_are_named(): void {
		$html = $this->render( self::attributes() );

		$this->assertMatchesRegularExpression( '/<dialog[^>]*aria-label="Video player"/', $html );
		$this->assertMatchesRegularExpression( '/<button[^>]*__close"[^>]*aria-label="Close video"/', $html );
	}

	public function test_a_youtube_video_is_kept_as_its_id(): void {
		foreach (
			[
				'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
				'https://youtu.be/dQw4w9WgXcQ',
				'https://www.youtube.com/embed/dQw4w9WgXcQ',
				'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ',
				'https://www.youtube.com/shorts/dQw4w9WgXcQ',
				'https://www.youtube.com/watch?feature=share&v=dQw4w9WgXcQ',
			] as $url
		) {
			$html = $this->render( self::attributes( [ 'videoUrl' => $url ] ) );

			$this->assertStringContainsString( 'data-provider="youtube" data-video-id="dQw4w9WgXcQ"', $html, $url );
			$this->assertStringNotContainsString( $url, $html, $url );
		}
	}

	public function test_a_vimeo_video_is_kept_as_its_id(): void {
		foreach ( [ 'https://vimeo.com/76979871', 'https://player.vimeo.com/video/76979871' ] as $url ) {
			$html = $this->render( self::attributes( [ 'videoSource' => 'vimeo', 'videoUrl' => $url ] ) );

			$this->assertStringContainsString( 'data-provider="vimeo" data-video-id="76979871"', $html, $url );
		}
	}

	public function test_a_video_file_is_kept_as_its_address_in_a_data_attribute(): void {
		$html = $this->render( self::attributes( [ 'videoSource' => 'self-hosted', 'videoUrl' => 'https://example.com/clip.mp4' ] ) );

		$this->assertStringContainsString( 'data-provider="self-hosted" data-video-src="https://example.com/clip.mp4"', $html );
	}

	public function test_it_prints_nothing_for_an_address_that_is_not_that_provider(): void {
		$this->assertSame( '', $this->render( self::attributes( [ 'videoUrl' => 'https://example.com/not-a-video' ] ) ) );
		$this->assertSame( '', $this->render( self::attributes( [ 'videoSource' => 'vimeo' ] ) ), 'a YouTube address is not a Vimeo one' );
		$this->assertSame( '', $this->render( self::attributes( [ 'videoUrl' => 'https://www.youtube.com/watch?v=short' ] ) ) );
	}

	public function test_it_prints_nothing_without_a_picture_or_a_video(): void {
		$this->assertSame( '', $this->render( self::attributes( [ 'thumbnailUrl' => '' ] ) ) );
		$this->assertSame( '', $this->render( self::attributes( [ 'videoUrl' => '' ] ) ) );
		$this->assertSame( '', $this->render( self::attributes( [ 'videoSource' => 'self-hosted', 'videoUrl' => '' ] ) ) );
	}

	public function test_an_unknown_source_prints_nothing(): void {
		$this->assertSame( '', $this->render( self::attributes( [ 'videoSource' => 'dailymotion' ] ) ) );
	}

	public function test_it_escapes_the_description_and_the_button_name(): void {
		$html = $this->render( self::attributes( [ 'thumbnailAlt' => 'A "quoted" <b>tour</b>', 'playLabel' => 'Play "now"' ] ) );

		$this->assertStringContainsString( 'aria-label="Play &quot;now&quot;: A &quot;quoted&quot; &lt;b&gt;tour&lt;/b&gt;"', $html );
		$this->assertStringNotContainsString( '<b>', $html );
	}

	#[DataProvider( 'hostile_text' )]
	public function test_hostile_text_comes_back_escaped( string $hostile, string $escaped ): void {
		$html = $this->render( self::attributes( [ 'thumbnailAlt' => $hostile, 'playLabel' => $hostile ] ) );

		self::assertMarkupIsSafe( $html );
		$this->assertStringContainsString( 'aria-label="' . $escaped . ': ' . $escaped . '"', $html, 'the button name holds the escaped label and description' );

		$html = $this->render( self::attributes( [ 'thumbnailAlt' => $hostile ] ) );

		self::assertMarkupIsSafe( $html );
		$this->assertStringContainsString( 'aria-label="Play video: ' . $escaped . '"', $html );
	}

	#[DataProvider( 'hostile_urls' )]
	public function test_a_hostile_video_address_prints_safe_markup_or_nothing( string $hostile ): void {
		foreach ( [ 'youtube', 'vimeo', 'self-hosted' ] as $source ) {
			$html = $this->render( self::attributes( [ 'videoSource' => $source, 'videoUrl' => $hostile ] ) );

			self::assertMarkupIsSafe( $html );
			$this->assertDoesNotMatchRegularExpression( '/data-(?:video-src|video-id)="[^"]*[<>\']/', $html, $source . ': no raw quote or bracket in a data attribute' );
		}

		$html = $this->render( self::attributes( [ 'thumbnailUrl' => $hostile ] ) );

		self::assertMarkupIsSafe( $html );
		preg_match_all( '/\ssrc="([^"]*)"/', $html, $found );
		foreach ( $found[1] as $src ) {
			$this->assertDoesNotMatchRegularExpression( '/[<>"\']/', $src, 'no raw quote or bracket in a src' );
		}
	}

	public function test_a_script_address_prints_nothing(): void {
		foreach ( [ 'javascript:alert(1)', ' JaVaScRiPt:alert(1)', 'data:text/html,<script>alert(1)</script>' ] as $hostile ) {
			$this->assertSame( '', $this->render( self::attributes( [ 'videoSource' => 'self-hosted', 'videoUrl' => $hostile ] ) ), 'video file: ' . $hostile );
			$this->assertSame( '', $this->render( self::attributes( [ 'thumbnailUrl' => $hostile ] ) ), 'picture: ' . $hostile );
		}
	}

	public function test_a_video_address_with_a_payload_after_the_id_keeps_only_the_id(): void {
		$youtube = $this->render( self::attributes( [ 'videoUrl' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ"><script>alert(1)</script>' ] ) );
		$vimeo   = $this->render( self::attributes( [ 'videoSource' => 'vimeo', 'videoUrl' => 'https://vimeo.com/76979871"><script>alert(1)</script>' ] ) );

		self::assertMarkupIsSafe( $youtube );
		self::assertMarkupIsSafe( $vimeo );
		$this->assertStringContainsString( 'data-provider="youtube" data-video-id="dQw4w9WgXcQ">', $youtube );
		$this->assertStringContainsString( 'data-provider="vimeo" data-video-id="76979871">', $vimeo );
	}

	public function test_a_hostile_video_file_address_comes_back_escaped_in_its_data_attribute(): void {
		$html = $this->render( self::attributes( [ 'videoSource' => 'self-hosted', 'videoUrl' => 'https://example.com/a.mp4" onmouseover="x' ] ) );

		self::assertMarkupIsSafe( $html );
		$this->assertStringContainsString( 'data-video-src="https://example.com/a.mp4%20onmouseover=x"', $html );
	}

	public function test_a_hostile_ratio_and_source_print_a_fixed_block_or_nothing(): void {
		$html = $this->render( self::attributes( [ 'aspectRatio' => '"><script>alert(1)</script>' ] ) );

		self::assertMarkupIsSafe( $html );
		$this->assertStringContainsString( 'data-provider="youtube"', $html );

		$this->assertSame( '', $this->render( self::attributes( [ 'videoSource' => '"><script>alert(1)</script>' ] ) ) );
	}
}
