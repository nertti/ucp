<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$this->setFrameMode(true);
$legacyTagFilter = true;
?>
<?php if (!empty($arResult['ITEMS'])): ?>
    <ul class="services__list">
        <?php require $_SERVER['DOCUMENT_ROOT'] . '/include/services/component-cards.php'; ?>
    </ul>
    <?php if ($arParams['DISPLAY_BOTTOM_PAGER']): ?>
        <?= $arResult['NAV_STRING'] ?>
    <?php endif; ?>
<?php else: ?>
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/include/services/component-cards.php'; ?>
    <p class="text">По вашему запросу ничего не найдено</p>
<?php endif; ?>
