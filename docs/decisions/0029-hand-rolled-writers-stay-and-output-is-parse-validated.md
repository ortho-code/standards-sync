# The hand-rolled writers stay, and synced output is parse-validated in tests

- **Date:** 2026-08-04
- **Partly replaced** by [0035](0035-validation-fails-loud-on-a-missing-parser.md) on 2026-08-12: a validator lacking its parser now throws instead of skipping.
- **Area:** [conventions.md](../conventions.md), the backend re-assessment rule; [architecture.md](../architecture.md), `Formats/`

## Decision

From a deliberate cross-family review of the two format families against each other and against third-party alternatives, run after the same-day extractions.
The fixes it found are recorded in [the review's findings](../history/rule-model.md#found-2026-08-04--the-cross-family-review-of-the-neon-and-php-writers).

- **Synced output is parse-validated in tests.** nette/neon sits in the engine's require-dev only; `SyncFixtureTester` parses every synced `.neon` and fails loud on broken output, guarded by `class_exists` so org-package suites run without the dependency (and gain the check by installing the parser themselves).
  Extends per format as families land: symfony/yaml for deptrac, the XSD via ext-dom for psalm.
  **Extended 2026-08-05, the XML tier:** every synced `.xml` must be well-formed — unguarded, since ext-dom is a hard engine requirement — and a psalm config (`psalm.xml`, `psalm.xml.dist`, `psalm.dist.xml`) is additionally `schemaValidate`d against psalm's shipped `config.xsd` when vimeo/psalm is installed in the running suite (inert in the engine's own suite, where psalm cannot sit beside phpunit 13; org suites gain it by installing psalm), replicating psalm's own missing-xmlns injection so the check accepts exactly what psalm accepts.
  **Split 2026-08-05 into per-format validator classes** (`Testing/Validation/`: the `SyncedFileValidator` contract with Neon, Xml, and PsalmConfig validators, the tester holding the list as a constructor default): the tool-level psalm schema check now sits beside, not inside, the XML format check; each failure path is unit-tested against its validator directly; a format landing later (yaml, json) is a new file plus one list entry.
  Behaviour-preserving — the scenario suite passed with zero fixture changes.
- **The third-party position, verified from installed source rather than recall:** nette/neon's parser is not value-only — its AST nodes carry token positions (`Node::$startTokenPos`/`$endTokenPos`, `$startLine`/`$endLine`) over a lossless token stream in which comments and whitespace are first-class tokens, so byte-exact parser-backed locating (parse to find, splice the original text) is feasible with no formatting loss.
  nikic/php-parser is the PHP-side counterpart (full position attributes; Rector's format-preserving printing builds on it); YAML has no position-aware PHP parser, so the future deptrac writer stays hand-rolled either way.
  The hand-rolled writers stay for now — small, loud, direct-tested, and now parse-validated — but the door is architectural, not aspirational: rules depend on the `Formats/` API only (deptrac-enforced), so a parser-backed backend is an internal swap whose acceptance bar is the scenario suite with zero fixture changes.
  The standing re-assessment rule lives in [conventions.md](../conventions.md).
- Minor notes from the sweep, accepted as-is: `FluentChainWriter::findCall()` is comment-blind, but its failure direction is a loud false refusal, never a bad edit; a PHP-side `read` operation becomes necessary the day the parked Rector floor/pin unpark; the neon read/write walk duplication stays (its divergence points are exactly the branch points a shared walker would need flags for); no `PhpIndent` extraction while `FluentChainWriter` is its only user.
