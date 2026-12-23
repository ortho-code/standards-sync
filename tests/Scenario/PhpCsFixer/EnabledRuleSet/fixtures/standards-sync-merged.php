<?php

declare(strict_types=1);

use OrthoCode\StandardsSync\Core\Config\SyncConfig;
use OrthoCode\StandardsSync\Core\RuleSet\ComposableRuleSet;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\EnabledRuleSet\PhpCsFixerEnabledRuleSet;

// A framework standard's set goes right after the tier's, so its rules override the tier's and the project's override both.
return SyncConfig::create()->withRuleSet(new class extends ComposableRuleSet {
    public function __construct()
    {
        $this->addRule(new PhpCsFixerEnabledRuleSet(name: '@Acme/Standard'));
        $this->addRule(new PhpCsFixerEnabledRuleSet(name: '@Acme/Framework'));
    }
});
