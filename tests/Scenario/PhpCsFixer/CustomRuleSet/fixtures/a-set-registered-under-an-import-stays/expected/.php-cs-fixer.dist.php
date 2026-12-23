<?php

declare(strict_types=1);

use Acme\PhpCsFixer\StandardRuleSet;
use PhpCsFixer\Config;

return (new Config())
    ->registerCustomRuleSets([
        new StandardRuleSet(),
    ]);
