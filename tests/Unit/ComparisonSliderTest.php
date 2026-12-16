<?php
/**
 * voyager-open/comparison-slider: its render file.
 *
 * @package VoyagerOpenBlocks
 */

declare(strict_types=1);

namespace VoyagerOpenBlocks\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once dirname( __DIR__ ) . '/icon-stubs.php';

final class ComparisonSliderTest extends TestCase {

	private const WRAPPER = 'class="wp-block-voyager-open-comparison-slider"';

	protected function setUp(): void {
		parent::setUp();
		$GLOBALS['voyager_test_wrapper_attributes'] = self::WRAPPER;
	}

	/**
	 * What src/comparison-slider/render.php prints for these attributes.
	 *
	 * @param array<string, mixed> $attributes Block attributes, bindings already applied.
	 */
	private function render( array $attributes ): string {
		ob_start();
		( static function ( array $attributes ): void {
			$content = '';
			$block   = null;
			require dirname( __DIR__, 2 ) . '/src/comparison-slider/render.php';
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
	 * Attributes for a slider with both images set.
	 *
	 * @param array<string, mixed> $extra Attributes that replace the defaults.
	 * @return array<string, mixed>
	 */
	private static function attributes( array $extra = [] ): array {
		return array_merge(
			[
				'beforeImageUrl' => 'https://example.com/before.jpg',
				'beforeImageAlt' => 'The kitchen before the work',
				'afterImageUrl'  => 'https://example.com/after.jpg',
				'afterImageAlt'  => 'The kitchen after the work',
				'beforeLabel'    => 'Before',
				'afterLabel'     => 'After',
				'showLabels'     => true,
				'initialPosition' => 50,
				'autoPlay'       => false,
			],
			$extra
		);
	}

	public function test_it_prints_both_images_with_their_alt_text(): void {
		$html = $this->render( self::attributes() );

		$this->assertStringContainsString( 'src="https://example.com/before.jpg"', $html );
		$this->assertStringContainsString( 'alt="The kitchen before the work"', $html );
		$this->assertStringContainsString( 'src="https://example.com/after.jpg"', $html );
		$this->assertStringContainsString( 'alt="The kitchen after the work"', $html );
	}

	public function test_it_prints_the_two_labels(): void {
		$html = $this->render( self::attributes( [ 'beforeLabel' => 'Day one', 'afterLabel' => 'Day ten' ] ) );

		$this->assertStringContainsString( '>Day one</span>', $html );
		$this->assertStringContainsString( '>Day ten</span>', $html );
	}

	public function test_it_leaves_the_labels_out_when_they_are_off(): void {
		$html = $this->render( self::attributes( [ 'showLabels' => false ] ) );

		$this->assertStringNotContainsString( 'Before</span>', $html );
		$this->assertStringNotContainsString( 'After</span>', $html );
	}

	public function test_it_starts_at_the_initial_position(): void {
		$html = $this->render( self::attributes( [ 'initialPosition' => 30 ] ) );

		$this->assertStringContainsString( '--voyager-open-position:30', $html );
		$this->assertStringContainsString( 'value="30"', $html );
	}

	public function test_it_keeps_the_start_position_between_0_and_100(): void {
		$this->assertStringContainsString( '--voyager-open-position:100', $this->render( self::attributes( [ 'initialPosition' => 400 ] ) ) );
		$this->assertStringContainsString( '--voyager-open-position:0', $this->render( self::attributes( [ 'initialPosition' => -20 ] ) ) );
	}

	public function test_the_divider_is_a_range_input_so_keys_and_drag_both_move_it(): void {
		$html = $this->render( self::attributes() );

		$this->assertMatchesRegularExpression( '/<input[^>]*type="range"[^>]*min="0"[^>]*max="100"/', $html );
		$this->assertMatchesRegularExpression( '/<input[^>]*aria-label="[^"]+"/', $html );
	}

	public function test_it_marks_autoplay_only_when_it_is_on(): void {
		$this->assertStringNotContainsString( 'data-autoplay', $this->render( self::attributes() ) );
		$this->assertStringContainsString( 'data-autoplay="true"', $this->render( self::attributes( [ 'autoPlay' => true ] ) ) );
	}

	public function test_it_prints_nothing_without_both_images(): void {
		$this->assertSame( '', $this->render( self::attributes( [ 'afterImageUrl' => '' ] ) ) );
		$this->assertSame( '', $this->render( self::attributes( [ 'beforeImageUrl' => '' ] ) ) );
	}

	public function test_it_escapes_the_labels_and_alt_text(): void {
		$html = $this->render( self::attributes( [ 'beforeLabel' => '<b>Old</b>', 'beforeImageAlt' => 'A "quoted" alt' ] ) );

		$this->assertStringContainsString( '&lt;b&gt;Old&lt;/b&gt;', $html );
		$this->assertStringContainsString( 'alt="A &quot;quoted&quot; alt"', $html );
	}

	#[DataProvider( 'hostile_text' )]
	public function test_hostile_text_comes_back_escaped( string $hostile, string $escaped ): void {
		$html = $this->render(
			self::attributes(
				[
					'beforeImageAlt' => $hostile,
					'afterImageAlt'  => $hostile,
					'beforeLabel'    => $hostile,
					'afterLabel'     => $hostile,
				]
			)
		);

		self::assertMarkupIsSafe( $html );
		$this->assertSame( 2, substr_count( $html, 'alt="' . $escaped . '"' ), 'both alt attributes hold the escaped text' );
		$this->assertSame( 2, substr_count( $html, '>' . $escaped . '</span>' ), 'both labels hold the escaped text' );
	}

	#[DataProvider( 'hostile_urls' )]
	public function test_a_hostile_image_address_prints_safe_markup_or_nothing( string $hostile ): void {
		foreach ( [ 'beforeImageUrl', 'afterImageUrl' ] as $name ) {
			$html = $this->render( self::attributes( [ $name => $hostile ] ) );

			self::assertMarkupIsSafe( $html );

			preg_match_all( '/\ssrc="([^"]*)"/', $html, $found );
			foreach ( $found[1] as $src ) {
				$this->assertDoesNotMatchRegularExpression( '/[<>"\']/', $src, 'no raw quote or bracket in a src' );
			}
		}
	}

	public function test_a_script_address_for_either_image_prints_nothing(): void {
		foreach ( [ 'javascript:alert(1)', ' JaVaScRiPt:alert(1)', 'data:text/html,<script>alert(1)</script>' ] as $hostile ) {
			$this->assertSame( '', $this->render( self::attributes( [ 'beforeImageUrl' => $hostile ] ) ), $hostile );
			$this->assertSame( '', $this->render( self::attributes( [ 'afterImageUrl' => $hostile ] ) ), $hostile );
		}
	}

	public function test_hostile_numbers_and_flags_print_as_a_number_and_a_fixed_attribute(): void {
		$html = $this->render( self::attributes( [ 'initialPosition' => '"><script>alert(1)</script>', 'autoPlay' => '"><script>' ] ) );

		self::assertMarkupIsSafe( $html );
		$this->assertStringContainsString( '--voyager-open-position:0"', $html );
		$this->assertStringContainsString( 'value="0"', $html );
		$this->assertStringContainsString( ' data-autoplay="true">', $html );
	}
}
