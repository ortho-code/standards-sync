# `PhpStanMinLevel` reads only what is written; pins and the `Formats/` layer

- **Date:** 2026-07-17 (R3, first member)
- **Partly replaced** by [0030](0030-the-phpstan-floor-enforces-over-silence.md) on 2026-08-04: the floor creates on an absent config and always writes a missing level, and the `OnMissing` seam is removed.
- **Area:** [rules/](../rules/README.md), the PHPStan family; [architecture.md](../architecture.md), `Formats/`

## Decision

The first value-aware rule, and the first real abstainer.
Its semantics against phpstan's include-merge behaviour (the including file's scalar parameters override included ones):

- A written `level` below the floor is raised by a targeted replace of just the value (indentation and a trailing comment survive); at or above the floor — including `max` — the content returns unchanged, so in-sync falls out of the derived check.
- **A missing `level:` line follows the author's `OnMissing` choice** (`Core/Rule/OnMissing`, deliberately generic from day one — every future value-aware rule faces the same question).
  `Skip` (the default) leaves it to whatever owns the effective value: the rule is include-blind by design (resolving `includes:` needs filesystem access, breaking purity), and in an import-based setup the shared ruleset ships with the floor as its own level — pinned by a test in the org package, not the engine.
  `Write` writes the floor (first child of `parameters:`, or a new section at the end) for setups where nothing else supplies a level, which otherwise runs phpstan at its default level 0 with the floor silently unenforced.
  Skip is the default because writing is the dangerous direction: the project file wins phpstan's merge, so blindly writing the floor could *lower* a stricter imported level.
- Only the level line directly under `parameters:` counts (matched on the section's child indentation) — a nested `level` key from an extension (`type_coverage:`) is never touched.
- Composition with the import rule is fold order: the import rule declared first creates a missing config, and the floor rule then judges real content instead of abstaining (pinned by the `phpstan-family` scenario).
- **`PhpStanLevel` value object**: the level grammar — bounded 0..10, the `max` alias, quoted config values, refusal of unjudgeable values (`%level%`) — lives in one value object (`fromInt()`, `createMax()`, `fromConfigValue()`, `isAtLeast()`), because a bare `int` could not express a floor of `max` and left the grammar scattered as primitives in the rule.
- **`PhpStanPinnedValues` (2026-07-17)** — the third strength between import-defaults and bounds: *pin exact values the project may not override*.
  The import alone cannot stop overrides (the project file wins phpstan's merge); a pin rewrites deviations on every sync.
  Configured as a `PinnedValues` value object (nested string keys, scalar leaves — bool/int/string; list pinning is a separate union-semantics discussion, deferred).
  A pin always writes — no `OnMissing` (writing is its point) — and an absent config is created holding the pins.
  No `ExplainsDrift`: a pinned-value diff is self-evident.
  Org-author guidance, worth repeating wherever pins are documented: defaults belong in the imported ruleset; pin only what must not be overridden.
- **`Formats/` — format machinery is its own layer (2026-07-17).** The pin rule's editing mechanics (find a section, walk a key path, replace or insert a scalar line, create missing keys as a section's first child, missing top-level sections appended at the end) are facts about neon, not about phpstan, and they serve multiple rule families — unlike the block family's marker machinery, which has one family and lives with it.
  They live in `Formats/Neon/NeonScalarWriter`, a new deptrac layer: `Rules → Formats → Core`, and `Core ↛ Formats` keeps the engine format-blind.
  Still targeted line edits — no parse, no reserialization (the recorded anti-goal).
  Fail-loud where a scalar pin meets a section or a section path meets an inline value.
  `PhpStanMinLevel` migrates onto it when next touched.

The import rule's behaviour table is [0016](0016-the-import-family-is-per-tool.md).
