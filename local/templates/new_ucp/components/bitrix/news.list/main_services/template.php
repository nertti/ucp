<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$this->setFrameMode(true);
$cardsOnly = ($arParams['HOME_CARDS_ONLY'] ?? 'N') === 'Y';
?>
<?php if (!$cardsOnly): ?>
<div class="title-block">
    <h2 class="title-two">
        <a href="/services/">Услуги</a>
    </h2>
    <a href="/services/" class="button-all">
        <span>Все услуги</span>
        <?= ucpSiteIcon('lucide:chevron-right', '24', '24') ?>
    </a>
</div>

<ul class="tabs">
    <li class="tabs__item _active" data-code="all" data-tab="all">
        <button type="button">
            <span class="tab-icon-source">
                <?= ucpSiteIcon('hugeicons:stars', '24', '24') ?>
            </span>
            <span>Все услуги</span>
        </button>
    </li>
    <?php if(!empty($arResult["PARENT_SECTIONS"])): ?>
        <?php foreach ($arResult["PARENT_SECTIONS"] as $section):?>
            <li class="tabs__item" data-section="<?= (int)$section['ID'] ?>">
                <button type="button">
                    <span class="tab-icon-source">
                        <?= ucpStoredIcon((string)($section['UF_ICON_MAIN_1'] ?? '')) ?>
                    </span>
                    <span><?=$section['NAME']?></span>
                </button>
            </li>
        <?php endforeach;?>
    <?php endif; ?>
</ul>

<div class="services__wrapper">
    <!-- Блок со скелетонами -->
    <ul class="services__skeleton-list">
        <?for($i=0; $i<5; $i++):?>
            <li class="services__skeleton-item">
                <div class="skeleton-header">
                    <div class="skeleton-icon skeleton-el"></div>
                    <div class="skeleton-label skeleton-el"></div>
                </div>
                <div class="skeleton-content">
                    <div class="skeleton-title skeleton-el"></div>
                    <div class="skeleton-text skeleton-el"></div>
                    <div class="skeleton-text skeleton-el _short"></div>
                </div>
            </li>
        <?endfor;?>

        <!-- Элемент пустого состояния -->
        <li class="services__skeleton-item _empty-state" style="display: none; grid-column: 1 / -1; text-align: center; justify-content: center; align-items: center; min-height: 150px;">
            <div class="services__main-list-content" style="align-items: center; gap: 12px;">
                <?= ucpSiteIcon('solar:box-minimalistic-linear', '48', '48', 'color: #0c338c; opacity: 0.6;') ?>
                <h3 style="-webkit-line-clamp: unset; text-align: center;">В данном разделе пока нет доступных услуг</h3>
                <p style="-webkit-line-clamp: unset; text-align: center;">Мы уже работаем над наполнением этой категории.</p>
            </div>
        </li>
    </ul>

    <p class="text" role="status" data-service-error hidden>Не удалось загрузить услуги. Попробуйте ещё раз.</p>
<?php endif; ?>

    <!-- Основной список услуг -->
    <ul class="services__main-list">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
            <?
            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
            $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

            ?>
            <li class="services__list-item"
                id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="services__list-item-img">
                    <?= ucpResponsiveImage($arItem['PREVIEW_PICTURE'], [360, 720], '(max-width: 768px) 95vw, 360px', $arItem['NAME'], [], !$cardsOnly) ?>
                    <div class="services__list-item-badge">
                        <div class="icon">
                            <img loading="lazy" src="<?= $arItem['ICON'] ?>" alt="<?= $arItem['SECTION_NAME'] ?>" />
                        </div>
                        <?php if (!empty($arItem['PROPERTIES']['TAG']['VALUE'])): ?>
                            <div class="label">
                                <span><?=$arItem['PROPERTIES']['TAG']['VALUE']?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </a>
                <div class="services__list-item-info">
                    <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="services__list-item-info-content">
                        <h4><?= $arItem['NAME'] ?></h4>
                        <p>
                            <?=$arItem['TEXT']?>
                        </p>
                    </a>
                </div>
            </li>

        <?php endforeach; ?>
    </ul>
<?php if (!$cardsOnly): ?>
</div>
<?php endif; ?>
