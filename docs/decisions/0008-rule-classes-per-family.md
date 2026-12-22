# Rule classes per family, not a what/how split

- **Date:** 2026-07-15 (R0, open choice 1)
- **Partly replaced** by [0016](0016-the-import-family-is-per-tool.md) on 2026-07-17: the import family went per tool too, so the "single rule + small applier" hedge found no genuinely format-generic family.
- **Area:** [design.md](../design.md), the rule library

## Decision

Split "what" from "how", or self-contained per-format rules?
The cleaner answer: instead of one generic `ManagedBlockRule` plus a separate apply-strategy, have **per-format rule classes** — `EditorConfigRule`, `GitignoreRule`, … — each self-contained, baking its format knowledge in (sharing a common `AbstractBlockRule` for the marker mechanics).
The format-specific class *is* the "how", so no separate strategy layer or `applicable()` pairing is needed, and it grows well — a contributor adds a `FooRule` for a new format.
Caveat: for format-*generic* families (an `ImportRule` that varies only by a small syntax detail across `phpstan.neon` / `rector.php`), N per-format classes are overkill — there a single rule with a tiny format-applier is lighter.

**Decided:** per rule *family* — per-format classes for the block family (resolves the split cleanly); a single rule + small applier only where a family is genuinely format-generic.
Note `.editorconfig` and `.gitignore` currently do identical block-placement, so they can start on one shared base and split when real format-specifics appear (editorconfig key-merge, gitignore line-union).

How one concern spanning several config formats is declared is [0015](0015-one-rule-per-format-through-a-family-factory.md).

## Turned down

- A generic rule plus a separate apply-strategy layer (the what/how split).
