<?php

declare(strict_types=1);

namespace Tests\OrthoCode\StandardsSync\Unit\Formats\Xml;

use OrthoCode\StandardsSync\Formats\Xml\XmlChildListWriter;
use OrthoCode\StandardsSync\Formats\Xml\XmlElement;
use OrthoCode\StandardsSync\Formats\Xml\XmlOpenTag;
use OrthoCode\StandardsSync\Formats\Xml\XmlScan;
use OrthoCode\StandardsSync\Testing\FileContent;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

#[CoversClass(XmlChildListWriter::class)]
#[CoversClass(XmlScan::class)]
#[CoversClass(XmlElement::class)]
#[CoversClass(XmlOpenTag::class)]
final class XmlChildListWriterTest extends TestCase
{
    private const string ENTRY = './vendor/acme/standards/ruleset.xml';

    public function testReadsTheAttributeOfEveryDirectChildOfThatNameInDocumentOrder(): void
    {
        $content = FileContent::fromString(
            <<<'XML'
                <?xml version="1.0"?>
                <ruleset name="project">
                    <!-- <rule ref="Commented.Out"/> -->
                    <file>src</file>
                    <rule ref="First"/>
                    <rule ref="WithProperties">
                        <properties>
                            <property name="prefixes" type="array"/>
                        </properties>
                    </rule>
                    <rule ref="Last"/>
                </ruleset>
                XML,
        );

        self::assertSame(['First', 'WithProperties', 'Last'], XmlChildListWriter::readList($content, 'ruleset', 'rule', 'ref'));
    }

    public function testReadsOnlyTheRootsDirectChildren(): void
    {
        $content = FileContent::fromString(
            <<<'XML'
                <root>
                    <group>
                        <rule ref="Nested"/>
                    </group>
                    <rule ref="Direct"/>
                </root>
                XML,
        );

        self::assertSame(['Direct'], XmlChildListWriter::readList($content, 'root', 'rule', 'ref'));
    }

    #[DataProvider('ensureScenarios')]
    public function testEnsuresTheEntry(string $current, string $expected): void
    {
        self::assertSame($expected, XmlChildListWriter::ensureEntry($current, 'ruleset', 'rule', 'ref', self::ENTRY, replacing: ['./vendor/acme/standards/old.xml']));
    }

    // The expected output is ensureEntry(current), so ensuring again on it must return it unchanged.
    #[DataProvider('ensureScenarios')]
    public function testEnsuringIsIdempotent(string $current, string $expected): void
    {
        self::assertSame($expected, XmlChildListWriter::ensureEntry($expected, 'ruleset', 'rule', 'ref', self::ENTRY, replacing: ['./vendor/acme/standards/old.xml']));
    }

    /** @return iterable<string, array{string, string}> */
    public static function ensureScenarios(): iterable
    {
        yield 'a missing entry goes on its own line before the first child of that name, copying its indentation' => [
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                    	<file>src</file>
                    	<rule ref="WordPress-Extra"/>
                    </ruleset>
                    XML,
            ),
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                    	<file>src</file>
                    	<rule ref="./vendor/acme/standards/ruleset.xml"/>
                    	<rule ref="WordPress-Extra"/>
                    </ruleset>
                    XML,
            ),
        ];

        yield 'a root without a child of that name gains the entry before its closing tag, indented like its last child' => [
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                      <file>src</file>
                    </ruleset>
                    XML,
            ),
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                      <file>src</file>
                      <rule ref="./vendor/acme/standards/ruleset.xml"/>
                    </ruleset>
                    XML,
            ),
        ];

        yield 'an empty root gains the entry at four spaces' => [
            FileContent::fromString(
                <<<'XML'
                    <?xml version="1.0"?>
                    <ruleset name="project">
                    </ruleset>
                    XML,
            ),
            FileContent::fromString(
                <<<'XML'
                    <?xml version="1.0"?>
                    <ruleset name="project">
                        <rule ref="./vendor/acme/standards/ruleset.xml"/>
                    </ruleset>
                    XML,
            ),
        ];

        yield 'a root opened and closed on one line gains the entry on a line of its own' => [
            FileContent::fromString('<ruleset name="project"></ruleset>'),
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                        <rule ref="./vendor/acme/standards/ruleset.xml"/>
                    </ruleset>
                    XML,
            ),
        ];

        yield 'a superseded entry takes the value in place, keeping its quotes and its content' => [
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                        <rule ref="Project.Rule"/>
                        <rule ref='./vendor/acme/standards/old.xml'>
                            <exclude name="Some.Sniff"/>
                        </rule>
                    </ruleset>
                    XML,
            ),
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                        <rule ref="Project.Rule"/>
                        <rule ref='./vendor/acme/standards/ruleset.xml'>
                            <exclude name="Some.Sniff"/>
                        </rule>
                    </ruleset>
                    XML,
            ),
        ];

        yield 'an entry the project placed after its own rules stays where it is' => [
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                        <rule ref="Project.Rule"/>
                        <rule ref="./vendor/acme/standards/ruleset.xml"/>
                    </ruleset>
                    XML,
            ),
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                        <rule ref="Project.Rule"/>
                        <rule ref="./vendor/acme/standards/ruleset.xml"/>
                    </ruleset>
                    XML,
            ),
        ];

        yield 'an entry holding content of its own counts as present' => [
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                        <rule ref="./vendor/acme/standards/ruleset.xml">
                            <exclude name="Some.Sniff"/>
                        </rule>
                    </ruleset>
                    XML,
            ),
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                        <rule ref="./vendor/acme/standards/ruleset.xml">
                            <exclude name="Some.Sniff"/>
                        </rule>
                    </ruleset>
                    XML,
            ),
        ];

        yield 'an entry inside a comment does not count, and the comment stays' => [
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                        <!-- <rule ref="./vendor/acme/standards/ruleset.xml"/> -->
                        <rule ref="Project.Rule"/>
                    </ruleset>
                    XML,
            ),
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                        <!-- <rule ref="./vendor/acme/standards/ruleset.xml"/> -->
                        <rule ref="./vendor/acme/standards/ruleset.xml"/>
                        <rule ref="Project.Rule"/>
                    </ruleset>
                    XML,
            ),
        ];

        yield 'a differently spelled path is another entry' => [
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                        <rule ref="vendor/acme/standards/ruleset.xml"/>
                    </ruleset>
                    XML,
            ),
            FileContent::fromString(
                <<<'XML'
                    <ruleset name="project">
                        <rule ref="./vendor/acme/standards/ruleset.xml"/>
                        <rule ref="vendor/acme/standards/ruleset.xml"/>
                    </ruleset>
                    XML,
            ),
        ];
    }

    public function testAnEntryFollowingAnotherGoesRightAfterIt(): void
    {
        $content = FileContent::fromString(
            <<<'XML'
                <ruleset name="project">
                	<rule ref="Project.Rule"/>
                	<rule ref="./vendor/acme/standards/first.xml"/> <!-- the tier -->
                	<rule ref="Another.Project.Rule"/>
                </ruleset>
                XML,
        );
        $expected = FileContent::fromString(
            <<<'XML'
                <ruleset name="project">
                	<rule ref="Project.Rule"/>
                	<rule ref="./vendor/acme/standards/first.xml"/> <!-- the tier -->
                	<rule ref="./vendor/acme/standards/ruleset.xml"/>
                	<rule ref="Another.Project.Rule"/>
                </ruleset>
                XML,
        );

        self::assertSame($expected, XmlChildListWriter::ensureEntry($content, 'ruleset', 'rule', 'ref', self::ENTRY, after: './vendor/acme/standards/first.xml'));
    }

    public function testAnEntryWhosePredecessorIsAbsentGoesBeforeTheFirstChildOfThatName(): void
    {
        $content = FileContent::fromString(
            <<<'XML'
                <ruleset name="project">
                    <rule ref="Project.Rule"/>
                </ruleset>
                XML,
        );
        $expected = FileContent::fromString(
            <<<'XML'
                <ruleset name="project">
                    <rule ref="./vendor/acme/standards/ruleset.xml"/>
                    <rule ref="Project.Rule"/>
                </ruleset>
                XML,
        );

        self::assertSame($expected, XmlChildListWriter::ensureEntry($content, 'ruleset', 'rule', 'ref', self::ENTRY, after: './vendor/acme/standards/first.xml'));
    }

    public function testRefusesAValueThatWouldNeedEncoding(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIs('The attribute value "a&b.xml" cannot be written raw: "&" would need entity encoding.');

        XmlChildListWriter::ensureEntry(FileContent::fromString('<ruleset></ruleset>'), 'ruleset', 'rule', 'ref', 'a&b.xml');
    }

    /** @return iterable<string, array{string, string}> */
    public static function unmanageableFiles(): iterable
    {
        yield 'a self-closing root has nowhere to take a child' => [
            '<ruleset name="project"/>',
            'No </ruleset> closing tag found; the file cannot be managed.',
        ];

        yield 'an element that never closes' => [
            <<<'XML'
                <ruleset>
                    <rule ref="Open">
                </ruleset>
                XML,
            'The tags inside <ruleset> do not balance; the file cannot be managed.',
        ];

        yield 'a closing tag without its element' => [
            <<<'XML'
                <ruleset>
                    </rule>
                </ruleset>
                XML,
            'The tags inside <ruleset> do not balance; the file cannot be managed.',
        ];

        yield 'a comment that never closes' => [
            <<<'XML'
                <ruleset>
                    <!-- <rule ref="Open"/>
                </ruleset>
                XML,
            'An XML comment never closes; the file cannot be managed.',
        ];
    }

    #[DataProvider('unmanageableFiles')]
    public function testEnsuringFailsLoudOnAnUnmanageableFile(string $body, string $message): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageIs($message);

        XmlChildListWriter::ensureEntry(FileContent::fromString($body), 'ruleset', 'rule', 'ref', self::ENTRY);
    }

    public function testRemovesEveryEntryCarryingAValueTogetherWithItsLine(): void
    {
        $content = FileContent::fromString(
            <<<'XML'
                <ruleset name="project">
                    <rule ref="./vendor/acme/standards/old.xml"/>
                    <rule ref="Project.Rule"/>
                    <rule ref="./vendor/acme/standards/strict.xml"></rule>
                </ruleset>
                XML,
        );
        $expected = FileContent::fromString(
            <<<'XML'
                <ruleset name="project">
                    <rule ref="Project.Rule"/>
                </ruleset>
                XML,
        );

        self::assertSame($expected, XmlChildListWriter::removeEntries($content, 'ruleset', 'rule', 'ref', ['./vendor/acme/standards/old.xml', './vendor/acme/standards/strict.xml']));
    }

    public function testRemovesOnlyTheElementWhenItSharesItsLine(): void
    {
        $content = FileContent::fromString('<ruleset><rule ref="Old"/><rule ref="Kept"/></ruleset>');

        self::assertSame(FileContent::fromString('<ruleset><rule ref="Kept"/></ruleset>'), XmlChildListWriter::removeEntries($content, 'ruleset', 'rule', 'ref', ['Old']));
    }

    public function testRemovingNothingPresentLeavesTheContentUntouched(): void
    {
        $content = FileContent::fromString(
            <<<'XML'
                <ruleset name="project">
                    <rule ref="Project.Rule"/>
                </ruleset>
                XML,
        );

        self::assertSame($content, XmlChildListWriter::removeEntries($content, 'ruleset', 'rule', 'ref', ['Old']));
    }

    public function testRefusesToRemoveAnEntryHoldingContentOfItsOwn(): void
    {
        $content = FileContent::fromString(
            <<<'XML'
                <ruleset name="project">
                    <rule ref="Old">
                        <exclude name="Some.Sniff"/>
                    </rule>
                </ruleset>
                XML,
        );

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageIs('The <rule ref="Old"> element holds content of its own, so it is not removed; the file cannot be managed.');

        XmlChildListWriter::removeEntries($content, 'ruleset', 'rule', 'ref', ['Old']);
    }
}
