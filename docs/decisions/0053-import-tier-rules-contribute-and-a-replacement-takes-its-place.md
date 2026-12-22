# The import-tier rules contribute to their lists, and a replacement takes its predecessor's place

- **Date:** 2026-09-29
- **Area:** [design.md](../design.md), the import tier; [architecture.md](../architecture.md), the rendering invariant; [roadmap 0016](../roadmap/0016-one-placement-rule-for-every-list-contribution.md)

## Decision

`ContributesToList` and the lock remove the coupling for these rules as they did for composer scripts: the lock records the rendered entry, so a moved path, a changed rendering or a dropped declaration is retracted on the next sync, while an entry the lock never recorded — anything written before, or by the project — stays.
Nothing changes for an org author: the constructors are as they were, and declarations of one tool's import now merge in declaration order, a path declared twice counting once.

**Where a missing entry lands.** It takes the place of the first entry the rule retires that the list still holds, keeping that line's indentation and trailing comment, since those belong to the slot rather than to the value; with none left it goes after the list's last entry, where every import family places an addition (recorded with [the renovate design](../history/renovate-family.md#designed-2026-08-13--one-candidate-aware-rule-across-both-grammars-the-appliesatpath-seam)); retired entries left over are removed.
A moved ruleset therefore keeps the precedence the project arranged: `includes: [rules.neon # the org ruleset, phpstan-baseline.neon]` becomes `[phpstan.neon # the org ruleset, phpstan-baseline.neon]`.
Pairing cannot tell a rename from a drop plus an add, so an added entry may land where a dropped one stood — still the standard's slot.
That composer scripts and imports now place a missing entry differently is recorded on the roadmap, with one rule that would cover both.

## Why

Each import-tier rule added one entry to a list and never retracted one, so an org package moving a template or renaming a preset left the old entry beside the new one in every consumer — the coupling the rendering invariant in [architecture.md](../architecture.md) describes.

## Turned down

- Appending the replacement as any addition is appended: the same input would become `[phpstan-baseline.neon, phpstan.neon]`, reversing which file overrides which, visible in the diff only as a moved line.
- Leading with the standard's entries, as `ComposerScript` places commands: it reverses the append decision, which makes the org entry the strongest where the later entry wins, and would move where adoption lands the entry in every family's fixtures.
- Dropping a project's trailing comment with the replaced value: the comment annotated the standard's slot, not the old path.

## Built

One family at a time, `PhpStanIncludedRuleset` first (2026-09-29): list key `includes`, over `NeonListWriter`'s new `readList()` and `removeEntries()` and an `ensureEntry()` that takes the entries it replaces.
