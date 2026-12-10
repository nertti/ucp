<?php

final class UcpSearchText
{
    public static function query($value): string
    {
        return is_string($value) ? mb_substr(trim($value), 0, 200, 'UTF-8') : '';
    }

    public static function normalize(string $text): string
    {
        return str_replace('ё', 'е', mb_strtolower($text, 'UTF-8'));
    }

    public static function words(string $query): array
    {
        preg_match_all('/[\p{L}\p{N}\p{M}]+/u', self::normalize($query), $matches);
        return array_values(array_unique($matches[0] ?? []));
    }

    public static function matches(string $normalizedText, array $words): bool
    {
        foreach ($words as $word) {
            if (!str_contains($normalizedText, $word)) {
                return false;
            }
        }
        return true;
    }

    public static function paragraphs(?string $html): array
    {
        $html = preg_replace('~<(video|script|style)\b[^>]*>.*?</\1>~is', '', $html ?? '');
        $html = preg_replace('~</(?:p|li|td|div|h[1-6])>|<br\b[^>]*>~i', "\n", $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $parts = preg_split('/\R/u', $text) ?: [];
        $parts = array_map(static fn(string $part): string => trim(preg_replace('/\s+/u', ' ', $part) ?? $part), $parts);
        return array_values(array_filter($parts, static fn(string $part): bool => $part !== ''));
    }

    public static function editorParagraphs($value): array
    {
        if (is_string($value)) {
            $value = json_decode($value, true) ?? json_decode(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'), true);
        }
        if (!is_array($value)) {
            return [];
        }
        if (in_array($value['name'] ?? '', ['text', 'htag'], true) && is_string($value['value'] ?? null)) {
            return self::paragraphs($value['value']);
        }
        $parts = [];
        foreach ($value as $key => $child) {
            if (is_array($child)) {
                array_push($parts, ...self::editorParagraphs($child));
            } elseif (is_string($child) && in_array($key, ['title', 'text', 'description', 'caption'], true)) {
                array_push($parts, ...self::paragraphs($child));
            }
        }
        return $parts;
    }

    public static function excerpt(array $paragraphs, array $words, int $length = 185): string
    {
        $best = $paragraphs[0] ?? '';
        $bestScore = 0;
        $position = 0;
        foreach ($words ? $paragraphs : [] as $paragraph) {
            $normalized = self::normalize($paragraph);
            $hits = [];
            foreach ($words as $word) {
                $hit = mb_strpos($normalized, $word, 0, 'UTF-8');
                if ($hit !== false) {
                    $hits[] = $hit;
                }
            }
            if (count($hits) > $bestScore) {
                $best = $paragraph;
                $bestScore = count($hits);
                $position = min($hits);
            }
        }
        $start = $position >= $length - 35 ? max(0, $position - 55) : 0;
        $fragment = mb_substr($best, $start, $length, 'UTF-8');
        return ($start ? '…' : '') . $fragment . (mb_strlen($best, 'UTF-8') > $start + $length ? '…' : '');
    }

    public static function highlight(string $text, array $words): string
    {
        if (!$words) {
            return htmlspecialcharsbx($text);
        }
        usort($words, static fn(string $a, string $b): int => strlen($b) <=> strlen($a));
        $parts = array_map(static fn(string $word): string => str_replace('е', '[её]', preg_quote($word, '~')), $words);
        $chunks = preg_split('~(' . implode('|', $parts) . ')~iu', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ($chunks === false) {
            return htmlspecialcharsbx($text);
        }
        foreach ($chunks as $index => &$chunk) {
            $chunk = htmlspecialcharsbx($chunk);
            if ($index % 2) {
                $chunk = '<mark class="search-match">' . $chunk . '</mark>';
            }
        }
        return implode('', $chunks);
    }
}
