<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Page\Asset;

$this->setFrameMode(true);
require_once $_SERVER['DOCUMENT_ROOT'] . '/include/services/catalog.php';

$catalog = new UcpServicesCatalog(
    (int)$arParams['IBLOCK_ID'],
    $arResult['FOLDER'] . $arResult['URL_TEMPLATES']['detail']
);
$view = $catalog->view($_GET);
$assetUrl = $templateFolder;
Asset::getInstance()->addCss($assetUrl . '/catalog.css');
Asset::getInstance()->addJs($assetUrl . '/catalog.js');
?>

<main class="page service-catalog" data-service-catalog>
    <div class="section-title__container catalog-heading">
        <?php $APPLICATION->IncludeComponent('bitrix:breadcrumb', 'breadcrumb', [
            'PATH' => '', 'SITE_ID' => SITE_ID, 'START_FROM' => '0',
        ]); ?>
        <h1 class="title-two">Каталог услуг Университета гражданской защиты</h1>
    </div>

    <div class="page__container service-catalog-layout">
        <nav class="page__sidebar" aria-label="Каталог услуг">
            <?php require $_SERVER['DOCUMENT_ROOT'] . '/include/services/filter.php'; ?>
            <?php $APPLICATION->IncludeFile('/include/left/banners.php', [], ['MODE' => 'html']); ?>
        </nav>

        <div class="services-actions">
            <form action="/services/" method="get" class="services-actions-top" id="service-catalog-search">
                <div class="catalog-search">
                    <button type="submit" aria-label="Найти услуги"><iconify-icon icon="lucide:search" aria-hidden="true"></iconify-icon></button>
                    <input type="search" name="search" aria-label="Поиск услуг" placeholder="Название услуги, город, формат или тег"
                           value="<?= htmlspecialcharsbx($view['search']) ?>" maxlength="200" data-catalog-search>
                    <button type="button" aria-label="Очистить поиск" data-catalog-clear><iconify-icon icon="lucide:x" aria-hidden="true"></iconify-icon></button>
                </div>
                <select class="catalog-select" name="sort" aria-label="Сортировка услуг" data-catalog-sort>
                    <?php foreach (UcpServicesCatalog::SORTS as $key => $label): ?>
                        <option value="<?= $key ?>" <?= $key === $view['sort'] ? 'selected' : '' ?>><?= htmlspecialcharsbx($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>

            <div class="page__mobile-action">
                <button type="button" class="button-filter" aria-controls="service-catalog-menu" aria-expanded="false">
                    <iconify-icon class="icon" icon="lucide:list-tree" aria-hidden="true"></iconify-icon>
                    <span>Каталог услуг</span>
                </button>
                <div class="page__mobile-filter" id="service-catalog-menu">
                    <div class="page__mobile-filter-header">
                        <h2 class="title-four">Каталог услуг</h2>
                        <button type="button" class="filter-close" data-close aria-label="Закрыть каталог">
                            <iconify-icon icon="lucide:x" width="24" height="24" aria-hidden="true"></iconify-icon>
                        </button>
                    </div>
                    <div class="page__mobile-filter-content">
                        <div class="page__sidebar-content-mobile"></div>
                    </div>
                </div>
            </div>
        </div>

        <span class="catalog-status" data-catalog-status role="status"></span>
        <?php require __DIR__ . '/catalog-fragment.php'; ?>
    </div>
</main>
