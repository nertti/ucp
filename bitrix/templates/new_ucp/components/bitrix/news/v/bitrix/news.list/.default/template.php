<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}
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

<section class="universities__info">
    <div class="universities__slider swiper swiper-initialized swiper-horizontal swiper-backface-hidden">
        <div class="swiper-wrapper" style="transition-duration: 0ms; transform: translate3d(0px, 0px, 0px); transition-delay: 0ms;">
            <?php 
            $totalItems = count($arResult["ITEMS"]);
            $slideIndex = 0;
            foreach ($arResult["ITEMS"] as $arItem): 
                $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                
                $imgSrc = "";
                if (is_array($arItem["PREVIEW_PICTURE"])) {
                    $imgSrc = $arItem["PREVIEW_PICTURE"]["SRC"];
                } elseif (is_array($arItem["DETAIL_PICTURE"])) {
                    $imgSrc = $arItem["DETAIL_PICTURE"]["SRC"];
                }
                
                $title = $arItem["NAME"];
                $text = $arItem["PREVIEW_TEXT"];
                
                $slideClass = 'swiper-slide _center';
                if ($slideIndex === 0) {
                    $slideClass .= ' swiper-slide-next swiper-slide-prev';
                } elseif ($slideIndex === 1) {
                    $slideClass .= ' swiper-slide-active';
                }
                ?>
                <div class="<?php echo $slideClass; ?>" data-swiper-slide-index="<?php echo $slideIndex; ?>" style="width: 1182px; margin-right: 60px;">
                    <div class="universities__slider-wrapper">
                        <div class="universities__slider-img">
                            <?php if (!empty($imgSrc)): ?>
                                <img src="<?php echo $imgSrc; ?>" alt="<?php echo $arItem["PREVIEW_PICTURE"]["ALT"] ?: $title; ?>" title="<?php echo $arItem["PREVIEW_PICTURE"]["TITLE"] ?: $title; ?>">
                            <?php endif; ?>
                        </div>
                        <div class="universities__slider-action">
                            <button class="universities__slider-button-prev swiper-button-prev">
                                <iconify-icon icon="lucide:chevron-left" width="24" height="24" noobserver></iconify-icon>
                                <svg class="swiper-navigation-icon" width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.38296 20.0762C0.111788 19.805 0.111788 19.3654 0.38296 19.0942L9.19758 10.2796L0.38296 1.46497C0.111788 1.19379 0.111788 0.754138 0.38296 0.482966C0.654131 0.211794 1.09379 0.211794 1.36496 0.482966L10.4341 9.55214C10.8359 9.9539 10.8359 10.6053 10.4341 11.007L1.36496 20.0762C1.09379 20.3474 0.654131 20.3474 0.38296 20.0762Z" fill="currentColor"></path></svg>
                            </button>
                            <button class="universities__slider-button-next swiper-button-next">
                                <iconify-icon icon="lucide:chevron-right" width="24" height="24" noobserver></iconify-icon>
                                <svg class="swiper-navigation-icon" width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.38296 20.0762C0.111788 19.805 0.111788 19.3654 0.38296 19.0942L9.19758 10.2796L0.38296 1.46497C0.111788 1.19379 0.111788 0.754138 0.38296 0.482966C0.654131 0.211794 1.09379 0.211794 1.36496 0.482966L10.4341 9.55214C10.8359 9.9539 10.8359 10.6053 10.4341 11.007L1.36496 20.0762C1.09379 20.3474 0.654131 20.3474 0.38296 20.0762Z" fill="currentColor"></path></svg>
                            </button>
                        </div>
                        <div class="universities__slider-slider-pagination"></div>
                    </div>
                    <div class="universities__slider-content">
                        <div class="universities__slider-info">
                            <h2 class="title-two"><?php echo $title; ?></h2>
                            <?php if (!empty($text)): ?>
                                <p><?php echo $text; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php 
                $slideIndex++;
            endforeach; 
            ?>
        </div>
    </div>
</section>
