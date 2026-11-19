
<?php

define('STOP_STATISTICS', true);
define('NO_KEEP_STATISTIC', 'Y');
define('NO_AGENT_STATISTIC', 'Y');
define('PUBLIC_AJAX_MODE', true);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

use Bitrix\Main\Loader;

header('Content-Type: application/json; charset=UTF-8');

$query = trim((string)($_GET['q'] ?? ''));

if (mb_strlen($query) < 2) {
    echo json_encode([
        'success' => true,
        'items' => [],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (!Loader::includeModule('iblock')) {
    echo json_encode([
        'success' => false,
        'items' => [],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$items = [];

/**
 * 1. Поиск по названию элементов инфоблоков 2 и 79.
 */
$res = CIBlockElement::GetList(
    ['NAME' => 'ASC'],
    [
        'IBLOCK_ID' => [2, 79],
        'ACTIVE' => 'Y',
        'ACTIVE_DATE' => 'Y',
        '%NAME' => $query,
    ],
    false,
    ['nTopCount' => 10],
    ['ID', 'IBLOCK_ID', 'NAME', 'DETAIL_PAGE_URL']
);

while ($element = $res->GetNext()) {
    $items[] = [
        'id' => (int)$element['ID'],
        'name' => $element['NAME'],
        'url' => $element['DETAIL_PAGE_URL'],
    ];
}

global $customSearchItems;
$customSearchItems = $items;

/**
 * 2. Стандартный поиск по остальному контенту.
 * Настройки поиска сохраняем.
 */
$APPLICATION->IncludeComponent(
    'bitrix:search.page',
    'ajax',
    [
        'RESTART' => 'Y',
        'NO_WORD_LOGIC' => 'N',
        'USE_LANGUAGE_GUESS' => 'Y',
        'CHECK_DATES' => 'Y',
        'arrFILTER' => [],
        'SHOW_WHERE' => 'N',
        'SHOW_WHEN' => 'N',
        'PAGE_RESULT_COUNT' => 10,
        'CACHE_TYPE' => 'N',
        'DEFAULT_SORT' => 'rank',
        'QUERY' => $query,
    ],
    false
);