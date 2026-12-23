# Composer plugins are allowed by the consumer

- **Date:** 2026-12-23

## Decision

The standard requires tools whose composer plugins have to run, `dealerdirect/phpcodesniffer-composer-installer` and in the project tier `phpstan/extension-installer`, and does not allow them itself: allowing a plugin grants it code execution on every install, and that consent is the consumer's to give.
The README says what to allow.

## Turned down

- Pinning `allow-plugins` through the engine's composer config rule, which it supports: a new repository would work without the step, with the standard granting permission on its behalf.
