<?php

declare( strict_types=1 );

namespace OrthoCode\WordPressCodingStandards;

use OrthoCode\StandardsSync\Authoring\Package;
use OrthoCode\StandardsSync\Authoring\Standard;
use OrthoCode\StandardsSync\Core\Rule\FileTarget;
use OrthoCode\StandardsSync\Rules\Composer\ConfigSetting\ComposerConfigSetting;
use OrthoCode\StandardsSync\Rules\Composer\Requirement\ComposerRequirement;
use OrthoCode\StandardsSync\Rules\Composer\Requirement\RequirementType;
use OrthoCode\StandardsSync\Rules\Composer\Requirement\VersionConstraint;
use OrthoCode\StandardsSync\Rules\Composer\Script\ComposerScript;
use OrthoCode\StandardsSync\Rules\General\ManagedBlock\Label;
use OrthoCode\StandardsSync\Rules\General\ManagedBlock\ManagedBlock;
use OrthoCode\StandardsSync\Rules\PhpCs\IncludedRuleset\PhpCsIncludedRuleset;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\CustomFixer\PhpCsFixerCustomFixer;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\CustomRuleSet\PhpCsFixerCustomRuleSet;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\EnabledRuleSet\PhpCsFixerEnabledRuleSet;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\PinnedSettings\PhpCsFixerPinnedSettings;
use OrthoCode\StandardsSync\Rules\PhpStan\IncludedRuleset\PhpStanIncludedRuleset;
use OrthoCode\StandardsSync\Rules\PhpStan\MinLevel\PhpStanLevel;
use OrthoCode\StandardsSync\Rules\PhpStan\MinLevel\PhpStanMinLevel;
use OrthoCode\WordPressCodingStandards\PhpCsFixer\WordPress_Rule_Set;
use Override;

/**
 * What every repository in WordPress style shares, plugin, theme and library alike.
 * A consumer declares WordPress_Project_Standard or WordPress_Package_Standard, which include this one; declared on its own it leaves out what each kind of repository needs.
 */
final class WordPress_Standard extends Standard {
	private const LABEL = 'ortho-code-wordpress';

	#[Override]
	protected function enforce( Package $package ): void {
		$this->enforce_editor_config( $package );
		$this->enforce_php_cs_fixer();
		$this->enforce_code_sniffer( $package );
		$this->enforce_php_stan( $package );
		$this->enforce_toolchain();
	}

	/** The shared editor settings, and the tool that makes them enforced rather than advisory. */
	private function enforce_editor_config( Package $package ): void {
		$this->addRule(
			new ManagedBlock(
				target: FileTarget::fromString( '.editorconfig' ),
				label: Label::fromString( self::LABEL ),
				content: $package->read( '.editorconfig' ),
			)
		);
		$this->addRule( new ComposerRequirement( package: 'armin/editorconfig-cli', constraint: VersionConstraint::fromString( '^2.1' ) ) );
		$finder = $package->path( 'ec-finder.php' );
		$this->addRule( new ComposerScript( name: 'app-ec', commands: array( 'ec --finder-config ' . $finder ) ) );
		$this->addRule( new ComposerScript( name: 'app-ec-fix', commands: array( 'ec --finder-config ' . $finder . ' --fix' ) ) );
	}

	/** The shared rule set, the custom fixer its rules name, and the settings a rule set cannot carry. */
	private function enforce_php_cs_fixer(): void {
		$this->addRule( new PhpCsFixerCustomRuleSet( definition: WordPress_Rule_Set::class ) );
		// The name is written out, not read from the class: loading the class needs php-cs-fixer, which a first sync has not installed yet.
		$this->addRule( new PhpCsFixerEnabledRuleSet( name: '@OrthoCode/WordPress' ) );
		$this->addRule( new PhpCsFixerCustomFixer( fixer: 'WeDevs\Fixer\SpaceInsideParenthesisFixer' ) );
		$this->addRule(
			new PhpCsFixerPinnedSettings(
				settings: array(
					'setRiskyAllowed' => true,
					'setIndent'       => "\t",
				)
			)
		);
		// 3.91 is the first release that runs on PHP 8.5; custom rule sets arrived in 3.88.
		$this->addRule( new ComposerRequirement( package: 'friendsofphp/php-cs-fixer', constraint: VersionConstraint::fromString( '^3.91' ) ) );
		$this->addRule( new ComposerRequirement( package: 'tareq1988/wp-php-cs-fixer', constraint: VersionConstraint::fromString( '^1.0' ) ) );
		$this->addRule( new ComposerScript( name: 'app-csfixer', commands: array( 'php-cs-fixer fix --dry-run --diff' ) ) );
		$this->addRule( new ComposerScript( name: 'app-csfixer-fix', commands: array( 'php-cs-fixer fix --diff' ) ) );
	}

	/** The shared phpcs rules by reference; the project's own config keeps its files, its text domain and its prefixes after it. */
	private function enforce_code_sniffer( Package $package ): void {
		$this->addRule( new PhpCsIncludedRuleset( ruleset: $package->path( 'phpcs/base/ruleset.xml' ) ) );
		$this->addRule( new ComposerRequirement( package: 'wp-coding-standards/wpcs', constraint: VersionConstraint::fromString( '^3.4' ) ) );
		$this->addRule( new ComposerRequirement( package: 'slevomat/coding-standard', constraint: VersionConstraint::fromString( '^8.22' ) ) );
		$this->addRule( new ComposerScript( name: 'app-phpcs', commands: array( 'phpcs --error-severity=1 --warning-severity=3 -s' ) ) );
		$this->addRule( new ComposerScript( name: 'app-phpcs-fix', commands: array( 'phpcbf' ) ) );
	}

	/** The shared PHPStan settings by import, and a level floor. */
	private function enforce_php_stan( Package $package ): void {
		$this->addRule( new PhpStanIncludedRuleset( ruleset: $package->path( 'phpstan/base.neon' ) ) );
		$this->addRule( new PhpStanMinLevel( minLevel: PhpStanLevel::fromInt( 6 ) ) );
		$this->addRule( new ComposerRequirement( package: 'phpstan/phpstan', constraint: VersionConstraint::fromString( '^2.1' ) ) );
		$this->addRule( new ComposerScript( name: 'app-phpstan', commands: array( 'phpstan analyse --memory-limit=1G' ) ) );
	}

	/** Synced configs enforce nothing until something runs them: app-checks and app-checks-extended are the entry points developers and CI call. */
	private function enforce_toolchain(): void {
		// The engine's own floor.
		$this->addRule( new ComposerRequirement( package: 'php', constraint: VersionConstraint::fromString( '^8.5' ), type: RequirementType::Runtime ) );
		$this->addRule( new ComposerConfigSetting( setting: 'sort-packages', value: true ) );
		$this->addRule( new ComposerScript( name: 'app-sync', commands: array( 'standards-sync sync' ) ) );
		$this->addRule( new ComposerScript( name: 'app-sync-check', commands: array( 'standards-sync sync --check' ) ) );
		// Outside app-checks: it fails on other people's release cadence rather than on anything the repository did.
		$this->addRule( new ComposerScript( name: 'app-outdated', commands: array( '@composer outdated --strict' ) ) );
		$this->addRule( new ComposerScript( name: 'app-checks', commands: array( '@app-sync-check', '@app-ec', '@app-csfixer', '@app-phpcs' ) ) );
		$this->addRule( new ComposerScript( name: 'app-checks-extended', commands: array( '@app-checks', '@app-phpstan' ) ) );
	}
}
