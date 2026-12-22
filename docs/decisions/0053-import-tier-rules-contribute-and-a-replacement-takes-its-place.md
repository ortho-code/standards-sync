# The import-tier rules contribute to their lists, and a replacement takes its predecessor's place

- **Date:** 2026-09-29
- **Area:** [design.md](../design.md), the import tier; [architecture.md](../architecture.md), the rendering invariant; [roadmap 0016](../roadmap/0016-one-placement-rule-for-every-list-contribution.md)

## Decision

`ContributesToList` and the lock remove the coupling for these rules as they did for composer scripts: the lock records the rendered entry, so a moved path, a changed rendering or a dropped declaration is retracted on the next sync, while an entry the lock never recorded — anything written before, or by the project — stays.
Nothing changes for an org author: the constructors are as they were, and declarations of one tool's import now merge in declaration order, a path declared twice counting once.

**Where a missing entry lands.** It takes the place of the first entry the rule retires that the list still holds, keeping that line's indentation and trailing comment, since those belong to the slot rather than to the value; with none left it goes after the list's last entry, where every import family places an addition (recorded with the renovate design, [0039](0039-renovate-one-candidate-aware-rule-and-applies-at-path.md)); retired entries left over are removed.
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

One family at a time, all on 2026-09-29.

**PHPStan**, first: `PhpStanIncludedRuleset`, list key `includes`, over `NeonListWriter`'s new `readList()` and `removeEntries()` and an `ensureEntry()` that takes the entries it replaces.

**Rector**: `RectorBaseSet` implements `ContributesToList` with the list key `withSets`.
The lock records the rendered entry (`__DIR__ . '/…'`), so a moved set file is retracted and its successor takes its line, trailing comma and comment included; a set nobody declares any more is removed; declarations merge, a set declared twice counting once.
`FluentChainWriter` gained `readArrayEntries()` and `removeArrayEntries()`, and `ensureArrayEntry()` takes the entries an entry replaces; its array scan is shared by all three.
A spelling the lock never recorded is still the project's: a hand-written variant of the entry stays beside the canonical one, as before.

**ECS**: `EcsBaseSet` implements `ContributesToList` with the list key `withSets`, as its Rector twin does.
The additive tier layering of [0020](0020-tool-imports-layer-additively-across-org-tiers.md) keeps its outcome: a second tier's set now merges into the base tier's declaration instead of folding after it, and the consumer config still carries both entries in declaration order, pinned by the `Ecs/Family` scenario, whose lock records both.

**Deptrac**: `DeptracImportedDepfile` implements `ContributesToList` with the list key `imports`.
The lock records the depfile path, so a moved depfile is retracted and its successor takes its line, trailing comment included; a depfile nobody declares any more is removed; declarations merge, a depfile declared twice counting once.
`YamlListWriter` gained `readList()` and `removeEntries()`, and `ensureEntry()` takes the entries an entry replaces, the same operations its neon sibling gained, including for entries at the section's own indentation.
The union semantics recorded in [0026](0026-the-deptrac-family-shares-layers-via-yaml-imports.md) still govern what the imports mean to deptrac; retraction changes only which imports the file carries.

**Renovate**, the last import-tier rule: `RenovateExtendedPreset` implements `ContributesToList` with the list key `extends`.
The lock records the preset reference, so a renamed preset is retracted and its successor takes its span, in its quote style and with the project's trailing comment kept, or with the enforced comment where one is declared; a preset nobody declares any more is removed.
Declarations merge, a preset declared twice counting once with its first declaration's comment, and the first declaration's `createAs:` standing for all — so two standards extending presets with different creation formats merge in whichever config the repository has, which the engine's merge per resolved file ([0052](0052-contributions-merge-per-resolved-file.md)) made possible; the `Engine/ListContributions` scenario pins it.
A preset and its comment became one value object, `Preset`, since a merged rule carries several; the constructor and its validation messages are unchanged.
`Json5ListWriter` gained `readList()` and `removeEntries()`, the latter taking an entry's whole line with its comment when the line holds its separating comma or ends the list, and only its separating comma otherwise, so a leading-comma list stays valid; `JsonObjectWriter` gained `removeListEntries()`, collapsing a list that loses its last entry to `[]`; both `ensure` operations take the entries an entry replaces.
The drift explanation names an unannotated entry only when nothing else explains the drift, and asks the JSON5 writer rather than guessing from the text, since a comment is enforced only where the grammar has comments.
Still open, and unchanged by this: with no renovate config at all, two such standards create one file each ([roadmap 0013](../roadmap/0013-rules-that-share-a-file-but-not-its-creation-candidate.md)).
