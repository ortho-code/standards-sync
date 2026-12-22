# List contributions share their declared entries through a value object

- **Date:** 2026-09-29
- **Area:** [architecture.md](../architecture.md), the rule library

## Decision

`Rules/General/ListContribution/DeclaredEntries`, a value object each rule holds: generic over the entry type, each entry keyed by the text it is written into the list as, and owning first-wins merging, the retired keys, and `missingFrom()`/`retractedFrom()`.
The rules keep their writer calls and their tool-worded sentences, and still implement the seam's methods themselves as short delegations; the per-tool classes of [0016](0016-the-import-family-is-per-tool.md) stay as they are.
`ComposerScript` recognises a retired command with arguments after it, so it keeps its own matching and uses the value object for its state and merging only.
First adopted by `PhpStanIncludedRuleset` and `DeptracImportedDepfile`, whose entries are plain strings; the rules with richer entries follow.

## Why

The six rules implementing `ContributesToList` each carried the same contribution state and semantics by hand: the retired entries and an identical `withRetired()`, a `withMerged()` keeping each entry's first declaration spelled five different ways, and the same arithmetic in `explain()` — declared entries the file lacks, retired entries it still holds.
Making the five import-tier rules contributions edited all of them almost identically, which is the cost a shared home removes.

## Turned down

- An abstract base for the import rules, owning `apply()` and `explain()` behind per-format hooks: about 200 lines fewer, but the first inheritance in the rule library, hooks that grow as formats diverge (renovate chooses its grammar per resolved path and carries a comment per entry; the fluent twins create and guard their config), and it would reverse the conclusion of [the ECS rider](../history/ecs-family.md#agreed-2026-08-03--the-riders-answer-byte-identical-shells-per-tool-held-the-shared-rendering-moves-to-formats) that per-tool classes stay until a third fluent tool.
- Leaving the duplication until the next change to contribution semantics — the roadmap's placement rule, an entry that must be absent: that would have touched all six, which is when the duplication costs most.
- Moving the rules' ensure-then-remove loop into the value object as well (considered 2026-09-30): the order is what lands a replacement in place, but each rule's in-place unit test and scenario already fail when it is swapped (probed on the PHPStan rule), the call sites would trade a four-line loop for two closures, and the value object would take on directing writer calls rather than holding what was declared.

## Built

2026-09-29: `DeclaredEntries`, adopted by the PHPStan and deptrac imports.
The same date, the rest of the list contributions hold `DeclaredEntries` — the Rector and ECS base sets and the renovate preset fully, `ComposerScript` for its state and merging, keeping its argument-aware matching.
Its single-entry constructor became `fromEntries()`, since a script declares several commands at once, and keeps one declaration's entries as given, as `ComposerScript` did.
