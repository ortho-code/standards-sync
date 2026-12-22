<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Formats\Xml;

use InvalidArgumentException;

/** One attribute written on an element's open tag: the raw value, the quote character it is written with, and the spans it occupies in the document. */
final readonly class XmlAttribute
{
    public function __construct(
        private int $start,
        private int $end,
        private string $quote,
        private string $value,
        private int $valueStart,
        private int $valueEnd,
    ) {}

    /** The offset of the attribute name; its text runs to the closing quote of its value. */
    public function start(): int
    {
        return $this->start;
    }

    public function end(): int
    {
        return $this->end;
    }

    public function quote(): string
    {
        return $this->quote;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function valueStart(): int
    {
        return $this->valueStart;
    }

    public function valueEnd(): int
    {
        return $this->valueEnd;
    }

    /**
     * Refuses a value that cannot be written between the given quotes as it is: values pass through raw, so anything XML would require entity-encoded is a caller error.
     *
     * @throws InvalidArgumentException naming the character that would need encoding
     */
    public static function assertWritableRaw(string $value, string $quote): void
    {
        foreach (['<', '&', $quote] as $needsEncoding) {
            if (str_contains($value, $needsEncoding)) {
                throw new InvalidArgumentException(sprintf('The attribute value "%s" cannot be written raw: "%s" would need entity encoding.', $value, $needsEncoding));
            }
        }
    }
}
