<?php

declare( strict_types=1 );

namespace OrthoCode\WordPressCodingStandards\PhpCsFixer;

use PhpCsFixer\RuleSet\RuleSetDefinitionInterface;
use WeDevs\Fixer\Fixer;

/**
 * OrthoCode's php-cs-fixer rules for code in WordPress style, which a project's config registers and switches on by name.
 * They start from the WordPress rules tareq1988/wp-php-cs-fixer ships, leave out the ones php-cs-fixer renamed or that fight another rule, and set what makes php-cs-fixer agree with the phpcs WordPress standard.
 */
final class WordPress_Rule_Set implements RuleSetDefinitionInterface {
	/** The name a project's config switches the set on by. */
	public const NAME = '@OrthoCode/WordPress';

	public function getName(): string {
		return self::NAME;
	}

	public function getDescription(): string {
		return 'OrthoCode\'s rules for code in WordPress style.';
	}

	public function isRisky(): bool {
		return true;
	}

	/** @return array<string, array<string, mixed>|bool> */
	public function getRules(): array {
		$wordpress_rules = Fixer::rules();
		unset(
			$wordpress_rules['braces'],
			$wordpress_rules['function_typehint_space'],
			$wordpress_rules['native_function_type_declaration_casing'],
			$wordpress_rules['new_with_braces'],
			$wordpress_rules['no_spaces_inside_parenthesis'],
			$wordpress_rules['no_trailing_comma_in_list_call'],
			$wordpress_rules['no_trailing_comma_in_singleline_array'],
			$wordpress_rules['no_unneeded_curly_braces'],
			$wordpress_rules['single_blank_line_before_namespace'],
			// Its blank line after a class's opening brace fights class_attributes_separation, which removes it; together they push a multi-line docblock on the first member one tab too far in.
			$wordpress_rules['WeDevs/blank_line_after_class_opening']
		);

		return array_merge(
			$wordpress_rules,
			array(
				'align_multiline_comment'         => array(
					'comment_type' => 'all_multiline',
				),
				'array_syntax'                    => array(
					'syntax' => 'long',
				),
				'blank_line_after_opening_tag'    => true,
				'blank_lines_before_namespace'    => true,
				'binary_operator_spaces'          => array(
					'operators' => array(
						// phpcs aligns these within WPCS's limits (arrows up to column 60, at most 40 spaces before an equals sign), which the fixer's align options don't know, so it only asks for at least one space.
						'='  => 'at_least_single_space',
						'=>' => 'at_least_single_space',
					),
				),
				'braces_position'                 => array(
					'classes_opening_brace'   => 'same_line',
					'functions_opening_brace' => 'same_line',
				),
				'class_attributes_separation'     => array(
					'elements' => array(
						'case'         => 'none',
						'const'        => 'only_if_meta',
						'method'       => 'one',
						'property'     => 'only_if_meta',
						'trait_import' => 'none',
					),
				),
				'declare_strict_types'            => true,
				'indentation_type'                => true,
				'ordered_imports'                 => array(
					'imports_order' => array( 'class', 'const', 'function' ),
				),
				'native_type_declaration_casing'  => true,
				'new_with_parentheses'            => true,
				'no_trailing_comma_in_singleline' => true,
				'no_unneeded_braces'              => true,
				'phpdoc_align'                    => array(
					'align' => 'left',
				),
				'phpdoc_indent'                   => true,
				'single_import_per_statement'     => array(
					'group_to_single_imports' => false,
				),
				'single_line_after_imports'       => true,
				'spaces_inside_parentheses'       => array(
					'space' => 'single',
				),
				'type_declaration_spaces'         => true,
				'yoda_style'                      => true,
			)
		);
	}
}
