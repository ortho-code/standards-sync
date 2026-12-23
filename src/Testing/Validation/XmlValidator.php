<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Testing\Validation;

use DOMDocument;
use RuntimeException;

/** Every synced .xml or .xml.dist file must be well-formed — unguarded, since ext-dom is a hard engine requirement. Pure format knowledge; tool-level schema checks are separate validators. */
final readonly class XmlValidator implements SyncedFileValidator
{
    /** XML files by name, the distributed variant included, which tools read in place of the plain name. */
    private const array EXTENSIONS = ['.xml', '.xml.dist'];

    #[\Override]
    public function assertValid(string $path, string $content): void
    {
        if (!array_any(self::EXTENSIONS, static fn(string $extension): bool => str_ends_with($path, $extension))) {
            return;
        }

        $previous = libxml_use_internal_errors(true);
        try {
            if (!new DOMDocument()->loadXML($content)) {
                throw new RuntimeException(sprintf('The synced %s is not well-formed XML: %s', $path, self::firstLibxmlError()));
            }
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    private static function firstLibxmlError(): string
    {
        $error = libxml_get_errors()[0] ?? null;

        return $error instanceof \LibXMLError ? trim($error->message) : 'unknown error';
    }
}
