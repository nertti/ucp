<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @var CBitrixComponentTemplate $this */
/** @var CBitrixComponent $component */

$this->setFrameMode(true);

/**
 * Получаем следующую новость.
 *
 * Сначала ищем следующую активную новость по SORT и ID.
 * Если следующей новости нет, переходим к первой активной новости.
 */
$nextElement = null;

if (
    !empty($arResult["IBLOCK_ID"]) &&
    !empty($arResult["ID"])
) {
    $iblockId = (int)$arResult["IBLOCK_ID"];
    $currentId = (int)$arResult["ID"];
    $currentSort = isset($arResult["SORT"])
        ? (int)$arResult["SORT"]
        : 500;

    // Ищем следующую новость с учетом сортировки и ID.
    $rsNext = CIBlockElement::GetList(
        array(
            "SORT" => "ASC",
            "ID" => "ASC"
        ),
        array(
            "IBLOCK_ID" => $iblockId,
            "ACTIVE" => "Y",
            "CHECK_PERMISSIONS" => "Y",
            array(
                "LOGIC" => "OR",
                array(
                    ">SORT" => $currentSort
                ),
                array(
                    "=SORT" => $currentSort,
                    ">ID" => $currentId
                )
            )
        ),
        false,
        array(
            "nTopCount" => 1
        ),
        array(
            "ID",
            "NAME",
            "SORT",
            "DETAIL_PAGE_URL"
        )
    );

    if ($arNext = $rsNext->GetNext()) {
        $nextElement = $arNext;
    }

    // Если следующей новости нет, ищем первую активную новость.
    if (!$nextElement) {
        $rsNext = CIBlockElement::GetList(
            array(
                "SORT" => "ASC",
                "ID" => "ASC"
            ),
            array(
                "IBLOCK_ID" => $iblockId,
                "ACTIVE" => "Y",
                "CHECK_PERMISSIONS" => "Y",
                "!ID" => $currentId
            ),
            false,
            array(
                "nTopCount" => 1
            ),
            array(
                "ID",
                "NAME",
                "SORT",
                "DETAIL_PAGE_URL"
            )
        );

        if ($arNext = $rsNext->GetNext()) {
            $nextElement = $arNext;
        }
    }
}

$arResult["NEXT_ELEMENT"] = $nextElement;
?>

<div class="page__content-block">

    <div class="page__banner">

        <?php if (!empty($arResult["IMAGE"])): ?>
            <div class="page__banner-img">
                <img
                    src="<?= htmlspecialcharsbx($arResult["IMAGE"]["SRC"]); ?>"
                    alt="<?= htmlspecialcharsbx($arResult["NAME"]); ?>"
                    title="<?= htmlspecialcharsbx($arResult["NAME"]); ?>"
                >
            </div>
        <?php endif; ?>

        <div class="page__banner-content">

            <?php
            if (
                isset($arParams["DISPLAY_DATE"]) &&
                $arParams["DISPLAY_DATE"] != "N" &&
                !empty($arResult["DISPLAY_ACTIVE_FROM"])
            ):
            ?>
                <div class="date">
                    <iconify-icon
                        icon="lsicon:calendar-outline"
                        width="18"
                        height="18"
                        noobserver
                    ></iconify-icon>

                    <span>
                        <?= $arResult["DISPLAY_ACTIVE_FROM"]; ?>
                    </span>
                </div>
            <?php endif; ?>

            <h1 class="title-two">
                <?= htmlspecialcharsbx($arResult["NAME"]); ?>
            </h1>

        </div>
    </div>

    <div class="page__info">

        <?php
        if (
            (!isset($arParams["DISPLAY_PREVIEW_TEXT"]) ||
                $arParams["DISPLAY_PREVIEW_TEXT"] != "N") &&
            !empty($arResult["PREVIEW_TEXT"])
        ):
        ?>
            <p>
                <strong>
                    <?= UcpContentTypography::normalize($arResult["PREVIEW_TEXT"]); ?>
                </strong>
            </p>
        <?php endif; ?>

        <?php if (!empty($arResult["DETAIL_TEXT"])): ?>
            <div class="page__info-block">
                <?= UcpContentTypography::normalize($arResult["DETAIL_TEXT"]); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($arResult["PROPERTIES"]["CONTENT"]["VALUE"])): ?>
            <div class="page__info-block">
                <?php
                $APPLICATION->IncludeComponent(
                    "sprint.editor:blocks",
                    ".default",
                    array(
                        "ELEMENT_ID" => $arResult["ID"],
                        "IBLOCK_ID" => $arResult["IBLOCK_ID"],
                        "PROPERTY_CODE" => "CONTENT"
                    ),
                    $component,
                    array(
                        "HIDE_ICONS" => "Y"
                    )
                );
                ?>
            </div>
        <?php endif; ?>

    </div>

    <?php if (!empty($arResult["PROPERTIES"]["MORE_PHOTO"]["VALUE"])): ?>

        <div class="page__image-slider">

            <div class="page__image-slider-main swiper">
                <div class="swiper-wrapper">

                    <?php foreach ($arResult["PROPERTIES"]["MORE_PHOTO"]["VALUE"] as $file): ?>
                        <?php $imagePath = CFile::GetPath($file); ?>

                        <?php if ($imagePath): ?>
                            <div class="swiper-slide">
                                <a
                                    href="<?= htmlspecialcharsbx($imagePath); ?>"
                                    class="page__image-slider-link"
                                    data-fancybox="gallery"
                                >
                                    <img
                                        src="<?= htmlspecialcharsbx($imagePath); ?>"
                                        alt=""
                                    >
                                </a>
                            </div>
                        <?php endif; ?>

                    <?php endforeach; ?>

                </div>

                <div class="page__image-slider-action">

                    <div class="page__image-slider-prev swiper-button-prev">
                        <iconify-icon
                            icon="ep:arrow-left-bold"
                            width="20"
                            height="20"
                            noobserver
                        ></iconify-icon>

                        <svg
                            class="swiper-navigation-icon"
                            width="11"
                            height="20"
                            viewBox="0 0 11 20"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M0.38296 20.0762C0.111788 19.805 0.111788 19.3654 0.38296 19.0942L9.19758 10.2796L0.38296 1.46497C0.111788 1.19379 0.111788 0.754138 0.38296 0.482966C0.654131 0.211794 1.09379 0.211794 1.36496 0.482966L10.4341 9.55214C10.8359 9.9539 10.8359 10.6053 10.4341 11.007L1.36496 20.0762C1.09379 20.3474 0.654131 20.3474 0.38296 20.0762Z"
                                fill="currentColor"
                            ></path>
                        </svg>
                    </div>

                    <div class="page__image-slider-next swiper-button-next">
                        <iconify-icon
                            icon="ep:arrow-right-bold"
                            width="20"
                            height="20"
                            noobserver
                        ></iconify-icon>

                        <svg
                            class="swiper-navigation-icon"
                            width="11"
                            height="20"
                            viewBox="0 0 11 20"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M0.38296 20.0762C0.111788 19.805 0.111788 19.3654 0.38296 19.0942L9.19758 10.2796L0.38296 1.46497C0.111788 1.19379 0.111788 0.754138 0.38296 0.482966C0.654131 0.211794 1.09379 0.211794 1.36496 0.482966L10.4341 9.55214C10.8359 9.9539 10.8359 10.6053 10.4341 11.007L1.36496 20.0762C1.09379 20.3474 0.654131 20.3474 0.38296 20.3474Z"
                                fill="currentColor"
                            ></path>
                        </svg>
                    </div>

                </div>
            </div>

            <div class="page__image-slider-thumbs swiper">
                <div class="swiper-wrapper">

                    <?php foreach ($arResult["PROPERTIES"]["MORE_PHOTO"]["VALUE"] as $file): ?>
                        <?php $imagePath = CFile::GetPath($file); ?>

                        <?php if ($imagePath): ?>
                            <div class="swiper-slide">
                                <img
                                    src="<?= htmlspecialcharsbx($imagePath); ?>"
                                    alt=""
                                >
                            </div>
                        <?php endif; ?>

                    <?php endforeach; ?>

                </div>
            </div>

        </div>

    <?php endif; ?>

    <?php if (!empty($arResult["HASHTAGS"])): ?>

        <ul class="hashtags">

            <?php if (!empty($arResult["HASHTAGS"]["TAGS"])): ?>

                <?php foreach ($arResult["HASHTAGS"]["TAGS"] as $hashtagTag): ?>

                    <li class="hashtags__item">
                        <a
                            class="news-filter-tag"
                            data-tag="<?= htmlspecialcharsbx($hashtagTag["UF_XML_ID"]); ?>"
                            data-name="<?= htmlspecialcharsbx($hashtagTag["NAME"]); ?>"
                            href="/news/?<?= htmlspecialcharsbx($hashtagTag["LINK"]); ?>"
                        >
                            #<?= htmlspecialcharsbx($hashtagTag["NAME"]); ?>
                        </a>
                    </li>

                <?php endforeach; ?>

            <?php endif; ?>

            <?php if (!empty($arResult["HASHTAGS"]["PROJECTS"])): ?>

                <?php foreach ($arResult["HASHTAGS"]["PROJECTS"] as $hashtagProject): ?>

                    <li class="hashtags__item">
                        <a
                            class="news-filter-project"
                            data-project="<?= htmlspecialcharsbx($hashtagProject["UF_XML_ID"]); ?>"
                            data-name="<?= htmlspecialcharsbx($hashtagProject["NAME"]); ?>"
                            href="/news/?<?= htmlspecialcharsbx($hashtagProject["LINK"]); ?>"
                        >
                            #<?= htmlspecialcharsbx($hashtagProject["NAME"]); ?>
                        </a>
                    </li>

                <?php endforeach; ?>

            <?php endif; ?>

        </ul>

    <?php endif; ?>

    <div class="page__action">

        <a href="/news/" class="button-blue _prev">
            <iconify-icon
                icon="lucide:chevron-left"
                width="24"
                height="24"
                noobserver
            ></iconify-icon>

            <span>Ко всем новостям</span>
        </a>

        <?php
        if (
            !empty($arResult["NEXT_ELEMENT"]) &&
            !empty($arResult["NEXT_ELEMENT"]["DETAIL_PAGE_URL"])
        ):
        ?>

            <a
                href="<?= htmlspecialcharsbx($arResult["NEXT_ELEMENT"]["DETAIL_PAGE_URL"]); ?>"
                class="button-blue _next"
            >
                <span>Следующая новость</span>

                <iconify-icon
                    icon="lucide:chevron-right"
                    width="24"
                    height="24"
                    noobserver
                ></iconify-icon>
            </a>

        <?php endif; ?>

    </div>

</div>
