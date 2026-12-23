<?php

declare( strict_types=1 );

namespace OrthoCode\WordPressCodingStandards;

use OrthoCode\StandardsSync\Authoring\Package;
use OrthoCode\StandardsSync\Authoring\Standard;
use OrthoCode\StandardsSync\Core\Rule\FileTarget;
use OrthoCode\StandardsSync\Rules\Composer\Requirement\ComposerRequirement;
use OrthoCode\StandardsSync\Rules\Composer\Requirement\VersionConstraint;
use OrthoCode\StandardsSync\Rules\General\ManagedBlock\Label;
use OrthoCode\StandardsSync\Rules\General\ManagedBlock\ManagedBlock;
use OrthoCode\StandardsSync\Rules\PhpStan\IncludedRuleset\PhpStanIncludedRuleset;
use Override;

/** OrthoCode's standard for a WordPress plugin or theme: code WordPress loads, in a repository that commits its lock. */
final class WordPress_Project_Standard extends Standard {
	private const LABEL = 'ortho-code-wordpress';

	#[Override]
	protected function enforce( Package $package ): void {
		$this->include( new WordPress_Standard( $package ) );

		$this->addRule(
			new ManagedBlock(
				target: FileTarget::fromString( '.gitignore' ),
				label: Label::fromString( self::LABEL ),
				content: $package->read( 'project/.gitignore' ),
			)
		);

		// PHPStan learns WordPress's functions and hooks through the extension, which the extension installer wires up.
		$this->addRule( new PhpStanIncludedRuleset( ruleset: $package->path( 'phpstan/wordpress.neon' ) ) );
		$this->addRule( new ComposerRequirement( package: 'szepeviktor/phpstan-wordpress', constraint: VersionConstraint::fromString( '^2.0' ) ) );
		$this->addRule( new ComposerRequirement( package: 'phpstan/extension-installer', constraint: VersionConstraint::fromString( '^1.4' ) ) );
	}
}
