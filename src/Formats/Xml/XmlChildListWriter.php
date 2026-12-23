<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Formats\Xml;

use OrthoCode\StandardsSync\Core\Text\Lines;
use RuntimeException;

/**
 * Keeps a list of elements, each identified by one attribute, among the direct children of an XML document's root element, as targeted edits: no parse, no reserialization.
 * Only the root's direct children count and commented-out elements never do, as XmlScan finds them; anything unrecognizable fails loud rather than being half-edited.
 */
final readonly class XmlChildListWriter
{
    /** Inserted elements use double quotes, the tools' own generated style; a replaced value keeps its element's quotes. */
    private const string INSERT_QUOTE = '"';

    /** The indentation of an element inserted into a root that has no children to copy it from. */
    private const string DEFAULT_INDENT = '    ';

    /** @return list<string> the identifying attribute's raw value on every direct child of that name, in document order, whether the child is empty or not */
    public static function readList(string $content, string $root, string $element, string $attribute): array
    {
        return self::values(XmlScan::children($content, $root, $element), $attribute);
    }

    /**
     * Ensures a child of that name carrying the value: a present one is kept wherever it stands; otherwise the first child whose value is in $replacing takes the value, keeping everything else on it, and failing that an empty element is inserted on its own line.
     * It goes right after the child carrying $after when there is one, else before the first child of that name, else before the root's closing tag; the line copies the indentation of the child it is placed beside, else of the root's last child, else four spaces.
     *
     * @param list<string> $replacing values the value supersedes, matched as written
     * @param string|null $after the value the entry follows, so entries keep the order they are ensured in
     */
    public static function ensureEntry(string $content, string $root, string $element, string $attribute, string $value, array $replacing = [], ?string $after = null): string
    {
        $children = XmlScan::children($content, $root, $element);
        if (in_array($value, self::values($children, $attribute), true)) {
            return $content;
        }

        foreach ($children as $child) {
            $written = $child->openTag()->attribute($attribute);
            if ($written instanceof XmlAttribute && in_array($written->value(), $replacing, true)) {
                XmlAttribute::assertWritableRaw($value, $written->quote());

                return substr($content, 0, $written->valueStart()) . $value . substr($content, $written->valueEnd());
            }
        }

        XmlAttribute::assertWritableRaw($value, self::INSERT_QUOTE);
        $inserted = '<' . $element . ' ' . $attribute . '=' . self::INSERT_QUOTE . $value . self::INSERT_QUOTE . '/>';

        $predecessor = $after === null ? null : array_find($children, static fn(XmlElement $child): bool => $child->openTag()->attribute($attribute)?->value() === $after);
        if ($predecessor instanceof XmlElement) {
            return self::insertAfter($content, $predecessor, $inserted);
        }

        if ($children !== []) {
            return self::insertBefore($content, $children[0]->start(), $inserted, self::indentAt($content, $children[0]->start()) ?? self::DEFAULT_INDENT);
        }

        $siblings = XmlScan::children($content, $root);
        $indent = $siblings === [] ? self::DEFAULT_INDENT : self::indentAt($content, array_last($siblings)->start()) ?? self::DEFAULT_INDENT;

        return self::insertBefore($content, XmlScan::closingTag($content, $root), $inserted, $indent);
    }

    /**
     * Removes every direct child of that name carrying one of the values, together with its line when nothing else stands on it; a child holding content of its own is refused, since that content is not the list's.
     *
     * @param list<string> $values
     */
    public static function removeEntries(string $content, string $root, string $element, string $attribute, array $values): string
    {
        $removed = array_filter(
            XmlScan::children($content, $root, $element),
            static fn(XmlElement $child): bool => in_array($child->openTag()->attribute($attribute)?->value(), $values, true),
        );

        foreach (array_reverse($removed) as $child) {
            if (!$child->isEmpty()) {
                throw new RuntimeException(sprintf('The <%s %s="%s"> element holds content of its own, so it is not removed; the file cannot be managed.', $element, $attribute, (string) $child->openTag()->attribute($attribute)?->value()));
            }
            $content = self::cut($content, $child->start(), $child->end());
        }

        return $content;
    }

    /**
     * @param list<XmlElement> $children
     *
     * @return list<string>
     */
    private static function values(array $children, string $attribute): array
    {
        return array_values(array_filter(
            array_map(static fn(XmlElement $child): ?string => $child->openTag()->attribute($attribute)?->value(), $children),
            static fn(?string $value): bool => $value !== null,
        ));
    }

    /** Inserts the element on a line of its own, indented as given, before the line holding the offset when only indentation precedes it there, and on a fresh line right before the offset otherwise. */
    private static function insertBefore(string $content, int $offset, string $inserted, string $indent): string
    {
        $existing = self::indentAt($content, $offset);
        if ($existing !== null) {
            $lineStart = $offset - strlen($existing);

            return substr($content, 0, $lineStart) . $indent . $inserted . Lines::LINE_BREAK . substr($content, $lineStart);
        }

        return substr($content, 0, $offset) . Lines::LINE_BREAK . $indent . $inserted . Lines::LINE_BREAK . substr($content, $offset);
    }

    /** Inserts the element on a line of its own after the child, indented as the child is: after the child's line when only whitespace or a comment follows the child there, keeping that comment with it. */
    private static function insertAfter(string $content, XmlElement $child, string $inserted): string
    {
        $indent = self::indentAt($content, $child->start()) ?? self::DEFAULT_INDENT;
        $lineEnd = strpos($content, Lines::LINE_BREAK, $child->end());
        $restOfLine = substr($content, $child->end(), ($lineEnd === false ? strlen($content) : $lineEnd) - $child->end());
        if ($lineEnd !== false && trim((string) preg_replace('/<!--.*?-->/', '', $restOfLine), " \t") === '') {
            return substr($content, 0, $lineEnd + 1) . $indent . $inserted . Lines::LINE_BREAK . substr($content, $lineEnd + 1);
        }

        return substr($content, 0, $child->end()) . Lines::LINE_BREAK . $indent . $inserted . substr($content, $child->end());
    }

    /** What precedes the offset on its line when that is only indentation, or null when anything else stands there. */
    private static function indentAt(string $content, int $offset): ?string
    {
        $lineStart = strrpos(substr($content, 0, $offset), Lines::LINE_BREAK);
        $before = substr($content, $lineStart === false ? 0 : $lineStart + 1, $offset - ($lineStart === false ? 0 : $lineStart + 1));

        return trim($before, " \t") === '' ? $before : null;
    }

    /** Removes the span, and its whole line when only whitespace surrounds it there. */
    private static function cut(string $content, int $start, int $end): string
    {
        $indent = self::indentAt($content, $start);
        $lineEnd = strpos($content, Lines::LINE_BREAK, $end);
        $after = substr($content, $end, ($lineEnd === false ? strlen($content) : $lineEnd) - $end);

        if ($indent !== null && trim($after, " \t") === '') {
            return substr($content, 0, $start - strlen($indent)) . substr($content, $lineEnd === false ? strlen($content) : $lineEnd + 1);
        }

        return substr($content, 0, $start) . substr($content, $end);
    }
}
