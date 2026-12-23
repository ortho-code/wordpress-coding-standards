# The shared PHPStan level is never read

`templates/phpstan/base.neon` sets `level: 6`, and `PhpStanMinLevel` also requires the consumer's own config to write a level of at least 6.
The engine checks only the consumer's file: without its own `level:`, `sync --check` reports that no level is written and adds 6, although the included `base.neon` already sets it.
So every consumer carries the level twice, and the copy in `base.neon` decides nothing.

Direction, not decided: drop `level` from `base.neon`, so the level lives where the rule checks it; or have the engine count a level an included file sets, which is an engine change.

Trigger: the next change to `base.neon`.
