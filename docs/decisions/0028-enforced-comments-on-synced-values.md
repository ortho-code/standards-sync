# Enforced comments on synced values

- **Date:** 2026-08-04
- **Area:** [design.md](../design.md), formats; [rules/](../rules/README.md)

## Decision

An opt-in `comment:` on value-writing rules, written with the enforced value and **enforced like it**: a missing, edited, or replaced comment is drift and is rewritten, so a project that lowers a floored value and re-annotates it sees value and prose revert together in one reviewed diff.
Leaning: a trailing comment on the enforced line, one unit in file and diff.
A project keeps its own annotations on the lines above — only the enforced line is owned.
Reordered 2026-08-04: designed and built *before* the psalm build (after the neon cleanup), so the written floor reaches consumers already explained.

The questions parked for the design phase (rules that write multiple lines; per-format viability — neon/yaml `#` and PHP `//` trail fine, XML cannot hold a comment inside a tag next to an attribute; reconciling with the floor's behaviour of *preserving* a project's own trailing comment, which inverts to *owning* that spot for rules that opt in), decided the same date:

- **The comment is enforced whenever configured, compliant values included** — one rule, no sub-cases: a configured comment means the line is org-annotated, so a stricter-than-floor `level: 8` gains the comment too, telling the maintainer the floor exists *before* they trip it.
- **Preserve when unconfigured, own when configured** — the recorded reconciliation: rules without a comment keep today's behaviour (a project's trailing comment survives every replace, pinned by the existing fixtures); a configured comment owns the spot, and a project's replacement annotation reverts together with any value drift in one reviewed diff.
- **Mechanics:** `NeonScalarWriter::write()` gained the optional comment (enforced on replace and carried into created lines and configs), and a new `ensureTrailingComment()` annotates a compliant line while keeping the value text verbatim — `max` stays `max`, a quoted spelling stays quoted.
  The canonical separator is ` # `; comparison is text-exact, so a deviating spelling normalizes.
- **Comment text:** org-authored free text, one non-empty line, refused at rule construction; content is otherwise free (the quote-aware comment boundary handles `#` inside values).
- **The XML verdict: no comment support** — an XML attribute has no inline position that reads as that attribute's comment, so the psalm family ships without; `ExplainsDrift` and the generated rule catalog carry the explanation there.
  Multi-line-writing rules (base configs, skeletons) are likewise out of scope — the comment is a property of one enforced line.
- **First adopter: `PhpStanMinLevel`** (param `comment:`), the line that motivated the feature.
  Pins would need per-leaf comments (a `PinnedValue` extension, its own small design), list and fluent entries need `# `/`// ` support in their writers — all adoptable later on this pattern.

## Why

It answers the `Write`-default's one weak spot — the written line explains itself, in the file and in the diff ("minimum level — raise freely; lowering is reverted on sync").

## Turned down

- Attaching the comment only to lines the rule writes: avoids a one-time comment-adding diff on compliant configs, but leaves exactly those maintainers unexplained until they first drift.

## Built

2026-08-04: the optional comment on `NeonScalarWriter::write()` plus `ensureTrailingComment()` for compliant lines, adopted by the floor (`comment:`).
