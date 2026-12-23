<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Rules\PhpCsFixer;

use OrthoCode\StandardsSync\Core\Rule\FileTarget;
use OrthoCode\StandardsSync\Core\Text\Lines;
use OrthoCode\StandardsSync\Formats\Php\FluentChainWriter;
use RuntimeException;

/**
 * The php-cs-fixer config file as a rule target: the committed project config first, since a project without one gets that, then the local override php-cs-fixer reads before it.
 * Also holds the family's shared config knowledge: the managed form is a fluent chain returned on a new Config, and a created config is that chain with a finder over the project folder.
 */
final readonly class PhpCsFixerConfigFile
{
    private const array CANDIDATES = ['.php-cs-fixer.dist.php', '.php-cs-fixer.php'];

    /** `return (new Config())->` or PHP 8.4's `return new Config()->`, the class written bare, imported or fully qualified. */
    private const string FLUENT_CHAIN = '/return\s+(?:\(\s*new\s+\\\\?(?:PhpCsFixer\\\\)?Config\s*\(\s*\)\s*\)|new\s+\\\\?(?:PhpCsFixer\\\\)?Config\s*\(\s*\))\s*->/';

    public static function target(): FileTarget
    {
        return FileTarget::fromStrings(...self::CANDIDATES);
    }

    /**
     * The rules manage only the fluent form; anything else is refused loudly rather than half-edited.
     * That covers a config built up in a variable (`$config = new Config(); $config->…; return $config;`), whose calls a targeted edit cannot find in one chain.
     */
    public static function assertFluentChain(string $content): void
    {
        if (preg_match(self::FLUENT_CHAIN, $content) !== 1) {
            throw new RuntimeException('The php-cs-fixer config does not return a chain on a new Config, such as "return (new Config())->setRules([...]);"; convert it to that form so the config can be managed.');
        }
    }

    /**
     * A config returning a chain on a new Config with a finder over the project folder, which php-cs-fixer 3 needs to run without a path argument, and the given call.
     * A multiline call passes its continuation lines pre-indented; the first line starts with `->` unindented.
     */
    public static function createConfig(string $call): string
    {
        return Lines::join([
            '<?php',
            '',
            'declare(strict_types=1);',
            '',
            'use PhpCsFixer\Config;',
            'use PhpCsFixer\Finder;',
            '',
            'return (new Config())',
            FluentChainWriter::INDENT . '->setFinder(Finder::create()->in(__DIR__))',
            FluentChainWriter::INDENT . $call . ';',
            '',
        ]);
    }
}
