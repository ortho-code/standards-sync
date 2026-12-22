# The phpunit dev pin lifts back to `^13`

- **Date:** 2026-09-30
- **Area:** [rules/](../rules/README.md), the phpunit family

## Decision

Partly replaces [0041](0041-phpunit-a-template-seed-and-one-pinned-attributes-rule.md): the pin lifts as that record said it would.
The same fact frees an org's requirement floor: a tool set carrying `vimeo/psalm: ^6` and `phpunit/phpunit: ^13` now installs on PHP 8.5.

## Why

Psalm 6.17.0 (2026-09-10) widened its `sebastian/diff` requirement to `^9.0`, which is what phpunit 13.2 and later need, so the conflict behind the engine's `^12` dev pin is gone.
Verified by installing phpunit 13.3.6 beside psalm 6.19.1 and `sebastian/diff` 9: the full check aggregate, deptrac and `composer validate --strict` pass, and `phpunit --validate-configuration` accepts the engine's config.
