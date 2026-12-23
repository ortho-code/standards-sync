<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Rules\PhpCsFixer;

use OrthoCode\StandardsSync\Formats\Php\ClassInstantiation;
use OrthoCode\StandardsSync\Formats\Php\FluentChainWriter;
use OrthoCode\StandardsSync\Formats\Php\UseImports;

/**
 * The classes a php-cs-fixer config registers through one of its register…([...]) calls, each an argument-less instantiation, read by the class it names however the file spells it.
 * php-cs-fixer refuses to register one class twice, so a class counts as registered when any entry resolves to it, and only a class nobody registers yet is added.
 */
final readonly class RegisteredClasses
{
    public function __construct(private string $method) {}

    /** @return list<string> the fully qualified names the call registers, in written order */
    public function read(string $content): array
    {
        return array_values(self::byClass($content, $this->method));
    }

    /**
     * Ensures each class is registered: one already registered stays as written, a missing one takes the place of the first retired class's entry, and otherwise goes after the last entry.
     *
     * @param list<string> $classes fully qualified names
     * @param list<string> $retired fully qualified names no standard declares any more
     */
    public function ensure(string $content, array $classes, array $retired): string
    {
        foreach ($classes as $class) {
            $written = self::byClass($content, $this->method);
            if (in_array($class, $written, true)) {
                continue;
            }
            $replacing = array_keys(array_filter($written, static fn(string $registered): bool => in_array($registered, $retired, true)));
            $content = FluentChainWriter::ensureArrayEntry($content, $this->method, ClassInstantiation::render($class), replacing: array_map(strval(...), $replacing));
        }

        $retiredEntries = array_keys(array_filter(self::byClass($content, $this->method), static fn(string $registered): bool => in_array($registered, $retired, true)));

        return FluentChainWriter::removeArrayEntries($content, $this->method, array_map(strval(...), $retiredEntries));
    }

    /** @return array<string, string> each instantiation entry as written => the class it resolves to */
    private static function byClass(string $content, string $method): array
    {
        $imports = UseImports::fromContent($content);
        $classes = [];
        foreach (FluentChainWriter::readArrayEntries($content, $method) ?? [] as $entry) {
            $instantiation = ClassInstantiation::fromEntry($entry);
            if ($instantiation instanceof ClassInstantiation) {
                $classes[$entry] = $instantiation->className($imports);
            }
        }

        return $classes;
    }
}
