<?php

declare(strict_types=1);

namespace Tests\OrthoCode\StandardsSync\Scenario\PhpCsFixer\EnabledRuleSet;

use OrthoCode\StandardsSync\Testing\ScenarioTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class PhpCsFixerEnabledRuleSetTest extends ScenarioTestCase
{
    /** @return iterable<string, array{string, ?string}> */
    public static function scenarios(): iterable
    {
        $config = 'standards-sync.php';

        yield 'a project without a config gets one created, with a finder over the project folder' => ['from-scratch', $config];
        yield 'the set goes before the project\'s own rules, so they override it' => ['goes-before-the-projects-rules', $config];
        yield 'a set the project switched off is switched on again where it stands' => ['switches-a-disabled-set-back-on', $config];
        yield 'a second declared set goes right after the first' => ['a-second-set-goes-after-the-first', 'standards-sync-merged.php'];
    }
}
