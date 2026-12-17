<?php
/**
 * Every ability refuses a user who may not edit the post it reads or changes.
 *
 * SECURITY.md puts "an ability that reads or changes a post without the
 * edit_post capability for it" in scope. This test calls the permission
 * callback of every ability the pack registers, as WordPress gets it on
 * wp_abilities_api_init, for four users and a set of inputs, and compares
 * each answer with the rule the ability keeps in RULES. The fourth user,
 * admin, holds every capability for every ID, so only a callback's own check
 * can refuse a post_id that is missing, 0 or negative.
 *
 * The abilities are read from inc/abilities/*.php twice: by loading every
 * file and calling every register_*() function in the abilities' namespace,
 * through the recording wp_register_ability() stub in tests/prompt-stubs.php,
 * and by reading the names each file passes to wp_register_ability(). An
 * ability with no row in RULES fails the test, so the next one cannot skip it.
 *
 * current_user_can() is the stub in tests/wp-stubs.php, which reads
 * $GLOBALS['voyager_test_caps'].
 *
 * Each check is also run on a planted fault, so each is shown to fail.
 *
 * @package VoyagerOpenBlocks
 */

declare(strict_types=1);

namespace VoyagerOpenBlocks\Tests\Unit;

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;
use VoyagerOpenBlocks\Abilities;
use VoyagerOpenBlocks\Cast;

require_once dirname( __DIR__ ) . '/prompt-stubs.php';
require_once dirname( __DIR__ ) . '/recipes-stubs.php';
require_once dirname( __DIR__, 2 ) . '/inc/patterns.php';
require_once dirname( __DIR__, 2 ) . '/inc/abilities.php';

final class AbilityPermissionsTest extends TestCase {

	private const PREFIX = 'voyager-open-blocks/';

	private const ROOT = __DIR__ . '/../..';

	/**
	 * The post an input names.
	 */
	private const POST = 42;

	/**
	 * Another post, which only some users may edit.
	 */
	private const OTHER = 7;

	/**
	 * The users, by the capabilities current_user_can() grants them.
	 *
	 * - none:   no capabilities.
	 * - author: edit_posts, and edit_post for another post, not for POST.
	 * - owner:  edit_posts, and edit_post for POST.
	 * - admin:  every capability for every ID, edit_pages included. Only a
	 *           callback's own check can refuse this user, which is what the
	 *           post_id 0 and negative post_id inputs test.
	 */
	private const USERS = [
		'none'   => [],
		'author' => [
			'edit_posts' => true,
			'edit_post'  => [ self::OTHER ],
		],
		'owner'  => [
			'edit_posts' => true,
			'edit_post'  => [ self::POST ],
		],
		'admin'  => [
			'edit_posts' => true,
			'edit_pages' => true,
			'edit_post'  => true,
		],
	];

	/**
	 * The inputs each permission callback is given. null is no input at all:
	 * the callback is called with no argument.
	 */
	private const INPUTS = [
		'post_id of the post'              => [ 'post_id' => self::POST ],
		'post_id of the post, as a string' => [ 'post_id' => '42' ],
		'post_id of another post'          => [ 'post_id' => self::OTHER ],
		'no input'                         => null,
		'no post_id'                       => [],
		'post_id null'                     => [ 'post_id' => null ],
		'post_id 0'                        => [ 'post_id' => 0 ],
		'a negative post_id'               => [ 'post_id' => -self::POST ],
	];

	/**
	 * The edit_post rule (can_edit_post): edit_post for the post named by
	 * post_id. No post_id, or one that is not a positive ID, is refused.
	 * Input => the users allowed.
	 */
	private const EDIT_POST = [
		'post_id of the post'              => [ 'owner', 'admin' ],
		'post_id of the post, as a string' => [ 'owner', 'admin' ],
		'post_id of another post'          => [ 'author', 'admin' ],
		'no input'                         => [],
		'no post_id'                       => [],
		'post_id null'                     => [],
		'post_id 0'                        => [],
		'a negative post_id'               => [],
	];

	/**
	 * The edit_posts rule: edit_posts, whatever the input names.
	 */
	private const EDIT_POSTS = [
		'post_id of the post'              => [ 'author', 'owner', 'admin' ],
		'post_id of the post, as a string' => [ 'author', 'owner', 'admin' ],
		'post_id of another post'          => [ 'author', 'owner', 'admin' ],
		'no input'                         => [ 'author', 'owner', 'admin' ],
		'no post_id'                       => [ 'author', 'owner', 'admin' ],
		'post_id null'                     => [ 'author', 'owner', 'admin' ],
		'post_id 0'                        => [ 'author', 'owner', 'admin' ],
		'a negative post_id'               => [ 'author', 'owner', 'admin' ],
	];

	/**
	 * compose (can_compose): the edit_post rule when post_id is set, which
	 * replaces that draft. Without one it creates a draft page, which needs
	 * edit_pages.
	 */
	private const EDIT_POST_ELSE_EDIT_PAGES = [
		'post_id of the post'              => [ 'owner', 'admin' ],
		'post_id of the post, as a string' => [ 'owner', 'admin' ],
		'post_id of another post'          => [ 'author', 'admin' ],
		'no input'                         => [ 'admin' ],
		'no post_id'                       => [ 'admin' ],
		'post_id null'                     => [ 'admin' ],
		'post_id 0'                        => [],
		'a negative post_id'               => [],
	];

	/**
	 * validate (can_validate): the edit_post rule when post_id is set, which
	 * checks that saved post. Without one it checks the markup it is given,
	 * which needs edit_posts.
	 */
	private const EDIT_POST_ELSE_EDIT_POSTS = [
		'post_id of the post'              => [ 'owner', 'admin' ],
		'post_id of the post, as a string' => [ 'owner', 'admin' ],
		'post_id of another post'          => [ 'author', 'admin' ],
		'no input'                         => [ 'author', 'owner', 'admin' ],
		'no post_id'                       => [ 'author', 'owner', 'admin' ],
		'post_id null'                     => [ 'author', 'owner', 'admin' ],
		'post_id 0'                        => [],
		'a negative post_id'               => [],
	];

	/**
	 * Each rule by name.
	 */
	private const RULE_TABLES = [
		'edit_post'                  => self::EDIT_POST,
		'edit_posts'                 => self::EDIT_POSTS,
		'edit_post, else edit_pages' => self::EDIT_POST_ELSE_EDIT_PAGES,
		'edit_post, else edit_posts' => self::EDIT_POST_ELSE_EDIT_POSTS,
	];

	/**
	 * One row per ability, after the prefix: the rule its permission callback keeps.
	 * A new ability gets a row here, or this test fails.
	 */
	private const RULES = [
		'get-catalog'     => 'edit_posts',
		'find-posts'      => 'edit_posts',
		'get-post-blocks' => 'edit_post',
		'insert'          => 'edit_post',
		'compose'         => 'edit_post, else edit_pages',
		'configure'       => 'edit_post',
		'bind'            => 'edit_post',
		'undo'            => 'edit_post',
		'validate'        => 'edit_post, else edit_posts',
		'audit'           => 'edit_post',
		'prompt'          => 'edit_posts',
	];

	/**
	 * Every file in inc/abilities/, so a file inc/abilities.php does not require is loaded too.
	 *
	 * @return list<string>
	 */
	private static function files(): array {
		$files = glob( self::ROOT . '/inc/abilities/*.php' ) ?: [];
		self::assertNotEmpty( $files, 'inc/abilities/ holds the abilities.' );

		return $files;
	}

	/**
	 * The names the files in inc/abilities/ pass to wp_register_ability(), read from their source.
	 *
	 * @return list<string>
	 */
	private static function names_in_source(): array {
		$out = [];

		foreach ( self::files() as $file ) {
			preg_match_all( '#\bwp_register_ability\(\s*(?:CATEGORY\s*\.\s*\'/|\'voyager-open-blocks/)([a-z0-9-]+)\'#', (string) file_get_contents( $file ), $matches );
			foreach ( $matches[1] as $name ) {
				$out[] = self::PREFIX . $name;
			}
		}
		sort( $out );

		return $out;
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
	 * Every ability the files in inc/abilities/ register, name => permission
	 * callback. Calls every register_*() function in the abilities' namespace
	 * but register_category(), whether register() calls it or not. Only from
	 * a test that runs in its own process (stand_in_registries()).
	 *
	 * @return array<string, mixed>
	 */
	private static function registered(): array {
		foreach ( self::files() as $file ) {
			require_once $file;
		}
		self::stand_in_registries();
		$GLOBALS['voyager_test_abilities'] = [];

		$prefix = strtolower( 'VoyagerOpenBlocks\Abilities\register_' );
		foreach ( get_defined_functions()['user'] as $function ) {
			if ( str_starts_with( $function, $prefix ) && $prefix . 'category' !== $function && is_callable( $function ) ) {
				$function();
			}
		}

		$recorded = $GLOBALS['voyager_test_abilities'];
		$out      = [];
		foreach ( is_array( $recorded ) ? $recorded : [] as $name => $args ) {
			$out[ (string) $name ] = is_array( $args ) ? ( $args['permission_callback'] ?? null ) : null;
		}
		ksort( $out );

		return $out;
	}

	/**
	 * Every answer that differs from the ability's rule, and every ability
	 * with no row or row with no ability, as one line each. [] when every
	 * callback keeps its rule.
	 *
	 * @param array<string, mixed> $callbacks Ability name => its permission callback.
	 * @return list<string>
	 */
	private static function mismatches( array $callbacks ): array {
		$out = [];

		foreach ( $callbacks as $name => $callback ) {
			$short = str_starts_with( $name, self::PREFIX ) ? substr( $name, strlen( self::PREFIX ) ) : $name;
			$rule  = self::RULES[ $short ] ?? null;

			if ( null === $rule ) {
				$out[] = sprintf( '%s: no row in RULES. Add one naming the rule its permission callback keeps.', $name );
				continue;
			}

			if ( ! is_callable( $callback ) ) {
				$out[] = sprintf( '%s: its permission_callback is not callable.', $name );
				continue;
			}

			foreach ( self::INPUTS as $case => $input ) {
				foreach ( self::USERS as $user => $caps ) {
					$GLOBALS['voyager_test_caps'] = $caps;

					$allowed  = true === ( null === $input ? $callback() : $callback( $input ) );
					$expected = in_array( $user, self::RULE_TABLES[ $rule ][ $case ], true );

					if ( $allowed !== $expected ) {
						$out[] = sprintf( '%s (%s rule): %s, %s: %s, expected %s.', $name, $rule, $user, $case, $allowed ? 'allowed' : 'refused', $expected ? 'allowed' : 'refused' );
					}
				}
			}
		}

		unset( $GLOBALS['voyager_test_caps'] );

		foreach ( array_keys( self::RULES ) as $short ) {
			if ( ! array_key_exists( self::PREFIX . $short, $callbacks ) ) {
				$out[] = sprintf( '%s: a row in RULES, but no such ability is registered.', self::PREFIX . $short );
			}
		}

		return $out;
	}

	/**
	 * The ability names the lines from mismatches() are about, each once.
	 *
	 * @param list<string> $lines Lines from mismatches().
	 * @return list<string>
	 */
	private static function named( array $lines ): array {
		$out = [];

		foreach ( $lines as $line ) {
			$out[] = (string) preg_replace( '/[ :].*$/s', '', $line );
		}

		return array_values( array_unique( $out ) );
	}

	public function test_every_rule_table_answers_every_input_for_known_users(): void {
		foreach ( self::RULE_TABLES as $rule => $table ) {
			$this->assertSame( array_keys( self::INPUTS ), array_keys( $table ), sprintf( 'The %s rule answers every input, in INPUTS order.', $rule ) );

			foreach ( $table as $case => $users ) {
				$this->assertSame( [], array_values( array_diff( $users, array_keys( self::USERS ) ) ), sprintf( 'The %s rule names only users in USERS for %s.', $rule, $case ) );
			}
		}

		$this->assertSame( [], array_values( array_diff( self::RULES, array_keys( self::RULE_TABLES ) ) ), 'Every row in RULES names a rule in RULE_TABLES.' );
	}

	public function test_post_scoped_rules_refuse_a_missing_or_non_positive_post_id_for_every_user(): void {
		foreach ( [ 'edit_post', 'edit_post, else edit_pages', 'edit_post, else edit_posts' ] as $rule ) {
			foreach ( [ 'post_id 0', 'a negative post_id' ] as $case ) {
				$this->assertSame( [], self::RULE_TABLES[ $rule ][ $case ], sprintf( 'The %s rule refuses %s.', $rule, $case ) );
			}
			$this->assertSame( [ 'owner', 'admin' ], self::RULE_TABLES[ $rule ]['post_id of the post'], sprintf( 'Under the %s rule, only a user who may edit the post is allowed it.', $rule ) );
		}

		foreach ( [ 'no input', 'no post_id', 'post_id null' ] as $case ) {
			$this->assertSame( [], self::EDIT_POST[ $case ], sprintf( 'The edit_post rule refuses %s.', $case ) );
		}
	}

	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_every_ability_keeps_its_permission_rule(): void {
		$callbacks = self::registered();

		$this->assertNotEmpty( $callbacks, 'Found the abilities.' );
		$this->assertSame( self::names_in_source(), array_keys( $callbacks ), 'Every ability a file in inc/abilities/ names in wp_register_ability() is registered, and no other.' );
		$this->assertSame( [], self::mismatches( $callbacks ) );
	}

	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_each_planted_fault_is_found_and_names_its_ability(): void {
		$callbacks = self::registered();
		$this->assertSame( [], self::mismatches( $callbacks ), 'The real callbacks keep their rules, so any line below comes from the plant.' );

		$plants = [
			// A post-scoped ability that allows everyone.
			'insert allows everyone'                => [ 'voyager-open-blocks/insert', static fn (): bool => true ],
			// An edit_posts ability that allows everyone.
			'find-posts allows everyone'            => [ 'voyager-open-blocks/find-posts', static fn (): bool => true ],
			// A post-scoped ability that checks edit_posts and not the post.
			'bind checks edit_posts only'           => [ 'voyager-open-blocks/bind', static fn (): bool => current_user_can( 'edit_posts' ) ],
			// can_edit_post without its post_id > 0 check: only the admin user, who may edit any ID, shows it.
			'audit drops the post_id > 0 check'     => [
				'voyager-open-blocks/audit',
				static fn ( mixed $input = null ): bool => current_user_can( 'edit_post', Cast\to_int( is_array( $input ) ? ( $input['post_id'] ?? 0 ) : 0 ) ),
			],
			// compose creating a draft with edit_posts in place of edit_pages.
			'compose creates with edit_posts'       => [
				'voyager-open-blocks/compose',
				static fn ( mixed $input = null ): bool => is_array( $input ) && isset( $input['post_id'] ) ? Abilities\can_edit_post( $input ) : current_user_can( 'edit_posts' ),
			],
			// validate checking a saved post with edit_posts alone.
			'validate checks a post with edit_posts' => [ 'voyager-open-blocks/validate', static fn (): bool => current_user_can( 'edit_posts' ) ],
			// A new ability with no row.
			'a new ability with no row'             => [ 'voyager-open-blocks/new-ability', Abilities\can_edit_post( ... ) ],
		];

		foreach ( $plants as $plant => [ $name, $callback ] ) {
			$planted          = $callbacks;
			$planted[ $name ] = $callback;

			$this->assertSame( [ $name ], self::named( self::mismatches( $planted ) ), sprintf( 'The plant "%s" is found, and only %s is named.', $plant, $name ) );
		}

		$planted = $callbacks;
		unset( $planted['voyager-open-blocks/undo'] );
		$this->assertSame( [ 'voyager-open-blocks/undo: a row in RULES, but no such ability is registered.' ], self::mismatches( $planted ), 'A row with no ability is found.' );
	}

	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_the_source_check_finds_a_name_it_did_not_register(): void {
		$names = self::names_in_source();
		$this->assertContains( 'voyager-open-blocks/insert', $names, 'The source scan finds the names.' );

		$callbacks = self::registered();
		unset( $callbacks['voyager-open-blocks/insert'] );
		$this->assertNotSame( $names, array_keys( $callbacks ), 'The comparison test_every_ability_keeps_its_permission_rule makes fails when a named ability is not registered.' );
		$this->assertSame( [ 'voyager-open-blocks/insert' ], array_values( array_diff( $names, array_keys( $callbacks ) ) ), 'An ability named in source but missing from the registered set is found.' );
	}
}
