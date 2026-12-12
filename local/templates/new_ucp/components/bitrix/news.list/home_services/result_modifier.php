<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/include/services/catalog.php';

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

    $preview = UcpSearchText::paragraphs($item['~PREVIEW_TEXT'] ?? '');
    $detail = UcpSearchText::paragraphs($item['~DETAIL_TEXT'] ?? '');
    $content = $item['PROPERTIES']['CONTENT']['~VALUE'] ?? $item['PROPERTIES']['CONTENT']['VALUE'] ?? '';
    $item['HOME_DESCRIPTION'] = mb_strimwidth(implode(' ', $preview ?: ($detail ?: UcpSearchText::editorParagraphs($content))), 0, 170, '…', 'UTF-8');
    $item['HOME_TAGS'] = UcpServicesCatalog::serviceTags(
        (array)($item['PROPERTIES']['TAGS']['VALUE'] ?? []),
        (string)($item['~TAGS'] ?? $item['TAGS'] ?? ''),
        $tagNames
    );
}
unset($item);
