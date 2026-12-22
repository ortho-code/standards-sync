# Psalm: two rules over the first XML writer; enforcement without abstention

- **Date:** 2026-08-04
- **Area:** [rules/](../rules/README.md), the psalm family; [authoring-org-packages.md](../authoring-org-packages.md)

## Decision

Designed against the verified surface of psalm 6.16.1, installed in a test consumer — the engine's own require-dev cannot host psalm (6.14+, the first PHP 8.5-compatible line, needs `sebastian/diff` ≤ 8 where phpunit 13 locks 9).
The doctrine half was validated first on the phpstan family ([0030](0030-the-phpstan-floor-enforces-over-silence.md)).

**Verified facts (installed source):**

- Discovery: `--config`/`-c`, else `psalm.xml`, `psalm.xml.dist`, `psalm.dist.xml` in that order (`Config::DEFAULT_FILE_NAMES`), searched upward through parent directories — the upward walk is irrelevant to sync; the three candidates map onto `FileTarget` exactly.
- Every config load validates against the shipped `config.xsd`; schema errors throw and psalm refuses to run (a missing `xmlns` on `<psalm>` is tolerated — injected in memory before validating).
  Consequence: a synced file must stay XSD-valid, and the XSD is the grammar authority.
- Root children are order-free (`xs:choice`, each element at most once) — insertion position is structurally free — but **`<projectFiles>` is required**, which decides the created-config question below.
- `errorLevel`: root attribute, integers 1–8 strictly validated, no aliases; **an absent attribute means level 2**; direction confirmed in the reporting code (an issue whose intrinsic level is below the config level is downgraded to info): 1 = strictest, 8 = loosest — the org guard is numerically a ceiling, semantically a strictness floor.
  Third confirmation of the R3 finding: level value objects are tool-shaped.
- Psalm's own generated config opens the root tag across multiple lines — the XML writer handles a multiline open tag from day one.
- The parked plugin surface, recorded for the future member: one optional `<plugins>` child holding `<plugin filename="…"/>` (repo-local) and `<pluginClass class="FQCN"/>` (composer packages — the shareable form; child elements are plugin config); enforce-presence matches on the `class` attribute.
  `<issueHandlers>` (per-issue elements, `info|error|suppress`) is the future pin-like surface.

**The decisions:**

- **The family enforces without abstention** — every psalm rule creates the config on `null`, so a declared rule is always enforced and `withoutRule()` is the opt-out.
  No umbrella machinery: the first psalm rule in the fold meets `null` and creates; every later rule receives real content.
- **`PsalmBaseConfig`** (param `config:`) seeds a project that has no config with the org's template — `templates/psalm.xml`, read through `Package` — verbatim, and never edits an existing config.
  Declared first, it overrides the engine skeleton for the whole family.
  The authoring insight this family sharpened, worth repeating in the authoring guide: **for a tool with no import tier a template is one-shot — only values that also have their own rule stay enforced.** The template bootstraps; rules converge.
  ("Floors, not copies" applied: the template is the permitted copy, firing only into nothingness, so it can downgrade nothing.)
- **`PsalmConfigFile::createConfig()`** is the engine's minimal skeleton for any psalm rule that must create — a code constant, the Rector/ECS `createConfig()` precedent.
  One recorded deviation from those skeletons: it names project paths (`src`, ignoring `vendor` — psalm's own init default), because the XSD requires `<projectFiles>` and an omitting skeleton would be a config psalm refuses to load; the maintainer verifies the paths.
- **`PsalmLoosestErrorLevel`** (param `loosest:`; folder `Rules/Psalm/LoosestErrorLevel/` with the `PsalmErrorLevel` value object — bounds 1–8, `createDefault()` = 2, `isAtMost()`): a looser written level is lowered to the limit, a stricter or equal one never touched; **an absent attribute is made explicit** — it means 2, so 2 is written, or the limit when the limit is stricter; on `null` it creates the skeleton at the limit, so bootstrapped configs start at the org standard.
  **No `OnMissing` anywhere in the family** (moot since the seam's same-date removal — the phpstan revision; the observation stands as the reason psalm never needed it): the seam existed for include-blindness, and a tool with no import tier and a defined absent-value default has no unknowable effective value.
  Implements `ExplainsDrift`, wording carrying the inverted scale ("looser than the loosest allowed").
  "Loosest" states the declared artifact exactly — the loosest level the org allows.
- **`Formats/Xml` opens with attribute operations only** (class name at build, working candidate `XmlElementWriter`): read/replace/insert an attribute on a named element's possibly-multiline open tag — quoting and layout preserved, comment-aware scan, fail loud on a missing or unterminated open tag and duplicate attributes.
  No parse-and-dump (the recorded anti-goal).
  Child-element insertion returns with the plugin member.
- First tranche ships exactly these two rules; the plugin member and pinned root attributes stay parked until a real value asks.
  Consumer wiring at build: an org ships its `templates/psalm.xml` with an explicit `errorLevel` and pins the template's level at-or-stricter-than its declared limit in its own suite — the phpstan pin-test discipline transposed.

## Turned down

- Abstain-on-absent for the level guard: a declared rule could sit silently unenforced — the same reasoning as the phpstan revision.
- A plan-time "family requires the base config" invariant: a new cross-rule seam that would also fight the `withoutRule()` ladder; there is nothing to forget when every rule self-creates.
- A distributed skeleton file (org-overridable by shipping a same-named file): it would need engine self-location machinery for no behavioural gain; noted as a possible later improvement.
- `PsalmMaxErrorLevel` and `PsalmErrorLevelCeiling`: numeric direction words on an inverted scale read as the opposite of the semantic strictness floor.
- `PsalmErrorLevelLimit`: less literal.

## Built

2026-08-04, the XML writer first ([0032](0032-the-xml-writer-xml-element-writer.md)), then the family.
The two designed rules landed as designed; what the build added:

- **`PsalmConfigFile`** holds the family's shared knowledge as recorded — the three target candidates and the `createConfig()` skeleton (with its one recorded deviation: named project paths) — plus the root element name, so no rule spells `psalm` itself.
- **`PsalmLoosestErrorLevel::apply()` has no compliant branch**: read, substitute the implicit default when absent, cap at the limit, write.
  The writer's byte-identity early-return keeps a compliant config untouched, so one uniform write path serves lowering, making-explicit, and leaving alike — the phpstan floor's shape, simplified by the no-comments XML verdict.
  `loosest()` is exposed for the org pin test, the `minLevel()` precedent.
- **`PsalmBaseConfig`** refuses an empty template loudly; otherwise apply is the seed-or-leave the design implies.
- **Scenario coverage**, the behaviour catalog: six LoosestErrorLevel fixtures (lower on a multiline psalm-init-shaped root tag, leave a stricter level, leave an equal one, make the absent default explicit, the same under a limit stricter than the default, create at the limit), two BaseConfig fixtures (seed verbatim; never edit — even a config drifted from the template), two Family fixtures (from scratch, the template declared first wins over the skeleton with its compliant level untouched; an existing config is never reseeded, only converged — the consumer's own comment surviving in the fixture).

The fixture validation landed 2026-08-05 — the XML tier in `SyncFixtureTester`, split the same date into per-format validators ([0029](0029-hand-rolled-writers-stay-and-output-is-parse-validated.md)); its schema half was verified against psalm's real `config.xsd` out-of-band (the engine skeleton validates, the xmlns injection works, violations are caught), since the engine's own suite cannot host psalm.
*(Since 2026-08-12 it can — the phpunit ^12 downgrade made room — and the schema check runs in the engine's own suite; see [0035](0035-validation-fails-loud-on-a-missing-parser.md).)*

**Wired 2026-08-05** — verified live in the test consumers: psalm 6.16.1 loaded the created config — schema-validated on load — and analyzed a whole codebase, and a second sync reported everything in sync.
