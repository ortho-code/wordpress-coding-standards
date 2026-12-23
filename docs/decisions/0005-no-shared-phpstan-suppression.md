# No shared PHPStan suppression

- **Date:** 2026-12-23

## Decision

The shared PHPStan settings carry the level and nothing else.
All three first consumers ignore `missingType.iterableValue`, but a suppression in a shared standard hides the same errors in every consumer, and the standard measures before it declares; each consumer keeps its own line until the numbers say otherwise.

*Measured* 2026-12-23 on the three first consumers' own PHPStan configs at level 6, with and without the suppression: it hides 133 errors in the plugin, 2 in the build library and none in the theme, so the theme can drop its line and the other two decide their own.

## Turned down

- Shipping the suppression because every consumer has it: the standard would then grow a consumer habit into a rule nobody measured.
