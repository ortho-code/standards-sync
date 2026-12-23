<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->setRules([
        '@Acme/Standard' => true,
        'yoda_style' => false,
    ]);
