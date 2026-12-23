<?php

declare( strict_types=1 );

namespace Tests\OrthoCode\WordPressCodingStandards;

use OrthoCode\StandardsSync\Authoring\Package;
use OrthoCode\StandardsSync\Core\Config\SyncConfig;
use OrthoCode\StandardsSync\Testing\SyncTester;
use OrthoCode\WordPressCodingStandards\WordPress_Package_Standard;
use PHPUnit\Framework\TestCase;

/**
 * Checks what the library tier writes into a repository that has only a composer manifest.
 *
 * @covers \OrthoCode\WordPressCodingStandards\WordPress_Package_Standard
 * @covers \OrthoCode\WordPressCodingStandards\WordPress_Standard
 */
final class WordPress_Package_Standard_Test extends TestCase {
	/** @var array<string, string> */
	private array $result;

	protected function setUp(): void {
		$this->result = ( new SyncTester() )->sync(
			SyncConfig::create()->withRuleSet( new WordPress_Package_Standard( new Package( dirname( __DIR__ ), 'vendor/ortho-code/wordpress-coding-standards' ) ) ),
			array( './composer.json' => "{}\n" )
		);
	}

	// phpcs applies rule properties in document order, so the library's exclusions have to follow the shared rules.
	public function test_references_the_library_ruleset_after_the_shared_one(): void {
		$this->assertMatchesRegularExpression( '#phpcs/base/ruleset\.xml"/>\s+<rule ref="\./vendor/ortho-code/wordpress-coding-standards/templates/phpcs/package/ruleset\.xml"/>#', $this->result['./phpcs.xml'] );
	}

	public function test_runs_the_tests_and_ignores_the_lock(): void {
		$this->assertStringContainsString( '"app-tests": [', $this->result['./composer.json'] );
		$this->assertStringContainsString( '/composer.lock', $this->result['./.gitignore'] );
	}

	// A library runs outside WordPress, so nothing teaches PHPStan WordPress's functions.
	public function test_leaves_out_the_wordpress_phpstan_extension(): void {
		$this->assertStringNotContainsString( 'WordPress.neon', $this->result['./phpstan.neon'] );
		$this->assertStringNotContainsString( 'phpstan-wordpress', $this->result['./composer.json'] );
	}
}
