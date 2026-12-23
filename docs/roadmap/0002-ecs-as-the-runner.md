# ECS as the runner

ECS 13.3 reports no phpcs warnings, ignores `phpcs:ignore` and stops on code that needs fixing when it runs the WordPress sniffs (decision 0001), so the standard runs phpcs and php-cs-fixer.
Trigger: an ECS release whose sniff runner reports warnings and fixes WordPress code without stopping.
