<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Rules\PhpCsFixer\CustomRuleSet;

use OrthoCode\StandardsSync\Core\Rule\ContributesToList;
use OrthoCode\StandardsSync\Core\Rule\ExplainsDrift;
use OrthoCode\StandardsSync\Core\Rule\FileTarget;
use OrthoCode\StandardsSync\Core\Rule\Rule;
use OrthoCode\StandardsSync\Formats\Php\ClassInstantiation;
use OrthoCode\StandardsSync\Formats\Php\FluentChainWriter;
use OrthoCode\StandardsSync\Rules\General\ListContribution\DeclaredEntries;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\PhpCsFixerConfigFile;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\RegisteredClasses;
use LogicException;

/**
 * Ensures the php-cs-fixer config registers a custom rule set class in registerCustomRuleSets([...]), so a set the standard ships can be switched on by name.
 * A class counts as registered however the file spells it, through its imports, since php-cs-fixer refuses one set registered twice; a missing one is written as `new \Fully\Qualified\Name()`, in the place of a set no standard declares any more or after the last entry.
 * Declarations combine in declaration order, a class declared twice counting once; a class declared at an earlier sync and declared by nobody now is retracted, and every other entry is the project's and stays.
 */
final readonly class PhpCsFixerCustomRuleSet implements Rule, ContributesToList, ExplainsDrift
{
    private const string METHOD = 'registerCustomRuleSets';

    /** @var DeclaredEntries<string> */
    private DeclaredEntries $classes;

    public function __construct(string $definition)
    {
        ClassInstantiation::assertClassName($definition);
        $this->classes = DeclaredEntries::fromString(ltrim($definition, '\\'));
    }

    #[\Override]
    public function target(): FileTarget
    {
        return PhpCsFixerConfigFile::target();
    }

    #[\Override]
    public function listKey(): string
    {
        return self::METHOD;
    }

    #[\Override]
    public function entries(): array
    {
        return $this->classes->keys();
    }

    #[\Override]
    public function withMerged(ContributesToList $later): static
    {
        if (!$later instanceof self) {
            throw new LogicException('Only declarations of custom php-cs-fixer rule sets merge into one.');
        }

        /** @var static $merged psalm types clone-with as a plain object */
        $merged = clone($this, [
            'classes' => $this->classes->withMerged($later->classes),
        ]);

        return $merged;
    }

    #[\Override]
    public function withRetired(array $retired): static
    {
        /** @var static $retiring psalm types clone-with as a plain object */
        $retiring = clone($this, [
            'classes' => $this->classes->withRetired($retired),
        ]);

        return $retiring;
    }

    #[\Override]
    public function apply(?string $content): ?string
    {
        // A project without a php-cs-fixer config gets one: enforcing the standard is the point.
        $content ??= PhpCsFixerConfigFile::createConfig(FluentChainWriter::createArrayCall(self::METHOD, ClassInstantiation::render($this->classes->keys()[0])));
        PhpCsFixerConfigFile::assertFluentChain($content);

        return new RegisteredClasses(self::METHOD)->ensure($content, $this->classes->keys(), $this->classes->retired());
    }

    #[\Override]
    public function description(): string
    {
        return sprintf('Ensures the php-cs-fixer config registers the rule set %s.', self::quoted($this->classes->keys()));
    }

    #[\Override]
    public function explain(?string $content): string
    {
        if ($content === null) {
            return sprintf('There is no php-cs-fixer config yet; one is created registering the rule set %s.', self::quoted($this->classes->keys()));
        }

        $registered = new RegisteredClasses(self::METHOD)->read($content);

        $sentences = [];
        $missing = $this->classes->missingFrom($registered);
        if ($missing !== []) {
            $sentences[] = sprintf('The php-cs-fixer config does not register the rule set %s.', self::quoted($missing));
        }

        $retracted = $this->classes->retractedFrom($registered);
        if ($retracted !== []) {
            $sentences[] = sprintf('It stops registering %s, which no standard declares any more.', self::quoted($retracted));
        }

        return $sentences === [] ? 'The php-cs-fixer config\'s registerCustomRuleSets() differs from what the standards declare.' : implode(' ', $sentences);
    }

    /** @param list<string> $values */
    private static function quoted(array $values): string
    {
        return '"' . implode('", "', $values) . '"';
    }
}
