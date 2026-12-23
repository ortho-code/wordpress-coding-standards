# A created PHPStan config is tab-indented

The engine creates a missing `phpstan.neon` with tabs, neon's default, and the synced editorconfig asks for two spaces, so `app-ec` flags a config the sync just created until `app-ec-fix` runs; an existing config keeps its own indentation.
Trigger: a consumer created from nothing, or an engine option for a created config's indentation.
