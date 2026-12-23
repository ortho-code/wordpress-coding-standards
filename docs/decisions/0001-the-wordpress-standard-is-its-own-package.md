# A package of its own, with a base and two tiers

- **Date:** 2026-12-22

## Decision

OrthoCode's WordPress standard is a package of its own, `ortho-code/wordpress-coding-standards`, beside `ortho-code/coding-standards`, and splits by consumer kind as that one does: `WordPress_Project_Standard` for a plugin or a theme, `WordPress_Package_Standard` for a library, both including `WordPress_Standard`, which holds what they share.

The base is extracted up front rather than once the overlap shows, because the overlap was measured before the package existed: the first three consumers, a plugin, a theme and a build library, carry the same php-cs-fixer rules byte for byte, the same phpcs ruleset and the same tool set, copied between them.

## Turned down

- A WordPress framework standard inside `coding-standards`, declared beside its application tier: WordPress code style replaces the tier's rather than adding to it (tabs, long arrays, Yoda conditions), and runs phpcs and php-cs-fixer where the tier runs ECS, so a framework standard would have to undo most of the tier.
- ECS running the WordPress sniffs, measured on the three consumers with ECS 13.3 and WPCS 3.4: it reports none of phpcs's warnings, ignores `phpcs:ignore` annotations, and its runner stops with an exception on code that needs fixing, where phpcs itself runs the same ruleset cleanly.
