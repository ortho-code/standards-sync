<?php

declare(strict_types=1);

namespace Tests\OrthoCode\StandardsSync\Unit\Formats\Php;

use OrthoCode\StandardsSync\Formats\Php\ClassInstantiation;
use OrthoCode\StandardsSync\Formats\Php\UseImports;
use OrthoCode\StandardsSync\Testing\FileContent;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(ClassInstantiation::class)]
#[CoversClass(UseImports::class)]
final class ClassInstantiationTest extends TestCase
{
    #[DataProvider('resolvedEntries')]
    public function testResolvesTheInstantiatedClassThroughTheFilesImports(string $entry, string $class): void
    {
        $imports = UseImports::fromContent(FileContent::fromString(
            <<<'PHP'
                <?php

                use PhpCsFixer\Config;
                use Acme\Fixer\SpaceFixer;
                use Acme\Long\Path as Short;
                use function Acme\helper;
                PHP,
        ));

        self::assertSame($class, ClassInstantiation::fromEntry($entry)?->className($imports));
    }

    /** @return iterable<string, array{string, string}> */
    public static function resolvedEntries(): iterable
    {
        yield 'an imported class' => ['new SpaceFixer()', 'Acme\Fixer\SpaceFixer'];
        yield 'a fully qualified class' => ['new \Acme\Fixer\SpaceFixer()', 'Acme\Fixer\SpaceFixer'];
        yield 'a class under an aliased namespace' => ['new Short\Fixer()', 'Acme\Long\Path\Fixer'];
        yield 'a class the file does not import, in the global namespace' => ['new Other()', 'Other'];
        yield 'spaces inside the parentheses' => ['new SpaceFixer( )', 'Acme\Fixer\SpaceFixer'];
    }

    public function testResolvesAnUnimportedClassAgainstTheFilesNamespace(): void
    {
        $imports = UseImports::fromContent(FileContent::fromString(
            <<<'PHP'
                <?php

                namespace Acme\Config;
                PHP,
        ));

        self::assertSame('Acme\Config\Local', ClassInstantiation::fromEntry('new Local()')?->className($imports));
    }

    #[DataProvider('otherEntries')]
    public function testAnEntryThatIsNoArgumentLessInstantiationIsNone(string $entry): void
    {
        self::assertNull(ClassInstantiation::fromEntry($entry));
    }

    /** @return iterable<string, array{string}> */
    public static function otherEntries(): iterable
    {
        yield 'a variable' => ['$fixer'];
        yield 'an instantiation with arguments' => ['new SpaceFixer(true)'];
        yield 'a static call' => ['Fixers::all()'];
    }

    public function testRendersTheFullyQualifiedInstantiation(): void
    {
        self::assertSame('new \Acme\Fixer\SpaceFixer()', ClassInstantiation::render('Acme\Fixer\SpaceFixer'));
        self::assertSame('new \Acme\Fixer\SpaceFixer()', ClassInstantiation::render('\Acme\Fixer\SpaceFixer'));
    }

    public function testRefusesANameThatIsNoClassName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIs('"Acme\Fixer()" is not a class name.');

        ClassInstantiation::render('Acme\Fixer()');
    }
}
