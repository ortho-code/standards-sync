# The base-set rules stay per tool; their shared rendering moves to `Formats/`

- **Date:** 2026-08-03
- **Area:** [architecture.md](../architecture.md), `Formats/`; [rules/](../rules/README.md)

## Decision

The rider's answer from [0024](0024-the-ecs-family.md).
The build-report rider (byte-identical versus tool-shaped across `RectorBaseSet`/`EcsBaseSet`) was never recorded; measured now:

- **The rule classes are near-clones.** They differ in exactly the class name, which `*ConfigFile` they delegate to, and the tool's name in three message strings.
  The `METHOD` constant (both literally `'withSets'`), the constructor validation, the `apply()` shape (create-on-null → assert fluent → ensure entry), and the `entry()`/`setsCall()` rendering are byte-identical — roughly 85% of each class.
- **The `*ConfigFile` support classes are the genuinely tool-shaped part**: candidate lists, the fluent marker, the created skeleton's use/return lines.
- **Per-tool classes stay** — the extraction trigger (a third fluent-builder tool) is receding, not approaching: the next two families are XML (psalm) and YAML (deptrac).
  The dual-maintenance cost is real but bounded at two (it bit once — the `set:`-param revision touched both rules in one change); an abstract base is a same-day decision if a third fluent tool ever lands, on the evidence above.
- **The consequence, agreed as the next phase (before psalm) — the fluent-family cleanup.** No recorded decision changes; this *applies* the `Formats/` doctrine (editing mechanics are facts about the format, serving multiple families — two are served):
  1. `FluentChainWriter` gains the two renderings the rules duplicate — the `__DIR__`-anchored entry (with the expression-text refusal *inside*, beside the rendering it protects: a quote in the path breaks the rendered entry's quoting) and the multiline array-call rendering.
     Both base-set rules shrink to what is genuinely theirs: target delegation, the apply skeleton, tool-named messages.
     Validation stays construction-time.
  2. `Path` gains a relative-only named constructor (`from<Source>` conventions; exact name at build): the relative-only invariant is currently restated four times (`FileTarget`, twice in `Package`, the base-set rules) and the value-object doctrine puts a repeated invariant on the type.
     All call sites adopt it.
  3. `PhpStanIncludedRuleset` aligns on the same validation — today it accepts anything non-empty; afterwards all three import rules tell one validation story.
     The one observable tightening: a hand-written absolute ruleset path newly refuses at config-build, loudly.
  4. Acceptance: behaviour-preserving except that tightening — the scenario suite must pass with no fixture change.
- Also settled, from the same review: the expression-text and absolute-path constructor checks are **not** vestiges of the pre-`Package` era — `Package::path()` cannot produce bad input, but the constructors remain public API for hand-written paths (consumer overrides, fixtures, custom rule sets), where the checks turn a silently broken consumer config into a loud config-build error.
  Checks on value-shaped params keep living in their value objects (`Label`, `PhpStanLevel`, `PinnedValues`, `FileTarget`) — that existing pattern *is* the house answer to "generic helpers for constructor checks".

## Built

The same date.
`Path::fromRelativeString()` (adopted by `FileTarget`, both `Package` sites, both base-set rules, `PhpStanIncludedRuleset`); the `__DIR__`-anchored entry as `Formats/Php/DirAnchoredEntry`, a value object validating at construction (expression-text refusal beside the rendering it protects) — each base-set rule holds one `DirAnchoredEntry` and nothing path-shaped besides it; `FluentChainWriter::createArrayCall()` for the created-config call.
The relative-only message is one generic text in `Path` naming the offending value — the site-specific phrasings were dropped deliberately (maintainer's call): the exceptions convention builds the message where the condition is detected, and that is now the value object.
Scenario suite passed with zero fixture changes; the one tightening landed as planned.

**Refined the same date, from post-build review.** First build had the entry rendering as a writer static (`createDirAnchoredEntry()`), diluting the writer's edit-only cohesion and leaving the rules holding derived state (`Path` + rendered string); the value object fixed both — it *is* the recorded house pattern (checks on value-shaped params live in their value objects).
Also single-sourced the block-form array-call shape inside the writer: one private line-renderer, two placement policies (created config carries the canonical unit; append follows the file's own indentation) — previously two look-alike renderings sat side by side.
Both behaviour-preserving, zero fixture changes.
