<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return (new Config())
    ->setFinder(Finder::create()->in(__DIR__))
    ->registerCustomRuleSets([
        new \OrthoCode\WordPressCodingStandards\PhpCsFixer\WordPress_Rule_Set(),
    ])
    ->setRules([
        '@OrthoCode/WordPress' => true,
    ])
    ->registerCustomFixers([
        new \WeDevs\Fixer\SpaceInsideParenthesisFixer(),
    ])
    ->setRiskyAllowed(true)
    ->setIndent("\t");
