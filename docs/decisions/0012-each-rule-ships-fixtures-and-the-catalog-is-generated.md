# Each rule ships before/after fixtures, and the rule catalog is generated from them

- **Date:** 2026-07-15
- **Partly replaced** by [0042](0042-the-catalog-renders-a-page-per-rule.md) on 2026-08-25: the planned caption file was dropped, and pages are enumerated from the rule library rather than the fixture tree.
- **Area:** [conventions.md](../conventions.md), the scenario catalog; [rules/](../rules/README.md)

## Decision

Carry the fixture discipline forward from the block engine: each rule ships a **before/after sample**, which doubles as its test fixture (Rector refuses to define a rule without one).
Concretely, the existing scenario suite (`input/` → `expected/` fixtures synced and asserted) becomes **per-rule fixtures** — one small before/after case per behaviour the rule has (from-scratch, already-satisfied/idempotent, and value-aware edges like "already higher, leave it").
The rule is the unit; its fixtures are the behaviour catalog and the worked examples for consumers.
Any change to a rule's behaviour adds / updates / removes its fixture.

**The rule catalog docs are generated from the fixtures.**
The unit of documentation is the *scenario*, not the rule: the generator renders each rule's description plus **all** its scenarios as before/after pairs — unlike Rector's single code sample, which often can't show a rule's whole point.
Required shape: each scenario's kebab-case directory name becomes its example heading; an optional one-line caption file covers cases where the name isn't enough.
The generator itself is deferred to the documentation milestone, but the fixture shape is binding now so nothing needs restructuring later.

## Why

One source feeds tests and docs, so neither can rot alone.
