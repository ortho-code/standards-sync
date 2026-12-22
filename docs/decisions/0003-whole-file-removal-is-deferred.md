# Whole-file removal is deferred, kept representable

- **Date:** 2026-07-15
- **Partly replaced** by [0006](0006-null-in-and-out-abstention-first.md) on 2026-07-15: the symmetric null is confirmed, with its primary justification moved from future deletion to day-one abstention.
- **Area:** [design.md](../design.md), the `Rule` contract

## Decision

Content-level enforce-absence (remove a key / line / block) is just another transform and needs nothing special.
Whole-file removal is out of scope for now: `ChangeKind` has no delete case and the engine only ever writes.

Candidate mechanism, the symmetric null: `apply(?string $content): ?string`, where null in = file absent (creation needs that anyway) and null out = file should not exist.
