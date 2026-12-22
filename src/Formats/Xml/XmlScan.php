<?php

declare(strict_types=1);

namespace OrthoCode\StandardsSync\Formats\Xml;

use RuntimeException;

/**
 * Locates elements in XML text without parsing it, for the writers that edit it in place.
 * The element scan skips comments, an open tag may span multiple lines, and anything unrecognizable fails loud rather than being half-read.
 */
final readonly class XmlScan
{
    private const string COMMENT_OPEN = '<!--';
    private const string COMMENT_CLOSE = '-->';

    /** Locates the element's one open tag, skipping comments and requiring a name boundary so a longer element name never matches, then tokenizes what it writes. */
    public static function openTag(string $content, string $element): XmlOpenTag
    {
        $comments = self::commentRanges($content);
        $lead = '<' . $element;

        $tagStart = null;
        $offset = 0;
        while (($candidate = strpos($content, $lead, $offset)) !== false) {
            $offset = $candidate + 1;
            $boundary = $content[$candidate + strlen($lead)] ?? '';
            if (!in_array($boundary, [' ', "\t", "\n", "\r", '>', '/'], true)) {
                continue;
            }
            if (array_any($comments, static fn(array $range): bool => $candidate >= $range[0] && $candidate < $range[1])) {
                continue;
            }
            if ($tagStart !== null) {
                throw new RuntimeException(sprintf('More than one <%s> open tag found; the file cannot be managed.', $element));
            }
            $tagStart = $candidate;
        }

        if ($tagStart === null) {
            throw new RuntimeException(sprintf('No <%s> open tag found; the file cannot be managed.', $element));
        }

        return self::tagAt($content, $element, $tagStart);
    }

    /** The open tag of the element starting at the offset; the end scan tracks quote state, so a ">" inside an attribute value does not close the tag. */
    private static function tagAt(string $content, string $element, int $tagStart): XmlOpenTag
    {
        $attributesStart = $tagStart + strlen('<' . $element);
        $quote = null;
        for ($index = $attributesStart; $index < strlen($content); $index++) {
            $character = $content[$index];
            if ($quote !== null) {
                if ($character === $quote) {
                    $quote = null;
                }
                continue;
            }
            if ($character === '"' || $character === '\'') {
                $quote = $character;
                continue;
            }
            if ($character === '>') {
                $end = $content[$index - 1] === '/' ? $index - 1 : $index;

                return new XmlOpenTag($tagStart, $attributesStart, self::attributes($content, $element, $attributesStart, $end));
            }
        }

        throw new RuntimeException(sprintf('The <%s> open tag never closes; the file cannot be managed.', $element));
    }

    /**
     * Tokenizes the open tag's attribute span, in document order, failing loud on duplicates and on any content that is not a quoted attribute.
     *
     * @return array<string, XmlAttribute> keyed by attribute name, offsets absolute in $content
     */
    private static function attributes(string $content, string $element, int $start, int $end): array
    {
        $span = substr($content, $start, $end - $start);
        preg_match_all('/([^\s=\'"\/>]+)\s*=\s*("[^"]*"|\'[^\']*\')/', $span, $matches, PREG_OFFSET_CAPTURE | PREG_SET_ORDER);

        $attributes = [];
        $covered = 0;
        foreach ($matches as $match) {
            [$token, $tokenOffset] = $match[0];
            self::assertOnlyWhitespace(substr($span, $covered, $tokenOffset - $covered), $element);
            $covered = $tokenOffset + strlen($token);

            $name = $match[1][0];
            if (isset($attributes[$name])) {
                throw new RuntimeException(sprintf('The <%s> open tag sets "%s" more than once; the file cannot be managed.', $element, $name));
            }

            $quoted = $match[2][0];
            $valueStart = $start + $match[2][1] + 1;
            $attributes[$name] = new XmlAttribute(
                start: $start + $tokenOffset,
                end: $start + $tokenOffset + strlen($token),
                quote: $quoted[0],
                value: substr($quoted, 1, -1),
                valueStart: $valueStart,
                valueEnd: $valueStart + strlen($quoted) - 2,
            );
        }
        self::assertOnlyWhitespace(substr($span, $covered), $element);

        return $attributes;
    }

    /** @return list<array{int, int}> the comment spans, so the element scan can skip commented-out tags */
    private static function commentRanges(string $content): array
    {
        $ranges = [];
        $offset = 0;
        while (($open = strpos($content, self::COMMENT_OPEN, $offset)) !== false) {
            $close = strpos($content, self::COMMENT_CLOSE, $open + strlen(self::COMMENT_OPEN));
            if ($close === false) {
                throw new RuntimeException('An XML comment never closes; the file cannot be managed.');
            }
            $ranges[] = [$open, $close + strlen(self::COMMENT_CLOSE)];
            $offset = $close + strlen(self::COMMENT_CLOSE);
        }

        return $ranges;
    }

    private static function assertOnlyWhitespace(string $gap, string $element): void
    {
        if (trim($gap) !== '') {
            throw new RuntimeException(sprintf('Unrecognized content "%s" in the <%s> open tag; the file cannot be managed.', trim($gap), $element));
        }
    }
}
