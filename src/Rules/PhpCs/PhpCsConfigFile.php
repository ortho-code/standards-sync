<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Rules\PhpCs;

use OrthoCode\StandardsSync\Core\Rule\FileTarget;
use OrthoCode\StandardsSync\Core\Text\Lines;

/**
 * The phpcs config file as a rule target: every name phpcs reads, the visible one first, since a project without a config gets the first.
 * Also holds the family's shared config knowledge: the root element every rule edits, and the skeleton for rules that create the config on absence.
 */
final readonly class PhpCsConfigFile
{
    /** The one root element a phpcs config has. */
    public const string ROOT_ELEMENT = 'ruleset';

    private const array CANDIDATES = ['phpcs.xml', '.phpcs.xml', 'phpcs.xml.dist', '.phpcs.xml.dist'];

    public static function target(): FileTarget
    {
        return FileTarget::fromStrings(...self::CANDIDATES);
    }

    /** The skeleton for a project without a phpcs config: a named ruleset and no files, since which files phpcs checks is the maintainer's. */
    public static function createConfig(): string
    {
        return Lines::join([
            '<?xml version="1.0"?>',
            '<ruleset name="project">',
            '</ruleset>',
            '',
        ]);
    }
}
