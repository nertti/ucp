<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$this->addExternalCss(SITE_TEMPLATE_PATH . '/dist/css/service-card.css');
$formAssets = SITE_TEMPLATE_PATH . '/components/bitrix/news/services/';
$this->addExternalCss($formAssets . 'form.css');
$this->addExternalJs($formAssets . 'form.js');

if (empty($arResult['ITEMS'])) {
    return;
}

require_once __DIR__ . '/catalog.php';
$catalog = new UcpServicesCatalog((int)$arParams['IBLOCK_ID'], '/services/#ELEMENT_CODE#/');
$cardSections = $arParams['CARD_SECTIONS'] ?? array_filter([(int)($arParams['PARENT_SECTION'] ?? 0)]);
$cards = $catalog->cardsById(array_column($arResult['ITEMS'], 'ID'), $cardSections);
$cardWords = [];
$cardQuery = null;
foreach ($arResult['ITEMS'] as $item) {
    if (!isset($cards[$item['ID']])) {
        continue;
    }

    $card = $cards[$item['ID']];
    if ($card['url'] === '') {
        $card['url'] = (string)($item['~DETAIL_PAGE_URL'] ?? $item['DETAIL_PAGE_URL'] ?? '');
    }
    $this->AddEditAction($item['ID'], $item['EDIT_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_EDIT'));
    if (!empty($item['DELETE_LINK']) && ($allowCardDelete ?? true)) {
        $this->AddDeleteAction(
            $item['ID'],
            $item['DELETE_LINK'],
            CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_DELETE'),
            ['CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')]
        );
    }
    $editId = $this->GetEditAreaId($item['ID']);
    require __DIR__ . '/card.php';
}
