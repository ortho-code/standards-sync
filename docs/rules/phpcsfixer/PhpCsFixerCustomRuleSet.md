<!-- Generated from the rule library and scenario suite — do not edit. Regenerate: composer app-generate-rule-catalog -->

# PhpCsFixerCustomRuleSet

Ensures the php-cs-fixer config registers a custom rule set class in registerCustomRuleSets([...]), so a set the standard ships can be switched on by name. A class counts as registered however the file spells it, through its imports, since php-cs-fixer refuses one set registered twice; a missing one is written as `new \Fully\Qualified\Name()`, in the place of a set no standard declares any more or after the last entry. Declarations combine in declaration order, a class declared twice counting once; a class declared at an earlier sync and declared by nobody now is retracted, and every other entry is the project's and stays.

Declared as:

```php
return SyncConfig::create()->withRuleSet(new class extends ComposableRuleSet {
    public function __construct()
    {
        $this->addRule(new PhpCsFixerCustomRuleSet(definition: 'Acme\\PhpCsFixer\\StandardRuleSet'));
    }
});
```

…which reports as: *Ensures the php-cs-fixer config registers the rule set "Acme\PhpCsFixer\StandardRuleSet".*

## A project without a config gets one created

Fixture: [`tests/Scenario/PhpCsFixer/CustomRuleSet/fixtures/from-scratch`](../../../tests/Scenario/PhpCsFixer/CustomRuleSet/fixtures/from-scratch)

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
            "registerCustomRuleSets": [
                "Acme\\PhpCsFixer\\StandardRuleSet"
            ]
        }
    }
}
```

## A set the project registers under an import counts as registered

Fixture: [`tests/Scenario/PhpCsFixer/CustomRuleSet/fixtures/a-set-registered-under-an-import-stays`](../../../tests/Scenario/PhpCsFixer/CustomRuleSet/fixtures/a-set-registered-under-an-import-stays)

`.php-cs-fixer.dist.php` **stays byte-identical**:

```php
<?php

declare(strict_types=1);

use Acme\PhpCsFixer\StandardRuleSet;
use PhpCsFixer\Config;

return (new Config())
    ->registerCustomRuleSets([
        new StandardRuleSet(),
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
            "registerCustomRuleSets": [
                "Acme\\PhpCsFixer\\StandardRuleSet"
            ]
        }
    }
}
```

## A config without registerCustomRuleSets() gains the call

Fixture: [`tests/Scenario/PhpCsFixer/CustomRuleSet/fixtures/appends-the-call`](../../../tests/Scenario/PhpCsFixer/CustomRuleSet/fixtures/appends-the-call)

**Before** — `.php-cs-fixer.dist.php`:

```php
<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->setRules([
        '@Acme/Standard' => true,
    ]);
```

**After:**

```php
<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->setRules([
        '@Acme/Standard' => true,
    ])
    ->registerCustomRuleSets([
        new \Acme\PhpCsFixer\StandardRuleSet(),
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
            "registerCustomRuleSets": [
                "Acme\\PhpCsFixer\\StandardRuleSet"
            ]
        }
    }
}
```
