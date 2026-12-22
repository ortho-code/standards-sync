# Renovate: one candidate-aware rule across both grammars; the `AppliesAtPath` seam

- **Date:** 2026-08-13
- **Area:** [rules/](../rules/README.md), the renovate family; [design.md](../design.md), the `Rule` contract

## Decision

The design phase, run the same day over the verified surface of [0037](0037-the-renovate-family-is-next.md).
The finding that shaped everything: a pure rule sees only its own file's content, so no two-rule split can express "create `renovate.json` unless `renovate.json5` exists" — and getting that wrong produces dead text, because Renovate silently reads only the precedence winner (a json rule creating beside a consumer's `renovate.json5` kills that entire config).
All names therefore live in **one `FileTarget`**, where resolution sees everything at once and the existing same-side refusal already covers the confused repo — `renovate.json` beside `renovate.json5` refuses today with the standing "remove all but one" message, zero new engine code.
What is genuinely new is that the rule must know *which candidate resolved*, because grammar hangs on the filename.

- **One rule, `RenovateExtendedPreset`**, target carrying all names, grammar dispatched on the resolved name — one small, visible match owned by the family: `.json5` means JSON5, every other name means strict JSON, and a resolved `.jsonc` name refuses (the deferral of [0038](0038-renovate-first-cut-refinements.md)), as does JSONC-lenient content in a strict-JSON name.
  One concern is one rule identity: `withoutRule(RenovateExtendedPreset::class)` disables the whole concern.
  This revises the promotion scope's *phrasing* — "both per-format rules" became one rule spanning both grammars — while the substance, json5 fully in the first cut, stands.
- **The seam: `AppliesAtPath`, an opt-in interface beside `ExplainsDrift`** — `applyAt(Path $path, ?string $content): ?string`, called by the engine's fold in place of `apply()` for rules that implement it; the resolved target is already in hand there, so the dispatch is one line.
  `apply()` delegates to `applyAt()` with the first candidate, documented as "no path means the creation candidate's grammar".
  Purity holds: the path is data passed in, never filesystem access.
  Deliberately **not** retrofitted onto other families — their candidates are same-grammar name variants, and resolved-path ignorance is a feature of the pure-transform contract, not a gap.
  One recorded future adopter: `ManagedBlockRule`'s mixed-comment-syntax refusal, whose R0 note named "a per-candidate contract seam" as its mechanism ([0015](0015-one-rule-per-format-through-a-family-factory.md)) — the seam now exists; adoption still waits for a real case.
- **The candidate list is renovate's static set**: `renovate.json{,c,5}`, the same triples under `.github/` and `.gitlab/`, `.renovaterc` and `.renovaterc.json{,c,5}`.
  The jsonc names are candidates that refuse when resolved, so a repo carrying one is never shadowed by a created root file.
  `package.json` is out by construction (deprecated upstream, scheduled for removal).
  The dynamic platform directories (`.bitbucket/…` and kin) are deferred until a real consumer repo carries one — the R0-recorded optional constructor override is the ready mechanism.
  Residual, stated: the engine is forge-blind, so a lone `.github/renovate.json` is synced even where the platform filter would ignore it — honoring the file's evident intent beats creating a root file that would kill it on the matching forge.
- **The org chooses the creation format: `createAs:`, a `RenovateConfigFormat { Json, Json5 }` enum defaulting to `Json`** (renovate's own onboarding default).
  The engine fact this rides on, recorded here because the design leans on it: since the dist-policy rewrite, candidate *order* matters only for creation — a lone existing file wins whatever its name, several existing files refuse — so the preference is expressed by `RenovateConfigFile::target(createAs:)` putting the preferred name first, with no engine change.
  Consequence, stated plainly: a repo that already has `renovate.json` is synced there even under a json5-preferring org; the repo renames once if it wants json5 — the dist decision's rename-once stance.
  The enum is legitimate under the strong-typing convention: it is the closed set of grammars this family writes, not renovate's open surface.
  The `preset:` value stays a validated primitive (non-empty, one line) for exactly the opposite reason.
- **The entry appends.** Presets merge left-to-right and the file's own keys win, so appending makes the org preset the strongest preset while the consumer keeps both native escape hatches (`ignorePresets`, own keys) — and every import family appends.
  Entry match is decoded string equality, so spellings match.
- **Writers.** `JsonObjectWriter` gains `ensureListEntry()` — the JSON sibling of `YamlListWriter::ensureEntry()`; the existing `writeList()` owns a list wholesale, which must not clobber consumer entries.
  A new `Formats/Json5/Json5ListWriter` handles the other grammar: comment- and quote-aware scanning (`//` and `/* */`, single- and double-quoted strings with escapes, unquoted keys, trailing commas), decoded comparisons, insertion copying sibling entry style.
  The backend re-assessment every new `Formats/` member owes was run: no position-aware JSON5 parser exists in PHP — colinodell/json5 (the ecosystem's parser, active, decode-only `json5_decode()`) exposes no positions — so hand-rolled stands for the seventh member; the parser joins require-dev to power `Testing/Validation/Json5Validator`, fail-loud per [0035](0035-validation-fails-loud-on-a-missing-parser.md).
  JSON5's comments re-import the comment-boundary corruption class the neon writers were bitten by; the quote-aware lessons port from birth.
- **The enforced comment is adopted at birth — the first list-writer adoption of the 2026-08-04 pattern** ([0028](0028-enforced-comments-on-synced-values.md)).
  An optional `comment:` on the rule, written and enforced as a trailing comment on the entry line, json5 only by format capability — a strict-JSON config carries the standard unexplained, the XML verdict's analog, with `ExplainsDrift` covering it.
  Caveat recorded and accepted: renovate's own opt-in config-migration PR strips every json5 comment (`JSON5.stringify`, see the facts in 0037), and the next sync re-adds ours — "enforced like the value" working as decided.
- **Reaffirmed on request: rules keep knowing their writers.** Asked at this design: should a rule not know which writer it uses?
  That is the R0 "what/how split" and the R2 "generic rule + applier registry" rejection — a dispatcher would only rediscover what the target already declares, and the hardcoded pairing is what makes cross-format mismatches inexpressible.
  The decided decoupling level stands one layer down: rules depend on the `Formats/` API only (deptrac-enforced), so backend swaps stay invisible; the renovate rule's grammar dispatch is family knowledge in one visible place, not a general mechanism.
  Held with a named revisit trigger (same discussion): the question returns when a tool family genuinely spans disparate formats (yaml / php / xml — the Symfony shape the multi-format decision anticipates); whether the rule remains the place that states the format choice, or another layer earns it, is then re-examined against the real cases.

**Build scope (phase 6):**

1. `Core/Rule/AppliesAtPath` and the one-line dispatch in `Engine::foldFile()`.
2. `JsonObjectWriter::ensureListEntry()`; `Formats/Json5/Json5ListWriter`; `Testing/Validation/Json5Validator` with colinodell/json5 in require-dev.
3. `Rules/Renovate/`: `RenovateConfigFile` (the target and the creation-format ordering), `RenovateConfigFormat`, `ExtendedPreset/RenovateExtendedPreset` (`preset:`, `createAs:`, `comment:`; `ExplainsDrift`).
4. Fixtures per the behaviour-catalog rule: created-from-nothing in each format; entry appended; `extends` created in an existing config; in-sync byte-identical; the json5 set (append preserving comments, single-quote and unquoted-key files, comment enforced and re-added); refusals as integration tests per the delete-refusal precedent (lenient json, a resolved jsonc name, both formats existing); a json5-only repo syncing json5 as a resolution scenario; the org family fixture.
   Within-phase details flagged: created-file indent width, sibling quote-style copying, non-string array entries.
5. Docs riding the build: the roadmap's Next entry, the promotion bullet's revision note, and the R0 candidate-note cross-reference to this seam.

Org wiring follows as phase 7: the preset repo (`default.json` in the org package's own repository, a `local>` entry), verified live in the test consumers.

## Turned down

- Two naive per-format rules: the dead-text creation hazard above.
- Two rules sharing the full candidate list and each abstaining unless the resolved name is theirs: needs the same seam, splits one concern across two disable identities, duplicates the name-list knowledge.
- A content-sniffing single rule: grammar from content alone cannot distinguish a commented `renovate.json` from json5, so it cannot implement the decided refusal.
- A plan-time per-candidate rule factory: a new pipeline concept with a target-before-rule chicken-and-egg; the parked per-root factory's cousin, far heavier than one interface.
- Widening `apply()` itself: a widened parameter breaks every implementor — the R0 asymmetry rule.
- A first-class family-settings holder ("FamilyRule"): with one rule the family's settings collapse onto its constructor, shared per-tool knowledge already has a home in the config-file class (the `PhpStanConfigFile` pattern), and the first-class rule-family concept stays parked with its recorded trigger (family-level disabling or reporting).

## Built

2026-08-13, in the five steps above; all three suites and deptrac green, the new classes covered by the existing directory collectors.
What the build settled beyond the design:

- **The flagged within-phase details:** a created config uses the format layer's shared four-space default — renovate re-detects indentation per file, so cross-format consistency inside `Formats/` won over renovate's own two-space habit; insertion copies the sibling entries' quote style (`renderLike`) and the sibling member's key spelling including bare identifiers (`renderKeyLike`), falling back to double quotes; non-string list entries never match and are left untouched.
- **Creation mechanics:** the json5 writer owns creation end to end (empty content becomes the document, trailing newline included); the json side seeds `"{}"` in the rule and appends the newline there, since `ensureListEntry` edits existing text byte-preservingly.
- **The refusals live at the rule** (`assertStrictJson` and the jsonc check in `applyAt()`, with the tool-named messages), so the JSON writer's generic validation never fires in practice; they are pinned in the rule's unit test — apply-level behaviour needs no fold — while the both-formats refusal and lone-file-wins resolution are pinned in the `TargetResolver` integration test against the family's real target.
- **The comment-position boundary:** an entry that does not end its line (a one-line list) carries no comment — the json5 analog of the XML verdict, pinned by a unit case; a deviating spelling of the canonical comment normalizes as collateral of enforcement, never as a reason to edit.
- **The validator:** colinodell/json5 v3.0.0 in require-dev; its `SyntaxError` extends `JsonException` (verified from the installed source), so `Json5Validator` catches exactly what `JsonValidator` does.
- **Two corruption-class defects the self-review caught, fixed with pinned regressions:** the json5 writer's line-anchored insertion landed the new entry past a closing bracket sharing the last entry's line (list and object member alike — both now append inline there), and a comma on a later line was mistaken for the trailing-comma style, dropping the separator between the last and the new entry — a leading-comma list now stays valid.
- Seven scenario fixtures: creation in each format (the json5 one annotated), the entry appended, the list created, in-sync byte-identical, the json5-only repo synced in place with nothing created, and the compliant entry gaining the enforced comment.

**Org wiring 2026-08-13** — the family's closing phase, verified live in the test consumers.
The engine-relevant fact it confirmed: an org ships its preset in its package repository itself — the renovate bot fetches presets over the forge API, never from a composer install, making the preset the first shared artifact an org composer package cannot deliver; the repository doubles as the preset home, and the root is where renovate's own preset convention looks.
An org should pin its preset file's parseability in its own suite — a broken preset would fail every consumer's renovate run at once.
