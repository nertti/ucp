<?php

require_once __DIR__ . '/../search/text.php';

final class UcpNewsSearch
{
    public const IBLOCK_ID = 2;

    public static function tags(): array
    {
        static $tags = null;
        if ($tags !== null) {
            return $tags;
        }
        if (!\Bitrix\Main\Loader::includeModule('highloadblock')) {
            return $tags = [];
        }

        $cache = \Bitrix\Main\Data\Cache::createInstance();
        $cache->noOutput();
        if (!$cache->startDataCache(300, 'v1', '/ucp/news/tags')) {
            return $tags = $cache->getVars();
        }

        try {
            $rows = getHLData('TagsNews', [], ['UF_XML_ID', 'UF_NAME'], ['UF_NAME' => 'ASC']);
        } catch (\Throwable $error) {
            $cache->abortDataCache();
            throw $error;
        }

        $tags = array_column($rows, 'UF_NAME', 'UF_XML_ID');
        $cache->endDataCache($tags);

        return $tags;
    }

    public static function state(array $input): array
    {
        $state = [
            'search' => UcpSearchText::query($input['search'] ?? ''),
            'tag_search' => UcpSearchText::query($input['tag_search'] ?? ''),
        ];
        foreach (['category', 'section', 'tag', 'project', 'is-project'] as $key) {
            $values = [];
            $maxLength = $key === 'project' ? 255 : 120;
            foreach (array_slice((array)($input[$key] ?? []), 0, 100) as $value) {
                if (!is_scalar($value)) {
                    continue;
                }
                $value = trim((string)$value);
                if (in_array($key, ['category', 'section', 'is-project'], true)) {
                    $value = (string)max(0, (int)$value);
                }
                if ($value !== '' && $value !== '0' && strlen($value) <= $maxLength) {
                    $values[] = $value;
                }
            }
            $state[$key] = array_values(array_unique($values));
        }
        if ($state['tag_search'] !== '') {
            $state['tag'] = [];
        }

        foreach (['date_from', 'date_to'] as $key) {
            $date = is_string($input[$key] ?? null) ? $input[$key] : '';
            $parsed = preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date) ? DateTimeImmutable::createFromFormat('!Y-m-d', $date) : false;
            $state[$key] = $parsed && $parsed->format('Y-m-d') === $date ? $date : '';
        }
        if ($state['date_from'] && $state['date_to'] && $state['date_from'] > $state['date_to']) {
            [$state['date_from'], $state['date_to']] = [$state['date_to'], $state['date_from']];
        }
        return $state;
    }

    public static function query(array $state): string
    {
        $query = $state['tag_search'] ?? '';
        return $query !== '' ? $query : ($state['search'] ?? '');
    }

    public static function url(array $state, array $changes = []): string
    {
        $query = http_build_query(array_filter(array_replace($state, $changes)), '', '&', PHP_QUERY_RFC3986);
        return '/news/' . ($query === '' ? '' : '?' . $query);
    }

    public static function filter(int $iblockId, array $state): array
    {
        $filter = [];
        foreach (['category' => 'PROPERTY_CATEGORY', 'tag' => '=PROPERTY_TAGS', 'section' => 'SECTION_ID',
            'project' => '=PROPERTY_PROJECTS', 'is-project' => 'PROPERTY_IS_PROJECT'] as $key => $field) {
            if ($state[$key]) {
                $filter[$field] = $state[$key];
            }
        }
        if ($state['section']) {
            $filter['INCLUDE_SUBSECTIONS'] = 'Y';
        }
        $from = $state['date_from'];
        $to = $state['date_to'] ?: $from;
        if ($from !== '') {
            $filter['>=DATE_ACTIVE_FROM'] = ConvertTimeStamp(strtotime($from), 'FULL');
        }
        if ($to !== '') {
            $filter['<DATE_ACTIVE_FROM'] = ConvertTimeStamp((new DateTimeImmutable($to))->modify('+1 day')->getTimestamp(), 'FULL');
        }
        $query = self::query($state);
        if ($query === '') {
            return $filter;
        }

        $words = UcpSearchText::words($query);
        $ids = [];
        foreach (self::find($iblockId, $words, $filter) as $row) {
            $ids[] = (int)$row['ID'];
        }

        $matchedTags = [];
        if ($words && !$state['tag']) {
            foreach (self::tags() as $id => $label) {
                if (UcpSearchText::matches(UcpSearchText::normalize($label), $words)) {
                    $matchedTags[] = (string)$id;
                }
            }
        }

        if ($ids && $matchedTags) {
            $filter[] = ['LOGIC' => 'OR', ['ID' => $ids], ['=PROPERTY_TAGS' => $matchedTags]];
        } elseif ($matchedTags) {
            $filter['=PROPERTY_TAGS'] = $matchedTags;
        } else {
            $filter['ID'] = $ids ?: [-1];
        }

        return $filter;
    }

    public static function find(int $iblockId, array $words, array $filters = []): Generator
    {
        if (!$words || !\Bitrix\Main\Loader::includeModule('iblock')) {
            return;
        }
        $published = [
            'IBLOCK_ID' => $iblockId, 'IBLOCK_LID' => SITE_ID, 'ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y',
            'CHECK_PERMISSIONS' => 'Y', 'MIN_PERMISSION' => 'R',
        ];
        $filters += $published;
        // Use the longest fragment without е/ё for the SQL pass. Check all words in the rendered text below.
        $fragments = explode('е', implode('е', $words));
        usort($fragments, static fn(string $a, string $b): int => strlen($b) <=> strlen($a));
        $candidate = $fragments[0];
        if (mb_strlen($candidate, 'UTF-8') >= 3) {
            $filters[] = [
                'LOGIC' => 'OR',
                ['%SEARCHABLE_CONTENT' => $candidate],
                ['%NAME' => $candidate],
                ['%PREVIEW_TEXT' => $candidate],
                ['%DETAIL_TEXT' => $candidate],
                ['%PROPERTY_CONTENT' => [$candidate, '\\u', '&#']],
            ];
        }
        $ids = [];
        $candidates = CIBlockElement::GetList(['ID' => 'DESC'], $filters, false, false, ['ID', 'IBLOCK_ID']);
        while ($row = $candidates->Fetch()) {
            $ids[(int)$row['ID']] = (int)$row['ID'];
        }
        foreach (array_chunk($ids, 512) as $batch) {
            $rows = CIBlockElement::GetList(['ID' => 'DESC'], $published + ['ID' => $batch], false, false, [
                'ID', 'IBLOCK_ID', 'CODE', 'NAME', 'PREVIEW_TEXT', 'DETAIL_TEXT', 'PROPERTY_CONTENT',
            ]);
            while ($row = $rows->Fetch()) {
                $paragraphs = self::paragraphs($row);
                if (UcpSearchText::matches(UcpSearchText::normalize($row['NAME'] . ' ' . implode(' ', $paragraphs)), $words)) {
                    yield $row + ['PARAGRAPHS' => $paragraphs];
                }
            }
        }
    }

    public static function paragraphs(array $row): array
    {
        return array_merge(
            UcpSearchText::paragraphs($row['~PREVIEW_TEXT'] ?? $row['PREVIEW_TEXT'] ?? ''),
            UcpSearchText::paragraphs($row['~DETAIL_TEXT'] ?? $row['DETAIL_TEXT'] ?? ''),
            UcpSearchText::editorParagraphs($row['PROPERTY_CONTENT_VALUE'] ?? $row['PROPERTIES']['CONTENT']['~VALUE'] ?? $row['PROPERTIES']['CONTENT']['VALUE'] ?? '')
        );
    }
}
