# Floors follow what the families need

- **Date:** 2026-12-23

## Decision

The tool floors are the consumers' own constraints, raised only where a family needs more: `friendsofphp/php-cs-fixer` `^3.91`, since custom rule sets arrived in 3.88 and 3.91 is the first release that runs on PHP 8.5, `wp-coding-standards/wpcs` `^3.4` and `slevomat/coding-standard` `^8.22`, the versions the consumers install today.
PHP is `^8.5`, the engine's own floor, since composer resolves the engine in the same graph as a consumer's own packages.

## Turned down

- The consumers' constraints throughout: `php-cs-fixer` `^3.75` cannot load a custom rule set.
