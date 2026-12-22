# One rule per format, declared once through a family factory; candidates are name variants

- **Date:** 2026-07-16
- **Area:** [design.md](../design.md), resolution and the rule library

## Decision

Extends [0008](0008-rule-classes-per-family.md) with multi-format config, rule families, and the block-format guard.

One concern across config formats (Symfony `foo.php` / `foo.yaml` / `foo.xml`) = one rule per format, each abstaining while its file is absent (the symmetric null), so the repo's chosen format is acted on and the others stay silent; the org package decides which format's rule creates when none exist.
Declaring the same values per format would drift and a format could be forgotten, so a *family factory* declares the config once and returns the per-format rule set.
A first-class rule-family concept between `RuleSet` and `Rule` is deferred until factories prove insufficient (family-level disabling or reporting would be the trigger).

The guard against invalid pairings is that the block family refuses formats it cannot mark: `json` (no comments at all) and `xml`/`html` (only enclosed `<!-- -->` comments — the marker grammar draws comment-*lead* lines, and for xml the generic block mechanics are structurally wrong anyway: create-from-nothing yields a rootless fragment, append-at-end lands after the root close tag, so structured rules are the right tool there).
Unknown extensions keep the hash default, because opaque-text co-management is an open set (`.editorconfig`, `.gitignore`).
Expected trigger for enclosed-comment support: managed README sections — markdown uses `<!-- -->` markers and append-at-end is valid there; that adds a comment *tail* to the marker grammar, and formats then leave the refusal list case by case.

**Candidates are name variants, not format alternatives.**
One rule's [candidates](0005-a-target-is-ordered-path-candidates.md) name the same file and format under the tool's different filenames (`phpstan.neon` vs `phpstan.dist.neon`); format alternatives are the separate per-format rules above.
Consequence, held loosely: `ManagedBlockRule` requires all candidates to derive one comment syntax and refuses a mixed list at construction, because `apply()` cannot know which candidate resolved, making per-candidate syntax inexpressible — refusing loudly beats guessing the first candidate.
Revisit against a real same-format case that needs differing syntaxes (that would be a per-candidate contract seam).
*(That seam exists since the renovate design — the opt-in `AppliesAtPath`, 2026-08-13, see [the renovate design](../history/renovate-family.md#designed-2026-08-13--one-candidate-aware-rule-across-both-grammars-the-appliesatpath-seam); `ManagedBlockRule`'s adoption still waits for a real case.)*
Related known gap: `ManagedBlockRule` creates on absence, so "block into whichever name exists, create nothing" would additionally need an abstain-when-absent construction flag — also deferred until a real case.

## Turned down

- The what/how split, which stays rejected.
