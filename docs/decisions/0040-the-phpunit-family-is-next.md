# The phpunit family is next: the leverage pick, replaying the psalm shape

- **Date:** 2026-08-14 (R3, eighth tool)
- **Partly replaced** by [0041](0041-phpunit-a-template-seed-and-one-pinned-attributes-rule.md) on 2026-08-14: the open questions below are answered there.
- **Area:** [rules/](../rules/README.md), the phpunit family

## Decision

Promoted from the roadmap's candidate list as recorded there: the cheapest remaining family — XML (the writer exists), dist candidates (the resolution policy covers them), and no import tier, so it replays the psalm shape: a template base config plus value rules over the root's strictness attributes.
High leverage, near-zero new abstraction coverage.
What little it does stress: the first *reuse* of `XmlElementWriter` outside the family it was built for (the `FluentChainWriter`-reuse test the ECS family ran, transposed to XML — and since root attributes need no new `Formats/` member, no backend re-assessment falls due), and the first tool whose enforcement teeth are an exit code rather than a load refusal.
This record holds the verified config surface the design phase opens with, and the open questions it leaves.

**Verified facts (phpunit 13.2.4, and 12.5.33 in the engine's own require-dev — the psalm-compat pin; every fact read from both installed sources and probed live on both, never from recall):**

- **Discovery is working-directory-only, three candidates** (`XmlConfigurationFileFinder`): `--config`/`-c` wins (a directory argument is searched like the cwd), else `phpunit.xml`, `phpunit.dist.xml`, `phpunit.xml.dist` in that order, first existing file wins, no upward walk through parent directories (psalm has one).
  The list maps onto `FileTarget` exactly and carries **two dist variants** — both spell the dotted `dist` segment, so the resolution policy classifies both, and a repo holding both meets the standing same-side refusal; rightly, since phpunit itself would silently read `phpunit.dist.xml` and never look at `phpunit.xml.dist`.
  Creation on the first candidate (`phpunit.xml`) matches the tool's own behaviour: `--generate-configuration` writes exactly that name.
- **Validation warns and fails the run; it does not block it.** Every load validates against the shipped XSD for the running series (`Loader` → `Validator`), but a `<phpunit>`-rooted document with validation errors still loads and the tests still run: the errors surface as a test-runner warning ("Test results may not be as expected because the XML configuration file did not pass validation"), and because `failOnPhpunitWarning` defaults to true the run **exits 1** — probed on both versions with an unknown attribute: tests green, exit 1.
  A document that instead validates against an *older* shipped schema triggers a migrate-configuration deprecation (not failing by default; `failOnPhpunitDeprecation` defaults false); only a non-`<phpunit>` root matching no schema at all refuses to load.
  Softer teeth than psalm's refusal, but teeth: a synced config that broke schema validity would fail every consumer's default run.
- **No namespace.** The config is namespace-free and `xsi:noNamespaceSchemaLocation` is optional (the probe config omitted it and validated) — fixture validation is a plain `schemaValidate` against the shipped `phpunit.xsd`, without the xmlns injection the psalm validator replicates.
- **The root attribute surface** (`configAttributeGroup`): 61 attributes on 13, mostly `xs:boolean`; 12 has the same set minus `diffContext`, `requireCoverageContribution` and `requireSealedMockObjects`, and no shared attribute differs in type or default between the versions.
  An absent attribute means its documented default — the loader's hardcoded fallbacks spot-checked against the XSD defaults.
  The non-false boolean defaults: `failOnPhpunitWarning`, `beStrictAboutTestsThatDoNotTestAnything`, `cacheResult`, `resolveDependencies`.
- **The loader's boolean grammar is narrower than the XSD's.** `booleanFromString()` accepts case-insensitive `true`/`false` only; every other spelling silently reads as **false**.
  `xs:boolean`'s lexical space also admits `1`/`0`, so `failOnWarning="1"` schema-validates cleanly (probed via `schemaValidate`) while phpunit reads it as false — a validity check cannot catch it, and the flag is off with no warning anywhere.
  A value rule must write the `true` spelling and treat every other spelling as drift.
- **No import tier, confirmed:** nothing in the XSD or the loader references another phpunit config — `<source>`'s include/exclude are coverage paths, `extensionsDirectory` loads PHAR extensions.
  Everything shareable is a synced value; the standard propagates only on sync runs.
- **All root children are optional** (`xs:all`, every element `minOccurs="0"`): a bare `<phpunit/>` is schema-valid — unlike psalm's required `<projectFiles>`.
  But a config without `<testsuites>` makes a bare `vendor/bin/phpunit` print usage and exit 1 (probed), so a *useful* created config names a test suite — psalm's named-paths skeleton deviation transposed: name the conventional directory, the maintainer verifies.
- **phpunit's own generated config** opens the root tag across multiple lines — the multiline handling `XmlElementWriter` was born with is needed here too — and carries the tool's recommended strictness set: `executionOrder="depends,defects"`, `requireCoverageMetadata`, `beStrictAboutCoverageMetadata`, `beStrictAboutOutputDuringTests`, `displayDetailsOnPhpunitDeprecations`, `failOnPhpunitDeprecation`, `failOnRisky`, `failOnWarning`, plus a `<source>` element with `ignoreIndirectDeprecations` and notice/warning restrictions.
  Template material, and the tool's own opinion of what strictness means.

**Expected shape**, to be settled at design time: `PhpUnitBaseConfig` (template seed, the `PsalmBaseConfig` precedent — one-shot bootstrap, rules converge) plus value rules over root strictness attributes; enforcement without abstention per the doctrine, creating on `null` like every psalm rule.
The XML no-comment verdict applies unchanged — `ExplainsDrift` and the generated catalog carry the explanations.
Fixture validation grows a phpunit tier beside the psalm one: schema-validation against the shipped `phpunit.xsd`, loud when the schema's package is missing per [0035](0035-validation-fails-loud-on-a-missing-parser.md).

**Open questions for the design phase, recorded at the agreed stage:**

- **The tranche.** Which attributes the org enforces is the org-shaped choice needing worked examples: the generator's recommended set above is the tool's own opinion; the `failOn*` family (warnings, deprecations, notices) and `beStrictAbout*` family are the org-standard candidates.
  Whether the first cut is boolean-only, and how many rules it is, is the shape question below.
- **The rule shape: per-attribute rules or one generic root-attribute pin.** The attribute list is phpunit's open surface — 61 names and growing — so a closed enum is out by the strong-typing convention; a generic `(attribute:, value:)` pin over validated primitives against per-semantic rules (a boolean that pins true, an integer that floors) is the psalm-vs-phpstan-pins trade-off replayed, and the boolean-spelling wrinkle above must be drift under whichever shape wins.
- **The version-skew guard.** Enforcing a 13-only attribute (`requireCoverageContribution`, …) makes a phpunit-12 consumer's every run exit 1 — the unknown-attribute warning above.
  The tranche must stay within every phpunit major the org supports, or the org's composer family requirement must pin the major; where that knowledge lives (the org's judgment, or a rule-level guard) is a design call.
- **Absent-versus-explicit on compliant defaults.** Enforcing true on an attribute whose default is already true (`beStrictAboutTestsThatDoNotTestAnything`): write it explicit — the psalm make-explicit precedent, robust against upstream default changes — or leave absence compliant.
  One answer per family, decided once.
- **Non-boolean and child-element surfaces.** `executionOrder` (an ordered keyword list), the timeout integers, and `diffContext` are value rules with their own semantics; the `<source>` strictness attributes sit on a child element, and creating that element needs the child-element insertion parked since psalm's plugin member.
  Both are candidates for parking — the template can still seed them one-shot, which is exactly the template-bootstraps-rules-converge insight.
