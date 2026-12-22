# The YAML validator no longer guards its parser

- **Date:** 2026-10-01
- **Area:** [authoring-org-packages.md](../authoring-org-packages.md), testing an org package

## Decision

Partly replaces [0035](0035-validation-fails-loud-on-a-missing-parser.md).
The branch and its `parserInstalled:` argument are gone, and the validator parses every synced `.yaml` and `.yml` file unconditionally.
The fail-loud contract of 0035 is unchanged for the validators whose parser is a development dependency of the package running the fixtures: neon, JSON5 and the psalm schema check.

## Why

symfony/yaml moved to `require` with the YAML reader ([the GitHub workflow family](../history/github-workflow-family.md#agreed-2026-09-30--the-reader-a-hand-written-locator-that-decodes-each-value-alone)), so it installs wherever the engine does, and `YamlValidator`'s missing-parser branch could no longer be reached in any install; its message still told the reader to add symfony/yaml to `require-dev`.
