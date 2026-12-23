# The package applies its own package tier to itself

- **Date:** 2026-12-23

## Decision

This repository syncs itself with `WordPress_Package_Standard`, so its own code is in WordPress style, with WordPress file naming, and its CI runs exactly what a library consumer runs.

## Turned down

- OrthoCode's `PackageStandard`, the house style of the sibling repositories: then nothing would run the package tier until a library adopted it.
