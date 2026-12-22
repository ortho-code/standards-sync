# The org package locates itself at config-build time: the `Authoring/` layer

- **Date:** 2026-08-02
- **Area:** [authoring-org-packages.md](../authoring-org-packages.md); [architecture.md](../architecture.md), the layers

## Decision

Replaces [0021](0021-install-location-a-root-aware-layer.md).
Built the same date, and simpler than that direction: no per-root seam, no rule changes — the org package is located **once at config-build time** and the rules receive ordinary consumer-root-relative strings.

- **The mechanism.** A new `Authoring/` layer (config-build-time support, outside the pipeline like template reading always was) ships two classes.
  `Package` is the org package *as installed in the consumer*: `read()` loads distributed content (absorbing `TemplateDirectory`), `path()` renders the consumer-root-relative reference; both resolve inside the package's `templates/` directory, which makes the authoring rule "never point a rule at the package's own config" structural.
  `Standard` is the base rule set an org ships: its constructor runs `enforce($package ?? Package::fromClass(static::class))`, so a subclass holds nothing but rule declarations; tests and deviating layouts inject via `new TheirStandard(package: new Package(directory, installedAt))`.
- **Self-location asks composer, not the filesystem.** `Package::fromClass()` walks from the class file to the nearest composer.json only to learn the package *name*; the *location* comes from `InstalledVersions::getInstallPath()`, canonicalized textually (never `realpath`) and relativized against the working directory.
  The decisive fact, verified in a symlinked path-repo install: PHP resolves symlinks in `__FILE__`/`__DIR__`, so under a composer path-repo install the class file resolves outside the consumer entirely, and no filesystem operation can recover the vendor alias from the resolved path — composer's install record is the only surviving source of the portable `vendor/<name>` spelling (`install_path` is recorded vendor-anchored even for symlinked installs).
  This amends the earlier "no composer metadata needed" clause, deliberately: the cost is a `composer-runtime-api: ^2.1` require, which installs nothing — the class ships in every vendor directory this tool can run from.
- **Why the entry must be the vendor spelling:** the computed path is frozen as text in the consumer's committed config.
  A resolved path (`../<sibling checkout>/…`) is a machine-local fact that breaks every other clone and CI; `vendor/<name>` is true on every machine composer installs to, whether as a real copy or a symlink.
- **The per-root factory seam stays parked**, trigger unchanged: the first real consumer with sync roots below the project top (central-vendor monorepo) — [roadmap 0020](../roadmap/0020-the-per-root-rule-factory-seam.md).
  Until then the location is resolved once against the working directory, and each root is its own consumer project.
- **Root-package rendering:** in the org package's own repo (its test suite) the org *is* composer's root package, so references render bare (`templates/…`); org tests inject a `Package` when they want consumer-realistic assertions.
- Correction to the nested-shape note in [0020](0020-tool-imports-layer-additively-across-org-tiers.md): a robust parent-set path *inside* a set file is a tool-runtime concern this sync-time layer deliberately does not serve; if the nested shape is ever built, the candidate mechanism is `InstalledVersions::getInstallPath()` evaluated inside the set file itself.
- **One distributed directory: `templates/`** (decided with this build).
  The shipped rulesets move from the org packages' `config/` directories — which had drifted in with the R2/R3 tool families without a recorded decision — into `templates/`, restoring the authoring guide's single-home rule for distributed content.
  Consumer-visible references read `vendor/<name>/templates/…`.
  A configurable distributed-directory name is noted for later as a `Package` construction knob, built when a real package needs it.
- **Naming**, by the artifact-noun doctrine: `Package`, `Standard`, `enforce()` — an org class reads as the docs talk ("the org package is the standard"; a standard states what it enforces), and `fromClass()` follows the `from<Source>` factory convention (a bare `locate()` would be the novel factory name the conventions forbid).

## Turned down

In the order the discussion ran:
- **Pure `__DIR__` + textual relativization** (symfony `Path::makeRelative` has the math): writes the machine-local spelling under symlinked installs — exactly the symlinked co-development layout.
- **A config-build disk probe of `vendor/<name>`**: avoids the composer class but re-implements a sliver of composer's knowledge, hardcodes the vendor-dir name, and couples config-build to disk state that in-memory test syncs do not share.
- **Declaration with a convention default** (an `InstallLocation::vendor('<name>')` the consumer can override): fully deterministic and composer-free, and the near-winner — but every mechanism's output is the same frozen text, so once the composer-dependency objection was withdrawn (nothing is installed), discovery through the actual authority won.
  The consumer-side `package:` injection survives as the override for genuinely deviating layouts (in-repo psr-4 packages).
- Names: `InstalledPackage`/`OrgPackage` (the qualifier earns nothing inside the authoring namespace — the `Path`/`Label` precedent), `PackageRuleSet`/`OrgRuleSet` (mechanism suffix), `define()`/`declare()` (read as PHP builtins), `compose()`/`configure()`/`ship()` (weaker fits recorded with the decision).
