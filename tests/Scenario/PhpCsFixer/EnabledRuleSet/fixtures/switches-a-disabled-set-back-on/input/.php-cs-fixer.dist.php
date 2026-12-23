<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->setRules([
        'yoda_style' => false,
        '@Acme/Standard' => false,
    ]);
