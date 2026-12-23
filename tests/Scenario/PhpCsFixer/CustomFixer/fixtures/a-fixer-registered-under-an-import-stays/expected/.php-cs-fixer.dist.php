<?php

declare(strict_types=1);

use Acme\Fixer\SpaceFixer;
use PhpCsFixer\Config;

return (new Config())
    ->registerCustomFixers([
        new SpaceFixer(),
    ]);
