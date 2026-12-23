<!-- Generated from the rule library and scenario suite — do not edit. Regenerate: composer app-generate-rule-catalog -->

# PhpCsFixerEnabledRuleSet

Ensures the php-cs-fixer config switches a rule set on in setRules([...]), built in or registered by a standard. php-cs-fixer resolves the array in order, a later entry overriding an earlier one, so a missing set goes first, or right after the set declared before it, and every rule the project sets after the sets overrides what they configure; it takes the place of a set no standard declares any more where there is one. A set the project switched off, or spelled with other quotes, is written back as `'@Name' => true` where it stands. Declarations combine in declaration order, a set declared twice counting once; a set declared at an earlier sync and declared by nobody now is retracted, and every other entry is the project's and stays.

Declared as:

```php
return SyncConfig::create()->withRuleSet(new class extends ComposableRuleSet {
    public function __construct()
    {
        $this->addRule(new PhpCsFixerEnabledRuleSet(name: '@Acme/Standard'));
    }
});
```

…which reports as: *Ensures the php-cs-fixer config switches on "@Acme/Standard" first in setRules().*

## A project without a config gets one created, with a finder over the project folder

Fixture: [`tests/Scenario/PhpCsFixer/EnabledRuleSet/fixtures/from-scratch`](../../../tests/Scenario/PhpCsFixer/EnabledRuleSet/fixtures/from-scratch)

**Creates** `.php-cs-fixer.dist.php`:

```php
<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return (new Config())
    ->setFinder(Finder::create()->in(__DIR__))
    ->setRules([
        '@Acme/Standard' => true,
    ]);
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
            "setRules": [
                "@Acme/Standard"
            ]
        }
    }
}
```

## The set goes before the project's own rules, so they override it

Fixture: [`tests/Scenario/PhpCsFixer/EnabledRuleSet/fixtures/goes-before-the-projects-rules`](../../../tests/Scenario/PhpCsFixer/EnabledRuleSet/fixtures/goes-before-the-projects-rules)

**Before** — `.php-cs-fixer.dist.php`:

```php
<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return (new Config())
    ->setRules([
        'yoda_style' => false,
    ])
    ->setFinder(Finder::create()->in(__DIR__ . '/src'));
```

**After:**

```php
<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return (new Config())
    ->setRules([
        '@Acme/Standard' => true,
        'yoda_style' => false,
    ])
    ->setFinder(Finder::create()->in(__DIR__ . '/src'));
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
            "setRules": [
                "@Acme/Standard"
            ]
        }
    }
}
```

## A set the project switched off is switched on again where it stands

Fixture: [`tests/Scenario/PhpCsFixer/EnabledRuleSet/fixtures/switches-a-disabled-set-back-on`](../../../tests/Scenario/PhpCsFixer/EnabledRuleSet/fixtures/switches-a-disabled-set-back-on)

**Before** — `.php-cs-fixer.dist.php`:

```php
<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->setRules([
        'yoda_style' => false,
        '@Acme/Standard' => false,
    ]);
```

**After:**

```php
<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->setRules([
        'yoda_style' => false,
        '@Acme/Standard' => true,
    ]);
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
            "setRules": [
                "@Acme/Standard"
            ]
        }
    }
}
```

Declared as:

```php
// A framework standard's set goes right after the tier's, so its rules override the tier's and the project's override both.
return SyncConfig::create()->withRuleSet(new class extends ComposableRuleSet {
    public function __construct()
    {
        $this->addRule(new PhpCsFixerEnabledRuleSet(name: '@Acme/Standard'));
        $this->addRule(new PhpCsFixerEnabledRuleSet(name: '@Acme/Framework'));
    }
});
```

…which report as:

- *Ensures the php-cs-fixer config switches on "@Acme/Standard" first in setRules().*
- *Ensures the php-cs-fixer config switches on "@Acme/Framework" first in setRules().*

## A second declared set goes right after the first

Fixture: [`tests/Scenario/PhpCsFixer/EnabledRuleSet/fixtures/a-second-set-goes-after-the-first`](../../../tests/Scenario/PhpCsFixer/EnabledRuleSet/fixtures/a-second-set-goes-after-the-first)

**Before** — `.php-cs-fixer.dist.php`:

```php
<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->setRules([
        '@Acme/Standard' => true,
        'yoda_style' => false,
    ]);
```

**After:**

```php
<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->setRules([
        '@Acme/Standard' => true,
        '@Acme/Framework' => true,
        'yoda_style' => false,
    ]);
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
            "setRules": [
                "@Acme/Standard",
                "@Acme/Framework"
            ]
        }
    }
}
```
