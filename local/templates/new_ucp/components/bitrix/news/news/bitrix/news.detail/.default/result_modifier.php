<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/include/news/cards.php';
$arResult['HASHTAGS'] = UcpNewsCards::hashtags($arResult['PROPERTIES'] ?? []);
$arResult['IMAGE'] = !empty($arResult['DETAIL_PICTURE'])
    ? $arResult['DETAIL_PICTURE']
    : $arResult['PREVIEW_PICTURE'];
