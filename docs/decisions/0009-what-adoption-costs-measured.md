# What adoption costs, measured on the first three consumers

- **Date:** 2026-12-23

## Decision

The standard ships as designed: measured on a plugin, a theme and a build library, each synced in a scratch copy against this package and the unreleased engine, adopting it changes no finding in any of their tools beyond a final newline, and every step it does take is one a consumer makes once.

| Tool | Plugin | Theme | Build library |
|---|---|---|---|
| `sync --check` before adopting | refused: the php-cs-fixer config builds itself in a variable | the same | the same |
| `sync` after that one rewrite | 7 files changed, in sync afterwards | the same | the same |
| editorconfig-cli | 13 files without a final newline | 9 | 1 |
| php-cs-fixer, the synced config | no changes, 386 files checked | none, 11 files | none, 21 files |
| phpcs, the synced config | no findings, 395 files | none, 12 files | none, 21 files |
| phpcs, the consumer's copied rules removed | no findings | none | none |

The shared ruleset alone loads the same 158 sniffs as the plugin's own config, which is why each consumer can delete the rules it copied and keep only its text domain, prefixes and `minimum_wp_version`.

What a consumer does once, beside the rewrite of its php-cs-fixer config into one chain:
- raise `config.platform.php` to 8.5 with the `php` requirement the sync raises, and widen `symfony/filesystem` to `^8.1` where it is required, since composer resolves the engine in the same graph;
- delete its own command in the seven tool scripts, which keep it after the standard's (`app-ec`, `app-ec-fix`, `app-phpcs`, `app-phpcs-fix`, `app-csfixer`, `app-csfixer-fix`, `app-phpstan`), so no tool runs twice;
- run `app-ec-fix` for the final newlines;
- allow the composer plugins (decision 0006) and delete the phpcs rules it copied.

## Turned down

- Adjusting the editorconfig block to `insert_final_newline = false`, which the consumers set: a final newline is what every tool and git expect, and the cost is one fix run.
