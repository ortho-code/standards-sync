<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Rules\PhpCsFixer\PinnedSettings;

use OrthoCode\StandardsSync\Core\Rule\ExplainsDrift;
use OrthoCode\StandardsSync\Core\Rule\FileTarget;
use OrthoCode\StandardsSync\Core\Rule\Rule;
use OrthoCode\StandardsSync\Formats\Php\FluentChainWriter;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\PhpCsFixerConfigFile;
use InvalidArgumentException;

/**
 * Pins config settings a rule set cannot carry, such as the indentation and whether risky rules may run: each a setter on the config taking one value.
 * A missing call is appended to the chain and a deviating argument is written back, compared as written: one canonical spelling per value, with no knowledge of what each setter means.
 * Values render as PHP literals: a boolean as true or false, an integer in decimal, a string in single quotes unless it holds a control character, which double quotes escape.
 */
final readonly class PhpCsFixerPinnedSettings implements Rule, ExplainsDrift
{
    private const string SETTER = '/^[a-z]\w*$/i';

    private const array ESCAPES = [
        "\t" => '\t',
        "\n" => '\n',
        "\r" => '\r',
        '\\' => '\\\\',
        '"' => '\"',
        '$' => '\$',
    ];

    /** @var non-empty-array<string, string> setter name => the argument rendered as PHP */
    private array $arguments;

    /** @param array<string, bool|int|string> $settings setter name => value */
    public function __construct(array $settings)
    {
        if ($settings === []) {
            throw new InvalidArgumentException('Pinned php-cs-fixer settings need at least one setting.');
        }

        $arguments = [];
        foreach ($settings as $setter => $value) {
            if (preg_match(self::SETTER, $setter) !== 1) {
                throw new InvalidArgumentException(sprintf('"%s" is not a method name.', $setter));
            }
            $arguments[$setter] = self::render($value);
        }
        $this->arguments = $arguments;
    }

    #[\Override]
    public function target(): FileTarget
    {
        return PhpCsFixerConfigFile::target();
    }

    #[\Override]
    public function apply(?string $content): ?string
    {
        // A project without a php-cs-fixer config gets one: enforcing the standard is the point.
        $setter = array_key_first($this->arguments);
        $content ??= PhpCsFixerConfigFile::createConfig('->' . $setter . '(' . $this->arguments[$setter] . ')');
        PhpCsFixerConfigFile::assertFluentChain($content);

        foreach ($this->arguments as $setter => $argument) {
            $content = FluentChainWriter::writeCallArgument($content, $setter, $argument);
        }

        return $content;
    }

    #[\Override]
    public function description(): string
    {
        return sprintf('Pins %s in the php-cs-fixer config.', self::calls($this->arguments));
    }

    #[\Override]
    public function explain(?string $content): string
    {
        if ($content === null) {
            return sprintf('There is no php-cs-fixer config yet; one is created with %s.', self::calls($this->arguments));
        }

        $sentences = [];
        foreach ($this->arguments as $setter => $argument) {
            $written = FluentChainWriter::readCallArgument($content, $setter);
            if ($written === null) {
                $sentences[] = sprintf('The php-cs-fixer config does not call %s(%s).', $setter, $argument);
            } elseif ($written !== $argument) {
                $sentences[] = sprintf('The php-cs-fixer config calls %s(%s) where the standard pins %s.', $setter, $written, $argument);
            }
        }

        return $sentences === [] ? 'The php-cs-fixer config differs from the pinned settings.' : implode(' ', $sentences);
    }

    private static function render(bool|int|string $value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        if (is_int($value)) {
            return (string) $value;
        }
        if (preg_match('/[\x00-\x1F]/', $value) === 1) {
            return '"' . preg_replace_callback('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', static fn(array $match): string => sprintf('\\x%02X', ord($match[0])), strtr($value, self::ESCAPES)) . '"';
        }

        return '\'' . str_replace(['\\', '\''], ['\\\\', '\\\''], $value) . '\'';
    }

    /** @param array<string, string> $arguments */
    private static function calls(array $arguments): string
    {
        return implode(', ', array_map(static fn(string $setter, string $argument): string => $setter . '(' . $argument . ')', array_keys($arguments), $arguments));
    }
}
