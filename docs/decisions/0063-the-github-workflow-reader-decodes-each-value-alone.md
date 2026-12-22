# The workflow reader: a hand-written locator that decodes each value alone

- **Date:** 2026-09-30
- **Area:** [architecture.md](../architecture.md), `Formats/` and the layers; [roadmap 0024](../roadmap/0024-vendor-access-for-the-other-formats.md)

## Decision

`Formats/Yaml/Tree/` locates a document's block structure by line and column without re-printing it, and refuses what workflows do not need rather than guessing: anchors, aliases and tags, merge keys, complex keys, duplicate keys, several documents or a directive, tab indentation, and a sequence opening on a key's or a dash's line.
symfony/yaml becomes a runtime dependency for one class, `YamlScalarDecoder`, which decodes a single value's text; a deptrac layer of its own, `YamlDecoding`, keeps every other `Formats` class vendor-free, the way `ComposerRules` scopes composer's semver library.
For a consumer the engine is always a development dependency, so what it requires never reaches production; what remains is that composer resolves both sections as one graph, so a requirement still has to agree with the consumer's own packages.

## Why

**The backend re-assessment** the [conventions](../conventions.md) ask for at every new `Formats/` member, probed 2026-09-30 against 369 real-world workflow files and 18 hand-made edge cases (CRLF, a byte-order mark, no final line break, `|+`, anchors, `-   key` indentation), with the bar that every byte outside an edit stays as it was:

- **symfony/yaml 8.1.8** reads values and cannot locate them: plain arrays, no positions, comments dropped, and a comment-preserving mode declined upstream (symfony/symfony#22516).
- **symfony/maker-bundle's `YamlSourceManipulator` 1.68.0** failed: every edit on a standard workflow threw, a no-op included, because a list whose items repeat their first key misreads the next item; with an unreleased fix it walks 284 of the 369, and inserting a step still produces invalid YAML.
- **pecl yaml 2.3.0** exposes no positions and no comments.
- **horde/yaml 3.0.1** has the right API — path-addressed nodes with line and column, `setValue`, `insertItemAt` — but re-prints the whole document, and a no-edit round trip is byte-identical for only 183 of the 369.
- **aeliot/yaml-token 0.1.0** is a lossless token tree, 368 of 369 byte-identical and all 18 edge cases, with line and column; it locates and cannot build, so edits are text splices on top of it.
  One maintainer and 254 downloads at the time: **the candidate for the next re-assessment.**
- **mougrim/yaml-cst 0.0.0** locates with byte spans through tree-sitter, over `ext-ffi` and two native libraries composer cannot install in a consumer's CI.

Renovate and Dependabot both edit workflows as text at located positions and never print YAML from a tree.
So the edits are hand-written text whichever backend locates, and a hand-written locator was measured before choosing it.

**The spike.** A throwaway locator and editor read 388 of the 388 files it accepted exactly as symfony/yaml does, refusing one by design (anchors), and made 15,092 edits across ten kinds — raising a ref, correcting a value in its own quoting, adding inputs, keys and `with` blocks, inserting and removing steps and keys, adding filter patterns to block and one-line flow lists — each output parsing to exactly the expected data, touching no line outside the edit, and reading the same when located again.

**Why each value decodes alone.** The spike's only failures were a symfony/yaml misread, reproduced on its 6.4, 7.4, 8.0 and 8.2-dev branches and on 8.1.8: when a document opens with two or more lines holding only a comment or nothing, a block scalar nested in a mapping or sequence, with more content after it, loses its final line break.

```yaml
# one
# two
a:
  - b: |
      x
c: 1
```

symfony/yaml reads `b` as `"x"`, where clip chomping keeps the final line break and PyYAML returns `"x\n"`; `|+` and `>` lose it the same way.
The cause is in the parser's bookkeeping: `cleanup()` strips the leading lines and counts them into the line offset, the root's line total leaves them out, and the last-line check compares the two, turning true as many lines early as were stripped.
In a containment check such a misread is drift sync can never fix — sync writes the declared text, the text is already there, and the check fails again — and a workflow opening with a comment header is common.
Decoding each value from its own source text avoids it, because the fragment carries none of the context that triggers it.

## Turned down

- symfony/yaml as the whole-document reader, for the misread above.
- The locator decoding scalars itself as well, which removes the vendor edge at the cost of reimplementing YAML's scalar grammar for the same result.
- A grant for the YAML format as a whole, `Formats/Yaml/` as the layer; tried in review the same day and reverted.
- Opening `Formats → Vendor` for every format, deferred rather than refused: this repository's `require-dev` holds the other formats' parsers (nette/neon, colinodell/json5), which a consumer never installs, so a writer using one would pass every check here and fail in every consumer.
  Opening it needs a check that `src/` uses only packages in `require` in place of deptrac's, and a look at each format's candidate backend — nette/neon's positioned nodes, nikic/php-parser's format-preserving printer — against [the distribution rule](../distribution.md) that a family needing a tool's own code moves to its own package.

## Built

2026-09-30: `YamlTree` over `YamlLines`, which keeps each line's own ending and a byte-order mark, so joining the lines gives the document back byte for byte; the node types `YamlMapping`, `YamlEntry`, `YamlSequence`, `YamlItem` and `YamlValue`, each value with its kind, its source text, its closing comment, its extent and its decoded meaning; `YamlTreeParser`; and `YamlScalarDecoder` with its `YamlDecoding` layer.
Checked against the same corpus after the port: the reader decodes all 385 valid files it accepts exactly as symfony/yaml does.
