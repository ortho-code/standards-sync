<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Formats\Php;

use InvalidArgumentException;

/** An argument-less `new Class()` expression, as an array entry in a config spells it, and its canonical rendering by fully qualified name. */
final readonly class ClassInstantiation
{
    private const string CLASS_NAME = '\\\\?[A-Za-z_]\w*(?:\\\\[A-Za-z_]\w*)*';

    private function __construct(private string $className) {}

    /** The instantiation an entry spells, or null when the entry is anything else (a variable, a call, an instantiation with arguments). */
    public static function fromEntry(string $entry): ?self
    {
        return preg_match('/^new\s+(' . self::CLASS_NAME . ')\s*\(\s*\)$/', $entry, $match) === 1 ? new self($match[1]) : null;
    }

    /**
     * The canonical entry instantiating a class: `new \Fully\Qualified\Name()`, which needs no import to resolve.
     *
     * @throws InvalidArgumentException when the name is not a class name
     */
    public static function render(string $className): string
    {
        self::assertClassName($className);

        return 'new \\' . ltrim($className, '\\') . '()';
    }

    /** @throws InvalidArgumentException when the name is not a class name, with or without a leading backslash */
    public static function assertClassName(string $className): void
    {
        if (preg_match('/^' . self::CLASS_NAME . '$/', $className) !== 1) {
            throw new InvalidArgumentException(sprintf('"%s" is not a class name.', $className));
        }
    }

    /** The class it instantiates, resolved through the file's imports, without a leading backslash. */
    public function className(UseImports $imports): string
    {
        return $imports->resolve($this->className);
    }
}
