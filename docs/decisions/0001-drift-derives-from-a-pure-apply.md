# Drift derives from a pure `apply`; no hand-written `check()`

- **Date:** 2026-07-15
- **Area:** [design.md](../design.md), the `Rule` contract

## Decision

`Rule` has no `check()` method.
The rule is one pure content transform; the engine derives drift as `apply(current) !== current`, so check and apply cannot disagree by construction.

- Free generic property test: `apply(apply(x)) === apply(x)` — the engine asserts idempotency over every rule's fixtures with no per-rule test code.
- Dry-run stays structural, not a feature: the pipeline computes the whole plan in memory and `Engine::apply` is the only writer, so `--check` runs every rule's transform without touching disk.
- Every rule carries a mandatory static **description** (what it enforces — feeds the drift report, the docs generation, and the prior-art "description + sample" lesson).
  A dynamic **`explain(current)`** ("level 5 is below the floor of 6") is opt-in for rules whose drift isn't self-evident from the diff; the computed diff is the fallback.

Settled in discussion ahead of R0; [the R0 contract](0004-the-rule-contract.md) turned it into the actual interface, tested against the three probes.

## Why

The prior-art tools have no check method either (Rector's `refactor()` returns "no change"); a hand-written check can disagree with its apply — the rule reports "satisfied" while apply would still change the file, and CI flaps.
Deriving removes that bug class.

## Turned down

- A mandatory `check()` on the base contract (the prior-art lesson "separate `check` from `apply`" read literally); its substance, apply no-oping when satisfied, stands.
