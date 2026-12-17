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
