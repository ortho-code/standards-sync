<?php

declare(strict_types=1);

namespace Tests\OrthoCode\StandardsSync\Unit\Rules\PhpCsFixer\EnabledRuleSet;

use OrthoCode\StandardsSync\Rules\Composer\Script\ComposerScript;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\EnabledRuleSet\PhpCsFixerEnabledRuleSet;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\PhpCsFixerConfigFile;
use OrthoCode\StandardsSync\Testing\FileContent;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

#[CoversClass(PhpCsFixerEnabledRuleSet::class)]
#[CoversClass(PhpCsFixerConfigFile::class)]
final class PhpCsFixerEnabledRuleSetTest extends TestCase
{
    #[DataProvider('enableScenarios')]
    public function testSwitchesTheSetOn(?string $current, string $expected): void
    {
        self::assertSame($expected, $this->rule()->apply($current));
    }

    // The expected output is apply(current), so applying again to it must return it unchanged.
    #[DataProvider('enableScenarios')]
    public function testApplyIsIdempotent(?string $current, string $expected): void
    {
        self::assertSame($expected, $this->rule()->apply($expected));
    }

    /** @return iterable<string, array{string|null, string}> */
    public static function enableScenarios(): iterable
    {
        yield 'a project without a config gets one created, with a finder over the project folder' => [
            null,
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    declare(strict_types=1);

                    use PhpCsFixer\Config;
                    use PhpCsFixer\Finder;

                    return (new Config())
                        ->setFinder(Finder::create()->in(__DIR__))
                        ->setRules([
                            '@Acme/Standard' => true,
                        ]);
                    PHP,
            ),
        ];

        yield 'the set goes before the project\'s own rules, so they override it' => [
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    return (new PhpCsFixer\Config())
                    	->setRules([
                    		'yoda_style' => false,
                    	]);
                    PHP,
            ),
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    return (new PhpCsFixer\Config())
                    	->setRules([
                    		'@Acme/Standard' => true,
                    		'yoda_style' => false,
                    	]);
                    PHP,
            ),
        ];

        yield 'a set the project switched off is switched on again where it stands' => [
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    return new Config()
                        ->setRules([
                            'yoda_style' => false,
                            "@Acme/Standard" => false,
                        ]);
                    PHP,
            ),
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    return new Config()
                        ->setRules([
                            'yoda_style' => false,
                            '@Acme/Standard' => true,
                        ]);
                    PHP,
            ),
        ];

        yield 'a config without setRules() gains the call' => [
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    return (new Config())
                        ->setFinder($finder);
                    PHP,
            ),
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    return (new Config())
                        ->setFinder($finder)
                        ->setRules([
                            '@Acme/Standard' => true,
                        ]);
                    PHP,
            ),
        ];
    }

    public function testASecondSetGoesRightAfterTheFirst(): void
    {
        $rule = $this->rule()->withMerged(new PhpCsFixerEnabledRuleSet(name: '@Acme/Framework'));
        $current = FileContent::fromString(
            <<<'PHP'
                <?php

                return (new Config())
                    ->setRules([
                        '@Acme/Standard' => true,
                        'yoda_style' => false,
                    ]);
                PHP,
        );

        self::assertSame(['@Acme/Standard', '@Acme/Framework'], $rule->entries());
        self::assertSame(
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    return (new Config())
                        ->setRules([
                            '@Acme/Standard' => true,
                            '@Acme/Framework' => true,
                            'yoda_style' => false,
                        ]);
                    PHP,
            ),
            $rule->apply($current),
        );
    }

    public function testAMissingSetTakesTheFirstRetiredSetsPlaceAndTheOthersAreRetracted(): void
    {
        $rule = $this->rule()->withRetired(['@Acme/Old', '@Acme/Strict']);
        $current = FileContent::fromString(
            <<<'PHP'
                <?php

                return (new Config())
                    ->setRules([
                        'yoda_style' => false,
                        '@Acme/Old' => true, // the tier
                        '@Acme/Strict' => true,
                    ]);
                PHP,
        );

        self::assertSame(
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    return (new Config())
                        ->setRules([
                            'yoda_style' => false,
                            '@Acme/Standard' => true, // the tier
                        ]);
                    PHP,
            ),
            $rule->apply($current),
        );
        self::assertSame(
            'The php-cs-fixer config does not switch on "@Acme/Standard". It stops switching on "@Acme/Old", "@Acme/Strict", which no standard declares any more.',
            $rule->explain($current),
        );
    }

    public function testRefusesAConfigBuiltUpInAVariable(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageIsOrContains('does not return a chain on a new Config');

        $this->rule()->apply(FileContent::fromString(
            <<<'PHP'
                <?php

                $config = new Config();
                $config->setRules([]);

                return $config;
                PHP,
        ));
    }

    #[DataProvider('invalidNames')]
    public function testRejectsANameThatIsNoRuleSetName(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        new PhpCsFixerEnabledRuleSet(name: $name);
    }

    /** @return iterable<string, array{string}> */
    public static function invalidNames(): iterable
    {
        yield 'without the @' => ['Acme/Standard'];
        yield 'with a quote' => ['@Acme/Stan\'dard'];
    }

    public function testDescribesAndExplainsTheSet(): void
    {
        $rule = $this->rule();

        self::assertSame('.php-cs-fixer.dist.php | .php-cs-fixer.php', $rule->target()->toString());
        self::assertSame('Ensures the php-cs-fixer config switches on "@Acme/Standard" first in setRules().', $rule->description());
        self::assertSame('There is no php-cs-fixer config yet; one is created switching on "@Acme/Standard".', $rule->explain(null));
    }

    public function testRefusesToMergeAnotherRule(): void
    {
        $this->expectException(LogicException::class);

        $this->rule()->withMerged(new ComposerScript(name: 'app-csfixer', commands: ['php-cs-fixer fix']));
    }

    private function rule(): PhpCsFixerEnabledRuleSet
    {
        return new PhpCsFixerEnabledRuleSet(name: '@Acme/Standard');
    }
}
