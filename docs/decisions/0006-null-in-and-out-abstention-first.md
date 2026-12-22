# Null in and out: abstention first, deletion later

- **Date:** 2026-07-15 (R0)
- **Area:** [design.md](../design.md), the `Rule` contract

## Decision

The symmetric null of [0003](0003-whole-file-removal-is-deferred.md) is confirmed, with the primary justification changed: **null out is needed on day one, and deletion is the minor use.**
The real one is abstention on absent files.
`PhpStanMinLevel` on a repo with no phpstan config, or an `ImportRule` whose lone import line would not be a valid config file, must be able to say "no file, no opinion": `apply(null)` returns null, the file stays absent and counts as in sync.
With a `string` return type that is inexpressible — returning `''` would create an empty file.
Only Tier C block rules create from nothing; Tier A/B rules mostly abstain.
*(Corrected at R2: the ImportRule half of that example was wrong twice — a phpstan config holding only an `includes:` section is valid, and the import rule now creates it, see [0016](0016-the-import-family-is-per-tool.md). The abstention capability stands unchanged, with `PhpStanMinLevel` as its first real user: a floor on an absent config has nothing to raise. The fold composes the two when the import rule is declared first — the min-level rule then receives the created content, not null.)*
*(Revised 2026-08-04: the floor now creates on absence too — the enforce-over-silence revision in [the PHPStan family](../history/phpstan-family.md#revised-2026-08-04--enforce-over-silence-the-floor-creates-on-absence-and-write-becomes-the-default) — leaving abstention a contract capability with no shipped user; it remains correct for custom value-aware rules whose value another mechanism may own.)*

Deletion proper (string in, null out) stays refused until a delete branch exists.

## Why

The input `?string` had to be in the contract from day one regardless: widening a parameter type later breaks every implementor, while widening a return type would have been backward-compatible — that asymmetry made this the moment to decide.
