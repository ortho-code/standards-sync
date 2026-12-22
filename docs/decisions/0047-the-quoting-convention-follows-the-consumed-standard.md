# The quoting convention follows the standard this repository consumes

- **Date:** 2026-08-29
- **Area:** [conventions.md](../conventions.md)

## Decision

The conventions line read "Single quotes unless interpolation or escapes need double" since before this repository consumed an external standard.
That standard's ECS set configures `SingleQuoteFixer` with `strings_containing_single_quote_chars`, which converts an apostrophe-bearing string to single quotes and escapes the apostrophe rather than leaving it double-quoted — so for that one case the recorded convention said the opposite of what a formatter run does, and the formatter wins every time.

**Verified rather than recalled** (probe through this repository's own `composer app-ecs-fix`): `"it's here"` becomes `'it\'s here'`, while `"a\nb"` and an interpolated string are left untouched.
So only the apostrophe case moves; interpolation and real escape sequences keep double quotes, which is why the line keeps that half.

The adoption flagged this contradiction in advance and did not resolve it; it stood unresolved from 2026-08-28 to 2026-08-29.
Worth noting as a pattern: adopting a formatter that touches style silently overrides every style sentence in a repository's docs, and the disagreements surface one at a time unless they are looked for.

## Turned down

- Skipping the fixer in this repository's own config to preserve the sentence: a repository that adopts a standard does not carve out an exception because its own docs predate it, and if the rule were wrong the argument belongs in the standard rather than in a local skip.
