<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Rules\PhpCs\IncludedRuleset;

use OrthoCode\StandardsSync\Core\Filesystem\Path;
use OrthoCode\StandardsSync\Core\Rule\ContributesToList;
use OrthoCode\StandardsSync\Core\Rule\ExplainsDrift;
use OrthoCode\StandardsSync\Core\Rule\FileTarget;
use OrthoCode\StandardsSync\Core\Rule\Rule;
use OrthoCode\StandardsSync\Formats\Xml\XmlChildListWriter;
use OrthoCode\StandardsSync\Rules\General\ListContribution\DeclaredEntries;
use OrthoCode\StandardsSync\Rules\PhpCs\PhpCsConfigFile;
use LogicException;

/**
 * Ensures the phpcs config references a given ruleset with a `<rule ref>`, as a targeted edit that leaves the rest of the file untouched.
 * A missing reference takes the place of one no standard declares any more, and otherwise goes right after the reference declared before it, or before the config's first rule when it is the first, so every rule the project sets after the references can override what they configure; a config without rules gains it before its closing tag, and a project without a phpcs config gets one created, holding just the references.
 * The reference starts with "./": phpcs resolves only that form against the config's own folder, and any other relative path against the working directory.
 * Declarations of included rulesets combine in declaration order, a ruleset declared twice counting once; a reference declared at an earlier sync and declared by nobody now is retracted, and every other rule is the project's and stays.
 */
final readonly class PhpCsIncludedRuleset implements Rule, ContributesToList, ExplainsDrift
{
    private const string ELEMENT = 'rule';
    private const string ATTRIBUTE = 'ref';
    private const string RELATIVE_TO_CONFIG = './';

    /** @var DeclaredEntries<string> */
    private DeclaredEntries $rulesets;

    public function __construct(string $ruleset)
    {
        $path = str_starts_with($ruleset, self::RELATIVE_TO_CONFIG) ? substr($ruleset, strlen(self::RELATIVE_TO_CONFIG)) : $ruleset;
        $this->rulesets = DeclaredEntries::fromString(self::RELATIVE_TO_CONFIG . Path::fromRelativeString($path)->value());
    }

    #[\Override]
    public function target(): FileTarget
    {
        return PhpCsConfigFile::target();
    }

    #[\Override]
    public function listKey(): string
    {
        return self::ELEMENT;
    }

    #[\Override]
    public function entries(): array
    {
        return $this->rulesets->keys();
    }

    #[\Override]
    public function withMerged(ContributesToList $later): static
    {
        if (!$later instanceof self) {
            throw new LogicException('Only declarations of included phpcs rulesets merge into one.');
        }

        /** @var static $merged psalm types clone-with as a plain object */
        $merged = clone($this, [
            'rulesets' => $this->rulesets->withMerged($later->rulesets),
        ]);

        return $merged;
    }

    #[\Override]
    public function withRetired(array $retired): static
    {
        /** @var static $retiring psalm types clone-with as a plain object */
        $retiring = clone($this, [
            'rulesets' => $this->rulesets->withRetired($retired),
        ]);

        return $retiring;
    }

    #[\Override]
    public function apply(?string $content): ?string
    {
        // A project without a phpcs config gets one: enforcing the standard is the point.
        $content ??= PhpCsConfigFile::createConfig();
        $previous = null;
        foreach ($this->rulesets->keys() as $ruleset) {
            $content = XmlChildListWriter::ensureEntry($content, PhpCsConfigFile::ROOT_ELEMENT, self::ELEMENT, self::ATTRIBUTE, $ruleset, replacing: $this->rulesets->retired(), after: $previous);
            $previous = $ruleset;
        }

        return XmlChildListWriter::removeEntries($content, PhpCsConfigFile::ROOT_ELEMENT, self::ELEMENT, self::ATTRIBUTE, $this->rulesets->retired());
    }

    #[\Override]
    public function description(): string
    {
        return sprintf('Ensures the phpcs config references %s.', self::quoted($this->rulesets->keys()));
    }

    #[\Override]
    public function explain(?string $content): string
    {
        if ($content === null) {
            return sprintf('There is no phpcs config yet; one is created referencing %s.', self::quoted($this->rulesets->keys()));
        }

        $referenced = XmlChildListWriter::readList($content, PhpCsConfigFile::ROOT_ELEMENT, self::ELEMENT, self::ATTRIBUTE);

        $sentences = [];
        $missing = $this->rulesets->missingFrom($referenced);
        if ($missing !== []) {
            $sentences[] = sprintf('The phpcs config does not reference %s.', self::quoted($missing));
        }

        $retracted = $this->rulesets->retractedFrom($referenced);
        if ($retracted !== []) {
            $sentences[] = sprintf('It stops referencing %s, which no standard declares any more.', self::quoted($retracted));
        }

        return $sentences === [] ? 'The phpcs rule references differ from what the standards declare.' : implode(' ', $sentences);
    }

    /** @param list<string> $rulesets */
    private static function quoted(array $rulesets): string
    {
        return '"' . implode('", "', $rulesets) . '"';
    }
}
