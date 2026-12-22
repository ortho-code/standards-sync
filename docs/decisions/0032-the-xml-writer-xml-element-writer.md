# The XML writer is hand-rolled: `XmlElementWriter`

- **Date:** 2026-08-04
- **Area:** [architecture.md](../architecture.md), `Formats/`; [conventions.md](../conventions.md), the backend re-assessment rule

## Decision

Named for the structural unit it edits (the element: its open-tag attributes now, its children when the plugin member returns), over `XmlAttributeWriter`, which would have forced a rename or an artificial sibling later.
`readAttribute()` returns the raw written value; `writeAttribute()` replaces keeping the file's quote style and touching only the value bytes (an equal value returns the content untouched — the compliant path stays byte-identical), or inserts after the last attribute: inline on a single-line tag, on a fresh line copying the last attribute's indentation in a multiline tag, inline after the element name when the tag has none.
Inserted attributes use double quotes, the tools' own generated style.
The element scan skips comments and requires a name boundary; the open-tag scan tracks quote state, so a `>` inside a value never closes the tag.
Fail-loud, each with a user-fixable message: no or more than one open tag, an unterminated tag or comment, a duplicate attribute, any open-tag content that is not a quoted attribute.
Values pass through raw — entities are neither decoded nor encoded, and a value that would need encoding is refused; the strict value object on top does the judging (typing ends at other tools' surfaces).

## Why

The re-assessment every new `Formats/` member owes (see conventions), re-run the same date when the wheel-reinvention doubt resurfaced — this time verified by probes against a psalm-shaped config (multiline root open tag, a single-quoted attribute, a comment, `<directory name="src" />`), never from recall:

- **DOM and SimpleXML** (one libxml tree underneath) preserve comments and body indentation, but normalize the root open tag: collapsed to one line, `xmlns` reordered to first, quotes rewritten to `"`, the space before `/>` dropped.
  They do this on a **zero-edit** load→dump, under every plausible parse flag and serializer knob — not a settings gap but a data-model one: libxml's tree stores no quote character and no intra-tag whitespace, and holds namespace declarations outside the attribute list, so no serializer can reproduce what the parse discarded.
  The damage concentrates exactly where this family writes — the root open tag carrying `errorLevel`.
- **saloonphp/xml-wrangler** (probed v1.5.0) has no edit operation at all — read-to-data and write-from-data (spatie/array-to-xml underneath); its round-trip additionally deletes comments and re-indents the whole body.
  Data-model round-trippers are structurally lossier than raw DOM, whatever the library.
- **inspirum/xml** (probed v3.1) is a fluent builder plus a streaming reader with no node-edit API, and hardcodes `preserveWhiteSpace = false` at load — a zero-edit round-trip keeps comments but loses all layout: the whole document on one line, or DOM's two-space pretty-print.
  Below raw DOM for this job.
- **Psalm itself** edits its own config by naive string surgery — `--set-baseline` is a `preg_replace` plus `strpos('<psalm')`/`substr_replace`, quote- and comment-blind, with hardcoded indentation — and where it uses DOM (`psalm-plugin`) it splices the original open-tag bytes back over the serialized output to contain the damage.
  The format's own maintainers confirm the gap.
- **Stream readers** (XMLReader, sabre/xml) carry no byte positions to anchor a targeted edit; expat's `xml_get_current_byte_index()` is too imprecise for surgery.

No lossless, trivia-preserving XML parser exists in PHP (the category ruamel.yaml fills for YAML, recast for JS source), so the hand-rolled writer stands on capability alone — it is psalm's own approach with its failure modes (quote state, comments, indentation) closed and unit-pinned.
Re-assess when child-element insertion arrives with the plugin member.

## Turned down

- Adopting SimpleXML and accepting its fidelity: a one-time normalization of every consumer's root tag is reviewed-diff noise on the first sync of every repo, against the diff-review discipline, and psalm's own generated configs open the root across multiple lines.
