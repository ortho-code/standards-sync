<?php

declare(strict_types=1);

namespace Tests\OrthoCode\StandardsSync\Scenario\PhpCsFixer\PinnedSettings;

use OrthoCode\StandardsSync\Testing\ScenarioTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class PhpCsFixerPinnedSettingsTest extends ScenarioTestCase
{
    /** @return iterable<string, array{string, ?string}> */
    public static function scenarios(): iterable
    {
        $config = 'standards-sync.php';

        yield 'a project without a config gets one created holding every setting' => ['from-scratch', $config];
        yield 'a deviating argument is written back and a missing call appended' => ['writes-back-and-appends', $config];
    }
}
