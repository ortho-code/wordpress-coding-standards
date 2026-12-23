# Class names follow WordPress style

- **Date:** 2026-12-23

## Decision

The standards and the rule set are `WordPress_Standard`, `WordPress_Project_Standard`, `WordPress_Package_Standard` and `WordPress_Rule_Set`, each in a `class-*.php` file autoloaded through a classmap, as WordPress code names its classes and as the package's own standard checks (`WordPress.Files.FileName`).
A repository declares `new WordPress_Project_Standard()` in its `standards-sync.php`.
The phpcs rulesets it references sit in `templates/phpcs/base/` and `templates/phpcs/package/`, named after the tiers rather than after classes.

## Turned down

- PSR-4 names (`WordPressProjectStandard`) with `WordPress.Files.FileName` switched off for this repository: familiar to anyone used to the engine, but an exception the package would make to the standard it ships.
