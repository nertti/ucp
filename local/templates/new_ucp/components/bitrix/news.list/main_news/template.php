<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$this->setFrameMode(true);
?>
<div class="home__feed-news-slider swiper" data-fls-slider>
    <div class="swiper-wrapper">
        <?php if (!empty($arResult['ITEMS'])): ?>
            <?php foreach ($arResult['ITEMS'] as $arItem):
                $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                ?>
                <div class="swiper-slide">
                    <a href="<?= $arItem['DETAIL_PAGE_URL']; ?>" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                        <div class="home__feed-news-slider-img">
                            <?= ucpResponsiveImage($arItem['PREVIEW_PICTURE'], [480, 768, 1200], '(max-width: 768px) 100vw, 650px', $arItem['NAME'], [], true) ?>
                            <div class="label">
                                <span>Главная новость</span>
                            </div>
                        </div>
                        <div class="home__feed-news-slider-info">
                            <div class="date">
                                <?= ucpSiteIcon('lsicon:calendar-outline', '18', '18') ?>
                                <span><?= $arItem['DISPLAY_ACTIVE_FROM'] ?></span>
                            </div>
                            <h4 class="title-four"><?= $arItem["NAME"] ?></h4>
                            <div class="text-caption"><?= htmlspecialcharsbx($arItem['TEXT']) ?></div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <div class="home__feed-news-slider-action-mobile"></div>
    <div class="home__feed-news-slider-action" data-fls-dynamic=".home__feed-news-slider-action-mobile,1024, 1">
        <button type="button" class="home__feed-news-slider-button-prev swiper-button-prev" aria-label="Предыдущая новость">
            <?= ucpSiteIcon('lucide:chevron-left', '30', '30') ?>
        </button>
        <div class="home__feed-news-slider-pagination"></div>
        <button type="button" class="home__feed-news-slider-button-next swiper-button-next" aria-label="Следующая новость">
            <?= ucpSiteIcon('lucide:chevron-right', '30', '30') ?>
        </button>
    </div>
</div>
