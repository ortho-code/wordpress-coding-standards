# No shared PHPStan suppression

- **Date:** 2026-12-23

## Decision

The shared PHPStan settings carry the level and nothing else.
All three first consumers ignore `missingType.iterableValue`, but a suppression in a shared standard hides the same errors in every consumer, and the standard measures before it declares; each consumer keeps its own line until the numbers say otherwise.

## Turned down

- Shipping the suppression because every consumer has it: the standard would then grow a consumer habit into a rule nobody measured.
