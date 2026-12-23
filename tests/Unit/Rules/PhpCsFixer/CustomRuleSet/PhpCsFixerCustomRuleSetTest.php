<?php

declare(strict_types=1);

namespace Tests\OrthoCode\StandardsSync\Unit\Rules\PhpCsFixer\CustomRuleSet;

use OrthoCode\StandardsSync\Rules\Composer\Script\ComposerScript;
use OrthoCode\StandardsSync\Rules\PhpCsFixer\CustomRuleSet\PhpCsFixerCustomRuleSet;
use OrthoCode\StandardsSync\Testing\FileContent;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(PhpCsFixerCustomRuleSet::class)]
final class PhpCsFixerCustomRuleSetTest extends TestCase
{
    public function testRegistersTheSetInItsOwnCall(): void
    {
        $current = FileContent::fromString(
            <<<'PHP'
                <?php

                use Acme\PhpCsFixer\StandardRuleSet;

                return (new Config())
                    ->registerCustomFixers([
                        new \Acme\Fixer\SpaceFixer(),
                    ])
                    ->setRules([
                        '@Acme/Standard' => true,
                    ]);
                PHP,
        );

        $expected = FileContent::fromString(
            <<<'PHP'
                <?php

                use Acme\PhpCsFixer\StandardRuleSet;

                return (new Config())
                    ->registerCustomFixers([
                        new \Acme\Fixer\SpaceFixer(),
                    ])
                    ->setRules([
                        '@Acme/Standard' => true,
                    ])
                    ->registerCustomRuleSets([
                        new \Acme\PhpCsFixer\StandardRuleSet(),
                    ]);
                PHP,
        );

        self::assertSame($expected, $this->rule()->apply($current));
        self::assertSame($expected, $this->rule()->apply($expected));
    }

    public function testASetTheProjectRegistersUnderAnImportCountsAsRegistered(): void
    {
        $current = FileContent::fromString(
            <<<'PHP'
                <?php

                use Acme\PhpCsFixer\StandardRuleSet;

                return (new Config())
                    ->registerCustomRuleSets([
                        new StandardRuleSet(),
                    ]);
                PHP,
        );

        self::assertSame($current, $this->rule()->apply($current));
    }

    public function testRejectsANameThatIsNoClassName(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new PhpCsFixerCustomRuleSet(definition: '@Acme/Standard');
    }

    public function testDescribesAndExplainsTheSet(): void
    {
        $rule = $this->rule();

        self::assertSame('Ensures the php-cs-fixer config registers the rule set "Acme\PhpCsFixer\StandardRuleSet".', $rule->description());
        self::assertSame('The php-cs-fixer config does not register the rule set "Acme\PhpCsFixer\StandardRuleSet".', $rule->explain(FileContent::fromString('<?php return (new Config())->setRules([]);')));
    }

    public function testRefusesToMergeAnotherRule(): void
    {
        $this->expectException(LogicException::class);

        $this->rule()->withMerged(new ComposerScript(name: 'app-csfixer', commands: ['php-cs-fixer fix']));
    }

    private function rule(): PhpCsFixerCustomRuleSet
    {
        return new PhpCsFixerCustomRuleSet(definition: 'Acme\PhpCsFixer\StandardRuleSet');
    }
}
