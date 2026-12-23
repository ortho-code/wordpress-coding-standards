# The php-cs-fixer set's name is written out in the standard

- **Date:** 2026-12-23

## Decision

`WordPress_Standard` switches the set on by the literal `@OrthoCode/WordPress` rather than by `WordPress_Rule_Set::NAME`.
Reading the constant loads the class, which implements a php-cs-fixer interface, and a repository's first sync runs before php-cs-fixer is installed: it is the sync that adds the requirement.
Found on this package's own first sync, which stopped with "Interface … not found"; a test holds the literal and the class's name together.

## Turned down

- Reading the name from the class: correct once php-cs-fixer is installed, fatal on every first sync.
