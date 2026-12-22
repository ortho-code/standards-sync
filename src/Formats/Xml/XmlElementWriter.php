<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Formats\Xml;

use OrthoCode\StandardsSync\Core\Text\Lines;

/**
 * Reads or sets one attribute on a named element's open tag in XML text, found by XmlScan.
 * Targeted edits only — everything around the touched attribute stays byte-identical; no parse, no reserialization.
 * Attribute values pass through raw: entities are neither decoded on read nor encoded on write, and a value that would need encoding is refused.
 */
final readonly class XmlElementWriter
{
    /** Inserted attributes use double quotes — the tools' own generated style; replacements keep the file's. */
    private const string INSERT_QUOTE = '"';

    /** The attribute's raw value as written on the element's open tag, or null when the attribute is absent. */
    public static function readAttribute(string $content, string $element, string $attribute): ?string
    {
        return XmlScan::openTag($content, $element)->attribute($attribute)?->value();
    }

    /** Sets the attribute on the element's open tag: an existing value is replaced keeping its quotes, a missing attribute is appended after the last one, and an equal value leaves the content untouched. */
    public static function writeAttribute(string $content, string $element, string $attribute, string $value): string
    {
        $tag = XmlScan::openTag($content, $element);

        $existing = $tag->attribute($attribute);
        if ($existing instanceof XmlAttribute) {
            XmlAttribute::assertWritableRaw($value, $existing->quote());
            if ($existing->value() === $value) {
                return $content;
            }

            return substr($content, 0, $existing->valueStart()) . $value . substr($content, $existing->valueEnd());
        }

        XmlAttribute::assertWritableRaw($value, self::INSERT_QUOTE);
        $token = $attribute . '=' . self::INSERT_QUOTE . $value . self::INSERT_QUOTE;

        // An attribute-less tag gets the token right after the element name.
        $last = $tag->last();
        if (!$last instanceof XmlAttribute) {
            return substr($content, 0, $tag->attributesStart()) . ' ' . $token . substr($content, $tag->attributesStart());
        }

        $lineStart = strrpos(substr($content, 0, $last->start()), Lines::LINE_BREAK);

        // Inline after the last attribute when it shares a line with the element name; otherwise a fresh line copying that attribute's indentation.
        if ($lineStart === false || $lineStart < $tag->start()) {
            return substr($content, 0, $last->end()) . ' ' . $token . substr($content, $last->end());
        }

        preg_match('/^[ \t]*/', substr($content, $lineStart + 1), $indent);

        return substr($content, 0, $last->end()) . Lines::LINE_BREAK . $indent[0] . $token . substr($content, $last->end());
    }
}
