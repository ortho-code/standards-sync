<?php

declare(strict_types=1);

use OrthoCode\StandardsSync\Core\Config\SyncConfig;
use OrthoCode\StandardsSync\Core\RuleSet\ComposableRuleSet;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\CustomFixer\PhpCsFixerCustomFixer;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\CustomRuleSet\PhpCsFixerCustomRuleSet;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\EnabledRuleSet\PhpCsFixerEnabledRuleSet;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\PinnedSettings\PhpCsFixerPinnedSettings;

// A standard shipping its own rule set: registered, switched on before the project's rules, its custom fixer registered and the settings a set cannot carry pinned.
return SyncConfig::create()->withRuleSet(new class extends ComposableRuleSet {
    public function __construct()
    {
        $this->addRule(new PhpCsFixerCustomRuleSet(definition: 'Acme\\PhpCsFixer\\StandardRuleSet'));
        $this->addRule(new PhpCsFixerEnabledRuleSet(name: '@Acme/Standard'));
        $this->addRule(new PhpCsFixerCustomFixer(fixer: 'Acme\\Fixer\\SpaceFixer'));
        $this->addRule(new PhpCsFixerPinnedSettings(settings: [
            'setRiskyAllowed' => true,
            'setIndent' => "\t",
        ]));
    }
});
