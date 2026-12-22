# Phpunit: a template seed and one pinned-attributes rule; the rule boundary follows the declared artifact

- **Date:** 2026-08-14
- **Partly replaced** by [0061](0061-the-phpunit-dev-pin-lifts-to-13.md) on 2026-09-30: psalm no longer conflicts with phpunit 13, so the `^12` floor and the engine's dev pin lift.
- **Area:** [rules/](../rules/README.md), the phpunit family; [conventions.md](../conventions.md)

## Decision

The design phase, run the same day over the verified surface of [0040](0040-the-phpunit-family-is-next.md).
Two rules, both transposing existing shapes; no new `Formats/` work.

- **`PhpUnitBaseConfig`** (param `config:`) is a `PsalmBaseConfig` twin to the word: seed a config-less project with the org's `templates/phpunit.xml` verbatim, never edit an existing config, refuse an empty template.
  The duplication is deliberate — the R2 import-family reasoning: a general template-seed rule taking a free target could point a psalm template at `phpunit.xml`, the mismatch per-tool classes make inexpressible.
  A shared base stays parked until a third member argues for it.
- **`PhpUnitPinnedAttributes`** (param `attributes:`, a `name => value` map), one rule holding the org's whole pinned set — the `PhpStanPinnedValues` shape, flat instead of nested, so a `PinnedAttribute` value object (validated XML name; bool rendered `true`/`false`, int as decimal text, empty values refused) with no collection object around it.
  Enforcement without abstention: on `null` it creates the engine skeleton and pins into it.
  Comparison is text-exact — even a spelling phpunit happens to read correctly (`TRUE`) normalizes, deliberately: one canonical spelling, zero per-attribute type knowledge.
  Encoding refusals stay the writer's.
- **The rule boundary follows the declared artifact** — the principle behind the shape choice, previously visible only as precedent, recorded here on request: the phpstan pins are *one declared artifact* (a nested map mirroring the config's own structure, no per-pin behaviour or report story) and so are one rule; the composer requirements are *N independent declarations*, each with its own semantics (constraint raising, section moves, per-package explanations) and so are N instances of one class.
  The phpunit flags are the map case, flat: one declared standard, every entry behaving identically.
- **`ExplainsDrift` is adopted, diverging from `PhpStanPinnedValues`** — there the diff is self-evident; here the spelling trap is not (a maintainer seeing `failOnWarning="1"` → `"true"` cannot know `"1"` was silently off).
  The explanation appends the reads-as-false clause only when the pin is boolean-shaped (`true`/`false`) *and* the written spelling is neither, case-insensitively — the rule cannot know an open surface's attribute types, and a boolean-shaped pin is the evidence it needs.
- **The skeleton** (`PhpUnitConfigFile::createConfig()`): root plus `bootstrap="vendor/autoload.php"` and one `default` suite on `tests` — phpunit's own generated defaults; the psalm named-paths deviation transposed with a usage-driven reason (nothing is XSD-required, but a suite-less config makes a bare run print usage and exit 1); the maintainer verifies the paths.
  Single-line root open tag — pins insert inline; the pretty multiline shape belongs to the org template, which wins whenever it is declared first.
- **A `^12` requirement floor pairs with a shared-set tranche.** An org requiring `phpunit/phpunit: ^12` (a minimum: a 13 consumer keeps `^13`) must pin only attributes that exist in every major the floor allows.
  The stronger reason, from review of this design: an org whose required tool set also carries `vimeo/psalm: ^6` finds psalm 6.14+ — the first PHP 8.5-compatible line — conflicting with phpunit 13 over `sebastian/diff` (the verified fact behind the engine's own 2026-08-12 downgrade), so a `^13` floor would make such a tool set composer-unresolvable on PHP 8.5.
  Both floors — an org's requirement and the engine's dev pin — lift together when psalm's cap moves.
- **The org tranche is org authoring** — which flags an org pins, its requirement floor, and its check-script entry are the org's own decisions, made at wiring per org.
  The generic point stands for any org: synced strictness flags enforce nothing until CI runs the tests, and a consumer with no tests failing the check is enforce-over-silence.
- **`Testing/Validation/PhpUnitConfigValidator`** joins the fixture tier beside the psalm validator: plain `schemaValidate` against the installed phpunit's shipped `phpunit.xsd` for the three config names — no xmlns injection — loud on a missing phpunit per [0035](0035-validation-fails-loud-on-a-missing-parser.md), availability injectable (`phpunitInstalled:`).

**Build scope:** `Rules/PhpUnit/` (`PhpUnitConfigFile`, `BaseConfig/PhpUnitBaseConfig`, `PinnedAttributes/PhpUnitPinnedAttributes` + `PinnedAttribute`), the validator plus its default-list entry, unit coverage per conventions, and the scenario fixtures: rewrite a deviating value, normalize the `"1"` spelling (the trap, catalog-pinned), insert into a single-line and a multiline root tag, leave a compliant config byte-identical, create from nothing; the BaseConfig seed/never-edit pair; the Family from-scratch (template first, wins over the skeleton) and converge-existing pair.
Org wiring follows as its own phase.

## Turned down

- A per-attribute generic rule: its real advantage is acknowledged (a predicate disable removes one attribute while the remaining pins stay org-owned, where replacing the collection wholesale freezes a consumer-side copy against org evolution), but it serves per-attribute consumer deviation, which the pin tier is defined to exclude — a value consumers may legitimately deviate on belongs in the template, and deviating from a pin is a conversation with the org.
- Per-attribute semantic classes: an open 61-name surface; the strong-typing convention.

## Built

2026-08-14, as designed — all suites and deptrac green on the first run, `XmlElementWriter` reused without any change (the cross-family reuse the promotion predicted, the ECS-for-`FluentChainWriter` result repeated on XML).
Build notes: `PhpUnitPinnedAttributes::apply()` has no compliant branch — the writer's byte-identity early-return serves rewriting, normalizing, inserting and leaving alike (the psalm floor's shape); the unit catalog additionally pins that a spelling phpunit happens to read correctly (`TRUE`) normalizes too, and that the trap clause stays off a deviation between recognized spellings (`false` where `true` is required).
The Family converge fixture carries a consumer comment above the root tag, riding the writer's comment-skip.

**Wired 2026-08-14** — verified live in the test consumers.
Verified tool fact found at wiring: a consumer *without* a `tests/` directory fails the check loudly (exit 2, "Test directory … not found"), but an existing-but-empty `tests/` directory passes with "No tests executed!" and exit 0 — `failOnEmptyTestSuite` is the flag that closes that hole (verified live: an empty suite then exits 1).
