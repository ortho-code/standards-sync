<!-- Generated from the rule library and scenario suite — do not edit. Regenerate: composer app-generate-rule-catalog -->

# PhpCsFixer

Rules: [PhpCsFixerCustomFixer](PhpCsFixerCustomFixer.md) · [PhpCsFixerCustomRuleSet](PhpCsFixerCustomRuleSet.md) · [PhpCsFixerEnabledRuleSet](PhpCsFixerEnabledRuleSet.md) · [PhpCsFixerPinnedSettings](PhpCsFixerPinnedSettings.md)

## Family

Declared as:

```php
// A standard shipping its own rule set: registered, switched on before the project's rules, its custom fixer registered and the settings a set cannot carry pinned.
return SyncConfig::create()->withRuleSet(new class extends ComposableRuleSet {
    public function __construct()
    {
        $this->addRule(new PhpCsFixerCustomRuleSet(definition: 'Acme\\PhpCsFixer\\StandardRuleSet'));
        $this->addRule(new PhpCsFixerEnabledRuleSet(name: '@Acme/Standard'));
        $this->addRule(new PhpCsFixerCustomFixer(fixer: 'Acme\\Fixer\\SpaceFixer'));
        $this->addRule(new PhpCsFixerPinnedSettings(settings: [
            'setRiskyAllowed' => true,
            'setIndent' => "\t",
        ]));
    }
});
```

…which report as:

- *Ensures the php-cs-fixer config registers the rule set "Acme\PhpCsFixer\StandardRuleSet".*
- *Ensures the php-cs-fixer config switches on "@Acme/Standard" first in setRules().*
- *Ensures the php-cs-fixer config registers the fixer "Acme\Fixer\SpaceFixer".*
- *Pins setRiskyAllowed(true), setIndent("\t") in the php-cs-fixer config.*

### A project without a config gets one holding the whole standard

Fixture: [`tests/Scenario/PhpCsFixer/Family/fixtures/from-scratch`](../../../tests/Scenario/PhpCsFixer/Family/fixtures/from-scratch)

**Creates** `.php-cs-fixer.dist.php`:

```php
<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return (new Config())
    ->setFinder(Finder::create()->in(__DIR__))
    ->registerCustomRuleSets([
        new \Acme\PhpCsFixer\StandardRuleSet(),
    ])
    ->setRules([
        '@Acme/Standard' => true,
    ])
    ->registerCustomFixers([
        new \Acme\Fixer\SpaceFixer(),
    ])
    ->setRiskyAllowed(true)
    ->setIndent("\t");
```

**Creates** `standards-sync.lock`:

```
{
    "_readme": [
        "Written by standards-sync: the entries the standards declared at the last sync, so the next sync can retract any they stop declaring.",
        "Commit this file; do not edit it."
    ],
    "files": {
        ".php-cs-fixer.dist.php": {
            "registerCustomFixers": [
                "Acme\\Fixer\\SpaceFixer"
            ],
            "registerCustomRuleSets": [
                "Acme\\PhpCsFixer\\StandardRuleSet"
            ],
            "setRules": [
                "@Acme/Standard"
            ]
        }
    }
}
```

### An existing config keeps its finder, its overrides and its imported fixer while the standard is added

Fixture: [`tests/Scenario/PhpCsFixer/Family/fixtures/converges-an-existing-config`](../../../tests/Scenario/PhpCsFixer/Family/fixtures/converges-an-existing-config)

**Before** — `.php-cs-fixer.dist.php`:

```php
<?php

declare(strict_types=1);

use Acme\Fixer\SpaceFixer;
use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$finder = Finder::create()
    ->in(__DIR__ . '/src')
    ->notPath(['#Modules/.*/templates#']);

return (new Config())
    ->registerCustomFixers([
        new SpaceFixer(),
    ])
    ->setRiskyAllowed(true)
    ->setUsingCache(false)
    ->setRules([
        'yoda_style' => false,
    ])
    ->setFinder($finder);
```

**After:**

```php
<?php

declare(strict_types=1);

use Acme\Fixer\SpaceFixer;
use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$finder = Finder::create()
    ->in(__DIR__ . '/src')
    ->notPath(['#Modules/.*/templates#']);

return (new Config())
    ->registerCustomFixers([
        new SpaceFixer(),
    ])
    ->setRiskyAllowed(true)
    ->setUsingCache(false)
    ->setRules([
        '@Acme/Standard' => true,
        'yoda_style' => false,
    ])
    ->setFinder($finder)
    ->registerCustomRuleSets([
        new \Acme\PhpCsFixer\StandardRuleSet(),
    ])
    ->setIndent("\t");
```

**Creates** `standards-sync.lock`:

```
{
    "_readme": [
        "Written by standards-sync: the entries the standards declared at the last sync, so the next sync can retract any they stop declaring.",
        "Commit this file; do not edit it."
    ],
    "files": {
        ".php-cs-fixer.dist.php": {
            "registerCustomFixers": [
                "Acme\\Fixer\\SpaceFixer"
            ],
            "registerCustomRuleSets": [
                "Acme\\PhpCsFixer\\StandardRuleSet"
            ],
            "setRules": [
                "@Acme/Standard"
            ]
        }
    }
}
```
