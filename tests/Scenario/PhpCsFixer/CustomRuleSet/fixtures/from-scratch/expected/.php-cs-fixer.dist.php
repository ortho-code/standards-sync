<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return (new Config())
    ->setFinder(Finder::create()->in(__DIR__))
    ->registerCustomRuleSets([
        new \Acme\PhpCsFixer\StandardRuleSet(),
    ]);
