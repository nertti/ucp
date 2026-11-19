<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>
<?php if (!empty($arResult['ITEMS'])): ?>
    <div class="footer__slider-wrapper">
        <div class="footer__slider swiper" data-fls-slider>
            <div class="swiper-wrapper">
                <?php foreach ($arResult['ITEMS'] as $arItem):
                    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                    ?>
                    <div id="<?= $this->GetEditAreaId($arItem['ID']); ?>" class="swiper-slide">
                        <a href="<?= $arItem['PROPERTIES']['LINK']['VALUE'] ?>">
                            <?= ucpResponsiveImage($arItem['PROPERTIES']['IMAGE']['VALUE'], [200, 400], '200px', $arItem['NAME'], [], true) ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="footer__slider-action">
                <button class="footer__slider-button-prev swiper-button-prev">
                    <?= ucpSiteIcon('lucide:chevron-left', '100%', '100%') ?>
                </button>
                <button class="footer__slider-button-next swiper-button-next">
                    <?= ucpSiteIcon('lucide:chevron-right', '100%', '100%') ?>
                </button>
            </div>
        </div>
    </div>
<?php endif; ?>

