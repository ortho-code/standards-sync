<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Formats\Xml;

/** One element as it sits in the document: its open tag, where the whole element ends, and whether it holds anything between its tags. */
final readonly class XmlElement
{
    public function __construct(
        private XmlOpenTag $openTag,
        private int $end,
        private bool $empty,
    ) {}

    public function openTag(): XmlOpenTag
    {
        return $this->openTag;
    }

    /** The offset of the opening "<". */
    public function start(): int
    {
        return $this->openTag->start();
    }

    /** The offset just past the element: past "/>" for a self-closing tag, past its closing tag otherwise. */
    public function end(): int
    {
        return $this->end;
    }

    /** Whether nothing but whitespace sits between its tags, which a self-closing element always satisfies. */
    public function isEmpty(): bool
    {
        return $this->empty;
    }
}
