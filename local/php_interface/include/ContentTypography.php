<?php

final class UcpContentTypography
{
    private const TABLE_CONTACT_PATTERN = <<<'REGEX'
~
    (?<![\p{L}\p{N}._%+'-])
    [\p{L}\p{N}._%+'-]+@(?:[\p{L}\p{N}-]+\.)+[\p{L}]{2,}(?![\p{L}\p{N}-])
    |
    (?<![\p{L}\p{N}+\p{Pd}])
    (?:
        (?:
            (?=(?:[\h\p{Pd}()+]*\d){10})(?:\+\d{1,3}|8)[\h\p{Pd}]*(?:\(\d{2,5}\)|\d{2,5})
            |
            \(\d{2,5}\)
        )
        [\h\p{Pd}]*\d{2,4}(?:[\h\p{Pd}]*\d{2,4}){1,2}
        |
        \d{3}[\h\p{Pd}]+\d{2}[\h\p{Pd}]+\d{2}
    )
    (?![\p{L}\p{N}]|\p{Pd}\d)
~ux
REGEX;

    public static function loadEditorScript(): void
    {
        if (defined('ADMIN_SECTION') && ADMIN_SECTION === true) {
            \Bitrix\Main\Page\Asset::getInstance()->addJs('/local/php_interface/js/editor-typography.js');
        }
    }

    public static function normalizeElementText(array &$fields): void
    {
        foreach (['PREVIEW_TEXT', 'DETAIL_TEXT'] as $name) {
            if (($fields[$name . '_TYPE'] ?? '') === 'html' && is_string($fields[$name] ?? null)) {
                $fields[$name] = self::normalize($fields[$name]);
            }
        }
    }

    public static function sanitizeSprintText(string $html): string
    {
        $sanitizer = new CBXSanitizer();
        $sanitizer->SetLevel(CBXSanitizer::SECURE_LEVEL_LOW);
        $sanitizer->AddTags(['em' => ['class', 'id', 'style']]);

        return str_replace(htmlspecialchars('&nbsp;'), '&nbsp;', $sanitizer->SanitizeHtml(self::normalize($html)));
    }

    public static function sanitizeSprintTableCell(string $html): string
    {
        $html = self::sanitizeSprintText($html);
        if (strpbrk($html, '@&0123456789') === false) {
            return $html;
        }

        $document = new DOMDocument();
        $document->loadHTML('<?xml encoding="UTF-8"><!DOCTYPE html><html><body>' . $html . '</body></html>',
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $body = $document->getElementsByTagName('body')->item(0);
        $changed = false;

        foreach ((new DOMXPath($document))->query('.//text()', $body) as $node) {
            $text = $node->nodeValue;
            if (!preg_match_all(self::TABLE_CONTACT_PATTERN, $text, $matches, PREG_OFFSET_CAPTURE)) {
                continue;
            }

            $fragment = $document->createDocumentFragment();
            $start = 0;
            foreach ($matches[0] as [$contact, $offset]) {
                $fragment->appendChild($document->createTextNode(substr($text, $start, $offset - $start)));
                $span = $document->createElement('span');
                $span->setAttribute('class', 'table-contact');
                $span->appendChild($document->createTextNode($contact));
                $fragment->appendChild($span);
                $start = $offset + strlen($contact);
            }
            $fragment->appendChild($document->createTextNode(substr($text, $start)));
            $node->parentNode->replaceChild($fragment, $node);
            $changed = true;
        }

        if (!$changed) {
            return $html;
        }

        $output = '';
        foreach ($body->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }
        return $output;
    }

    public static function normalize(string $html): string
    {
        if (!preg_match('~<font\b|\bfont(?:-family)?\s*:~i', $html) || str_contains($html, '<?')) {
            return $html;
        }

        $document = new DOMDocument();
        $document->loadHTML('<?xml encoding="UTF-8"><!DOCTYPE html><html><body>' . $html . '</body></html>',
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $body = $document->getElementsByTagName('body')->item(0);
        if (!$body) {
            return $html;
        }

        $changed = false;
        foreach ((new DOMXPath($document))->query('.//font[@face] | .//*[@style]', $body) as $element) {
            if ($element->tagName === 'font' && $element->hasAttribute('face')) {
                $element->removeAttribute('face');
                $changed = true;
            }
            $style = $element->getAttribute('style');
            if (preg_match('~(?:^|;)\s*font(?:-family)?\s*:~i', $style)
                && !preg_match('~(?:^|;)\s*font-family\s*:\s*inherit\s*!important\s*;?\s*$~i', $style)) {
                // A font shorthand can also encode the intended weight, style and line height.
                $element->setAttribute('style', rtrim($style, " ;\t\r\n") . '; font-family: inherit !important;');
                $changed = true;
            }
        }

        if (!$changed) {
            return $html;
        }
        $output = '';
        foreach ($body->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }
        return $output;
    }
}
