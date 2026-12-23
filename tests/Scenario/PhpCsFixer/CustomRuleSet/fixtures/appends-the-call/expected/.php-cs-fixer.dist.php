<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->setRules([
        '@Acme/Standard' => true,
    ])
    ->registerCustomRuleSets([
        new \Acme\PhpCsFixer\StandardRuleSet(),
    ]);
