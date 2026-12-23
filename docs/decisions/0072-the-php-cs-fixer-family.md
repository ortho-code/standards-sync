# The php-cs-fixer family: a shared rule set, its custom fixers and the settings no set can carry

- **Date:** 2026-12-23
- **Area:** [rules/](../rules/README.md), the php-cs-fixer family; [architecture.md](../architecture.md), the `Formats/Php` writers

## Decision

php-cs-fixer has no import of another config file, but since 3.88 it registers custom rule sets: a class implementing `RuleSetDefinitionInterface`, registered with `registerCustomRuleSets([...])` and switched on by name in `setRules([...])` like a built-in set.
That is the import tier of [0016](0016-the-import-family-is-per-tool.md) for php-cs-fixer, and the family is built on it, with four rules, one per declared artifact as [0041](0041-phpunit-a-template-seed-and-one-pinned-attributes-rule.md) draws the boundary:

- **`PhpCsFixerEnabledRuleSet`** (param `name:`) keeps `'@Name' => true` in `setRules([...])`, for a built-in set as well as a custom one.
  php-cs-fixer resolves that array in order, a later entry overriding an earlier one (`RuleSet::resolveSet()`), so a missing set goes first, a second declared set right after the first, and every rule the project sets after them overrides what they configure.
  A set the project switched off with `false`, or wrote with double quotes, is written back as `'@Name' => true` where it stands; one the project placed after its own rules stays there and so overrides them, as a declared order moves no entry a project already has (roadmap [0017](../roadmap/0017-a-declared-order-moves-no-entry-a-consumer-already-has.md)).
- **`PhpCsFixerCustomRuleSet`** (param `definition:`) and **`PhpCsFixerCustomFixer`** (param `fixer:`) keep a class registered in `registerCustomRuleSets([...])` and `registerCustomFixers([...])`.
  A class counts as registered however the file spells it, resolved through the file's `use` imports, because php-cs-fixer stops on a class registered twice ("Fixer named … is already registered", `FixerFactory`; "Set … is already defined", `RuleSets`): matching verbatim would add `new \Vendor\Fixer()` beside a project's `new Fixer()` under an import and break every run while the sync reports the file in sync.
  A missing class is written as `new \Fully\Qualified\Name()`, which needs no import.
- **`PhpCsFixerPinnedSettings`** (param `settings:`, setter name to value) pins the config settings a rule set cannot carry, each a setter taking one value: `setRiskyAllowed(true)`, without which php-cs-fixer refuses risky rules, and `setIndent("\t")`, since indentation is a config setting.
  Values render as PHP literals and are compared as written, as `PhpUnitPinnedAttributes` compares its attributes.
- **The three list rules contribute to one list each** ([0053](0053-import-tier-rules-contribute-and-a-replacement-takes-its-place.md)), which is why registering a custom set and switching it on are two rules: a rule contributes to one list.
- **Target and creation**: `.php-cs-fixer.dist.php`, then `.php-cs-fixer.php`.
  php-cs-fixer reads `.php-cs-fixer.php` first, and its own documentation calls it "the local configuration that will take precedence" over the project's `.php-cs-fixer.dist.php`.
  0033 creates a target's first candidate and settled that on the non-dist name; for php-cs-fixer that would write the personal override, the case 0033 itself warns of, where a local sync passes and CI fails, so this family lists the dist file first.
  The resolution leg of 0033 is untouched: with both files present the dist file is synced.
  A created config returns a chain on a new `Config` with `setFinder(Finder::create()->in(__DIR__))`, since php-cs-fixer 3 needs a path when no finder names a folder.
- **The managed form is a chain on a new `Config`** (`return (new Config())->…;`, or PHP 8.4's `return new Config()->…;`), and anything else is refused with a convert-to-fluent message, as the ECS and Rector families refuse: a config built up in a variable has no one chain a targeted edit can find its calls in.
- **`Formats/Php`** gains what the rules need: `FluentChainWriter` places an inserted array entry after a given entry or before the first, beside the default after-the-last that Rector's and ECS's rules keep, and reads and writes a single-argument call; `UseImports` and `ClassInstantiation` resolve a `new X()` entry to the class it names.

*Verified* with php-cs-fixer 3.95.33 and `tareq1988/wp-php-cs-fixer` 1.0.0 in a scratch install: a config the four rules converged, over a real WordPress plugin's code, loads with the set and the fixer each registered once and changes nothing in that code, which the plugin's own config keeps clean, while a `yoda_style` configured after the set rewrote 59 files, so the project's override wins; the same config with the fixer registered a second time stopped with "Fixer named … is already registered".

## Turned down

- One rule holding the set, its registration, its fixers and the settings: a single declaration for a standard, but three lists in one rule, which `ContributesToList` does not allow.
- Matching a registered class verbatim, with the import case as a documented cleanup: the failure it leaves is in the tool's run, not in the sync, so nothing would point at it.
- One rule for both registrations with a kind parameter, or an abstract base under `PhpCsFixerCustomRuleSet` and `PhpCsFixerCustomFixer`: the two differ only in their method and wording, and what they do lives once, in `RegisteredClasses`; a kind parameter would trade two declared artifacts for a switch inside one, and a shared base waits for a third registration list, as [0041](0041-phpunit-a-template-seed-and-one-pinned-attributes-rule.md) parks one.
- Creating `.php-cs-fixer.php` as 0033 would: a project would have to rename it before committing it.
- The standard owning the whole config and the scripts passing `--config`: no engine work, but nothing any other php-cs-fixer standard could reuse.

## Built

2026-12-23: `Rules/PhpCsFixer/` (`PhpCsFixerConfigFile`, `RegisteredClasses` and the four rules), the `Formats/Php` additions, unit coverage, and scenario fixtures per rule and for the family: creating from nothing, the set before the project's rules, a switched-off set switched on, a second set after the first, a class under an import left alone, a missing class added, a retired one retracted, settings written back and appended, and an existing config converged with its finder, overrides and imported fixer kept.
