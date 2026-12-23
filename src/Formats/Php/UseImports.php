<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Formats\Php;

/**
 * The class imports of a PHP file (`use A\B;`, `use A\B as C;`) and its namespace, so a class name written in the file can be resolved to the class it names.
 * Group imports (`use A\{B, C};`) and function or constant imports are not read: a name they would resolve stays unresolved, which a caller sees as another class rather than a wrong one.
 */
final readonly class UseImports
{
    private const string IMPORT = '/^\s*use\s+\\\\?([A-Za-z_][\w\\\\]*)(?:\s+as\s+([A-Za-z_]\w*))?\s*;/m';
    private const string NAMESPACE_DECLARATION = '/^\s*namespace\s+([A-Za-z_][\w\\\\]*)\s*;/m';
    private const string SEPARATOR = '\\';

    /** @param array<string, string> $imports alias => fully qualified name */
    private function __construct(
        private array $imports,
        private string $namespace,
    ) {}

    public static function fromContent(string $content): self
    {
        preg_match_all(self::IMPORT, $content, $matches, \PREG_SET_ORDER);
        $imports = [];
        foreach ($matches as $match) {
            $segments = explode(self::SEPARATOR, $match[1]);
            $imports[($match[2] ?? '') !== '' ? $match[2] : array_last($segments)] = $match[1];
        }

        return new self($imports, preg_match(self::NAMESPACE_DECLARATION, $content, $namespace) === 1 ? $namespace[1] : '');
    }

    /** The fully qualified name, without its leading backslash, of a class name as written in the file. */
    public function resolve(string $name): string
    {
        if (str_starts_with($name, self::SEPARATOR)) {
            return substr($name, 1);
        }

        $segments = explode(self::SEPARATOR, $name);
        $first = array_shift($segments);
        if (isset($this->imports[$first])) {
            return implode(self::SEPARATOR, [$this->imports[$first], ...$segments]);
        }

        return $this->namespace === '' ? $name : $this->namespace . self::SEPARATOR . $name;
    }
}
