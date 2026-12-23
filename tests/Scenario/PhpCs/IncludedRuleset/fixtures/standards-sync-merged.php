<?php

declare(strict_types=1);

use OrthoCode\StandardsSync\Core\Config\SyncConfig;
use OrthoCode\StandardsSync\Core\RuleSet\ComposableRuleSet;
use OrthoCode\StandardsSync\Rules\PhpCs\IncludedRuleset\PhpCsIncludedRuleset;

// A framework standard declared beside the tier references its own ruleset after the tier's, so its settings win over the tier's.
return SyncConfig::create()
    ->withRuleSet(new class extends ComposableRuleSet {
        public function __construct()
        {
            $this->addRule(new PhpCsIncludedRuleset(ruleset: 'vendor/acme/standards/phpcs/ruleset.xml'));
        }
    })
    ->withRuleSet(new class extends ComposableRuleSet {
        public function __construct()
        {
            $this->addRule(new PhpCsIncludedRuleset(ruleset: 'vendor/acme/framework/phpcs/ruleset.xml'));
        }
    });
