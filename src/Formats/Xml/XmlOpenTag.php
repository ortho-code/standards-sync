<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Formats\Xml;

/** An element's open tag as it sits in the document: where it starts and ends, where its attributes begin, the attributes it writes in document order, and whether it closes the element itself. */
final readonly class XmlOpenTag
{
    /** @param array<string, XmlAttribute> $attributes keyed by attribute name */
    public function __construct(
        private int $start,
        private int $attributesStart,
        private array $attributes,
        private int $end,
        private bool $selfClosing,
    ) {}

    /** The offset of the opening "<". */
    public function start(): int
    {
        return $this->start;
    }

    /** The offset just past the closing ">". */
    public function end(): int
    {
        return $this->end;
    }

    /** Whether the tag ends in "/>", so the element has no content and no closing tag. */
    public function isSelfClosing(): bool
    {
        return $this->selfClosing;
    }

    /** The offset just past the element name, where an attribute-less tag takes its first one. */
    public function attributesStart(): int
    {
        return $this->attributesStart;
    }

    public function attribute(string $name): ?XmlAttribute
    {
        return $this->attributes[$name] ?? null;
    }

    public function last(): ?XmlAttribute
    {
        return $this->attributes === [] ? null : array_last($this->attributes);
    }
}
