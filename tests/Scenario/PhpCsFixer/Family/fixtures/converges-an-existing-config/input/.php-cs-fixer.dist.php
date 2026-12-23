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
