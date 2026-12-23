<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->registerCustomFixers([
        new Project\OwnFixer(),
        new \Acme\Fixer\SpaceFixer(),
    ]);
