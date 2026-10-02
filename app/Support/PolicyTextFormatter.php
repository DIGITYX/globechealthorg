<?php

namespace App\Support;

/**
 * Turns a plain-text policy/legal document into safe, styled HTML.
 *
 * Admin edits this content through a plain <textarea> (the same generic
 * "single" section editor every About Us page uses), so there is no rich-text
 * editor and no HTML stored in the database. Structure instead comes from a
 * line-based convention the content already follows naturally:
 *
 *   Effective Date: 30 September 2026      -> pulled out as a hero badge
 *   1. Section Title                        -> <h2> (and a TOC entry)
 *   A. Sub-section Title                    -> <h3>
 *   * bullet text                           -> grouped into <ul><li>
 *   [label](https://example.com)            -> <a href="https://example.com">
 *   any other line                          -> <p>
 *
 * A line ending in a bare ":" (nothing after it) also implicitly opens a
 * list: the plain lines that follow are grouped into <ul><li> too, even
 * without a "*"/"-" marker and even across a single blank line, as long as
 * each one reads like a short list item rather than a continuing sentence
 * (doesn't end in "," and isn't itself a "Label: value" line). This covers
 * content pasted from a rendered page, which often loses its bullet
 * characters on copy. The list implicitly ends at the first line that
 * doesn't fit that shape, or at a second blank line.
 *
 * Because parsing depends only on this convention (not on fixed section
 * names/counts), the admin can add, remove or reorder sections freely and
 * the page layout never needs a code change.
 */
class PolicyTextFormatter
{
    /**
     * @return array{html: string, toc: array<int, array{id: string, label: string}>, effectiveDate: ?string}
     */
    public static function toHtml(string $text): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($text)) ?: [];

        $effectiveDate = null;
        if (!empty($lines) && preg_match('/^Effective Date:\s*(.+)$/i', trim($lines[0]), $m)) {
            $effectiveDate = trim($m[1]);
            array_shift($lines);
        }

        $html = '';
        $toc = [];
        $sectionCounter = 0;

        // Two separate buffers so the two list styles never mix:
        //  - $explicitBuffer ("*"/"-" markers): always rendered as a <ul>,
        //    even with a single item, because the admin typed it on purpose.
        //  - $implicitBuffer (the ":"-triggered heuristic below): only
        //    promoted to a <ul> once it has 2+ items. A lone candidate line
        //    (e.g. a one-off sub-label like "Admission & Enquiry" sitting
        //    just above its own "*" list) falls back to a plain paragraph
        //    instead of becoming a fake one-item list.
        $explicitBuffer = [];
        $implicitBuffer = [];

        // Implicit-list state: 'off', 'armed' (a ":"-ending line was just
        // seen, waiting for the first item — a single blank line here is
        // just spacing, not a terminator), or 'active' (collecting items —
        // a blank line here does end the list).
        $impliedListState = 'off';

        $flushExplicit = function () use (&$html, &$explicitBuffer) {
            if (empty($explicitBuffer)) {
                return;
            }
            $html .= '<ul class="pp-list">';
            foreach ($explicitBuffer as $item) {
                $html .= '<li>' . self::inline($item) . '</li>';
            }
            $html .= '</ul>';
            $explicitBuffer = [];
        };

        $resolveImplicit = function () use (&$html, &$implicitBuffer) {
            if (count($implicitBuffer) >= 2) {
                $html .= '<ul class="pp-list">';
                foreach ($implicitBuffer as $item) {
                    $html .= '<li>' . self::inline($item) . '</li>';
                }
                $html .= '</ul>';
            } elseif (count($implicitBuffer) === 1) {
                $html .= '<p class="pp-p">' . self::inline($implicitBuffer[0]) . '</p>';
            }
            $implicitBuffer = [];
        };

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '') {
                $flushExplicit();
                if ($impliedListState === 'active') {
                    $resolveImplicit();
                    $impliedListState = 'off';
                }
                continue;
            }

            // Top-level numbered section: "1. About Globe Allied..."
            if (preg_match('/^(\d{1,2})\.\s+(.+)$/', $line, $m)) {
                $flushExplicit();
                $resolveImplicit();
                $impliedListState = 'off';
                $sectionCounter++;
                $id = 'pp-section-' . $sectionCounter;
                $label = $m[1] . '. ' . trim($m[2]);
                $toc[] = ['id' => $id, 'label' => $label];
                $html .= '<h2 id="' . $id . '" class="pp-h2">' . htmlspecialchars($label, ENT_QUOTES) . '</h2>';
                continue;
            }

            // Lettered sub-section: "A. Personal Information"
            if (preg_match('/^([A-Z])\.\s+(.+)$/', $line, $m)) {
                $flushExplicit();
                $resolveImplicit();
                $impliedListState = 'off';
                $label = $m[1] . '. ' . trim($m[2]);
                $html .= '<h3 class="pp-h3">' . htmlspecialchars($label, ENT_QUOTES) . '</h3>';
                continue;
            }

            // Explicit bullet marker
            if (preg_match('/^[*\-]\s+(.+)$/', $line, $m)) {
                $resolveImplicit(); // settle any pending implicit run first
                $impliedListState = 'off';
                $explicitBuffer[] = trim($m[1]);
                continue;
            }

            // Implicit bullet: only while a list is armed/active, and only
            // for lines that read as a short item — not a continuing clause
            // ("...,"), a "Label: value" fact line, or a line that itself
            // ends in ":" (that introduces its own content, e.g. "Address:",
            // rather than being a list item of the current list).
            $looksLikeContinuation = str_ends_with($line, ',')
                || str_ends_with($line, ':')
                || preg_match('/:\s+\S/', $line);
            if ($impliedListState !== 'off' && !$looksLikeContinuation) {
                $implicitBuffer[] = $line;
                $impliedListState = 'active';
                continue;
            }

            // Plain paragraph line
            $flushExplicit();
            $resolveImplicit();
            $html .= '<p class="pp-p">' . self::inline($line) . '</p>';
            $impliedListState = str_ends_with($line, ':') ? 'armed' : 'off';
        }
        $flushExplicit();
        $resolveImplicit();

        return ['html' => $html, 'toc' => $toc, 'effectiveDate' => $effectiveDate];
    }

    /**
     * Inline formatting for one line: markdown-style [label](url) links, bare
     * URLs and bare email addresses become clickable; everything else is
     * escaped so admin-entered text can never break the surrounding markup.
     * Only http(s)/mailto/tel/relative links are ever turned into an <a> —
     * any other scheme (e.g. javascript:) is rendered as plain text.
     */
    private static function inline(string $text): string
    {
        $placeholders = [];

        // Markdown-style [label](url) runs on the RAW text first (not the
        // escaped one), so the label and url are each escaped exactly once
        // inside this callback — escaping the already-escaped text here
        // would turn a query string's "&" into "&amp;amp;". The result is
        // placed behind a placeholder so the bare URL/email passes below
        // never re-process its own href/label.
        $withPlaceholders = preg_replace_callback(
            '/\[([^\]]+)\]\(([^)]+)\)/',
            function ($m) use (&$placeholders) {
                $label = htmlspecialchars($m[1], ENT_QUOTES);
                $url = trim($m[2]);
                $lower = strtolower($url);
                $allowed = str_starts_with($lower, 'http://')
                    || str_starts_with($lower, 'https://')
                    || str_starts_with($lower, 'mailto:')
                    || str_starts_with($lower, 'tel:')
                    || str_starts_with($url, '/');
                if (!$allowed) {
                    return $label;
                }
                $safeUrl = htmlspecialchars($url, ENT_QUOTES);
                $target = (str_starts_with($lower, 'mailto:') || str_starts_with($lower, 'tel:'))
                    ? ''
                    : ' target="_blank" rel="noopener"';
                $anchor = '<a href="' . $safeUrl . '"' . $target . ' class="pp-link">' . $label . '</a>';
                $key = "\x00PP" . count($placeholders) . "\x00";
                $placeholders[$key] = $anchor;
                return $key;
            },
            $text
        );

        // Escape everything else. The placeholders are plain ASCII with no
        // HTML-special characters, so this never touches them.
        $escaped = htmlspecialchars($withPlaceholders, ENT_QUOTES);

        // Bare URLs
        $escaped = preg_replace(
            '/https?:\/\/[^\s<]+/',
            '<a href="$0" target="_blank" rel="noopener" class="pp-link">$0</a>',
            $escaped
        );

        // Bare email addresses
        $escaped = preg_replace(
            '/[\w.+-]+@[\w-]+\.[\w.-]+/',
            '<a href="mailto:$0" class="pp-link">$0</a>',
            $escaped
        );

        return $placeholders ? strtr($escaped, $placeholders) : $escaped;
    }
}
