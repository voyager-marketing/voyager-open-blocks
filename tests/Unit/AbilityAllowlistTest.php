<?php
/**
 * Every ability the pack registers keeps to the pack's own name, and the pack
 * keeps relying on the site's MCP Adapter.
 *
 * A name is checked as an allowlist. It is voyager-open-blocks/ followed by a
 * name core accepts. It starts with no prefix WordPress keeps (core's own, and
 * those of the canonical abilities package) and with no prefix Voyager's own
 * plugins register under. And it equals no ability WordPress registers in 6.9
 * or 7.2 or has in trunk, listed in tests/fixtures/core-ability-names.json.
 * The names come from the wp_register_ability() stub in tests/prompt-stubs.php,
 * which records each call, after every file in inc/abilities/ is loaded.
 *
 * The rest keeps the adapter the site's own: composer.json requires neither the
 * MCP Adapter nor wordpress/abilities, the plugin header requires no
 * mcp-adapter plugin, and every ability keeps meta.mcp.public true, the flag
 * the MCP Adapter reads to list an ability.
 *
 * Each check is also run on a planted fault, so each is shown to fail.
 *
 * @package VoyagerOpenBlocks
 */

declare(strict_types=1);

namespace VoyagerOpenBlocks\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;
use VoyagerOpenBlocks\Abilities;

require_once dirname( __DIR__ ) . '/prompt-stubs.php';
require_once dirname( __DIR__ ) . '/recipes-stubs.php';
require_once dirname( __DIR__, 2 ) . '/inc/patterns.php';
require_once dirname( __DIR__, 2 ) . '/inc/abilities.php';

final class AbilityAllowlistTest extends TestCase {

	/**
	 * The prefix every ability takes: the pack's category and a slash.
	 * Whether the public prefix keeps the word "voyager" is not settled, so a
	 * rename is this line.
	 */
	private const PREFIX = 'voyager-open-blocks/';

	/**
	 * The eleven abilities, after the prefix.
	 */
	private const ABILITIES = [ 'get-catalog', 'find-posts', 'get-post-blocks', 'insert', 'compose', 'configure', 'bind', 'undo', 'validate', 'audit', 'prompt' ];

	/**
	 * What core accepts after the namespace: WP_Abilities_Registry::register()
	 * refuses a name that does not match /^[a-z0-9-]+\/[a-z0-9-]+$/.
	 */
	private const NAME = '[a-z0-9-]+';

	/**
	 * Prefixes WordPress keeps: core's, and the canonical abilities package's
	 * experimental tier and package name.
	 */
	private const RESERVED = [ 'core/', 'core-experimental/', 'wordpress/' ];

	/**
	 * Prefixes Voyager's own plugins register under. None belongs in a public pack.
	 */
	private const INTERNAL = [ 'voyager-orbit/', 'voyager-content/', 'voyager-theme/', 'voyager-gsc/', 'voyager-pseo/', 'voyager-chat/', 'voyager-client/', 'voyager-blocks/' ];

	/**
	 * Composer packages that would bundle what the site provides: the MCP
	 * Adapter, and the canonical abilities package, whose registrar would add
	 * its experimental abilities to every site the pack is on.
	 */
	private const BUNDLED = [ 'wordpress/mcp-adapter', 'wordpress/abilities' ];

	/**
	 * The MCP Adapter's plugin slug, which the plugin header must not require.
	 */
	private const ADAPTER = 'mcp-adapter';

	private const BREAKS_PREFIX   = 'is not ' . self::PREFIX . ' followed by a name core accepts';
	private const BREAKS_RESERVED = 'starts with %s, which WordPress keeps';
	private const BREAKS_INTERNAL = 'starts with %s, an internal Voyager prefix';
	private const BREAKS_CORE     = 'is the name of an ability WordPress registers';

	private const ROOT = __DIR__ . '/../..';

	private const CORE_NAMES = __DIR__ . '/../fixtures/core-ability-names.json';

	/**
	 * Every file in inc/abilities/, so a file inc/abilities.php does not require is loaded too.
	 */
	private static function load(): void {
		$files = glob( self::ROOT . '/inc/abilities/*.php' ) ?: [];
		self::assertNotEmpty( $files, 'inc/abilities/ holds the abilities.' );

		foreach ( $files as $file ) {
			require_once $file;
		}
	}

	/**
	 * The files in inc/abilities/ that a source of inc/abilities.php requires,
	 * by name.
	 *
	 * @param string $source The PHP source of inc/abilities.php.
	 * @return array<int,string>
	 */
	private static function required_files( string $source ): array {
		preg_match_all( '#require_once\s+__DIR__\s*\.\s*\'/abilities/([a-z0-9-]+\.php)\'\s*;#', $source, $matches );
		$files = $matches[1];
		sort( $files );

		return $files;
	}

	/**
	 * The files in inc/abilities/ that a source does not require, by name.
	 *
	 * @param string $source The PHP source of inc/abilities.php.
	 * @return array<int,string>
	 */
	private static function unrequired_files( string $source ): array {
		$on_disk = array_map( 'basename', glob( self::ROOT . '/inc/abilities/*.php' ) ?: [] );
		sort( $on_disk );

		return array_values( array_diff( $on_disk, self::required_files( $source ) ) );
	}

	/**
	 * Empty stand-ins for the block type and pattern registries, which
	 * insert's registration reads to list the pack's blocks and patterns.
	 * Only from a test that runs in its own process: a class cannot be taken
	 * back, and one defined here would stand in for every test after it.
	 */
	private static function stand_in_registries(): void {
		foreach ( [ 'WP_Block_Type_Registry', 'WP_Block_Patterns_Registry' ] as $class ) {
			if ( class_exists( $class ) ) {
				continue;
			}

			$registry = new class() {
				public static function get_instance(): static {
					return new static();
				}

				/**
				 * Nothing is registered.
				 *
				 * @return array<mixed>
				 */
				public function get_all_registered(): array {
					return [];
				}
			};
			class_alias( $registry::class, $class );
		}
	}

	/**
	 * What one call registers, name => arguments, through the recording stub.
	 * Only from a test that runs in its own process (stand_in_registries()).
	 *
	 * @param callable $register A function that registers abilities.
	 * @return array<string, array<mixed>>
	 */
	private static function record( callable $register ): array {
		self::load();
		self::stand_in_registries();
		$GLOBALS['voyager_test_abilities'] = [];

		$register();

		$recorded = $GLOBALS['voyager_test_abilities'];
		$out      = [];
		foreach ( is_array( $recorded ) ? $recorded : [] as $name => $args ) {
			$out[ (string) $name ] = is_array( $args ) ? $args : [];
		}

		return $out;
	}

	/**
	 * Every ability the pack registers, as WordPress gets them on
	 * wp_abilities_api_init, where register() is hooked.
	 *
	 * @return array<string, array<mixed>>
	 */
	private static function registered(): array {
		return self::record( Abilities\register( ... ) );
	}

	/**
	 * Every register_*() function in the abilities' namespace but
	 * register_category(), whether register() calls it or not. Lowercase, as
	 * PHP lists them. Each is called with no arguments, so in inc/abilities/
	 * the name is kept for a function that registers abilities and takes none.
	 *
	 * @return list<string>
	 */
	private static function register_functions(): array {
		self::load();
		$prefix = strtolower( 'VoyagerOpenBlocks\Abilities\register_' );
		$out    = [];

		foreach ( get_defined_functions()['user'] as $function ) {
			if ( str_starts_with( $function, $prefix ) && $prefix . 'category' !== $function ) {
				$out[] = $function;
			}
		}
		sort( $out );

		return $out;
	}

	/**
	 * The fixture's names by release, each checked to be a name core accepts.
	 *
	 * @return array<string, list<string>>
	 */
	private static function core_names_by_release(): array {
		$json = json_decode( (string) file_get_contents( self::CORE_NAMES ), true, 512, JSON_THROW_ON_ERROR );
		self::assertIsArray( $json );
		self::assertIsArray( $json['names'] ?? null, 'tests/fixtures/core-ability-names.json keeps its lists under "names".' );

		$out = [];
		foreach ( $json['names'] as $release => $names ) {
			self::assertIsArray( $names );
			self::assertNotEmpty( $names, sprintf( 'The %s list is empty.', $release ) );

			foreach ( $names as $name ) {
				self::assertIsString( $name );
				self::assertMatchesRegularExpression( '#^' . self::NAME . '/' . self::NAME . '$#', $name );
				$out[ (string) $release ][] = $name;
			}
		}

		return $out;
	}

	/**
	 * Every name in the fixture.
	 *
	 * @return list<string>
	 */
	private static function core_names(): array {
		return array_merge( ...array_values( self::core_names_by_release() ) );
	}

	/**
	 * Each rule a name breaks, as a reason. [] when it keeps to all of them.
	 *
	 * @param string       $name Ability name.
	 * @param list<string> $core Names WordPress registers.
	 * @return list<string>
	 */
	private static function breaks( string $name, array $core ): array {
		$out = [];

		if ( 1 !== preg_match( '#^' . preg_quote( self::PREFIX, '#' ) . self::NAME . '$#', $name ) ) {
			$out[] = self::BREAKS_PREFIX;
		}
		foreach ( self::RESERVED as $prefix ) {
			if ( str_starts_with( $name, $prefix ) ) {
				$out[] = sprintf( self::BREAKS_RESERVED, $prefix );
			}
		}
		foreach ( self::INTERNAL as $prefix ) {
			if ( str_starts_with( $name, $prefix ) ) {
				$out[] = sprintf( self::BREAKS_INTERNAL, $prefix );
			}
		}
		if ( in_array( $name, $core, true ) ) {
			$out[] = self::BREAKS_CORE;
		}

		return $out;
	}

	/**
	 * The abilities whose category is not the pack's, name => category.
	 *
	 * @param array<string, array<mixed>> $abilities Name => arguments.
	 * @return array<string, mixed>
	 */
	private static function outside_category( array $abilities ): array {
		$out = [];

		foreach ( $abilities as $name => $args ) {
			$category = $args['category'] ?? null;
			if ( rtrim( self::PREFIX, '/' ) !== $category ) {
				$out[ $name ] = $category;
			}
		}

		return $out;
	}

	/**
	 * The abilities whose meta.mcp.public is not true.
	 *
	 * @param array<string, array<mixed>> $abilities Name => arguments.
	 * @return list<string>
	 */
	private static function not_public( array $abilities ): array {
		$out = [];

		foreach ( $abilities as $name => $args ) {
			$meta = is_array( $args['meta'] ?? null ) ? $args['meta'] : [];
			$mcp  = is_array( $meta['mcp'] ?? null ) ? $meta['mcp'] : [];
			if ( true !== ( $mcp['public'] ?? null ) ) {
				$out[] = $name;
			}
		}

		return $out;
	}

	/**
	 * The packages from BUNDLED a composer.json requires, as "<key>: <package>".
	 *
	 * @param array<mixed> $composer Decoded composer.json.
	 * @return list<string>
	 */
	private static function bundled( array $composer ): array {
		$out = [];

		foreach ( [ 'require', 'require-dev' ] as $key ) {
			$packages = is_array( $composer[ $key ] ?? null ) ? $composer[ $key ] : [];
			foreach ( array_keys( $packages ) as $package ) {
				if ( in_array( strtolower( (string) $package ), self::BUNDLED, true ) ) {
					$out[] = $key . ': ' . $package;
				}
			}
		}

		return $out;
	}

	/**
	 * A plugin header's value, read as core reads it. get_file_data() in
	 * wp-includes/functions.php takes the first 8 KB, turns \r into \n,
	 * matches the field at the start of a line and cuts a trailing comment
	 * close (_cleanup_header_comment()). '' when the field is absent.
	 *
	 * @param string $file_data The plugin file.
	 * @param string $field     Header field, such as Plugin Name.
	 */
	private static function header( string $file_data, string $field ): string {
		$file_data = str_replace( "\r", "\n", substr( $file_data, 0, 8 * 1024 ) );

		if ( 1 !== preg_match( '/^(?:[ \t]*<\?(?:php)?)?[ \t\/*#@]*' . preg_quote( $field, '/' ) . ':(.*)$/mi', $file_data, $match ) ) {
			return '';
		}

		return trim( (string) preg_replace( '/\s*(?:\*\/|\?>).*/', '', $match[1] ) );
	}

	/**
	 * The slugs a Requires Plugins header names, split at commas and trimmed
	 * as WP_Plugin_Dependencies::sanitize_dependency_slugs() splits them.
	 *
	 * @param string $file_data The plugin file.
	 * @return list<string>
	 */
	private static function required_plugins( string $file_data ): array {
		$slugs = array_map( 'trim', explode( ',', self::header( $file_data, 'Requires Plugins' ) ) );

		return array_values( array_filter( $slugs, static fn ( string $slug ): bool => '' !== $slug ) );
	}

	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_the_pack_registers_its_eleven_abilities_and_no_other(): void {
		$expected = array_map( static fn ( string $ability ): string => self::PREFIX . $ability, self::ABILITIES );
		$names    = array_keys( self::registered() );
		sort( $expected );
		sort( $names );

		$this->assertCount( 11, $expected );
		$this->assertSame( $expected, $names, 'A new ability is added to ABILITIES once its name keeps to the rules below.' );
	}

	public function test_inc_abilities_requires_every_file_in_inc_abilities_dir(): void {
		$source = file_get_contents( self::ROOT . '/inc/abilities.php' );
		$this->assertIsString( $source );
		$this->assertNotEmpty( self::required_files( $source ), 'Found the require_once lines.' );

		$this->assertSame( [], self::unrequired_files( $source ), 'inc/abilities.php does not require these files in inc/abilities/. load() globs the directory, so the test would pass while register() called a function that was never loaded.' );
	}

	public function test_the_require_check_finds_a_planted_gap(): void {
		$source  = file_get_contents( self::ROOT . '/inc/abilities.php' );
		$this->assertIsString( $source );
		$planted = str_replace( "require_once __DIR__ . '/abilities/find-posts.php';", '', $source, $count );

		$this->assertSame( 1, $count, 'The plant removes one require_once.' );
		$this->assertSame( [ 'find-posts.php' ], self::unrequired_files( $planted ) );
	}

	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_register_calls_every_register_function_in_inc_abilities(): void {
		$functions = self::register_functions();
		$this->assertGreaterThanOrEqual( count( self::ABILITIES ), count( $functions ), 'Found the register functions.' );

		$found = [];
		foreach ( $functions as $function ) {
			$this->assertTrue( is_callable( $function ), $function );
			$found += self::record( $function );
		}

		$from_register = array_keys( self::registered() );
		$found         = array_keys( $found );
		sort( $from_register );
		sort( $found );

		$this->assertSame( $found, $from_register, 'Each register_*() function in inc/abilities/ registers abilities, takes no arguments and is called from register() in shared.php. A helper that does something else takes another name.' );
	}

	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_every_name_keeps_to_the_allowlist(): void {
		$core   = self::core_names();
		$names  = array_keys( self::registered() );
		$broken = [];

		foreach ( $names as $name ) {
			$reasons = self::breaks( $name, $core );
			if ( [] !== $reasons ) {
				$broken[ $name ] = $reasons;
			}
		}

		$this->assertCount( count( self::ABILITIES ), $names );
		$this->assertSame( [], $broken );
	}

	/**
	 * Names that break the rules, each with every reason it breaks them, and the pack's own name, which breaks none.
	 *
	 * @return array<string, array{string, list<string>}>
	 */
	public static function planted(): array {
		$out = [
			'the pack\'s own name'                    => [ self::PREFIX . 'find-posts', [] ],
			'a core ability\'s name'                  => [ 'core/content-query', [ self::BREAKS_PREFIX, sprintf( self::BREAKS_RESERVED, 'core/' ), self::BREAKS_CORE ] ],
			'a core name under no reserved prefix'    => [ 'ipsum/get-design-guide', [ self::BREAKS_PREFIX, self::BREAKS_CORE ] ],
			'a namespace that starts with the pack\'s' => [ 'voyager-open-blocks-pro/find-posts', [ self::BREAKS_PREFIX ] ],
			'the prefix with no name'                 => [ self::PREFIX, [ self::BREAKS_PREFIX ] ],
			'a second slash'                          => [ self::PREFIX . 'find/posts', [ self::BREAKS_PREFIX ] ],
			'capitals, which core refuses'            => [ self::PREFIX . 'Find-Posts', [ self::BREAKS_PREFIX ] ],
		];

		foreach ( self::RESERVED as $prefix ) {
			$out[ $prefix . 'find-posts' ] = [ $prefix . 'find-posts', [ self::BREAKS_PREFIX, sprintf( self::BREAKS_RESERVED, $prefix ) ] ];
		}
		foreach ( self::INTERNAL as $prefix ) {
			$out[ $prefix . 'find-posts' ] = [ $prefix . 'find-posts', [ self::BREAKS_PREFIX, sprintf( self::BREAKS_INTERNAL, $prefix ) ] ];
		}

		return $out;
	}

	/**
	 * @param string       $name    A planted name.
	 * @param list<string> $reasons Every rule it breaks.
	 */
	#[DataProvider( 'planted' )]
	public function test_a_planted_name_breaks_each_rule_it_should( string $name, array $reasons ): void {
		$this->assertSame( $reasons, self::breaks( $name, self::core_names() ) );
	}

	public function test_the_core_names_cover_6_9_7_2_and_trunk(): void {
		$names = self::core_names_by_release();

		$this->assertSame( [ '6.9', '7.2', 'trunk' ], array_keys( $names ) );
		$this->assertContains( 'core/get-site-info', $names['6.9'] );
		$this->assertContains( 'core/content-query', $names['7.2'] );
		$this->assertContains( 'core/content-delete', $names['trunk'] );
	}

	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_every_ability_is_in_the_packs_category(): void {
		$this->assertSame( [], self::outside_category( self::registered() ) );
	}

	public function test_the_category_check_finds_a_planted_one(): void {
		$this->assertSame(
			[
				'b' => 'voyager-orbit',
				'c' => null,
			],
			self::outside_category(
				[
					'a' => [ 'category' => rtrim( self::PREFIX, '/' ) ],
					'b' => [ 'category' => 'voyager-orbit' ],
					'c' => [],
				]
			)
		);
	}

	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_every_ability_keeps_meta_mcp_public_true(): void {
		$this->assertSame( [], self::not_public( self::registered() ), 'The pack relies on the site\'s MCP Adapter to list its abilities, and the adapter reads meta.mcp.public to list one.' );
	}

	public function test_the_mcp_public_check_finds_a_planted_one(): void {
		$this->assertSame(
			[ 'b', 'c', 'd' ],
			self::not_public(
				[
					'a' => [ 'meta' => [ 'mcp' => [ 'public' => true ] ] ],
					'b' => [ 'meta' => [ 'mcp' => [ 'public' => 'true' ] ] ],
					'c' => [ 'meta' => [ 'public' => true ] ],
					'd' => [],
				]
			)
		);
	}

	public function test_composer_json_requires_neither_the_adapter_nor_the_abilities_package(): void {
		$composer = json_decode( (string) file_get_contents( self::ROOT . '/composer.json' ), true, 512, JSON_THROW_ON_ERROR );

		$this->assertIsArray( $composer );
		$this->assertArrayHasKey( 'require', $composer );
		$this->assertSame( [], self::bundled( $composer ) );
	}

	public function test_the_composer_check_finds_a_planted_package(): void {
		$this->assertSame(
			[ 'require: wordpress/mcp-adapter', 'require-dev: wordpress/abilities' ],
			self::bundled(
				[
					'require'     => [
						'php'                   => '>=8.1',
						'wordpress/mcp-adapter' => '^0.7',
					],
					'require-dev' => [ 'wordpress/abilities' => '^0.2' ],
				]
			)
		);
	}

	public function test_the_plugin_header_requires_no_mcp_adapter(): void {
		$plugin = (string) file_get_contents( self::ROOT . '/voyager-open-blocks.php' );

		// The reader reads this file's header at all.
		$this->assertSame( 'Voyager Open Blocks', self::header( $plugin, 'Plugin Name' ) );
		$this->assertNotContains( self::ADAPTER, self::required_plugins( $plugin ) );
	}

	public function test_the_header_check_finds_a_planted_requirement(): void {
		$this->assertSame( [ 'woocommerce', self::ADAPTER ], self::required_plugins( "<?php\n/**\n * Plugin Name: Planted\n * Requires Plugins: woocommerce, mcp-adapter\n */\n" ) );
		$this->assertSame( [ self::ADAPTER ], self::required_plugins( "<?php\r\n/**\r\n * Plugin Name: Planted\r\n * Requires Plugins:  mcp-adapter */\r\n" ) );
	}
}
