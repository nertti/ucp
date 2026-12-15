<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/include/news/cards.php';
UcpNewsCards::prepareList($arResult['ITEMS']);
