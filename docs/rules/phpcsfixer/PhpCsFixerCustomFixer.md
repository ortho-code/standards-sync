<!-- Generated from the rule library and scenario suite — do not edit. Regenerate: composer app-generate-rule-catalog -->

# PhpCsFixerCustomFixer

Ensures the php-cs-fixer config registers a custom fixer class in registerCustomFixers([...]), so the rules a standard sets can name it. A class counts as registered however the file spells it, through its imports, since php-cs-fixer refuses one fixer registered twice; a missing one is written as `new \Fully\Qualified\Name()`, in the place of a fixer no standard declares any more or after the last entry. Declarations combine in declaration order, a class declared twice counting once; a class declared at an earlier sync and declared by nobody now is retracted, and every other entry is the project's and stays.

Declared as:

```php
return SyncConfig::create()->withRuleSet(new class extends ComposableRuleSet {
    public function __construct()
    {
        $this->addRule(new PhpCsFixerCustomFixer(fixer: 'Acme\\Fixer\\SpaceFixer'));
    }
});
```

…which reports as: *Ensures the php-cs-fixer config registers the fixer "Acme\Fixer\SpaceFixer".*

## A project without a config gets one created

Fixture: [`tests/Scenario/PhpCsFixer/CustomFixer/fixtures/from-scratch`](../../../tests/Scenario/PhpCsFixer/CustomFixer/fixtures/from-scratch)

**Creates** `.php-cs-fixer.dist.php`:

```php
<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return (new Config())
    ->setFinder(Finder::create()->in(__DIR__))
    ->registerCustomFixers([
        new \Acme\Fixer\SpaceFixer(),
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
            "registerCustomFixers": [
                "Acme\\Fixer\\SpaceFixer"
            ]
        }
    }
}
```

## A fixer the project registers under an import counts as registered

Fixture: [`tests/Scenario/PhpCsFixer/CustomFixer/fixtures/a-fixer-registered-under-an-import-stays`](../../../tests/Scenario/PhpCsFixer/CustomFixer/fixtures/a-fixer-registered-under-an-import-stays)

`.php-cs-fixer.dist.php` **stays byte-identical**:

```php
<?php

declare(strict_types=1);

use Acme\Fixer\SpaceFixer;
use PhpCsFixer\Config;

return (new Config())
    ->registerCustomFixers([
        new SpaceFixer(),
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
            "registerCustomFixers": [
                "Acme\\Fixer\\SpaceFixer"
            ]
        }
    }
}
```

## A missing fixer goes after the project's own, fully qualified

Fixture: [`tests/Scenario/PhpCsFixer/CustomFixer/fixtures/adds-a-missing-fixer-after-the-projects-own`](../../../tests/Scenario/PhpCsFixer/CustomFixer/fixtures/adds-a-missing-fixer-after-the-projects-own)

**Before** — `.php-cs-fixer.dist.php`:

```php
<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->registerCustomFixers([
        new Project\OwnFixer(),
    ]);
```

**After:**

```php
<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->registerCustomFixers([
        new Project\OwnFixer(),
        new \Acme\Fixer\SpaceFixer(),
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
            "registerCustomFixers": [
                "Acme\\Fixer\\SpaceFixer"
            ]
        }
    }
}
```

## A fixer no standard declares any more is retracted, and the project's own stays

Fixture: [`tests/Scenario/PhpCsFixer/CustomFixer/fixtures/retracts-a-fixer-no-longer-declared`](../../../tests/Scenario/PhpCsFixer/CustomFixer/fixtures/retracts-a-fixer-no-longer-declared)

**Before** — `.php-cs-fixer.dist.php`:

```php
<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->registerCustomFixers([
        new \Acme\Fixer\SpaceFixer(),
        new \Acme\Fixer\StrictFixer(),
        new Project\OwnFixer(),
    ]);
```

**After:**

```php
<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->registerCustomFixers([
        new \Acme\Fixer\SpaceFixer(),
        new Project\OwnFixer(),
    ]);
```

**Before** — `standards-sync.lock`:

```
{
    "_readme": [
        "Written by standards-sync: the entries the standards declared at the last sync, so the next sync can retract any they stop declaring.",
        "Commit this file; do not edit it."
    ],
    "files": {
        ".php-cs-fixer.dist.php": {
            "registerCustomFixers": [
                "Acme\\Fixer\\SpaceFixer",
                "Acme\\Fixer\\StrictFixer"
            ]
        }
    }
}
```

**After:**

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
            ]
        }
    }
}
```
