# Vendor access for the other formats

Of the formats and the rules, only `YamlDecoding` and `ComposerRules` reach a vendor package; every other `Formats/` and `Rules/` class is vendor-free by deptrac, which is what keeps a writer from using one of this repository's `require-dev` parsers (nette/neon, colinodell/json5) that a consumer never installs.
Opening `Formats → Vendor` first needs a check that `src/` uses only packages in `require` to replace that guard, such as `maglnet/composer-require-checker`, unprobed on this codebase.
Then each format's candidate backend is looked at on its own — nette/neon's positioned nodes for the neon writers, nikic/php-parser's format-preserving printer for `FluentChainWriter`, JSON and XML — against [the distribution rule](../distribution.md) that a family needing a tool's own code moves to its own package.
The deferral is recorded in [decision 0063](../decisions/0063-the-github-workflow-reader-decodes-each-value-alone.md).

Trigger: none needed — a look to take, due at the latest when a writer produces a corruption-class bug or outgrows its targeted edits.
