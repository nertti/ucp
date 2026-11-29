<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$directions = [
    'obrazovatelnye-i-prosvetitelskie-uslugi' => ['education.webp', 'streamline-plump:graduation-cap'],
    'prosvetitelskie-uslugi' => ['outreach.webp', 'lucide:book-open'],
    'nauka-i-innovatsionnaya-produktsiya' => ['science.webp', 'lucide:lightbulb'],
    'ispytatelnaya-deyatelnost' => ['testing.webp', 'lucide:settings'],
    'ekspertnaya-deyatelnost' => ['expert.webp', 'icon-park-outline:microscope-one'],
    'organ-po-sertifikatsii-produktsii' => ['certification.webp', 'lucide:file-badge'],
    'metrologicheskoe-obespechenie-deyatelnosti' => ['metrology.webp', 'lucide:hard-hat'],
    'poligraficheskie-i-servisnye-uslugi' => ['printing.webp', 'lucide:users'],
    'molniya' => ['molniya.webp', 'mynaui:lightning'],
    'erip' => ['molniya.webp', 'mynaui:lightning'],
];

$sections = [];
$rootSections = [];
$sectionResult = CIBlockSection::GetList(
    ['SORT' => 'ASC', 'ID' => 'ASC'],
    ['IBLOCK_ID' => (int)$arParams['IBLOCK_ID'], 'GLOBAL_ACTIVE' => 'Y'],
    false,
    ['ID', 'IBLOCK_SECTION_ID', 'NAME', 'CODE', 'UF_HOME_TILE_BACKGROUND']
);

while ($section = $sectionResult->Fetch()) {
    $sectionId = (int)$section['ID'];
    $section['TILE_DESIGN'] = $directions[strtolower($section['CODE'] ?? '')] ?? null;
    $sections[$sectionId] = $section;
    if (!$section['IBLOCK_SECTION_ID']) {
        $rootSections[$sectionId] = $section;
    }
}

$directionOrder = array_flip(array_keys($directions));
uasort($rootSections, static function (array $first, array $second) use ($directionOrder): int {
    $firstOrder = $directionOrder[strtolower($first['CODE'] ?? '')] ?? PHP_INT_MAX;
    $secondOrder = $directionOrder[strtolower($second['CODE'] ?? '')] ?? PHP_INT_MAX;
    return $firstOrder <=> $secondOrder;
});
$arResult['DIRECTIONS'] = $rootSections;

$tagIds = [];
foreach ($arResult['ITEMS'] as $item) {
    foreach ((array)($item['PROPERTIES']['TAGS']['VALUE'] ?? []) as $tagId) {
        if ($tagId !== '') {
            $tagIds[$tagId] = $tagId;
        }
    }
}

$tagNames = [];
if ($tagIds) {
    foreach (getHLData('TagsServices', ['@UF_XML_ID' => array_values($tagIds)], ['UF_XML_ID', 'UF_NAME']) as $tag) {
        $tagNames[$tag['UF_XML_ID']] = trim($tag['UF_NAME']);
    }
}

foreach ($arResult['ITEMS'] as &$item) {
    $section = $sections[(int)$item['IBLOCK_SECTION_ID']] ?? null;
    while (!empty($section['IBLOCK_SECTION_ID'])) {
        $section = $sections[(int)$section['IBLOCK_SECTION_ID']] ?? null;
    }
    $item['HOME_DIRECTION'] = $section;

    $text = ($item['~PREVIEW_TEXT'] ?? '') ?: ($item['~DETAIL_TEXT'] ?? '');
    $text = preg_replace('~<(video|script|style)\b[^>]*>.*?</\1>~is', '', $text);
    $text = preg_replace('~<br\b[^>]*>|</(?:p|li|div)>~i', "\n", $text);
    $text = trim(html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    if ($text === '') {
        $content = $item['PROPERTIES']['CONTENT']['~VALUE'] ?? $item['PROPERTIES']['CONTENT']['VALUE'] ?? '';
        $content = json_decode((string)$content, true);
        foreach ($content['blocks'] ?? [] as $block) {
            if (($block['name'] ?? '') === 'text' && is_string($block['value'] ?? null)) {
                $text = trim(html_entity_decode(strip_tags($block['value']), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                if ($text !== '') {
                    break;
                }
            }
        }
    }
    $item['HOME_DESCRIPTION'] = preg_replace('/\s+/u', ' ', $text);

    $tags = [];
    foreach ((array)($item['PROPERTIES']['TAGS']['VALUE'] ?? []) as $tagId) {
        if (!empty($tagNames[$tagId])) {
            $tags[] = $tagNames[$tagId];
        }
    }
    if ($section) {
        array_unshift($tags, $section['NAME']);
    }
    $item['HOME_TAGS'] = array_slice(array_unique($tags), 0, 2);
}
unset($item);
