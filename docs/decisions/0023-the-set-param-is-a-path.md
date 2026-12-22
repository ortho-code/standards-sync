# The base-set param is a path; the rule renders the entry

- **Date:** 2026-08-02
- **Area:** [rules/](../rules/README.md), the Rector and ECS families

## Decision

Raised during the ECS build and applied to both fluent base-set rules (`RectorBaseSet`, `EcsBaseSet`) in one change:

- The constructor takes the set file's path relative to the consumer project root (`set: 'vendor/acme/standards/config/rector.php'`), not PHP expression text.
  The rule renders the canonical entry (`__DIR__ . '/<path>'`) itself — the org author passes data, not code, which also aligns the PHP rules with the neon rule (`PhpStanIncludedRuleset` always took a plain path and owned the format's quoting).
- Narrowing, accepted: the rule can only manage `__DIR__ . '/<relative path>'` entries; a `SetList::…` constant in the consumer config is inexpressible.
  That matches the artifact — registering the org's shipped set file is the rule's whole job, and tool-set defaults belong in the imported set file itself (the org-author doctrine of [0017](0017-phpstan-min-level-reads-only-what-is-written.md)), where org packages already declare them.
- Unchanged: the already-present check matches the (now rendered) entry text verbatim with no quote-stripping — two spellings of one path are different expressions; a deviating hand-written spelling reads as absent and the canonical entry is added beside it, as before, now less likely since the org side no longer chooses a spelling.

## Why

Gained: real validation — relative-only via `Path`, and expression-looking input (`__DIR__`, quotes) refused at construction with a pass-the-path message — instead of unvalidatable code-in-a-string that a typo would write verbatim into every consumer config.
