<?php

declare(strict_types=1);

namespace Tests\OrthoCode\StandardsSync\Scenario\PhpCsFixer\CustomFixer;

use OrthoCode\StandardsSync\Testing\ScenarioTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class PhpCsFixerCustomFixerTest extends ScenarioTestCase
{
    /** @return iterable<string, array{string, ?string}> */
    public static function scenarios(): iterable
    {
        $config = 'standards-sync.php';

        yield 'a project without a config gets one created' => ['from-scratch', $config];
        yield 'a fixer the project registers under an import counts as registered' => ['a-fixer-registered-under-an-import-stays', $config];
        yield 'a missing fixer goes after the project\'s own, fully qualified' => ['adds-a-missing-fixer-after-the-projects-own', $config];
        yield 'a fixer no standard declares any more is retracted, and the project\'s own stays' => ['retracts-a-fixer-no-longer-declared', $config];
    }
}
