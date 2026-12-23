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
