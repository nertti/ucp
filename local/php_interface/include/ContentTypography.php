<?php

final class UcpContentTypography
{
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
