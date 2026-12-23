<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->registerCustomFixers([
        new \Acme\Fixer\SpaceFixer(),
        new \Acme\Fixer\StrictFixer(),
        new Project\OwnFixer(),
    ]);
