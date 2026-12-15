<?php

require_once __DIR__ . '/cache.php';

final class UcpNewsCards
{
    public static function hashtags(array $properties): array
    {
        $tags = $properties['TAGS']['VALUE'] ?? [];
        $projects = $properties['PROJECTS']['VALUE'] ?? [];

        return [
            'TAGS' => $tags ? self::links('tag', (array)$tags, UcpNewsCache::tags()) : [],
            'PROJECTS' => $projects ? self::links('project', (array)$projects, UcpNewsCache::projects()) : [],
        ];
    }

    private static function links(string $key, array $ids, array $labels): array
    {
        $links = [];
        foreach ($ids as $id) {
            if (is_scalar($id) && !empty($labels[$id])) {
                $links[] = [
                    'NAME' => $labels[$id],
                    'LINK' => $key . '=' . rawurlencode((string)$id),
                    'UF_XML_ID' => (string)$id,
                ];
            }
        }
        return $links;
    }

    public static function icon(array $properties): string
    {
        $id = $properties['ICON']['VALUE'] ?? '';
        return is_scalar($id) && $id ? (string)(UcpNewsCache::icons()[$id] ?? '') : '';
    }

    public static function prepareList(array &$items): void
    {
        foreach ($items as &$item) {
            $properties = $item['PROPERTIES'] ?? [];
            $item['HASHTAGS'] = self::hashtags($properties);
            $item['ICON'] = self::icon($properties);
            $item['TEXT'] = self::preview($item);
        }
    }

    private static function preview(array $arItem): string
    {
        $text = !empty($arItem['PREVIEW_TEXT'])
            ? $arItem['PREVIEW_TEXT']
            : ($arItem['DETAIL_TEXT'] ?? '');
        $content = $arItem['PROPERTIES']['CONTENT']['VALUE'] ?? '';
        if (is_string($content) && $content !== '' && trim(strip_tags($text)) === '') {
            $content = html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            // Ищем первый текстовый блок редактора.
            if (preg_match('/"value"\s*:\s*"((?:\\\\.|[^"\\\\])*)"\s*,\s*"name"\s*:\s*"text"/s', $content, $matches)) {
                $text = json_decode('"' . $matches[1] . '"') ?? $matches[1];
            }
        }
        $text = preg_replace('/<video\b[^>]*>.*?<\/video>/is', '', $text);
        $text = preg_replace('/<br\s*\/?>/i', "\n", $text);
        $text = preg_replace('/<\/p>/i', "\n\n", $text);
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[ \t]+/', ' ', $text);
        $paragraphs = preg_split('/\R\s*\R/', trim($text));
        $text = trim($paragraphs[0] ?? '');
        if (mb_strlen($text) > 100) {
            $text = mb_substr($text, 0, 100) . '...';
        }
        return $text;
    }
}
