<!-- Generated from the rule library and scenario suite — do not edit. Regenerate: composer app-generate-rule-catalog -->

# PhpCsFixerPinnedSettings

Pins config settings a rule set cannot carry, such as the indentation and whether risky rules may run: each a setter on the config taking one value. A missing call is appended to the chain and a deviating argument is written back, compared as written: one canonical spelling per value, with no knowledge of what each setter means. Values render as PHP literals: a boolean as true or false, an integer in decimal, a string in single quotes unless it holds a control character, which double quotes escape.

Declared as:

```php
return SyncConfig::create()->withRuleSet(new class extends ComposableRuleSet {
    public function __construct()
    {
        $this->addRule(new PhpCsFixerPinnedSettings(settings: [
            'setRiskyAllowed' => true,
            'setIndent' => "\t",
        ]));
    }
});
```

…which reports as: *Pins setRiskyAllowed(true), setIndent("\t") in the php-cs-fixer config.*

## A project without a config gets one created holding every setting

Fixture: [`tests/Scenario/PhpCsFixer/PinnedSettings/fixtures/from-scratch`](../../../tests/Scenario/PhpCsFixer/PinnedSettings/fixtures/from-scratch)

**Creates** `.php-cs-fixer.dist.php`:

```php
<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return (new Config())
    ->setFinder(Finder::create()->in(__DIR__))
    ->setRiskyAllowed(true)
    ->setIndent("\t");
```

## A deviating argument is written back and a missing call appended

Fixture: [`tests/Scenario/PhpCsFixer/PinnedSettings/fixtures/writes-back-and-appends`](../../../tests/Scenario/PhpCsFixer/PinnedSettings/fixtures/writes-back-and-appends)

**Before** — `.php-cs-fixer.dist.php`:

```php
<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(false)
    ->setIndent('    ')
    ->setFinder($finder);
```

**After:**

```php
<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setIndent("\t")
    ->setFinder($finder);
```
