# The synced php-cs-fixer calls are not in WordPress style

The engine appends the calls it manages to a consumer's `.php-cs-fixer.dist.php` in its own spacing (`->setRules([`, `->setIndent("\t")`), while the rest of a WordPress repository's config reads `->setFinder( $finder )`.
Nothing flags it, because a php-cs-fixer finder rarely includes the config file itself, and the config still works; it is only a style break in one file.
Measured on the first three consumers' adoption (decision 0009).

Trigger: a consumer whose php-cs-fixer or phpcs run covers its own config file, or an engine option to write inserted calls in the file's own spacing.
