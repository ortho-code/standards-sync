# Contributions to one list merge before the fold

- **Date:** 2026-09-28
- **Partly replaced** by [0052](0052-contributions-merge-per-resolved-file.md) on 2026-09-29: contributions group per resolved file rather than per declared target, and one list takes one rule class.
- **Area:** [design.md](../design.md), composition; [architecture.md](../architecture.md), the fold

## Decision

**The seam: `Core/Rule/ContributesToList`**, opt-in beside `ExplainsDrift` and `AppliesAtPath`, so the `Rule` contract is untouched.
A rule states its `listKey()`; before the fold the engine groups contributions by class, target and list key and merges each group through the rule's own `withMerged()`, the merged rule standing at the first declaration's position.
What merging means stays the rule's; the engine only guarantees that the fold sees one rule per list.
Declaration order therefore places contributions and never discards one.

**Agreed with it, built as later steps.** A lock remembering what the contributions declared, so that the project's own entries can be kept and the ones the standards stop declaring retracted; each gets its own record when it lands ([0050](0050-a-lock-records-what-list-contributions-declared.md), [0051](0051-a-forgotten-list-is-reported-once.md)).

## Why

Standards declared side by side fold by resolved path in declaration order, and a rule whose value is a list could only own it, so a later declaration replaced an earlier one wholesale.
A standard meant to be declared beside another — a framework standard beside a tier — had no way to add to what that one declares.
The composer-script case forced the decision ([the composer-family entry](../history/composer-family.md#changed-2026-09-29--declarations-of-one-composer-script-merge)), but the shape is general: every import-tier rule contributes one entry to a list too.

## Turned down

Names:
- `OwnsEntries`: the rule no longer owns the list, which is the whole change.
- `SharesList`: it says what the project does rather than what the rule does.
- `DeclaresListEntries`: accurate, and the longest.

## Built

2026-09-29: the `ContributesToList` seam and the engine's pre-fold merge, with `ComposerScript` as the first user.
The lock that remembers declared entries, the project's own entries kept, and argument tolerance followed as separate steps.
