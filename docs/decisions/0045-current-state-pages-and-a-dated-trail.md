# The docs split into current-state pages and a dated trail

- **Date:** 2026-08-28
- **Partly replaced** by [0070](0070-decisions-are-numbered-records.md) on 2026-12-22: the decisions left the trail for numbered records; the split between current-state pages and history stands.
- **Area:** [docs/README.md](../README.md)

## Decision

The record and the current-state documentation were one interleaved genre until this date — dated entries carrying the living exposition between them.
The split moved the trail to `history/` and distilled the current state into [design.md](../design.md), the roadmap, and the existing current pages.
This deliberately narrows the earlier "no hand-written state pages" decision (recorded with the testing rules, [0012](0012-each-rule-ships-fixtures-and-the-catalog-is-generated.md)): the generated catalog remains the only current view *of the rule library*, while the design core and the roadmap gained hand-written current pages.

## Turned down

- The status quo: the mixed record had reached its recorded structural limit, and its process narration was where private context kept creeping into a now-public repo.
