<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

if (!isset($_REQUEST['ajax']) || $_REQUEST['ajax'] !== 'Y') {
    die();
}

$searchQuery = trim($_REQUEST['search'] ?? '');
$sectionIds = $_REQUEST['sections'] ?? '';
$sort = $_REQUEST['sort'] ?? 'popular';

CModule::IncludeModule('iblock');
require_once __DIR__ . '/include/services/catalog.php';

$arFilter = array(
    'IBLOCK_ID' => 79,
    'IBLOCK_LID' => SITE_ID,
    'ACTIVE' => 'Y',
    'ACTIVE_DATE' => 'Y',
    'CHECK_PERMISSIONS' => 'Y',
);

if (!empty($searchQuery)) {
    $arFilter['%NAME'] = $searchQuery;
}

if (!empty($sectionIds)) {
    $arSectionIds = explode(',', $sectionIds);
    $arFilter['SECTION_ID'] = $arSectionIds;
    $arFilter['INCLUDE_SUBSECTIONS'] = 'Y';
}

switch ($sort) {
    case 'popular':
        $arSort = array('SORT' => 'ASC');
        break;
    case 'name_asc':
        $arSort = array('NAME' => 'ASC');
        break;
    case 'name_desc':
        $arSort = array('NAME' => 'DESC');
        break;
    case 'new':
        $arSort = array('DATE_CREATE' => 'DESC');
        break;
    default:
        $arSort = array('SORT' => 'ASC');
}

$rsElements = CIBlockElement::GetList($arSort, $arFilter, false, ['nPageSize' => 10], ['ID']);
$ids = [];
while ($row = $rsElements->Fetch()) {
    $ids[] = (int)$row['ID'];
}

$html = '<li class="catalog-empty">Ничего не найдено</li>';
if ($ids) {
    $catalog = new UcpServicesCatalog(79, '/services/#ELEMENT_CODE#/');
    $cards = $catalog->cardsById($ids);
    if ($cards) {
        $cardWords = [];
        $cardQuery = null;
        $editId = '';
        ob_start();
        foreach ($cards as $card) {
            require __DIR__ . '/include/services/card.php';
        }
        $html = ob_get_clean();
    }
}

header('Content-Type: application/json');
echo json_encode(array('html' => $html));
