<?php

declare(strict_types=1);

namespace Tests\OrthoCode\StandardsSync\Unit\Rules\PhpCsFixer\PinnedSettings;

use OrthoCode\StandardsSync\Rules\PhpCsFixer\PinnedSettings\PhpCsFixerPinnedSettings;
use OrthoCode\StandardsSync\Testing\FileContent;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(PhpCsFixerPinnedSettings::class)]
final class PhpCsFixerPinnedSettingsTest extends TestCase
{
    #[DataProvider('pinScenarios')]
    public function testPinsTheSettings(?string $current, string $expected): void
    {
        self::assertSame($expected, $this->rule()->apply($current));
    }

    // The expected output is apply(current), so applying again to it must return it unchanged.
    #[DataProvider('pinScenarios')]
    public function testApplyIsIdempotent(?string $current, string $expected): void
    {
        self::assertSame($expected, $this->rule()->apply($expected));
    }

    /** @return iterable<string, array{string|null, string}> */
    public static function pinScenarios(): iterable
    {
        yield 'a project without a config gets one created holding every setting' => [
            null,
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    declare(strict_types=1);

                    use PhpCsFixer\Config;
                    use PhpCsFixer\Finder;

                    return (new Config())
                        ->setFinder(Finder::create()->in(__DIR__))
                        ->setRiskyAllowed(true)
                        ->setIndent("\t");
                    PHP,
            ),
        ];

        yield 'a deviating argument is written back and a missing call appended' => [
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    return (new Config())
                        ->setRiskyAllowed(false)
                        ->setFinder($finder);
                    PHP,
            ),
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    return (new Config())
                        ->setRiskyAllowed(true)
                        ->setFinder($finder)
                        ->setIndent("\t");
                    PHP,
            ),
        ];
    }

    #[DataProvider('renderedValues')]
    public function testRendersEachValueAsAPhpLiteral(bool|int|string $value, string $rendered): void
    {
        self::assertSame('Pins setValue(' . $rendered . ') in the php-cs-fixer config.', new PhpCsFixerPinnedSettings(settings: [
            'setValue' => $value,
        ])->description());
    }

    /** @return iterable<string, array{bool|int|string, string}> */
    public static function renderedValues(): iterable
    {
        yield 'a boolean' => [false, 'false'];
        yield 'an integer' => [120, '120'];
        yield 'a plain string, in single quotes with an apostrophe escaped' => ['it\'s', '\'it\\\'s\''];
        yield 'a string with a control character, in double quotes' => ["a\tb\x01", '"a\tb\x01"'];
    }

    public function testExplainsAMissingAndADeviatingSetting(): void
    {
        self::assertSame(
            'The php-cs-fixer config calls setRiskyAllowed(false) where the standard pins true. The php-cs-fixer config does not call setIndent("\t").',
            $this->rule()->explain(FileContent::fromString('<?php return (new Config())->setRiskyAllowed(false);')),
        );
    }

    public function testRejectsAnEmptySettingList(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new PhpCsFixerPinnedSettings(settings: []);
    }

    public function testRejectsASetterThatIsNoMethodName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIs('"set-indent" is not a method name.');

        new PhpCsFixerPinnedSettings(settings: [
            'set-indent' => "\t",
        ]);
    }

    private function rule(): PhpCsFixerPinnedSettings
    {
        return new PhpCsFixerPinnedSettings(settings: [
            'setRiskyAllowed' => true,
            'setIndent' => "\t",
        ]);
    }
}
