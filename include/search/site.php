<?php

require_once __DIR__ . '/../news/search.php';

final class UcpSiteSearch
{
    public const CATEGORIES = ['news' => 'Новости', 'pages' => 'Страницы', 'services' => 'Услуги'];
    private const SERVICES_IBLOCK_ID = 79;

    public static function url(string $query, string $category): string
    {
        return '/search/?' . http_build_query(['q' => $query, 'type' => $category], '', '&', PHP_QUERY_RFC3986);
    }

    public static function results(string $category, array $words, bool $withCards = false): Generator
    {
        if (!$words) {
            return;
        }
        if ($category === 'pages') {
            yield from self::pages($words);
            return;
        }
        if ($category === 'services') {
            if (\Bitrix\Main\Loader::includeModule('iblock')) {
                require_once __DIR__ . '/../services/catalog.php';
                $catalog = new UcpServicesCatalog(self::SERVICES_IBLOCK_ID, '/services/#ELEMENT_CODE#/');
                foreach ($catalog->searchDescriptions($words, $withCards) as $item) {
                    yield $item + [
                        'titleHtml' => UcpSearchText::highlight($item['name'], $words),
                        'excerptHtml' => UcpSearchText::highlight($item['excerpt'] ?: $item['name'], $words),
                    ];
                }
            }
            return;
        }
        foreach (UcpNewsSearch::find(UcpNewsSearch::IBLOCK_ID, $words) as $row) {
            if ($row['CODE'] !== '') {
                $excerpt = UcpSearchText::excerpt($row['PARAGRAPHS'], $words) ?: $row['NAME'];
                $result = [
                    'name' => $row['NAME'], 'url' => CIBlock::ReplaceDetailUrl('/news/#ELEMENT_CODE#/', $row, false, 'E'),
                    'titleHtml' => UcpSearchText::highlight($row['NAME'], $words),
                    'excerptHtml' => UcpSearchText::highlight($excerpt, $words),
                ];
                yield $withCards ? $result + ['id' => (int)$row['ID']] : $result;
            }
        }
    }

    public static function newsCards(array $ids): array
    {
        if (!$ids) {
            return [];
        }
        require_once __DIR__ . '/../news/cards.php';
        $iblockId = UcpNewsSearch::IBLOCK_ID;
        $rows = CIBlockElement::GetList([], [
            'ID' => $ids, 'IBLOCK_ID' => $iblockId, 'IBLOCK_LID' => SITE_ID,
            'ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y', 'CHECK_PERMISSIONS' => 'Y', 'MIN_PERMISSION' => 'R',
        ], false, false, ['ID', 'IBLOCK_ID', 'PREVIEW_PICTURE', 'DETAIL_PICTURE', 'DATE_ACTIVE_FROM', 'DATE_CREATE']);
        $cards = [];
        while ($row = $rows->Fetch()) {
            $cards[(int)$row['ID']] = $row + ['PROPERTIES' => []];
        }
        if ($cards) {
            CIBlockElement::GetPropertyValuesArray($cards, $iblockId, ['ID' => array_keys($cards)], [
                'CODE' => ['TAGS', 'PROJECTS', 'ICON', 'VIEW_ON_MAIN'],
            ], ['GET_RAW_DATA' => 'Y']);
            foreach ($cards as &$card) {
                $card['HASHTAGS'] = UcpNewsCards::hashtags($card['PROPERTIES']);
                $card['ICON'] = UcpNewsCards::icon($card['PROPERTIES']);
            }
        }
        return $cards;
    }

    private static function pages(array $words): Generator
    {
        if (!\Bitrix\Main\Loader::includeModule('search')) {
            return;
        }
        $search = new CSearch();
        $search->SetOptions(['ERROR_ON_EMPTY_STEM' => false]);
        $search->Search([
            'QUERY' => implode(' ', $words), 'SITE_ID' => SITE_ID, 'CHECK_DATES' => 'Y',
            'MODULE_ID' => ['main', 'iblock'],
        ], ['RANK' => 'DESC', 'ID' => 'DESC']);
        $seen = [];
        while ($row = $search->Fetch()) {
            if ($row['MODULE_ID'] === 'iblock' && in_array((int)$row['PARAM2'], [UcpNewsSearch::IBLOCK_ID, self::SERVICES_IBLOCK_ID], true)) {
                continue;
            }
            $url = $row['URL'] ?? '';
            $path = (string)parse_url($url, PHP_URL_PATH);
            if (!preg_match('~^(?:/(?![/\\\\])|https?://)~i', $url) || isset($seen[$url]) || $row['TITLE'] === '' ||
                preg_match('~^/(?:bitrix|include|ajax|search|news|services)/~i', $path)) {
                continue;
            }
            $seen[$url] = true;
            yield [
                'name' => $row['TITLE'], 'url' => $url,
                'titleHtml' => self::indexHighlight($row['TITLE_FORMATED'] ?? '') ?: UcpSearchText::highlight($row['TITLE'], $words),
                'excerptHtml' => self::indexHighlight($row['BODY_FORMATED'] ?? ''),
            ];
        }
    }

    private static function indexHighlight(string $formatted): string
    {
        $parts = preg_split('~(<b>|</b>)~', $formatted, -1, PREG_SPLIT_DELIM_CAPTURE);
        foreach ($parts as &$part) {
            $part = match ($part) {
                '<b>' => '<mark class="search-match">',
                '</b>' => '</mark>',
                default => htmlspecialcharsbx(html_entity_decode($part, ENT_QUOTES | ENT_HTML5, 'UTF-8')),
            };
        }
        return implode('', $parts);
    }
}
