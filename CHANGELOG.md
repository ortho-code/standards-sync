# Changelog

What changed in each release, for the projects consuming the standard through an org package.

## 0.5.1 — 2026-12-23

**Projects on Symfony 7.4 can now install the engine.** It accepts symfony/console, symfony/filesystem and symfony/yaml at `^7.4 || ^8.1`, where it required `^8.1`, so an application on Symfony 7.4 LTS, or one whose other development tools keep symfony/console on 7, no longer fails to resolve.

## 0.5.0 — 2026-12-23

**New: `PhpCsIncludedRuleset`, which keeps a reference to a standard's phpcs ruleset in a project's phpcs config.** The project's own files, arguments and rules stay, and the reference goes before the project's first rule, so a property the project sets after it overrides what the shared ruleset configures.
The reference is written as `./vendor/…`, the form phpcs resolves against the config's own folder, so phpcs finds the ruleset from any working directory; a reference a standard stops declaring is removed, or replaced in place by its successor, and a project without a phpcs config gets a `phpcs.xml` holding just the reference.

**New: a php-cs-fixer family, which keeps a standard's php-cs-fixer rules in a project's `.php-cs-fixer.dist.php`.** A standard ships its rules as a php-cs-fixer rule set, and the project's config registers it, switches it on before the project's own rules, registers the custom fixers it names, and keeps the settings a rule set cannot carry, such as tab indentation and allowing risky rules.
The project's finder and every rule it sets after the standard's stay its own, a fixer or set it already registers under an import is left as it is, and a project without a config gets a `.php-cs-fixer.dist.php` with a finder over the project folder.
The config has to be one chain on a new `Config`, such as `return (new Config())->setRules([...]);`; a config built up in a variable is refused with a message saying so.

**For rule authors:** fixture tests now check that a synced `.xml.dist` file is well-formed, as they already did for `.xml`.

**For rule authors:** `YamlValidator` no longer takes a `parserInstalled:` argument, and never reports symfony/yaml as missing: it installs with the engine since 0.4.0, so the validator always has its parser.

## 0.4.0 — 2026-09-30

**New: `GitHubWorkflow`, which keeps a declared GitHub Actions workflow in a project's workflow file.** Every key, job and step the standard declares must be there, and whatever the project adds stays: its own steps, inputs, triggers, filters, conditions and jobs.
GitHub's other spellings of a declared value count as it: `on: [push]` for a declared `push` trigger, a single string for a one-item list, an environment's name for its mapping, a condition with or without `${{ }}`.
A missing key, job or step is added — a step after the one declared before it — and a declared value the project changed is written back, while the file's own formatting and comments stay as they are.
Action references and runner labels are minimums: a project on a newer action or runner keeps it, and one below the declared version, or naming none (a branch, `ubuntu-latest`), is raised to the declared one; a digest pin counts as the version its comment names.
Every declared step needs an `id`; a project's step without one that already holds a declared step is taken as that step and gains its id, and a step that holds it apart from an older version of its action is taken too, its action then raised.
`replacesBlock:` takes over a workflow a standard used to ship as a managed block: the first sync removes the block's two marker lines and keeps the rest.
A project that moves a declared step before the one declared before it, or writes a declared part in another shape, gets a refusal saying what to write instead.
`standards-sync.lock` records what the workflow declares, so a key, job, step or list item a standard stops declaring is taken out on the next sync, with whatever the project added inside it, while the project's own stay; a trigger or a filter left holding only what was retired takes what the standard declares now.
A retired part written in brackets or braces is refused with what to write instead, except an item of a list on one line, which is taken out.
Two standards declaring the same workflow combine, as composer scripts do: the later one's workflow is made to hold the earlier one's, the earlier one's value standing where both declare one and an action or runner at the higher minimum; two that cannot combine, such as steps in the other order, are refused when the plan is built.
For rule authors: a template with a `jobs` key but no jobs, a `steps` key but no steps, or a filter with no patterns is refused when the config is built.

**Tool imports are recorded in `standards-sync.lock`, as composer scripts are since 0.3.0.** This covers the PHPStan `includes` entry, the Rector and ECS `withSets()` entries, the deptrac `imports` entry and the renovate `extends` entry.
When a standard moves a template or renames a preset, the next sync replaces the old entry in place, keeping its line's indentation and trailing comment, and an entry no standard declares any more is removed; an entry the lock never recorded, such as one the project added, stays.
Standards importing into the same list now combine in declaration order, an entry declared twice counting once.
The lock gains these entries on the first sync, so the first `sync --check` after upgrading fails until you run `sync` once and commit the lock.
The lock retracts only what it recorded, so a template a standard moves before a project's first sync on this version leaves the old entry beside the new one.

**Fixed:** in a Rector or ECS config, an apostrophe in a comment inside the scanned call no longer makes the sync refuse the file, a bracket in a comment no longer counts as code, and a commented-out `->withSets([` above the real call no longer receives the new entry between its comment lines.
In neon, a `#` starts a comment only after whitespace, as neon reads it, so `level: 6#x` is no longer taken for level 6, and the level rule refuses it.
A neon list whose entries sit at the section's own indentation no longer loses the project's entry out of the list when the sync inserts one, and a line under a list header that is not an entry, such as `-a.neon`, is refused instead of being written into a file neon cannot parse.

**For rule authors:** two rule classes contributing to one list in one file are refused when the plan is built, naming both.

**A new dependency:** installing the engine now also installs `symfony/yaml` (`^8.1`), with which the engine's YAML reader decodes single values.

The installed package no longer carries this repository's own tool configs, `standards-sync.php` or `standards-sync.lock`: an install is now `bin/`, `src/`, the manifest, the licence, the readme and this changelog.

## 0.3.0 — 2026-09-29

**Breaking:** a composer script's declared commands no longer make up the whole script.
Every declared command is kept present — a missing one is inserted after the command declared before it — and every other command in the script is the project's and stays where the project put it.
Standards declaring the same script now add to it in declaration order instead of the later one replacing the earlier, so a standard declared beside another can add a step to that one's aggregate.

**A new file to commit: `standards-sync.lock`.** Where a standard declares composer scripts, the sync writes it beside `standards-sync.php`, recording what the standards declared.
A later sync uses it to remove a command the standards stop declaring, with any arguments the project added to it, while the project's own commands stay.
A missing lock is drift, so the first `sync --check` after upgrading fails until you run `sync` once and commit the lock.

**Adopting over scripts you already have:** your old command stays after the declared one — `["phpstan analyse", "php vendor/bin/phpstan --memory-limit=256M"]` runs the analyser twice — so delete your own line wherever it runs the same tool; the drift report names every line it kept.

**Also new:** `ComposerScript` takes `acceptsArguments: true`, letting a project add arguments after a declared command and still count as running it; a script no standard declares any more is reported once and left in place; and rule authors get the `ContributesToList` seam, through which a rule contributes entries to a list the project shares.

## 0.2.1 — 2026-08-29

A version constraint that names only a branch is now accepted where it was previously refused: branches have no ordering to floor, so the declared one is pinned instead, and a project on another branch is rewritten to it. This is what lets a standard require a package that publishes no releases — a security-advisories package, for instance. Constraints naming versions are unchanged.

## 0.2.0 — 2026-08-28

**Breaking:** the opening marker of a managed block changed from `# >>> <label> (managed) >>>` to `# >>> <label> - managed >>>`. The parentheses make the line unparseable for tools that read a config file with PHP's INI parser, which is how some tools read `.editorconfig`.

A block written by 0.1.0 is not recognised by this version, so a sync appends a new block beside the old one instead of updating it. Delete the old block before syncing.

## 0.1.0 — 2026-08-27

First public release: managed marker blocks plus per-tool rule families for PHPStan, Rector, ECS, Psalm, composer.json, Deptrac, Renovate and PHPUnit, with drift detection via `sync --check`. Org packages author against the `Authoring` layer — see the [README](README.md) and the [rule catalog](docs/rules/README.md).

Pre-release semantics: v0 minors may break — see [distribution](docs/distribution.md).
