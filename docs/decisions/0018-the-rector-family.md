# The Rector family

- **Date:** 2026-07-23 (R3, second tool)
- **Partly replaced** by [0019](0019-rector-ships-the-import-only.md) on 2026-07-23: only the import ships, the floor and the pin are parked, and the rules take artifact-noun names.
- **Area:** [rules/](../rules/README.md), the Rector family; [architecture.md](../architecture.md), `Formats/`

## Decision

The PHPStan trio implemented a second time, deliberately, as an abstraction stress test: a second tool family shows what is tool-shaped versus general.
Designed against the verified config surface of Rector 2.5.7 (read from the installed source, not recall):

- Config discovery: `--config`/`-c`, else `rector.php`, else `rector.dist.php` — two candidates, that order (`RectorConfigsResolver`), shared as `RectorConfigFile::target()`.
- The config file returns a callable.
  The fluent `return RectorConfig::configure()->…;` form is the documented canon (`RectorConfigBuilder` implements `__invoke(RectorConfig)`); the older `return static function (RectorConfig $rectorConfig): void {…}` remains valid — Rector's own set files use it.
- `->withSets([...])` takes file-path strings (the official `SetList` constants are path constants) — the native Tier A import: an org ships a set file, the consumer references it by path as one array entry.
- Five list-based level methods (`withTypeCoverageLevel`, `withDeadCodeLevel`, `withCodeQualityLevel`, `withCodingStyleLevel`, `withTypeCoverageDocblockLevel`): a natural int with no upper bound and no `max` alias, purely additive (a level registers the first N rules of a fixed per-category list), overshooting the list is a console warning, never an error.
  `withPhpLevel` is excluded from the family: it resolves the consumer's composer.json at runtime — not a statically-floorable surface.

The decisions:

- **Fluent-only scope.** A callable-style root config is refused at plan time with a convert-to-`RectorConfig::configure()` message — the inline-`includes:` precedent.
- **`RectorBaseSet`** (built as `RectorImportRule`, renamed with the naming decision in 0019) mirrors the R2 doctrine: an absent file is created as the canonical fluent skeleton holding just the import, deliberately without `withPaths()` (the maintainer owns their parameters, as with the created phpstan config); a chain without `withSets` gains the call appended at the end of the chain; a block-form array gains the entry, matched on trimmed entry text with no quote-stripping (entries are PHP expressions like `__DIR__ . '/vendor/…'`, not bare strings — a deliberate difference from the neon rule, recorded so nobody "fixes" it); an inline single-line array is refused with a convert-to-block-form message.
- **`RectorMinLevel`** is one class over a `RectorLevelCategory` enum (the five list-based categories, mapping to the method names); the floor is a plain validated natural int.
  **Finding: level value objects are tool-shaped; there is no generic level to extract.**
- **`OnMissing` default is `Write` — the phpstan default inverted, by the tools' semantics.** Phpstan defaulted to `Skip` because writing was the dangerous direction (the project scalar wins the include-merge, so a written floor could lower a stricter imported level).
  Rector registration is additive: a written level call can only add rules, and a missing call means the category's rules are silently off — exactly what a floor exists to prevent.
  **Finding: `OnMissing` generalizes as a seam; its default is per-tool judgment.**
  *(2026-08-04: phpstan aligned on `Write`, and the seam was then removed outright the same date — under the enforce-over-silence doctrine a shipped rule always writes, and a future rule facing a genuinely owned value re-decides the question fresh. See [0030](0030-the-phpstan-floor-enforces-over-silence.md).)*
- **`RectorPinnedCall`** pins an exact fluent call by method name: a deviating call is rewritten to the pinned text, a missing call is appended.
  The pin concept shifts shape per tool (phpstan: key path + scalar leaf; rector: whole-call text); matching is textual, so formatting deviations count as drift and are normalized.
  Known limit, accepted: a pin cannot prevent a consumer's `withSkip()` of imported rules — enforcing the absence of specific `withSkip` entries would be a separate enforce-absence rule when a real need appears.
- **`Formats/Php/FluentChainWriter`** carries the shared mechanics — locate a call in a possibly multiline chain, replace a scalar argument, insert a block-form array entry, append a call before the terminating `;`, fail loud on anything unrecognizable.
  The second `Formats/` member, confirming the layer (`Rules → Formats → Core` unchanged).
  Still targeted line edits; no parse, no reserialization.
  Brackets are matched with awareness of quoted strings, so an entry like `'/a(b)'` cannot derail the scan.
- **A format's indent convention lives with the format, and an indent unit is a plain string (settled during the build).** `FluentChainWriter::INDENT` carries PHP's PER four spaces; `Core/Text/Indent` stays character-level (`TAB` exists because the escape token is invisible in source).

Two predictions confirmed at the fact level before any code: `FileTarget`'s ordered candidates fit Rector's two-name discovery exactly (R0), and the import family's per-tool split holds — a PHP array-entry edit shares nothing with a neon list edit (R2).

## Turned down

- Managing both config styles (editing `$rectorConfig->sets([...])` too): double machinery before a real repo demonstrates it cannot convert.
- Five near-identical per-category `RectorMinLevel` classes, and a `RectorLevel` value object for symmetry — `PhpStanLevel` earns its existence through grammar (the `max` alias, quoted values, 0–10 bounds); Rector's level grammar is a bare natural int, so a VO would wrap no invariant.
- A `Indent::FOUR_SPACES` core constant: its name restates its value and invites `TWO_SPACES` siblings.
- A character×amount indent structure: `Indent::detect()` returns whatever leading whitespace a file uses, including mixed units, which that structure cannot round-trip.

## Built

2026-07-23: the Rector base set (`RectorBaseSet`) on `Formats/Php/FluentChainWriter`, the second `Formats/` member — the `Rule` contract needed no change.
The floor and the pin were built too, then parked in post-build review ([0019](0019-rector-ships-the-import-only.md)).
