<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$items = [];

/**
 * Сохраняем результаты отдельного поиска по названиям,
 * которые AJAX-обработчик передал перед вызовом компонента.
 */
global $customSearchItems;

if (is_array($customSearchItems)) {
    $items = $customSearchItems;
}

foreach ($arResult['SEARCH'] as $item) {
    // PARAM2 в результатах поиска инфоблока содержит его ID.
    $iblockId = (int)($item['PARAM2'] ?? 0);

    // Инфоблоки 2 и 79 уже ищутся отдельно по NAME.
    if (in_array($iblockId, [2, 79], true)) {
        continue;
    }

    $items[] = [
        'id' => (int)$item['ITEM_ID'],
        'name' => $item['TITLE'],
        'url' => $item['URL'],
    ];
}

header('Content-Type: application/json; charset=UTF-8');

echo json_encode([
    'success' => true,
    'items' => $items,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
