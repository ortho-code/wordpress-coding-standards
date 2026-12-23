# Adopting takes more than the README says

The adoption section and decision 0009 name one rewrite of the php-cs-fixer config into a chain, and seven tool scripts that keep the consumer's own command.
A consumer whose chain ends in `->setRules( $rules )`, with the rules built in a variable, is still refused: the engine manages only a multi-line short array (engine roadmap 0029).
The rules such a consumer built are the ones `@OrthoCode/WordPress` holds, so the step is to delete them and the `setRules()` call before the first sync, which then writes its own.
`WordPress_Package_Standard` also declares `app-tests`, so a library consumer deletes its own command in eight scripts, not seven.

Change: the README's adoption section gains both steps; decision 0009 stays as measured.

Trigger: now, before the next consumer adopts.
