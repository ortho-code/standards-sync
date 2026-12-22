# Same-label composition is last-wins; the merger machinery is deleted

- **Date:** 2026-07-16 (R1)
- **Area:** [design.md](../design.md), composition; [roadmap 0018](../roadmap/0018-union-returns-for-same-label-blocks.md)

## Decision

R1 mapped the baseline onto the contract and hit the one piece that did not carry over: the `ContentMerger` seam (`SingleSpecMerger`, `LineUnionMerger`, `ContentMergerRegistry`), which merged same-label contributions into one block before rendering.

- Half of it is free in the fold: a later same-label `ManagedBlockRule` replaces the earlier rule's block in place, so "child wins wholesale" is emergent behaviour — what `SingleSpecMerger` did, with zero machinery.
- The `.gitignore` line-*union* does not survive the fold (replacement clobbers).
  Preserving it would have needed a pre-fold coalesce step whose only user was a case with no fixture, no scenario, and no consumer.
  Deleted with the seam.
- **Union returns opt-in, never as a default flip.** When the block family splits per format, a `GitignoreRule` brings union back as chosen construction behaviour, with an engine-side pre-fold coalesce step as the expected mechanism for cross-set contributions.
  The same-label default stays last-wins: a consumer relying on last-wins to override a block must not silently start unioning when union arrives.
- Until then, a child set that wants extra lines repeats them or uses its own label.
  Accepted while pre-release with no consumers: the workaround is config-only and converges on the next sync.
- The planned `ContentMergerRegistry::default()` → `createDefault()` ride-along rename is subsumed by the deletion.

This also refines the `ManagedBlockRule` probe of [the contract](0004-the-rule-contract.md), where same-label merging was to move into rule construction inside the block family.

## Turned down

- Keeping the pre-fold coalesce step now, for a case with no fixture, scenario or consumer.
