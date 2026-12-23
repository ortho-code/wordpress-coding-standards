<?php

declare( strict_types=1 );

namespace Tests\OrthoCode\WordPressCodingStandards;

use OrthoCode\StandardsSync\Authoring\Package;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\EnabledRuleSet\PhpCsFixerEnabledRuleSet;
use OrthoCode\WordPressCodingStandards\PhpCsFixer\WordPress_Rule_Set;
use OrthoCode\WordPressCodingStandards\WordPress_Standard;
use PHPUnit\Framework\TestCase;

/**
 * Checks the php-cs-fixer rule set and the name the standard switches it on by.
 *
 * @covers \OrthoCode\WordPressCodingStandards\PhpCsFixer\WordPress_Rule_Set
 */
final class WordPress_Rule_Set_Test extends TestCase {

	// The standard writes the name out rather than reading the class, so the two can drift apart.
	public function test_the_standard_switches_the_set_on_by_its_own_name(): void {
		$enabled = array_values(
			array_filter(
				( new WordPress_Standard( new Package( dirname( __DIR__ ), '' ) ) )->rules(),
				static fn ( $rule ): bool => $rule instanceof PhpCsFixerEnabledRuleSet
			)
		);

		$this->assertCount( 1, $enabled );
		$this->assertSame( array( ( new WordPress_Rule_Set() )->getName() ), $enabled[0]->entries() );
	}

	public function test_leaves_out_the_rules_php_cs_fixer_renamed(): void {
		$rules = ( new WordPress_Rule_Set() )->getRules();

		$this->assertArrayNotHasKey( 'braces', $rules );
		$this->assertArrayHasKey( 'braces_position', $rules );
	}

	public function test_is_risky_and_fixes_the_indentation_type(): void {
		$this->assertTrue( ( new WordPress_Rule_Set() )->isRisky() );
		$this->assertTrue( ( new WordPress_Rule_Set() )->getRules()['indentation_type'] );
	}
}
