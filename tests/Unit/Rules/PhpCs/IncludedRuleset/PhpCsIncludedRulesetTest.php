<?php

declare(strict_types=1);

namespace Tests\OrthoCode\StandardsSync\Unit\Rules\PhpCs\IncludedRuleset;

use OrthoCode\StandardsSync\Rules\Composer\Script\ComposerScript;
use OrthoCode\StandardsSync\Rules\PhpCs\IncludedRuleset\PhpCsIncludedRuleset;
use OrthoCode\StandardsSync\Rules\PhpCs\PhpCsConfigFile;
use InvalidArgumentException;
use LogicException;
use OrthoCode\StandardsSync\Testing\FileContent;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(PhpCsIncludedRuleset::class)]
#[CoversClass(PhpCsConfigFile::class)]
final class PhpCsIncludedRulesetTest extends TestCase
{
    private const string RULESET = 'vendor/acme/standards/phpcs/ruleset.xml';

    #[DataProvider('referenceScenarios')]
    public function testAppliesTheReference(?string $current, string $expected): void
    {
        self::assertSame($expected, $this->rule()->apply($current));
    }

    // The expected output is apply(current), so applying again to it must return it unchanged.
    #[DataProvider('referenceScenarios')]
    public function testApplyIsIdempotent(?string $current, string $expected): void
    {
        self::assertSame($expected, $this->rule()->apply($expected));
    }

    /** @return iterable<string, array{string|null, string}> */
    public static function referenceScenarios(): iterable
    {
        yield 'a project without a config gets one created, holding just the reference' => [
            null,
            FileContent::fromString(
                <<<'XML'
                    <?xml version="1.0"?>
                    <ruleset name="project">
                        <rule ref="./vendor/acme/standards/phpcs/ruleset.xml"/>
                    </ruleset>
                    XML,
            ),
        ];

        yield 'a config with rules gains the reference before its first rule, so its own rules override it' => [
            FileContent::fromString(
                <<<'XML'
                    <?xml version="1.0"?>
                    <ruleset name="project">
                        <file>src</file>
                        <rule ref="WordPress.WP.I18n">
                            <properties>
                                <property name="text_domain" type="array">
                                    <element value="acme"/>
                                </property>
                            </properties>
                        </rule>
                    </ruleset>
                    XML,
            ),
            FileContent::fromString(
                <<<'XML'
                    <?xml version="1.0"?>
                    <ruleset name="project">
                        <file>src</file>
                        <rule ref="./vendor/acme/standards/phpcs/ruleset.xml"/>
                        <rule ref="WordPress.WP.I18n">
                            <properties>
                                <property name="text_domain" type="array">
                                    <element value="acme"/>
                                </property>
                            </properties>
                        </rule>
                    </ruleset>
                    XML,
            ),
        ];
    }

    public function testAStandardsOwnLeadingDotSlashDeclaresTheSameReference(): void
    {
        self::assertSame($this->rule()->entries(), (new PhpCsIncludedRuleset(ruleset: './' . self::RULESET))->entries());
    }

    public function testRejectsAnEmptyRulesetPath(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new PhpCsIncludedRuleset(ruleset: ' ');
    }

    // A machine-local path written into the config would sync green here and break every other clone.
    public function testRejectsAnAbsoluteRulesetPath(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIsOrContains('relative');

        new PhpCsIncludedRuleset(ruleset: '/home/me/ruleset.xml');
    }

    public function testTargetsEveryPhpCsConfigNameWithTheVisibleOneFirst(): void
    {
        self::assertSame('phpcs.xml | .phpcs.xml | phpcs.xml.dist | .phpcs.xml.dist', $this->rule()->target()->toString());
    }

    public function testDescribesAndExplainsTheReference(): void
    {
        $rule = $this->rule();

        self::assertSame('Ensures the phpcs config references "./vendor/acme/standards/phpcs/ruleset.xml".', $rule->description());
        self::assertSame('There is no phpcs config yet; one is created referencing "./vendor/acme/standards/phpcs/ruleset.xml".', $rule->explain(null));
        self::assertSame('The phpcs config does not reference "./vendor/acme/standards/phpcs/ruleset.xml".', $rule->explain(FileContent::fromString('<ruleset name="project"></ruleset>')));
    }

    public function testMergedDeclarationsReferenceEveryRulesetOnceInDeclarationOrder(): void
    {
        $rule = $this->rule()
            ->withMerged(new PhpCsIncludedRuleset(ruleset: 'vendor/acme/framework/phpcs/ruleset.xml'))
            ->withMerged($this->rule());

        self::assertSame(['./' . self::RULESET, './vendor/acme/framework/phpcs/ruleset.xml'], $rule->entries());
        self::assertSame(
            FileContent::fromString(
                <<<'XML'
                    <?xml version="1.0"?>
                    <ruleset name="project">
                        <rule ref="./vendor/acme/standards/phpcs/ruleset.xml"/>
                        <rule ref="./vendor/acme/framework/phpcs/ruleset.xml"/>
                    </ruleset>
                    XML,
            ),
            $rule->apply(null),
        );
    }

    public function testRefusesToMergeAnotherRule(): void
    {
        $this->expectException(LogicException::class);

        $this->rule()->withMerged(new ComposerScript(name: 'app-phpcs', commands: ['phpcs']));
    }

    public function testAMissingRulesetTakesTheFirstRetiredReferencesPlaceAndTheOthersAreRetracted(): void
    {
        $rule = $this->rule()->withRetired(['./vendor/acme/standards/old.xml', './vendor/acme/standards/strict.xml']);
        $current = FileContent::fromString(
            <<<'XML'
                <ruleset name="project">
                    <rule ref="./vendor/acme/standards/old.xml"/>
                    <rule ref="Project.Rule"/>
                    <rule ref="./vendor/acme/standards/strict.xml"/>
                </ruleset>
                XML,
        );

        self::assertSame(
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                        <rule ref="./vendor/acme/standards/phpcs/ruleset.xml"/>
                        <rule ref="Project.Rule"/>
                    </ruleset>
                    XML,
            ),
            $rule->apply($current),
        );
        self::assertSame(
            'The phpcs config does not reference "./vendor/acme/standards/phpcs/ruleset.xml". It stops referencing "./vendor/acme/standards/old.xml", "./vendor/acme/standards/strict.xml", which no standard declares any more.',
            $rule->explain($current),
        );
    }

    private function rule(): PhpCsIncludedRuleset
    {
        return new PhpCsIncludedRuleset(ruleset: self::RULESET);
    }
}
