<?php

declare(strict_types=1);

namespace Tests\OrthoCode\StandardsSync\Scenario\PhpCsFixer\Family;

use OrthoCode\StandardsSync\Testing\ScenarioTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class PhpCsFixerFamilyTest extends ScenarioTestCase
{
    /** @return iterable<string, array{string, ?string}> */
    public static function scenarios(): iterable
    {
        $config = 'standards-sync.php';

        yield 'a project without a config gets one holding the whole standard' => ['from-scratch', $config];
        yield 'an existing config keeps its finder, its overrides and its imported fixer while the standard is added' => ['converges-an-existing-config', $config];
    }
}
