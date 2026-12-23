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
