<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/include/news/cards.php';
foreach ($arResult['ITEMS'] as &$item) {
    $item['ICON'] = UcpNewsCards::icon($item['PROPERTIES'] ?? []);
}
unset($item);
