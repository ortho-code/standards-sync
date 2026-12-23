<?php

declare(strict_types=1);

namespace Tests\OrthoCode\StandardsSync\Unit\Testing\Validation;

use OrthoCode\StandardsSync\Testing\Validation\XmlValidator;
use OrthoCode\StandardsSync\Testing\FileContent;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use RuntimeException;

#[CoversClass(XmlValidator::class)]
final class XmlValidatorTest extends TestCase
{
    public function testAcceptsWellFormedXml(): void
    {
        $this->expectNotToPerformAssertions();

        $content = FileContent::fromString(
            <<<'XML'
                <?xml version="1.0"?>
                <psalm errorLevel="4">
                    <projectFiles>
                        <directory name="src" />
                    </projectFiles>
                </psalm>
                XML,
        );

        new XmlValidator()->assertValid('./psalm.xml', $content);
    }

    public function testFailsLoudOnMalformedXml(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageIsOrContains('The synced ./broken.xml is not well-formed XML');

        new XmlValidator()->assertValid('./broken.xml', FileContent::fromString('<foo><bar></foo>'));
    }

    public function testFailsLoudOnAMalformedDistributedXmlFile(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageIsOrContains('The synced ./phpcs.xml.dist is not well-formed XML');

        new XmlValidator()->assertValid('./phpcs.xml.dist', FileContent::fromString('<foo><bar></foo>'));
    }

    public function testIgnoresAFileThatIsNotXml(): void
    {
        $this->expectNotToPerformAssertions();

        new XmlValidator()->assertValid('./notes.txt', FileContent::fromString('<foo><bar></foo>'));
    }
}
