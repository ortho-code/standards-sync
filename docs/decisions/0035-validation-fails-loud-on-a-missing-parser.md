# Validation fails loud on a missing parser

- **Date:** 2026-08-12
- **Partly replaced** by [0068](0068-the-yaml-validator-no-longer-guards-its-parser.md) on 2026-10-01: the YAML validator has no missing-parser branch any more; the contract holds for neon, JSON5 and the psalm schema check.
- **Area:** [authoring-org-packages.md](../authoring-org-packages.md), testing an org package

## Decision

Partly replaces [0029](0029-hand-rolled-writers-stay-and-output-is-parse-validated.md): the self-guarding no-op is replaced.
A validator that covers a synced file but lacks its parser now throws, naming the fix in the message — install the parser (require-dev), or leave that validator out of the validator list.
The explicit list stays the opt-out (`SyncFixtureTester`'s `validators:` parameter).
All three guarded validators changed together — one contract, no format/tool split — which became possible when the same-dated phpunit downgrade to ^12 let vimeo/psalm into the engine's own require-dev (psalm 6.14+, the first PHP 8.5-compatible line, needs `sebastian/diff` ≤ 8 where phpunit 13 locks 9; the pin lifts back to ^13 when psalm's cap moves, re-applying the `expectExceptionMessageIsOrContains` migration reverted with the downgrade).
The engine suite now runs the psalm schema check against its own fixtures — previously verifiable only out-of-band — and the availability answer is injectable per validator (`parserInstalled:` / `psalmInstalled:`), keeping the missing-parser branch unit-testable while the parser is installed.

## Why

Enforce-over-silence applied to the test net: a suite shipping a format read green without ever parsing its output, and a doc line does not stop a green suite from lying — the loud failure does.

## Turned down

- Loudness for the format validators only, with the psalm schema check staying opt-in: two contracts on one small interface, argued from an engine-suite limitation the downgrade removed.
- Keeping the silent skip documented in the authoring guide: visibility by documentation, checked by nothing.
