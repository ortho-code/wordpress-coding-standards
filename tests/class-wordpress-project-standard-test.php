<?php

declare( strict_types=1 );

namespace Tests\OrthoCode\WordPressCodingStandards;

use OrthoCode\StandardsSync\Authoring\Package;
use OrthoCode\StandardsSync\Core\Config\SyncConfig;
use OrthoCode\StandardsSync\Testing\SyncTester;
use OrthoCode\WordPressCodingStandards\WordPress_Project_Standard;
use PHPUnit\Framework\TestCase;

/**
 * Checks what the plugin and theme tier writes into a repository that has only a composer manifest.
 *
 * @covers \OrthoCode\WordPressCodingStandards\WordPress_Project_Standard
 * @covers \OrthoCode\WordPressCodingStandards\WordPress_Standard
 */
final class WordPress_Project_Standard_Test extends TestCase {
	/** @var array<string, string> */
	private array $result;

	protected function setUp(): void {
		$this->result = ( new SyncTester() )->sync(
			SyncConfig::create()->withRuleSet( new WordPress_Project_Standard( new Package( dirname( __DIR__ ), 'vendor/ortho-code/wordpress-coding-standards' ) ) ),
			array( './composer.json' => "{}\n" )
		);
	}

	public function test_references_only_the_shared_phpcs_ruleset(): void {
		$this->assertStringContainsString( '<rule ref="./vendor/ortho-code/wordpress-coding-standards/templates/phpcs/base/ruleset.xml"/>', $this->result['./phpcs.xml'] );
		$this->assertStringNotContainsString( 'WordPress_Package_Standard', $this->result['./phpcs.xml'] );
	}

	public function test_imports_the_wordpress_phpstan_settings_after_the_shared_ones(): void {
		$this->assertMatchesRegularExpression( '#- vendor/ortho-code/wordpress-coding-standards/templates/phpstan/base\.neon\s+- vendor/ortho-code/wordpress-coding-standards/templates/phpstan/wordpress\.neon#', $this->result['./phpstan.neon'] );
		$this->assertStringContainsString( '"szepeviktor/phpstan-wordpress": "^2.0"', $this->result['./composer.json'] );
	}

	public function test_registers_switches_on_and_configures_the_php_cs_fixer_rule_set(): void {
		$config = $this->result['./.php-cs-fixer.dist.php'];

		$this->assertStringContainsString( 'new \OrthoCode\WordPressCodingStandards\PhpCsFixer\WordPress_Rule_Set()', $config );
		$this->assertStringContainsString( "'@OrthoCode/WordPress' => true", $config );
		$this->assertStringContainsString( 'new \WeDevs\Fixer\SpaceInsideParenthesisFixer()', $config );
		$this->assertStringContainsString( '->setIndent("\t")', $config );
	}

	public function test_runs_editorconfig_cli_with_the_shipped_finder(): void {
		$this->assertStringContainsString( '"ec --finder-config vendor/ortho-code/wordpress-coding-standards/templates/ec-finder.php"', $this->result['./composer.json'] );
	}

	// A repository that commits its lock must not ignore it.
	public function test_leaves_the_lock_committed(): void {
		$this->assertStringNotContainsString( 'composer.lock', $this->result['./.gitignore'] );
	}
}
