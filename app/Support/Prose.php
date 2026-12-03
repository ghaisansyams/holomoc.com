<?php

namespace App\Support;

/**
 * Turns a client written description (plain paragraphs, bullets typed as "•" lines, short bold questions)
 * into typed parts the product page can lay out as UI instead of one long column of text.
 * Nothing is added or rewritten: every word still comes from the stored HTML.
 *
 * Part types: lede, p, callout, head, list (items), outcome (title + paras).
 */
class Prose
{
    public static function parts(?string $html): array
    {
        $html = Cms::clean($html);
        if (trim(strip_tags($html)) === '') return [];

        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?><div id="r">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        $root = $dom->getElementById('r') ?? $dom->documentElement;

        $parts = [];
        foreach ($root->childNodes as $node) {
            if ($node->nodeType === XML_TEXT_NODE) {
                if (trim($node->textContent) !== '') $parts[] = ['type' => 'p', 'html' => e($node->textContent)];
                continue;
            }
            if ($node->nodeType !== XML_ELEMENT_NODE) continue;

            $tag = strtolower($node->nodeName);
            if ($tag === 'ul' || $tag === 'ol') {
                $items = [];
                foreach ($node->childNodes as $li) {
                    if (strtolower($li->nodeName) === 'li' && trim($li->textContent) !== '') $items[] = self::inner($dom, $li);
                }
                if ($items) $parts[] = ['type' => 'list', 'items' => $items];
            } elseif (in_array($tag, ['h3', 'h4'], true)) {
                $parts[] = ['type' => 'head', 'html' => self::inner($dom, $node)];
            } elseif ($tag === 'p' || $tag === 'blockquote') {
                self::paragraph($dom, $node, $parts);
            }
        }

        return self::arrange($parts);
    }

    /** A paragraph may hold "•" bullets separated by line breaks: split those into a list. */
    private static function paragraph(\DOMDocument $dom, \DOMNode $p, array &$parts): void
    {
        $segments = [[]];
        foreach ($p->childNodes as $c) {
            if (strtolower($c->nodeName) === 'br') $segments[] = [];
            else $segments[count($segments) - 1][] = $dom->saveHTML($c);
        }

        $run = [];
        $flush = function () use (&$run, &$parts) {
            if ($run) $parts[] = ['type' => 'list', 'items' => $run];
            $run = [];
        };

        foreach ($segments as $seg) {
            $h = trim(implode('', $seg));
            $plain = trim(html_entity_decode(strip_tags($h), ENT_QUOTES | ENT_HTML5, 'UTF-8'), " \t\n\r\0\x0B\xC2\xA0");
            if ($plain === '') continue;

            if (preg_match('/^[•▪●◦·]\s*/u', $plain)) {
                $run[] = preg_replace('/^(\s|&nbsp;|&bull;|[•▪●◦·])+/u', '', $h);
                continue;
            }
            $flush();
            $parts[] = self::isHeading($plain, $h)
                ? ['type' => 'head', 'html' => $h]
                : (self::isStatement($plain, $h) ? ['type' => 'callout', 'html' => $h] : ['type' => 'p', 'html' => $h]);
        }
        $flush();
    }

    /** A line that is bold from end to end and short (or a question) acts as a sub heading. */
    private static function isHeading(string $plain, string $html): bool
    {
        if (!self::mostlyBold($plain, $html)) return false;
        return mb_strlen($plain) <= 48 || str_ends_with($plain, '?');
    }

    /** A longer all bold line is a key statement. */
    private static function isStatement(string $plain, string $html): bool
    {
        return self::mostlyBold($plain, $html) && mb_strlen($plain) <= 160;
    }

    private static function mostlyBold(string $plain, string $html): bool
    {
        if (!preg_match_all('#<(strong|b)>(.*?)</\1>#is', $html, $m)) return false;
        $bold = html_entity_decode(strip_tags(implode('', $m[2])), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $bold = trim($bold, " \t\n\r\0\x0B\xC2\xA0");
        return $plain !== '' && mb_strlen($bold) >= mb_strlen(rtrim($plain, '?.: ')) * 0.85;
    }

    private static function inner(\DOMDocument $dom, \DOMNode $node): string
    {
        $out = '';
        foreach ($node->childNodes as $c) $out .= $dom->saveHTML($c);
        return trim($out);
    }

    /** First plain paragraph leads; a closing heading followed by plain paragraphs becomes the outcome panel. */
    private static function arrange(array $parts): array
    {
        foreach ($parts as $i => $p) {
            if ($p['type'] === 'p') { $parts[$i]['type'] = 'lede'; break; }
            if ($p['type'] !== 'callout') break;
        }

        $lastHead = null;
        foreach ($parts as $i => $p) if ($p['type'] === 'head') $lastHead = $i;

        if ($lastHead !== null && $lastHead > 0) {
            $tail = array_slice($parts, $lastHead + 1);
            $plainOnly = $tail && !array_filter($tail, fn ($t) => !in_array($t['type'], ['p', 'lede', 'callout'], true));
            $hadList = (bool) array_filter(array_slice($parts, 0, $lastHead), fn ($t) => $t['type'] === 'list');
            if ($plainOnly && $hadList && count($tail) <= 3) {
                $title = $parts[$lastHead]['html'];
                $parts = array_slice($parts, 0, $lastHead);
                $parts[] = ['type' => 'outcome', 'title' => $title, 'paras' => array_map(fn ($t) => $t['html'], $tail)];
            }
        }

        return $parts;
    }
}
