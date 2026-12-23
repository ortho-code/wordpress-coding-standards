<?php

declare( strict_types=1 );

namespace OrthoCode\WordPressCodingStandards;

use OrthoCode\StandardsSync\Authoring\Package;
use OrthoCode\StandardsSync\Authoring\Standard;
use OrthoCode\StandardsSync\Core\Rule\FileTarget;
use OrthoCode\StandardsSync\Rules\Composer\Requirement\ComposerRequirement;
use OrthoCode\StandardsSync\Rules\Composer\Requirement\VersionConstraint;
use OrthoCode\StandardsSync\Rules\Composer\Script\ComposerScript;
use OrthoCode\StandardsSync\Rules\General\ManagedBlock\Label;
use OrthoCode\StandardsSync\Rules\General\ManagedBlock\ManagedBlock;
use OrthoCode\StandardsSync\Rules\PhpCs\IncludedRuleset\PhpCsIncludedRuleset;
use Override;

/** OrthoCode's standard for a Composer library in WordPress style that runs outside WordPress, such as a build tool. */
final class WordPress_Package_Standard extends Standard {
	private const LABEL = 'ortho-code-wordpress';

	#[Override]
	protected function enforce( Package $package ): void {
		$this->include( new WordPress_Standard( $package ) );

		$this->addRule(
			new ManagedBlock(
				target: FileTarget::fromString( '.gitignore' ),
				label: Label::fromString( self::LABEL ),
				content: $package->read( 'package/.gitignore' ),
			)
		);

		// Declared after the shared ruleset, so the exclusions win.
		$this->addRule( new PhpCsIncludedRuleset( ruleset: $package->path( 'phpcs/package/ruleset.xml' ) ) );

		$this->addRule( new ComposerRequirement( package: 'phpunit/phpunit', constraint: VersionConstraint::fromString( '^9.6' ) ) );
		$this->addRule( new ComposerScript( name: 'app-tests', commands: array( 'phpunit' ) ) );
	}
}
