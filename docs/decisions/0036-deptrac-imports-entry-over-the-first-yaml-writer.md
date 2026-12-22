# Deptrac: the imports-entry rule over the first YAML writer

- **Date:** 2026-08-12 (R3, sixth tool)
- **Partly replaced** by [0058](0058-one-list-writer-for-yaml-and-neon.md) on 2026-09-29: the neon and yaml list writers became one writer, since neon's grammar turned out to share all but the indentation default.
- **Area:** [rules/](../rules/README.md), the deptrac family; [architecture.md](../architecture.md), `Formats/`

## Decision

The design pass [0026](0026-the-deptrac-family-shares-layers-via-yaml-imports.md) called for.
No real consuming org was named at the opening; the design was validated against a representative Domain/Application/Infrastructure template, and the org question stays open for when an adopting org exists.

**Verified at the design pass (deptrac 4.6.2 installed source + probes), amending 0026's facts:**

- **A bare scalar imports entry is valid.** Deptrac's YAML config loads through symfony DI's `YamlFileLoader`, whose `parseImports` coerces a non-array entry to `['resource' => $entry]` — so `- vendor/<name>/templates/deptrac.yaml` works as a plain list entry beside the recorded `- { resource: <path> }` mapping form.
  Probe-confirmed end to end: an imports-only consumer config loaded the imported layers + ruleset and flagged a seeded violation.
  The writer therefore needs no mapping syntax, making it an exact `NeonListWriter` twin.
- **A `paths:`-less run does not fail loudly — it analyses `src/`.** 0026 expected the created-on-absent config (just the import) to fail loudly at the maintainer; instead deptrac's `Configuration` gives the `paths` node `addDefaultChildrenIfNoneSet()` with `defaultValue('src/')`.
  Probed both ways: with a `src/` directory the default analyses it (violations exit 1); without one the run refuses loudly ("Path …/src is not a directory or is not readable", exit 1).
  Enforce-over-silence holds either way — the standard runs or the failure is loud — so the created-config decision stands on the phpstan precedent unchanged.
- **A duplicate import of the same resource is harmless**: probed with the same file imported twice (bare scalar + mapping spelling) — no error, identical analysis.
  This prices the matcher decision below: an unrecognized spelling costs a one-time visible duplicate, never a broken run.
- `ConfigFileResolver` re-confirmed: a single default candidate, `deptrac.yaml` in the working directory — no dist variants, no interaction with the resolution policy.

**Decisions:**

- **Rule name: `DeptracImportedDepfile`, param `depfile:`** — "depfile" is deptrac's own noun for its config artifact (its own refusal message: "No 'paths' defined in the depfile."), and the param names what the referenced file *is*, paralleling `PhpStanIncludedRuleset(ruleset: …)`.
- **Scalar-only entry matching.** The writer matches entries on their unquoted, comment-stripped scalar value; a consumer's `- { resource: … }` spelling is not recognized and gains the bare entry once beside it — visible in the reviewed diff, verified harmless, idempotent afterwards (the `FluentChainWriter` block-comment bargain).
- **The created config holds just the import** (the phpstan precedent): the maintainer owns their parameters, and deptrac's own `src/` default (above) covers the common layout while the uncommon one fails loudly at the maintainer.
- **`YamlListWriter` mirrors `NeonListWriter`** (the per-format sibling the R2 note promised), with divergences owned by yaml's grammar: entries are recognized at the section's own indentation (zero indent is valid yaml, invalid neon); the dash must be followed by whitespace (`-x` is one scalar in yaml, and `---` document markers must not read as entries); full-line comments inside the section are skipped rather than section-ending (a commented entry list is routine yaml); the section-header match is comment-tolerant (`imports: # note` is still the section — an unmatched header would prepend a duplicate key, which is a parse error in yaml); `YamlIndent` defaults to two spaces (yaml forbids tabs as indentation, so neon's tab default cannot carry over); `YamlValue`'s comment boundary requires preceding whitespace (`foo#bar` is one scalar).
  The comment-skip and header-comment tolerance exceed the neon twin deliberately — recorded as an alignment candidate for `NeonListWriter` in a later behaviour-preserving pass, not applied to neon in this phase.
  **Aligned 2026-08-12:** `NeonListWriter` adopted both the same date — comment lines inside the section are skipped, and a trailing comment on the section header no longer reads as the inline form — with unit tests mirroring the yaml twin's.
  The remaining divergences are the grammar-owned ones.
  *(Corrected 2026-09-29, verified with nette/neon: zero indent is valid neon too — `includes:\n- a.neon` decodes to a list — and neon shares the other two yaml rules above, the dash needing whitespace after it and a `#` opening a comment only after whitespace. So of these divergences only the indentation default is real; the neon writer now follows neon's grammar — see [the fix](../history/rule-model.md#fixed-2026-09-29--the-neon-writers-follow-neons-grammar-for-comments-and-list-entries).)*
- **Backend re-assessment** (the standing rule in [conventions.md](../conventions.md), due at every new `Formats/` member): the 2026-08-04 finding stands — PHP has no position-aware YAML parser, so the hand-rolled targeted edit is the only format-preserving option; synced `.yaml`/`.yml` output is parse-validated in tests through the new `YamlValidator` (symfony/yaml, require-dev only, `class_exists`-guarded like the neon validator — org suites that adopt deptrac gain the check automatically through deptrac's own symfony/yaml dependency).
  *(The guard semantics were revised the same date — a missing parser now fails loud; see [0035](0035-validation-fails-loud-on-a-missing-parser.md).)*

## Turned down

- `DeptracImportedLayers` (the family pitch's headline, but the template carries the ruleset too, and the path is not "layers"), `DeptracImportedArchitecture` (not a config-artifact noun on deptrac's surface), `DeptracImportedRuleset` (collides with deptrac's own `ruleset:` key, which is only the allow-matrix).
- Unwrapping the single-key mapping form: it puts symfony-DI vocabulary (`resource`) into a format-generic YAML writer, or grows an equivalent-spellings dimension on the writer API, for a marginal spelling.
- Writing a `paths:` guess into the created config: inventing consumer knowledge the maintainer owns.

## Built

The same date: `Formats/Yaml` (`YamlListWriter`, `YamlValue`, `YamlIndent`) with direct unit tests; `Rules/Deptrac/ImportedDepfile/DeptracImportedDepfile` + `DeptracConfigFile`; the `ImportedDepfile` scenario fixtures (from-scratch, insert-into-section, creates-section, already-imported); `YamlValidator` wired into `SyncFixtureTester`'s default list.
Org wiring (the template, the tool requirement, the check command) follows as its own phase.
**Wired 2026-08-12**, verified live in the test consumers.
