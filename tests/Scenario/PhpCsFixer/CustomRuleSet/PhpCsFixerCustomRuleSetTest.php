<?php

declare(strict_types=1);

namespace Tests\OrthoCode\StandardsSync\Scenario\PhpCsFixer\CustomRuleSet;

use OrthoCode\StandardsSync\Testing\ScenarioTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class PhpCsFixerCustomRuleSetTest extends ScenarioTestCase
{
    /** @return iterable<string, array{string, ?string}> */
    public static function scenarios(): iterable
    {
        $config = 'standards-sync.php';

        yield 'a project without a config gets one created' => ['from-scratch', $config];
        yield 'a set the project registers under an import counts as registered' => ['a-set-registered-under-an-import-stays', $config];
        yield 'a config without registerCustomRuleSets() gains the call' => ['appends-the-call', $config];
    }
}
