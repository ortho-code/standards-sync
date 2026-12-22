# The import family is per tool; concrete rules live under `Rules/`

- **Date:** 2026-07-17 (R2)
- **Area:** [design.md](../design.md), the rule library; [architecture.md](../architecture.md), the layers

## Decision

"Import" is the family's generic term (the tier is native *import*/extends); the classes are per tool: `PhpStanImportRule` first, later members per tool (`RectorImportRule`, a tsconfig-extends rule, …).
The formats proved not format-generic — a neon list entry, a PHP import line and a JSON key are three different edits with three different already-present checks — so the hedge of [0008](0008-rule-classes-per-family.md) ("a single rule + small applier where genuinely format-generic") resolves to per-tool classes for this family too.

- Noted for later, deliberately not forgotten: a generic `ImportRule` convenience on top of the per-tool classes may still come if the tail of tools grows long — build it over several real members, never first.
- `PhpStanImportRule` behaviour: target candidates in phpstan's own precedence (`phpstan.neon`, `phpstan.neon.dist`, `phpstan.dist.neon`), shared via `PhpStanConfigFile::target()` so no phpstan rule re-derives them; absent file → **the config is created**, holding just the import (revised from abstain during the build: enforcing the standard is the point and `withoutRule()` is the opt-out; the created config has no `paths:` — deliberately, the project maintainer owns their own parameters); missing `includes:` section → created at the top of the file (phpstan convention, and prepending disturbs nothing); already-present check = trimmed entry match with surrounding quotes stripped, inside the block-form section only (targeted edit, no parse-dump); an `includes:` in any other form (inline list) is refused at plan time with a convert-to-block-form message; inserted entries copy the section's existing indentation, else the file's detected indent, else a tab (neon's documented default); implements `ExplainsDrift`.
- **The entry mechanics moved to `Formats/Neon/NeonListWriter` (2026-08-04)** — section location, dash-entry scanning with quote-stripped matching (a neon fact: two spellings of one path are the same value), insertion copying entry indentation, creation at the top of the document, and the inline-form refusal.
  The rule kept what is genuinely phpstan's: the target, the section name, and its messages.
  This was deliberately *not* held for a second user: the never-first discipline governs creating a *new* abstraction from concrete cases, while the `Formats/` layer is decided, verified architecture (three writers, one cross-family reuse) being applied to a rule that predates it — see the alignment principle in [conventions.md](../conventions.md).
  The future YAML twin (deptrac's `imports:` rule) mirrors `NeonListWriter` as a per-format sibling.
  *(Extended 2026-09-29: the rule contributes to `includes`, so an include the standards stop declaring is retracted and a replacement takes its place — see [0053](0053-import-tier-rules-contribute-and-a-replacement-takes-its-place.md).)*
  *(Changed 2026-09-29: the per-format sibling became one writer both formats share — see [the deptrac entry](../history/deptrac-family.md#changed-2026-09-29--the-yaml-and-neon-list-writers-are-one-writer).)*
- **Rule library layout (settled with R2):** concrete rules live under a top-level `Rules/` tree — Rector's engine-vs-rules split — grouped per mechanism (`Rules/Block/`, which also hosts the marker machinery) or per tool (`Rules/PhpStan/`).
  deptrac forbids `Core → Rules`, so the engine provably never references a concrete rule; shared per-tool knowledge sits in the tool's directory (`PhpStanConfigFile`).
  *(Refined 2026-07-23: one folder per rule inside the group, and mechanism families under `Rules/General/` — see [the Rector revision](../history/rector-family.md#revised-2026-07-23-post-build-review--ship-the-import-only-park-the-floor-and-the-pin).)*
  Text primitives (`Lines::LINE_BREAK` + `split`/`join` as the LF-convention seam, `Indent::TAB`) live in `Core/Text/`; format defaults reference them instead of restating the character.

## Turned down

- One generic `ImportRule` + applier registry.
  The registry's only job would be rediscovering the file type the author already declared in the target, and a free target invites pointing a neon edit at `rector.php` — the mismatch per-tool classes make inexpressible (the same argument that put `target()` on the rule in [the contract](0004-the-rule-contract.md)).

## Built

2026-07-17: `PhpStanImportRule` (Tier A); the rule library moved under `Rules/` with a deptrac-checked `Core ↛ Rules` edge, and create-on-absent replaced abstention for imports.
Stress-tested the abstraction on a targeted single-line edit; the contract needed no change.
