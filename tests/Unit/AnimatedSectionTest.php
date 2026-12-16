<?php
/**
 * voyager-open/animated-section: its render file.
 *
 * The block's promise is that its content is on the page whether or not an
 * animation runs: render.php adds a class and prints the inner blocks
 * unchanged, and hides nothing. These tests read what it prints.
 *
 * @package VoyagerOpenBlocks
 */

declare(strict_types=1);

namespace VoyagerOpenBlocks\Tests\Unit;

use PHPUnit\Framework\TestCase;

require_once dirname( __DIR__ ) . '/icon-stubs.php';

final class AnimatedSectionTest extends TestCase {

	private const WRAPPER = 'class="wp-block-voyager-open-animated-section"';

	private const INNER = '<h2>Heading</h2><p class="x">One <strong>line</strong> &amp; more.</p>';

	protected function setUp(): void {
		parent::setUp();
		$GLOBALS['voyager_test_wrapper_attributes'] = self::WRAPPER;
	}

	/**
	 * What src/animated-section/render.php prints for these attributes.
	 *
	 * @param array<string, mixed> $attributes Block attributes.
	 * @param string               $content    Rendered inner blocks.
	 */
	private function render( array $attributes, string $content = self::INNER ): string {
		ob_start();
		( static function ( array $attributes, string $content ): void {
			$block = null;
			require dirname( __DIR__, 2 ) . '/src/animated-section/render.php';
		} )( $attributes, $content );

		return (string) ob_get_clean();
	}

	/**
	 * @return array<string, array{0: string}>
	 */
	public static function presets(): array {
		return [
			'fade'     => [ 'fade' ],
			'slide up' => [ 'slide-up' ],
			'scale'    => [ 'scale' ],
		];
	}

	/**
	 * @dataProvider presets
	 */
	public function test_the_chosen_preset_s_class_is_on_the_inner_box( string $preset ): void {
		$html = $this->render( [ 'animation' => $preset ] );

		$this->assertStringContainsString( 'class="wp-block-voyager-open-animated-section__inner is-animation-' . $preset . '"', $html );
		$this->assertSame( 1, substr_count( $html, 'is-animation-' ), 'one preset class, and no other' );
	}

	public function test_a_block_with_no_animation_set_fades(): void {
		$html = $this->render( [] );

		$this->assertStringContainsString( 'is-animation-fade', $html );
	}

	/**
	 * @return array<string, array{0: string}>
	 */
	public static function unknown(): array {
		return [
			'a preset the lab had' => [ 'fade-up' ],
			'a stray value'        => [ 'bounce' ],
			'empty'                => [ '' ],
		];
	}

	/**
	 * @dataProvider unknown
	 */
	public function test_an_unknown_animation_adds_no_preset_class_and_keeps_the_content( string $animation ): void {
		$html = $this->render( [ 'animation' => $animation ] );

		$this->assertStringNotContainsString( 'is-animation-', $html );
		$this->assertStringContainsString( self::INNER, $html );
	}

	/**
	 * @dataProvider presets
	 */
	public function test_the_inner_blocks_come_through_unchanged( string $preset ): void {
		$html = $this->render( [ 'animation' => $preset ] );

		$this->assertStringContainsString( self::INNER, $html );
		$this->assertStringStartsWith( '<div class="wp-block-voyager-open-animated-section">', $html );
		$this->assertStringEndsWith( self::INNER . '</div></div>', $html );
	}

	/**
	 * @dataProvider presets
	 */
	public function test_nothing_is_hidden_and_no_script_runs( string $preset ): void {
		$html = $this->render( [ 'animation' => $preset ] );

		$this->assertDoesNotMatchRegularExpression( '/style\s*=|hidden|opacity|<script|data-/i', $html, 'the server prints no inline style, no hidden attribute and no script' );
	}

	public function test_an_empty_section_still_prints_its_box(): void {
		$html = $this->render( [ 'animation' => 'scale' ], '' );

		$this->assertStringEndsWith( '"></div></div>', $html );
	}
}
