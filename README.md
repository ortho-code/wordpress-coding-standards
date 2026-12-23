# wordpress-coding-standards

OrthoCode's coding standards for repositories written in WordPress style, built on the [`ortho-code/standards-sync`](https://github.com/ortho-code/standards-sync) engine.
This package declares which config files belong in such a repository and what they contain; the engine understands the formats and writes them.

It is a sibling of [`ortho-code/coding-standards`](https://github.com/ortho-code/coding-standards) rather than a part of it: WordPress code has a style of its own (tabs, long arrays, Yoda conditions, spaces inside parentheses), checked by phpcs with the WordPress Coding Standards and fixed by php-cs-fixer, where the OrthoCode standard runs ECS.

- **`WordPress_Project_Standard`**: for a plugin or a theme, code WordPress loads.
- **`WordPress_Package_Standard`**: for a Composer library in WordPress style that runs outside WordPress, such as a build tool.

Both include `WordPress_Standard`, which holds what they share; a repository declares one tier, never the base on its own.

```php
return SyncConfig::create()->withRuleSet( new WordPress_Project_Standard() );
```

## What both tiers ship

**editorconfig**: a managed block in `.editorconfig`, labelled `ortho-code-wordpress`: UTF-8, LF, a final newline, four spaces by default, tabs for PHP, CSS and JavaScript, two spaces for JSON, YAML and neon.
`armin/editorconfig-cli` checks every file git does not ignore except PHP, whose whitespace phpcs checks: `composer app-ec`, and `composer app-ec-fix` to fix.

**php-cs-fixer**: the rule set `@OrthoCode/WordPress`, the WordPress rules of `tareq1988/wp-php-cs-fixer` with the ones php-cs-fixer renamed or that fight another rule left out.
The sync keeps your `.php-cs-fixer.dist.php` registering the set, switching it on before your own rules, registering the custom fixer it names and setting tabs and risky rules allowed; your finder and every rule you set after the set stay yours.
The config has to be one chain on a new `Config`, such as `return (new Config())->setFinder($finder);`.
`composer app-csfixer`, and `composer app-csfixer-fix` to fix.

**phpcs**: a shared ruleset, `WordPress-Extra` with slevomat's `declare(strict_types=1)` check, referenced from your phpcs config before your own rules.
Your config keeps its files, and sets your text domain, your prefixes and `minimum_wp_version` itself, after the reference, where they win:

```xml
<ruleset name="acme-plugin">
    <file>src</file>
    <rule ref="./vendor/ortho-code/wordpress-coding-standards/templates/phpcs/base/ruleset.xml"/>
    <config name="minimum_wp_version" value="6.0"/>
    <rule ref="WordPress.WP.I18n">
        <properties>
            <property name="text_domain" type="array">
                <element value="acme-plugin"/>
            </property>
        </properties>
    </rule>
</ruleset>
```

`composer app-phpcs`, and `composer app-phpcs-fix` to fix.

**PHPStan**: the shared settings by import, at level 6 or above; your config keeps its paths and its PHP version range.
`composer app-phpstan`.

**Scripts**: `app-checks` runs the sync check, editorconfig-cli, php-cs-fixer and phpcs; `app-checks-extended` adds PHPStan; `app-outdated` lists outdated packages and stays out of both, since it fails on other people's release cadence.

## What each tier adds

**`WordPress_Project_Standard`**: PHPStan learns WordPress through `szepeviktor/phpstan-wordpress`, and `.gitignore` leaves the lock committed.

**`WordPress_Package_Standard`**: phpcs leaves out the WordPress filesystem sniffs, since a library runs outside WordPress; PHPUnit with `composer app-tests`; `.gitignore` ignores the lock.

## Adopting

Composer runs a plugin only when your `allow-plugins` names it, and this standard does not grant that permission for you.
Allow `dealerdirect/phpcodesniffer-composer-installer`, which tells phpcs where the WordPress and slevomat sniffs are, and in a plugin or theme `phpstan/extension-installer`.

Before the first sync, make your php-cs-fixer config one the sync can manage: one chain on a new `Config`, in which a `setRules()` call takes a multi-line `[ … ]` array, never a variable or an `array( … )`.
A config that builds the WordPress rules itself deletes them together with its `setRules()` call: `@OrthoCode/WordPress` holds them, and the sync writes a call of its own.

After the first sync, review your composer scripts: a script you already had keeps your own command after the standard's, so a tool can run twice until you delete your line.
That is seven scripts in a plugin or theme, and eight in a library, which also gets `app-tests`.

The standard requires PHP 8.5, the engine's own floor.

## Development

This package applies its own `WordPress_Package_Standard` to itself, so its configs are synced output and `composer app-checks-extended` and `composer app-tests` are what a library consumer runs.
