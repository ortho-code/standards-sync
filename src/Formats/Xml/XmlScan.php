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
    private const string CDATA_OPEN = '<![CDATA[';
    private const string CDATA_CLOSE = ']]>';
    private const string INSTRUCTION_OPEN = '<?';
    private const string INSTRUCTION_CLOSE = '?>';
    private const string CLOSING_TAG_OPEN = '</';

    /** The markup between elements that holds no element: each opening delimiter mapped to its closing one. */
    private const array NON_ELEMENT_DELIMITERS = [
        self::COMMENT_OPEN => self::COMMENT_CLOSE,
        self::CDATA_OPEN => self::CDATA_CLOSE,
        self::INSTRUCTION_OPEN => self::INSTRUCTION_CLOSE,
    ];
    private const array NAME_BOUNDARIES = [' ', "\t", "\n", "\r", '>', '/'];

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
            if (!in_array($boundary, self::NAME_BOUNDARIES, true)) {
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

    /**
     * The root element's direct children, in document order: every element whose open tag sits at the root's own level, of the given name or of any.
     * Comments, CDATA and processing instructions between them are skipped, so a commented-out element never counts, and tags that do not balance fail loud.
     *
     * @return list<XmlElement>
     */
    public static function children(string $content, string $root, ?string $element = null): array
    {
        $rootTag = self::openTag($content, $root);
        if ($rootTag->isSelfClosing()) {
            return [];
        }
        $close = self::closingTag($content, $root);

        $children = [];
        $depth = 0;
        $tracked = null;
        $offset = $rootTag->end();
        while (($start = strpos($content, '<', $offset)) !== false && $start < $close) {
            $skipped = self::skipNonElement($content, $start);
            if ($skipped !== null) {
                $offset = $skipped;
                continue;
            }

            if (str_starts_with(substr($content, $start, strlen(self::CLOSING_TAG_OPEN)), self::CLOSING_TAG_OPEN)) {
                $end = strpos($content, '>', $start);
                if ($end === false || --$depth < 0) {
                    throw new RuntimeException(sprintf('The tags inside <%s> do not balance; the file cannot be managed.', $root));
                }
                if ($depth === 0 && $tracked instanceof XmlOpenTag) {
                    $children[] = new XmlElement($tracked, $end + 1, trim(substr($content, $tracked->end(), $start - $tracked->end())) === '');
                    $tracked = null;
                }
                $offset = $end + 1;
                continue;
            }

            if (preg_match('/\\G<([^\\s\\/>]+)/', $content, $name, 0, $start) !== 1) {
                throw new RuntimeException(sprintf('Unrecognized markup inside <%s>; the file cannot be managed.', $root));
            }
            $tag = self::tagAt($content, $name[1], $start);
            if ($depth === 0 && ($element === null || $name[1] === $element)) {
                if ($tag->isSelfClosing()) {
                    $children[] = new XmlElement($tag, $tag->end(), true);
                } else {
                    $tracked = $tag;
                }
            }
            if (!$tag->isSelfClosing()) {
                $depth++;
            }
            $offset = $tag->end();
        }

        if ($depth !== 0) {
            throw new RuntimeException(sprintf('The tags inside <%s> do not balance; the file cannot be managed.', $root));
        }

        return $children;
    }

    /** The offset of the element's one closing tag outside comments. */
    public static function closingTag(string $content, string $element): int
    {
        $comments = self::commentRanges($content);
        $lead = self::CLOSING_TAG_OPEN . $element;

        $found = null;
        $offset = 0;
        while (($candidate = strpos($content, $lead, $offset)) !== false) {
            $offset = $candidate + 1;
            if (!in_array($content[$candidate + strlen($lead)] ?? '', self::NAME_BOUNDARIES, true)) {
                continue;
            }
            if (array_any($comments, static fn(array $range): bool => $candidate >= $range[0] && $candidate < $range[1])) {
                continue;
            }
            if ($found !== null) {
                throw new RuntimeException(sprintf('More than one </%s> closing tag found; the file cannot be managed.', $element));
            }
            $found = $candidate;
        }

        if ($found === null) {
            throw new RuntimeException(sprintf('No </%s> closing tag found; the file cannot be managed.', $element));
        }

        return $found;
    }

    /** The offset just past a comment, CDATA section or processing instruction starting at the offset, or null when an element's tag starts there. */
    private static function skipNonElement(string $content, int $start): ?int
    {
        foreach (self::NON_ELEMENT_DELIMITERS as $open => $close) {
            if (!str_starts_with(substr($content, $start, strlen($open)), $open)) {
                continue;
            }
            $end = strpos($content, $close, $start + strlen($open));
            if ($end === false) {
                throw new RuntimeException(sprintf('A "%s" never closes; the file cannot be managed.', $open));
            }

            return $end + strlen($close);
        }

        return null;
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
                $selfClosing = $content[$index - 1] === '/';
                $attributesEnd = $selfClosing ? $index - 1 : $index;

                return new XmlOpenTag($tagStart, $attributesStart, self::attributes($content, $element, $attributesStart, $attributesEnd), $index + 1, $selfClosing);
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
