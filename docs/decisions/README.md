# Decisions

What was decided about the engine, when, and why, each with what was turned down.
The current-state pages one level up describe the engine as it is now and link here for the reasoning; what is not a decision — findings, the build sequence, earlier approaches and prior art — is in [history/](../history/README.md).
A decision a later one replaces stays as it was written, marked **Replaced** here and under its title, or **Partly replaced** with the part that no longer holds, each linking to the decision that replaced it.
Records are numbered by the date of the decision, so a new one takes the number after the highest.

| # | Date | Decision |
|---|---|---|
| [0001](0001-drift-derives-from-a-pure-apply.md) | 2026-07-15 | Drift derives from a pure `apply`; no hand-written `check()` |
| [0002](0002-a-rules-identity-is-its-class-name.md) | 2026-07-15 | A rule's identity is its class name |
| [0003](0003-whole-file-removal-is-deferred.md) | 2026-07-15 | Whole-file removal is deferred, kept representable — **Partly replaced** by [0006](0006-null-in-and-out-abstention-first.md) |
| [0004](0004-the-rule-contract.md) | 2026-07-15 | The `Rule` contract |
| [0005](0005-a-target-is-ordered-path-candidates.md) | 2026-07-15 | A target is ordered path candidates: `FileTarget` — **Partly replaced** by [0033](0033-the-dist-candidate-is-preferred.md) |
| [0006](0006-null-in-and-out-abstention-first.md) | 2026-07-15 | Null in and out: abstention first, deletion later |
| [0007](0007-disabling-a-rule-class-then-predicate-no-hash.md) | 2026-07-15 | Disabling a rule: the class, then a predicate; no hash |
| [0008](0008-rule-classes-per-family.md) | 2026-07-15 | Rule classes per family, not a what/how split — **Partly replaced** by [0016](0016-the-import-family-is-per-tool.md) |
| [0009](0009-rules-fold-in-declaration-order.md) | 2026-07-15 | Rules fold in declaration order |
| [0010](0010-a-rules-config-is-its-typed-constructor.md) | 2026-07-15 | A rule's config is its typed constructor |
| [0011](0011-disabling-enforcing-absence-and-undoing-are-three-things.md) | 2026-07-15 | Disabling, enforcing absence and undoing a dropped rule are three things |
| [0012](0012-each-rule-ships-fixtures-and-the-catalog-is-generated.md) | 2026-07-15 | Each rule ships before/after fixtures, and the rule catalog is generated from them — **Partly replaced** by [0042](0042-the-catalog-renders-a-page-per-rule.md) |
| [0013](0013-the-engine-is-named-standards-sync.md) | 2026-07-15 | The engine is named `standards-sync` |
| [0014](0014-same-label-blocks-last-wins.md) | 2026-07-16 | Same-label composition is last-wins; the merger machinery is deleted |
| [0015](0015-one-rule-per-format-through-a-family-factory.md) | 2026-07-16 | One rule per format, declared once through a family factory; candidates are name variants |
| [0016](0016-the-import-family-is-per-tool.md) | 2026-07-17 | The import family is per tool; concrete rules live under `Rules/` |
| [0017](0017-phpstan-min-level-reads-only-what-is-written.md) | 2026-07-17 | `PhpStanMinLevel` reads only what is written; pins and the `Formats/` layer — **Partly replaced** by [0030](0030-the-phpstan-floor-enforces-over-silence.md) |
| [0018](0018-the-rector-family.md) | 2026-07-23 | The Rector family — **Partly replaced** by [0019](0019-rector-ships-the-import-only.md) |
| [0019](0019-rector-ships-the-import-only.md) | 2026-07-23 | Rector ships the import only; rules are artifact nouns; one folder per rule |
| [0020](0020-tool-imports-layer-additively-across-org-tiers.md) | 2026-08-02 | Org-tier layering of tool imports is additive — **Partly replaced** by [0022](0022-the-org-package-locates-itself-at-config-build-time.md) |
| [0021](0021-install-location-a-root-aware-layer.md) | 2026-08-02 | Install-location resolution: a root-aware layer, deferred — **Replaced** by [0022](0022-the-org-package-locates-itself-at-config-build-time.md) |
| [0022](0022-the-org-package-locates-itself-at-config-build-time.md) | 2026-08-02 | The org package locates itself at config-build time: the `Authoring/` layer |
| [0023](0023-the-set-param-is-a-path.md) | 2026-08-02 | The base-set param is a path; the rule renders the entry |
| [0024](0024-the-ecs-family.md) | 2026-08-02 | The ECS family |
| [0025](0025-the-psalm-family-is-next.md) | 2026-08-02 | The psalm family is next: the first XML tool, and the first with no import |
| [0026](0026-the-deptrac-family-shares-layers-via-yaml-imports.md) | 2026-08-02 | The deptrac family: shared layers via YAML imports — **Partly replaced** by [0036](0036-deptrac-imports-entry-over-the-first-yaml-writer.md) |
| [0027](0027-the-ecs-rider-shared-rendering-moves-to-formats.md) | 2026-08-03 | The base-set rules stay per tool; their shared rendering moves to `Formats/` |
| [0028](0028-enforced-comments-on-synced-values.md) | 2026-08-04 | Enforced comments on synced values |
| [0029](0029-hand-rolled-writers-stay-and-output-is-parse-validated.md) | 2026-08-04 | The hand-rolled writers stay, and synced output is parse-validated in tests — **Partly replaced** by [0035](0035-validation-fails-loud-on-a-missing-parser.md) |
| [0030](0030-the-phpstan-floor-enforces-over-silence.md) | 2026-08-04 | Enforce over silence: the PHPStan floor creates on absence and always writes |
| [0031](0031-psalm-two-rules-enforcement-without-abstention.md) | 2026-08-04 | Psalm: two rules over the first XML writer; enforcement without abstention |
| [0032](0032-the-xml-writer-xml-element-writer.md) | 2026-08-04 | The XML writer is hand-rolled: `XmlElementWriter` |
| [0033](0033-the-dist-candidate-is-preferred.md) | 2026-08-05 | Resolution prefers the dist candidate; same-side ambiguity refuses |
| [0034](0034-the-composer-json-family.md) | 2026-08-11 | The composer.json family: the first JSON tool, and the first target another program writes — **Partly replaced** by [0048](0048-a-declared-branch-constraint-is-pinned.md), [0055](0055-declarations-of-one-composer-script-merge.md) and [0056](0056-the-projects-commands-stay-and-retired-ones-are-retracted.md) |
| [0035](0035-validation-fails-loud-on-a-missing-parser.md) | 2026-08-12 | Validation fails loud on a missing parser — **Partly replaced** by [0068](0068-the-yaml-validator-no-longer-guards-its-parser.md) |
| [0036](0036-deptrac-imports-entry-over-the-first-yaml-writer.md) | 2026-08-12 | Deptrac: the imports-entry rule over the first YAML writer — **Partly replaced** by [0058](0058-one-list-writer-for-yaml-and-neon.md) |
| [0037](0037-the-renovate-family-is-next.md) | 2026-08-13 | The renovate family is next: the extends tier across three JSON grammars — **Partly replaced** by [0038](0038-renovate-first-cut-refinements.md) and [0039](0039-renovate-one-candidate-aware-rule-and-applies-at-path.md) |
| [0038](0038-renovate-first-cut-refinements.md) | 2026-08-13 | Renovate: the first cut ships json and json5, and refuses JSONC-lenient content |
| [0039](0039-renovate-one-candidate-aware-rule-and-applies-at-path.md) | 2026-08-13 | Renovate: one candidate-aware rule across both grammars; the `AppliesAtPath` seam |
| [0040](0040-the-phpunit-family-is-next.md) | 2026-08-14 | The phpunit family is next: the leverage pick, replaying the psalm shape — **Partly replaced** by [0041](0041-phpunit-a-template-seed-and-one-pinned-attributes-rule.md) |
| [0041](0041-phpunit-a-template-seed-and-one-pinned-attributes-rule.md) | 2026-08-14 | Phpunit: a template seed and one pinned-attributes rule; the rule boundary follows the declared artifact — **Partly replaced** by [0061](0061-the-phpunit-dev-pin-lifts-to-13.md) |
| [0042](0042-the-catalog-renders-a-page-per-rule.md) | 2026-08-25 | The rule catalog renders a page per rule, enumerated from the rule library |
| [0043](0043-v0-without-a-compatibility-promise.md) | 2026-08-25 | The first releases are v0.x, without a compatibility promise |
| [0044](0044-the-opening-marker-drops-its-parentheses.md) | 2026-08-28 | The opening marker drops its parentheses |
| [0045](0045-current-state-pages-and-a-dated-trail.md) | 2026-08-28 | The docs split into current-state pages and a dated trail — **Partly replaced** by [0070](0070-decisions-are-numbered-records.md) |
| [0046](0046-several-standards-in-one-package.md) | 2026-08-29 | Several standards in one package are documented as a feature |
| [0047](0047-the-quoting-convention-follows-the-consumed-standard.md) | 2026-08-29 | The quoting convention follows the standard this repository consumes |
| [0048](0048-a-declared-branch-constraint-is-pinned.md) | 2026-08-29 | A declared branch constraint is pinned instead of refused |
| [0049](0049-list-contributions-merge-before-the-fold.md) | 2026-09-28 | Contributions to one list merge before the fold — **Partly replaced** by [0052](0052-contributions-merge-per-resolved-file.md) |
| [0050](0050-a-lock-records-what-list-contributions-declared.md) | 2026-09-28 | A lock records what list contributions declared |
| [0051](0051-a-forgotten-list-is-reported-once.md) | 2026-09-28 | A list nothing contributes to any more is reported once |
| [0052](0052-contributions-merge-per-resolved-file.md) | 2026-09-29 | Contributions merge per resolved file |
| [0053](0053-import-tier-rules-contribute-and-a-replacement-takes-its-place.md) | 2026-09-29 | The import-tier rules contribute to their lists, and a replacement takes its predecessor's place |
| [0054](0054-list-contributions-share-declared-entries-through-a-value-object.md) | 2026-09-29 | List contributions share their declared entries through a value object |
| [0055](0055-declarations-of-one-composer-script-merge.md) | 2026-09-29 | Declarations of one composer script merge — **Partly replaced** by [0056](0056-the-projects-commands-stay-and-retired-ones-are-retracted.md) |
| [0056](0056-the-projects-commands-stay-and-retired-ones-are-retracted.md) | 2026-09-29 | The project's commands stay, and commands the standards stop declaring are retracted |
| [0057](0057-a-declared-command-may-accept-arguments.md) | 2026-09-29 | A declared command may accept the project's arguments |
| [0058](0058-one-list-writer-for-yaml-and-neon.md) | 2026-09-29 | The YAML and neon list writers are one writer |
| [0059](0059-the-fixture-convention-covers-one-line-files.md) | 2026-09-30 | The fixture convention covers one-line files and names its exceptions |
| [0060](0060-the-package-archive-leaves-out-development-files.md) | 2026-09-30 | The package archive leaves out what only this repository's own development reads |
| [0061](0061-the-phpunit-dev-pin-lifts-to-13.md) | 2026-09-30 | The phpunit dev pin lifts back to `^13` |
| [0062](0062-a-workflow-is-held-to-containment.md) | 2026-09-30 | A GitHub workflow is held to containment, not to a managed block — **Partly replaced** by [0064](0064-github-minimum-versions-and-the-adoption-order.md) and [0065](0065-the-projects-workflow-additions-are-never-guarded.md) |
| [0063](0063-the-github-workflow-reader-decodes-each-value-alone.md) | 2026-09-30 | The workflow reader: a hand-written locator that decodes each value alone |
| [0064](0064-github-minimum-versions-and-the-adoption-order.md) | 2026-09-30 | GitHub workflows: minimum versions, and the order steps are adopted in |
| [0065](0065-the-projects-workflow-additions-are-never-guarded.md) | 2026-09-30 | A project's additions to a workflow are never guarded |
| [0066](0066-the-workflow-lock-retracts-what-a-standard-stops-declaring.md) | 2026-09-30 | The workflow lock, and retracting what a standard stops declaring |
| [0067](0067-two-declarations-of-one-workflow-combine.md) | 2026-09-30 | Two declarations of one workflow combine; retired nodes in brackets or braces |
| [0068](0068-the-yaml-validator-no-longer-guards-its-parser.md) | 2026-10-01 | The YAML validator no longer guards its parser |
| [0069](0069-the-roadmap-is-a-folder-of-items.md) | 2026-12-22 | The roadmap is a folder of numbered items |
| [0070](0070-decisions-are-numbered-records.md) | 2026-12-22 | Decisions are numbered records |
| [0071](0071-the-phpcs-family.md) | 2026-12-23 | The phpcs family: one rule that references a shared ruleset |
| [0072](0072-the-php-cs-fixer-family.md) | 2026-12-23 | The php-cs-fixer family: a shared rule set, its custom fixers and the settings no set can carry |
| [0073](0073-the-engine-runs-on-symfony-7-4-and-8.md) | 2026-12-23 | The engine runs on Symfony 7.4 and 8 |
