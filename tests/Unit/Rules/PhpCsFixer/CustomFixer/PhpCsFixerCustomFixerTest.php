<?php

declare(strict_types=1);

namespace Tests\OrthoCode\StandardsSync\Unit\Rules\PhpCsFixer\CustomFixer;

use OrthoCode\StandardsSync\Rules\Composer\Script\ComposerScript;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\CustomFixer\PhpCsFixerCustomFixer;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\RegisteredClasses;
use OrthoCode\StandardsSync\Testing\FileContent;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(PhpCsFixerCustomFixer::class)]
#[CoversClass(RegisteredClasses::class)]
final class PhpCsFixerCustomFixerTest extends TestCase
{
    #[DataProvider('registrationScenarios')]
    public function testRegistersTheFixer(?string $current, string $expected): void
    {
        self::assertSame($expected, $this->rule()->apply($current));
    }

    // The expected output is apply(current), so applying again to it must return it unchanged.
    #[DataProvider('registrationScenarios')]
    public function testApplyIsIdempotent(?string $current, string $expected): void
    {
        self::assertSame($expected, $this->rule()->apply($expected));
    }

    /** @return iterable<string, array{string|null, string}> */
    public static function registrationScenarios(): iterable
    {
        yield 'a project without a config gets one created' => [
            null,
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    declare(strict_types=1);

                    use PhpCsFixer\Config;
                    use PhpCsFixer\Finder;

                    return (new Config())
                        ->setFinder(Finder::create()->in(__DIR__))
                        ->registerCustomFixers([
                            new \Acme\Fixer\SpaceFixer(),
                        ]);
                    PHP,
            ),
        ];

        yield 'a fixer the project registers under an import counts as registered' => [
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    use Acme\Fixer\SpaceFixer;

                    return (new Config())
                        ->registerCustomFixers([
                            new SpaceFixer(),
                        ]);
                    PHP,
            ),
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    use Acme\Fixer\SpaceFixer;

                    return (new Config())
                        ->registerCustomFixers([
                            new SpaceFixer(),
                        ]);
                    PHP,
            ),
        ];

        yield 'a missing fixer goes after the project\'s own, fully qualified' => [
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    return (new Config())
                        ->registerCustomFixers([
                            new Project\OwnFixer(),
                        ]);
                    PHP,
            ),
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    return (new Config())
                        ->registerCustomFixers([
                            new Project\OwnFixer(),
                            new \Acme\Fixer\SpaceFixer(),
                        ]);
                    PHP,
            ),
        ];
    }

    public function testAMissingFixerTakesTheFirstRetiredFixersPlaceAndTheOthersAreRetracted(): void
    {
        $rule = $this->rule()->withRetired(['Acme\Fixer\OldFixer', 'Acme\Fixer\StrictFixer']);
        $current = FileContent::fromString(
            <<<'PHP'
                <?php

                use Acme\Fixer\OldFixer;

                return (new Config())
                    ->registerCustomFixers([
                        new OldFixer(), // the standard's
                        new Project\OwnFixer(),
                        new \Acme\Fixer\StrictFixer(),
                    ]);
                PHP,
        );

        self::assertSame(
            FileContent::fromString(
                <<<'PHP'
                    <?php

                    use Acme\Fixer\OldFixer;

                    return (new Config())
                        ->registerCustomFixers([
                            new \Acme\Fixer\SpaceFixer(), // the standard's
                            new Project\OwnFixer(),
                        ]);
                    PHP,
            ),
            $rule->apply($current),
        );
        self::assertSame(
            'The php-cs-fixer config does not register the fixer "Acme\Fixer\SpaceFixer". It stops registering "Acme\Fixer\OldFixer", "Acme\Fixer\StrictFixer", which no standard declares any more.',
            $rule->explain($current),
        );
    }

    public function testAStandardsOwnLeadingBackslashDeclaresTheSameFixer(): void
    {
        self::assertSame($this->rule()->entries(), (new PhpCsFixerCustomFixer(fixer: '\Acme\Fixer\SpaceFixer'))->entries());
    }

    public function testRejectsANameThatIsNoClassName(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new PhpCsFixerCustomFixer(fixer: 'Acme\Fixer\SpaceFixer()');
    }

    public function testDescribesAndExplainsTheFixer(): void
    {
        $rule = $this->rule();

        self::assertSame('Ensures the php-cs-fixer config registers the fixer "Acme\Fixer\SpaceFixer".', $rule->description());
        self::assertSame('There is no php-cs-fixer config yet; one is created registering the fixer "Acme\Fixer\SpaceFixer".', $rule->explain(null));
    }

    public function testRefusesToMergeAnotherRule(): void
    {
        $this->expectException(LogicException::class);

        $this->rule()->withMerged(new ComposerScript(name: 'app-csfixer', commands: ['php-cs-fixer fix']));
    }

    private function rule(): PhpCsFixerCustomFixer
    {
        return new PhpCsFixerCustomFixer(fixer: 'Acme\Fixer\SpaceFixer');
    }
}
