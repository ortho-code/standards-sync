# The YAML and neon list writers are one writer

- **Date:** 2026-09-29
- **Area:** [architecture.md](../architecture.md), `Formats/`

## Decision

Partly replaces [0036](0036-deptrac-imports-entry-over-the-first-yaml-writer.md), which made `YamlListWriter` a per-format sibling of `NeonListWriter`, with divergences owned by each grammar.

`Formats/BlockList/BlockListWriter` holds the entry pattern, the section scan and the three edits, and takes one argument, the indentation default; `Formats/Scalar/InlineScalar` holds the unquoting and comment rules both formats share.
`NeonListWriter` and `YamlListWriter` stay as the rules' entry points, each passing its format's default; `NeonValue` keeps `render()` and passes its unquoting and comment splitting on to `InlineScalar`, so `NeonScalarWriter` and `PhpStanLevel` are unchanged; `YamlValue` and `YamlIndent::fromLines()` went with their last user.
The list edits are tested once, in `BlockListWriterTest`; each format's suite keeps its default and its entry points.

## Why

Once the neon writer followed neon's grammar ([the fix](../history/rule-model.md#fixed-2026-09-29--the-neon-writers-follow-neons-grammar-for-comments-and-list-entries)), no divergences were left but the indentation default: both formats take the same entry lines, and `NeonValue` and `YamlValue` held the same unquoting and comment code, quoting behaving alike in both parsers (`'it''s'`, a backslash inside single quotes, `\t` inside double ones).
The twins had been edited identically twice, in the 2026-08-12 alignment and when both gained `readList()`, `removeEntries()` and a replacing `ensureEntry()`.

## Turned down

- A grammar interface each format implements: its implementations would have handed two of its three methods to identical code, a shape already obsolete when written.
- An abstract base with static hooks: inheritance in `Formats/` over all-static classes.
- Leaving the twins: the next edit to either would have been the third identical one.

## Built

2026-09-29: `BlockListWriter` over the shared `InlineScalar` rules, each format passing its indentation default.
