# The opening marker drops its parentheses

- **Date:** 2026-08-28
- **Area:** [design.md](../design.md), managed blocks; [architecture.md](../architecture.md), the rendering invariant

## Decision

The opening marker went from `<lead> >>> <label> (managed) >>>` to `<lead> >>> <label> - managed >>>`, a one-line change to `MarkerGrammar::OPEN_LINE`; `blockPattern()` is built from the rendered marker lines, so finding followed drawing with nothing else to update.

**Cost, and why now.** A block written by the previous marker no longer matches, so a sync appends a new block beside it rather than updating it; there is no removal mechanism, so stale blocks are deleted by hand.
That is 21 files across the local fleet today and would only grow, and no released consumer exists — the cheapest moment this change will ever have.
Recorded as breaking in the [changelog](../../CHANGELOG.md); v0.x carries no compatibility promise.

**Left open, and generalised.** That this was breaking at all is not a property of the marker but of how the engine recognises its own output: it matches the *current* rendering, records nothing about what earlier versions wrote, and never retracts.
Managed blocks are one instance; the verbatim-matched import entries and the paths inside them sit on the same coupling, and an org package moving a template triggers it without the engine changing at all.
Recorded as an invariant in [architecture.md](../architecture.md), carried as deferred work in [roadmap 0007](../roadmap/0007-compatibility-with-output-earlier-versions-already-wrote.md), and folded into the v1 BC-surface audit in [distribution.md](../distribution.md).

## Why

PHP's `parse_ini_string()` refuses a line containing parentheses, and a naive INI parse is how some tools read `.editorconfig` — ECS's `withEditorConfig()` is the case that surfaced it.
Probed precisely: `# >>> label >>>` parses, `# >>> label - managed >>>` parses, `# >>> label (managed) >>>` and `[managed]` do not, and an ordinary `#` comment is fine.
So a managed block in an `.editorconfig` made that file unreadable to any such tool — the standard's own file defeating a tool the standard configures.

## Turned down

- Dropping the word entirely (`>>> label >>>`): the word tells a reader the block is tool-owned.
- Teaching the matcher both spellings: a permanent cost for a one-time migration.
