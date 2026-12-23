<?php

declare(strict_types=1);

namespace Tests\OrthoCode\StandardsSync\Scenario\PhpCs\IncludedRuleset;

use OrthoCode\StandardsSync\Testing\ScenarioTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class PhpCsIncludedRulesetTest extends ScenarioTestCase
{
    /** @return iterable<string, array{string, ?string}> */
    public static function scenarios(): iterable
    {
        $config = 'standards-sync.php';

        yield 'a project without a config gets one created' => ['from-scratch', $config];
        yield 'a config with rules gains the reference before its first rule, so its own settings override the ruleset\'s' => ['inserts-before-the-first-rule', $config];
        yield 'a config without rules gains the reference before its closing tag, indented like its last child' => ['inserts-into-a-config-without-rules', $config];
        yield 'a reference the project placed after its own rules stays where it is' => ['already-referenced', $config];
        yield 'a moved ruleset replaces its predecessor in place, keeping the line\'s comment' => ['replaces-a-moved-ruleset-in-place', $config];
        yield 'a ruleset no standard declares any more is retracted, and the project\'s rules stay' => ['retracts-a-ruleset-no-longer-declared', $config];
        yield 'a second declaration references its ruleset right after the first' => ['merges-a-second-declaration', 'standards-sync-merged.php'];
    }
}
