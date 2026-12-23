<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Rules\PhpCsFixer\EnabledRuleSet;

use OrthoCode\StandardsSync\Core\Rule\ContributesToList;
use OrthoCode\StandardsSync\Core\Rule\ExplainsDrift;
use OrthoCode\StandardsSync\Core\Rule\FileTarget;
use OrthoCode\StandardsSync\Core\Rule\Rule;
use OrthoCode\StandardsSync\Formats\Php\FluentChainWriter;
use OrthoCode\StandardsSync\Rules\General\ListContribution\DeclaredEntries;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\PhpCsFixerConfigFile;
use InvalidArgumentException;
use LogicException;

/**
 * Ensures the php-cs-fixer config switches a rule set on in setRules([...]), built in or registered by a standard.
 * php-cs-fixer resolves the array in order, a later entry overriding an earlier one, so a missing set goes first, or right after the set declared before it, and every rule the project sets after the sets overrides what they configure; it takes the place of a set no standard declares any more where there is one.
 * A set the project switched off, or spelled with other quotes, is written back as `'@Name' => true` where it stands.
 * Declarations combine in declaration order, a set declared twice counting once; a set declared at an earlier sync and declared by nobody now is retracted, and every other entry is the project's and stays.
 */
final readonly class PhpCsFixerEnabledRuleSet implements Rule, ContributesToList, ExplainsDrift
{
    private const string METHOD = 'setRules';

    /** php-cs-fixer's own pattern for a rule set name (`RuleSetNameValidator`), which a custom set's `@Vendor/name` also matches. */
    private const string NAME = '/^@[a-z][a-z0-9\/_\-\.]*(:risky)?$/i';

    /** A set entry as a project may write it: either quote, switched on or off. */
    private const string WRITTEN_SET = '/^([\'"])(@[^\'"]+)\1\s*=>\s*(?:true|false)$/';

    /** @var DeclaredEntries<string> */
    private DeclaredEntries $sets;

    public function __construct(string $name)
    {
        if (preg_match(self::NAME, $name) !== 1) {
            throw new InvalidArgumentException(sprintf('"%s" is not a php-cs-fixer rule set name, which begins with "@" and a letter.', $name));
        }
        $this->sets = DeclaredEntries::fromString($name);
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
        return $this->sets->keys();
    }

    #[\Override]
    public function withMerged(ContributesToList $later): static
    {
        if (!$later instanceof self) {
            throw new LogicException('Only declarations of enabled php-cs-fixer rule sets merge into one.');
        }

        /** @var static $merged psalm types clone-with as a plain object */
        $merged = clone($this, [
            'sets' => $this->sets->withMerged($later->sets),
        ]);

        return $merged;
    }

    #[\Override]
    public function withRetired(array $retired): static
    {
        /** @var static $retiring psalm types clone-with as a plain object */
        $retiring = clone($this, [
            'sets' => $this->sets->withRetired($retired),
        ]);

        return $retiring;
    }

    #[\Override]
    public function apply(?string $content): ?string
    {
        // A project without a php-cs-fixer config gets one: enforcing the standard is the point.
        $content ??= PhpCsFixerConfigFile::createConfig(FluentChainWriter::createArrayCall(self::METHOD, self::entry($this->sets->keys()[0])));
        PhpCsFixerConfigFile::assertFluentChain($content);

        $previous = null;
        foreach ($this->sets->keys() as $name) {
            $written = self::writtenSets($content);
            $replacing = isset($written[$name]) ? [$written[$name]] : array_values(array_intersect_key($written, array_flip($this->sets->retired())));
            $content = FluentChainWriter::ensureArrayEntry($content, self::METHOD, self::entry($name), replacing: $replacing, after: $previous, first: true);
            $previous = self::entry($name);
        }

        return FluentChainWriter::removeArrayEntries($content, self::METHOD, array_values(array_intersect_key(self::writtenSets($content), array_flip($this->sets->retired()))));
    }

    #[\Override]
    public function description(): string
    {
        return sprintf('Ensures the php-cs-fixer config switches on %s first in setRules().', self::quoted($this->sets->keys()));
    }

    #[\Override]
    public function explain(?string $content): string
    {
        if ($content === null) {
            return sprintf('There is no php-cs-fixer config yet; one is created switching on %s.', self::quoted($this->sets->keys()));
        }

        $written = self::writtenSets($content);
        $enabled = array_keys(array_filter($written, static fn(string $entry, string $name): bool => $entry === self::entry($name), \ARRAY_FILTER_USE_BOTH));

        $sentences = [];
        $missing = $this->sets->missingFrom($enabled);
        if ($missing !== []) {
            $sentences[] = sprintf('The php-cs-fixer config does not switch on %s.', self::quoted($missing));
        }

        $retracted = $this->sets->retractedFrom(array_keys($written));
        if ($retracted !== []) {
            $sentences[] = sprintf('It stops switching on %s, which no standard declares any more.', self::quoted($retracted));
        }

        return $sentences === [] ? 'The php-cs-fixer config\'s setRules() differs from what the standards declare.' : implode(' ', $sentences);
    }

    private static function entry(string $name): string
    {
        return '\'' . $name . '\' => true';
    }

    /** @return array<string, string> each set the setRules() array names => its entry as written */
    private static function writtenSets(string $content): array
    {
        $sets = [];
        foreach (FluentChainWriter::readArrayEntries($content, self::METHOD) ?? [] as $entry) {
            if (preg_match(self::WRITTEN_SET, $entry, $match) === 1) {
                $sets[$match[2]] = $entry;
            }
        }

        return $sets;
    }

    /** @param list<string> $names */
    private static function quoted(array $names): string
    {
        return '"' . implode('", "', $names) . '"';
    }
}
