# Disabling, enforcing absence and undoing a dropped rule are three things

- **Date:** 2026-07-15 (R0, open choice 4)
- **Area:** [design.md](../design.md), composition; [roadmap 0008](../roadmap/0008-removing-a-whole-list-or-what-a-dropped-rule-wrote.md)

## Decision

Removal vs disabling vs un-applying a dropped rule — three distinct things, worth keeping apart:
- **Disable a rule** = stop enforcing it: do nothing, and leave whatever is already in the file untouched (matches every prior-art tool — non-registration / `severity=0`).
  No provenance, no undo.
- **A "remove" rule** = a rule whose `apply()` enforces *absence* (delete a key / line / block if present, no-op if not).
  This is a first-class, idempotent operation — enforce-absence is just the mirror of enforce-presence — and needs no provenance.
- **Un-applying a *dropped* rule** = undoing the past effect of a rule no longer configured at all.
  *This* is the hard one that needs provenance (a state file), because nothing in the config still describes what to undo.

Note: disabling a parent rule stops it *re-adding* its content but does **not** clean up what it already added — deleting that is a separate "remove" rule (or dropped-rule undo).

**Decided:** enforce-presence + enforce-absence rules are plain transforms (nothing special needed); consumer-side disabling follows the ladder in [0007](0007-disabling-a-rule-class-then-predicate-no-hash.md) (FQCN list, then a predicate — no hash); dropped-rule undo (state file) stays deferred until manual cleanup is a burden.
Whole-file removal is the refused null output — see [the contract](0004-the-rule-contract.md).
