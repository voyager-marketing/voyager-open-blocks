<?php
/**
 * voyager-open/comparison-slider: its render file.
 *
 * @package VoyagerOpenBlocks
 */

declare(strict_types=1);

namespace VoyagerOpenBlocks\Tests\Unit;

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
}
