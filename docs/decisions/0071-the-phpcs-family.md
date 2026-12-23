# The phpcs family: one rule that references a shared ruleset

- **Date:** 2026-12-23
- **Area:** [rules/](../rules/README.md), the phpcs family; [architecture.md](../architecture.md), the `Formats/Xml` writers

## Decision

A standard that ships a phpcs ruleset declares `PhpCsIncludedRuleset` (param `ruleset:`, the ruleset's consumer-root-relative path), and the rule keeps a `<rule ref="./…"/>` to it in the consumer's phpcs config, the import tier of [0016](0016-the-import-family-is-per-tool.md) for phpcs.
Everything else in the config stays the project's: its files, its arguments, its own rules and the properties it sets.

- **The reference starts with `./`.** phpcs 3.13 resolves a `ref` starting with `.` against the including ruleset's folder and any other relative path against the working directory (`Ruleset::expandRulesetReference()`), so a bare `vendor/…` reference breaks as soon as phpcs runs from a subfolder and finds the root config by walking up.
  The rule adds the `./` itself, and drops one a standard already wrote, so both spellings declare the same reference; a bare spelling already in the project's config is another entry, since phpcs reads the two differently.
- **The reference goes before the config's first rule**, the first of several declared references, and each later one right after the one declared before it.
  phpcs applies a sniff property in document order, so a property the project sets after the references overrides what they configure, and a framework standard declared after a tier overrides the tier.
  A `<config>` does not follow document order: phpcs applies a file's own `<config>` elements before its rules, so an included ruleset's `<config>` wins over the project's wherever it stands; a shared ruleset therefore sets none, which is the authoring guidance rather than something the rule can enforce.
  A reference the project placed elsewhere stays where it is, as a declared order moves no entry a project already has (roadmap [0017](../roadmap/0017-a-declared-order-moves-no-entry-a-consumer-already-has.md)).
- **It contributes to a list** ([0053](0053-import-tier-rules-contribute-and-a-replacement-takes-its-place.md)): declarations merge first-wins, a reference no standard declares any more is retracted, and a newly declared one takes its place, keeping everything else on that element.
  A retired reference the project has put content inside (an `<exclude>`, properties) is refused rather than removed, since removing it would drop the project's settings with it.
- **Targets and creation**: the candidates are `phpcs.xml`, `.phpcs.xml`, `phpcs.xml.dist`, `.phpcs.xml.dist`, every name phpcs reads, with the visible one first.
  phpcs itself reads `.phpcs.xml` first, but the engine never relies on a tool's order between candidates: [0033](0033-the-dist-candidate-is-preferred.md) syncs the dist file when both kinds exist and refuses two of one kind, so the order only decides what a config-less project gets, and that is the visible, non-dist name.
  The created config is a ruleset named `project` with the reference and no files, since which files phpcs checks is the maintainer's; the name is a placeholder rather than the composer package name, which would tie the family to the composer one for a cosmetic value.
- **`Formats/Xml/XmlChildListWriter`** holds the edit: it reads, ensures and removes the root's direct children of one name identified by one attribute, skipping comments, CDATA and processing instructions, and refusing tags that do not balance.
  It shares `XmlScan` with `XmlElementWriter`: the open-tag scan, now readable at any offset, and a scan of a root's direct children; the raw-value check both writers make moved to `XmlAttribute::assertWritableRaw()`.
- **Synced `.xml.dist` files are parse-validated** in fixture tests, as `.xml` files already were, since `phpcs.xml.dist` is the name most projects use.

**The format backend, re-assessed** as [conventions.md](../conventions.md) asks at every new `Formats/` member: PHP's DOM, which the engine already requires, was tried on two real phpcs configs, and a load and save changed five lines in each, joining a multi-line `<ruleset …>` open tag onto one line and dropping the final newline.
It reserializes rather than editing in place, so the hand-rolled writer stays.

## Turned down

- A managed block in the phpcs config: managed blocks refuse XML, which has no line comments to carry the markers.
- A ruleset registered as a named phpcs standard through an installer plugin: it needs the package to be of type `phpcodesniffer-standard` and the plugin allowed in every consumer, where a path reference needs nothing.
- Inserting every missing reference before the first rule: a second declared reference then lands ahead of the first, reversing which one wins.

## Built

2026-12-23: `Rules/PhpCs/` (`PhpCsConfigFile`, `IncludedRuleset/PhpCsIncludedRuleset`), `Formats/Xml/XmlChildListWriter`, `XmlElement` and the `XmlScan` additions, unit coverage, and the scenario fixtures: create from nothing, insert before the first rule of a WordPress-style config, insert into a config without rules, leave a reference after the project's rules where it is, replace a moved ruleset in place, retract one no longer declared, and add a second declaration after the first.
