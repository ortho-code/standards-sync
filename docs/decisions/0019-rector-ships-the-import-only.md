# Rector ships the import only; rules are artifact nouns; one folder per rule

- **Date:** 2026-07-23 (post-build review)
- **Area:** [rules/](../rules/README.md); [conventions.md](../conventions.md), naming

## Decision

Partly replaces [0018](0018-the-rector-family.md).
All three rules were built and green; review kept only the import.
`RectorMinLevel` and `RectorPinnedCall` solve problems no consumer has yet — the "members follow as real needs appear" discipline applies to them too, and shipping them would freeze names already flagged as doubtful before any real use.
What stays recorded for when a need appears:

- The floor's semantics in 0018 stand, with one design change: **no `RectorLevelCategory` enum** — the category arrives as the tool's own method name in a validated string, per the strong-typing principle this review produced (see [conventions.md](../conventions.md)): an enum re-enumerates a tool-owned open set and goes stale the day Rector ships a new category, while importing Rector's own constants would make the tool a composer dependency of every consumer (see [distribution.md](../distribution.md) on the package split).
  `OnMissing::Write` as the Rector default (the inversion) stands.
  *(2026-08-04: moot — the seam is removed; a shipped Rector floor simply always writes.)*
- The pin's semantics in 0018 stand (textual whole-call match, normalization to the pinned text, the `withSkip()` limit).
- `FluentChainWriter` ships only the array-entry operation the import needs; the scalar-replace and call-append operations return with the parked rules — no unused machinery.
- **Naming (settled 2026-07-23, after the first dogfood): rules are named as the artifact the org declares, in the tool's own vocabulary, without a `Rule` suffix** — `ManagedBlock`, `PhpStanIncludedRuleset` (param `ruleset:`), `RectorBaseSet` (param `set:`), alongside the existing `PhpStanMinLevel` / `PhpStanPinnedValues`.
  "Import" stays the family's generic term in these docs (the Tier A mechanism), per [0016](0016-the-import-family-is-per-tool.md).
  **The tool prefix stays despite the namespace repeating it** (`Rules/PhpStan/MinLevel/PhpStanMinLevel`): the short class name is what stands alone at the declaration site, and an org config mixes tools — unprefixed rules read ambiguously (`new MinLevel(…)` — whose?), collide across tools the moment a second tool grows a same-named rule (forcing per-consumer import aliases that reinvent the prefix inconsistently), and collide today inside `PinnedValues/`, where the rule would shadow the `PinnedValues` value object.
  Rector/PHP-CS-Fixer go unprefixed because each serves one tool and consumers reference FQCN strings, not side-by-side constructors.
  Earlier decision records keep the names they were decided under; `ManagedBlockRule` → `ManagedBlock` and `PhpStanImportRule` → `PhpStanIncludedRuleset` applied with this decision.
- Layout refinement, applied engine-wide: **one folder per rule** — the rule class plus its supporting classes (`Rules/PhpStan/MinLevel/` holds the rule and `PhpStanLevel`); mechanism families live under `Rules/General/` (`Rules/General/ManagedBlock/`); shared per-tool knowledge stays at the tool root (`PhpStanConfigFile`, `RectorConfigFile`).
  Unit tests mirror `src/`; scenario tests mirror the rule folders too, each holding its test class and `fixtures/` (`tests/Scenario/Rector/Import/fixtures/…`), with cross-rule compositions in a `Family/` folder beside the rule folders.

## Why

For the naming: an org config is a declaration of desired state, so artifact nouns read as declarations (`new RectorBaseSet(…)` = "this is our base set" — "base" fits the layering model, where a second-tier org ships its own base set that may nest the parent's); the `Rule` interface and the `Rules/` tree already say what kind these are; and the folder-per-rule layout makes the rule its folder's namesake, so rule-vs-support stays unambiguous (`MinLevel/PhpStanMinLevel` is the rule, `PhpStanLevel` is support).

## Turned down

- **Considered and set aside, revisit welcome:** the ecosystem-style mandatory suffix (Rector's `*Rector`, PHP-CS-Fixer's `*Fixer`, CodeSniffer's `*Sniff`) — unambiguous at any distance from the declaration, but it forces mechanism-flavoured names (`PhpStanIncludedRulesetRule` stutters, pushing back to `PhpStanIncludeRule` and giving up the artifact convention); revisit if rule class names start circulating far from their declaring config or the rule-vs-support distinction bites in practice.
- `RectorSetRule` / `RectorRequiredSet` / `RectorSharedSet`: mechanism-flavoured, too heavy, or provenance-over-obligation.
