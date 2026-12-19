<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?><!doctype html>

<?php
use Bitrix\Main\Page\Asset;
use Bitrix\Main\Loader;

/** @var \CMain $APPLICATION */
/** @var \CMain $USER */

$isMainPage = $APPLICATION->GetCurPage(false) === '/';
?>
<html lang="ru">
<head>
   <title><?php $APPLICATION->ShowTitle()?></title>
	<?php $APPLICATION->ShowHead();?>
    <meta charset="UTF-8" />
    <meta name="format-detection" content="telephone=no" />
    <link rel="shortcut icon" href="<?=SITE_TEMPLATE_PATH?>/assets/img/icons/favicon.svg" />
	<meta name="robots" content="noindex, nofollow" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preload" href="<?= SITE_TEMPLATE_PATH ?>/dist/assets/fonts/Montserrat-Regular.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= SITE_TEMPLATE_PATH ?>/dist/assets/fonts/Montserrat-SemiBold.woff2" as="font" type="font/woff2" crossorigin>
    <?php
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . '/dist/css/app.min.css', true);
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . '/dist/css/bvi.min.css', true);
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . '/dist/css/site-search.css');
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . '/dist/css/site-typography.css');
    if ($isMainPage) {
        Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . '/dist/css/home-news.css');
    }
    ?>

    <script type="module" src="<?= SITE_TEMPLATE_PATH ?>/dist/js/app9.min.js?v=<?= filemtime(__DIR__ . '/dist/js/app9.min.js') ?>"></script>
    <script defer src="<?= SITE_TEMPLATE_PATH ?>/dist/js/site-media.js?v=<?= filemtime(__DIR__ . '/dist/js/site-media.js') ?>"></script>
    <script defer src="<?= SITE_TEMPLATE_PATH ?>/dist/js/site-search.js?v=<?= filemtime(__DIR__ . '/dist/js/site-search.js') ?>"></script>
</head>

<body>

	<div id="panel"><?php $APPLICATION->ShowPanel();?></div>
    <div class="wrapper">
        <header class="header" data-fls-header="">
            <div class="header__container">
                <?php $APPLICATION->IncludeFile(
                        "/include/header/logo.php",
                        array(),
                        array(
                                "MODE" => "html"
                        )
                ); ?>
                <nav class="header__nav">
                    <!-- Меню обернуть в компонент -->
                    <?php
                    $APPLICATION->IncludeComponent(
	"bitrix:menu", 
	"top", 
	[
		"ALLOW_MULTI_SELECT" => "N",
		"CHILD_MENU_TYPE" => "left",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"DELAY" => "N",
		"MAX_LEVEL" => "2",
		"MENU_CACHE_GET_VARS" => [
		],
		"MENU_CACHE_TIME" => "3600",
		"MENU_CACHE_TYPE" => "N",
		"MENU_CACHE_USE_GROUPS" => "Y",
		"ROOT_MENU_TYPE" => "top",
		"USE_EXT" => "Y",
		"COMPONENT_TEMPLATE" => "top"
	],
	false
);
                    ?>
                    <!-- Меню обернуть в компонент -->
                </nav>
                <?php $APPLICATION->IncludeFile(
                        "/include/header/search.php",
                        array(),
                        array(
                                "MODE" => "html"
                        )
                ); ?>
                <div class="header__accessibility" data-fls-dynamic=".header__accessibility-mobile,1200, 1">
                    <div class="socials__item">
                        <a href="#" class="bvi-open">
                            <?= ucpSiteIcon('mdi:eye', '20.4', '20.4') ?>
                        </a>
                    </div>
                    <div class="language-switcher notranslate" translate="no">
                        <button class="language-switcher__current" type="button" aria-expanded="false"
                                aria-controls="site-language-options" aria-label="Язык / Language: RU">RU</button>
                        <div class="language-switcher__options" id="site-language-options" hidden>
                            <button type="button" data-google-lang="ru" lang="ru" aria-label="Русский" hidden>RU</button>
                            <button type="button" data-google-lang="en" lang="en" aria-label="English">EN</button>
                            <button type="button" data-google-lang="be" lang="be" aria-label="Беларуская">BE</button>
                        </div>
                    </div>
                </div>
                <?php
                $APPLICATION->IncludeComponent(
                        "bitrix:news.list",
                        "social_links_header",
                        [
                                "IBLOCK_ID" => "87",
                                "NEWS_COUNT" => "8",
                                "SORT_BY1" => "SORT",
                                "SORT_ORDER1" => "ASC",
                                "CACHE_TYPE" => "A",
                                "CACHE_TIME" => "3600",
                                "COMPONENT_TEMPLATE" => "social_links_header",
                                "TEMPLATE_REVISION" => "2",
                                "IBLOCK_TYPE" => "news",
                                "SORT_BY2" => "SORT",
                                "SORT_ORDER2" => "ASC",
                                "FILTER_NAME" => "",
                                "FIELD_CODE" => [
                                        0 => "",
                                        1 => "",
                                ],
                                "PROPERTY_CODE" => [
                                        0 => "LINK",
                                        1 => "ICON",
                                ],
                                "CHECK_DATES" => "Y",
                                "DETAIL_URL" => "",
                                "AJAX_MODE" => "N",
                                "AJAX_OPTION_JUMP" => "N",
                                "AJAX_OPTION_STYLE" => "Y",
                                "AJAX_OPTION_HISTORY" => "N",
                                "AJAX_OPTION_ADDITIONAL" => "",
                                "CACHE_FILTER" => "N",
                                "CACHE_GROUPS" => "Y",
                                "PREVIEW_TRUNCATE_LEN" => "",
                                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                                "SET_TITLE" => "N",
                                "SET_BROWSER_TITLE" => "N",
                                "SET_META_KEYWORDS" => "N",
                                "SET_META_DESCRIPTION" => "N",
                                "SET_LAST_MODIFIED" => "N",
                                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                                "ADD_SECTIONS_CHAIN" => "N",
                                "HIDE_LINK_WHEN_NO_DETAIL" => "N",
                                "PARENT_SECTION" => "",
                                "PARENT_SECTION_CODE" => "",
                                "INCLUDE_SUBSECTIONS" => "Y",
                                "STRICT_SECTION_CHECK" => "N",
                                "PAGER_TEMPLATE" => ".default",
                                "DISPLAY_TOP_PAGER" => "N",
                                "DISPLAY_BOTTOM_PAGER" => "Y",
                                "PAGER_TITLE" => "Новости",
                                "PAGER_SHOW_ALWAYS" => "N",
                                "PAGER_DESC_NUMBERING" => "N",
                                "PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
                                "PAGER_SHOW_ALL" => "N",
                                "PAGER_BASE_LINK_ENABLE" => "N",
                                "SET_STATUS_404" => "N",
                                "SHOW_404" => "N",
                                "MESSAGE_404" => ""
                        ],
                        false
                );
                ?>
                <div class="header__mobile-action">
                    <div class="header__search-mobile"></div>
                    <button type="button" class="header__search-btn-mobile">
                        <?= ucpSiteIcon('lucide:search', '18', '18') ?>
                    </button>
                    <div class="icon-menu-block">
                        <button type="button" class="menu__icon icon-menu"><span></span></button>
                    </div>
                </div>
                <form action="/search/" method="get" role="search" aria-label="Поиск по сайту" data-site-search class="mobile-search">
                    <div class="mobile-search__container">

                        <div class="mobile-search__input-wrapper">

                            <button
                                    type="submit"
                                    class="mobile-search__btn mobile-search__btn--search"
                                    aria-label="Найти"
                            >
                                <?= ucpSiteIcon('lucide:search', '20', '20') ?>
                            </button>

                            <input
                                    type="text"
                                    name="q"
                                    class="mobile-search__input"
                                    placeholder="Поиск"
                                    aria-label="Поисковый запрос"
                                    maxlength="200"
                                    autocomplete="off"
                                    required
                            />

                            <button
                                    type="button"
                                    class="mobile-search__btn mobile-search__btn--clear"
                                    aria-label="Очистить запрос"
                            >
                                <?= ucpSiteIcon('lucide:x', '20', '20') ?>
                            </button>

                        </div>

                        <div class="mobile-search__content" data-search-preview>
                            <ul class="mobile-search__list" aria-live="polite"></ul>
                        </div>

                    </div>
                </form>
            </div>
        </header>
        <div class="header-mobile">
            <div class="header__container">
                <?php
                $APPLICATION->IncludeComponent(
                        "bitrix:menu",
                        "top-mobile",
                        Array(
                                "ALLOW_MULTI_SELECT" => "N",
                                "CHILD_MENU_TYPE" => "left",
                                "COMPOSITE_FRAME_MODE" => "A",
                                "COMPOSITE_FRAME_TYPE" => "AUTO",
                                "DELAY" => "N",
                                "MAX_LEVEL" => "2",
                                "MENU_CACHE_GET_VARS" => array(""),
                                "MENU_CACHE_TIME" => "3600",
                                "MENU_CACHE_TYPE" => "Y",
                                "MENU_CACHE_USE_GROUPS" => "Y",
                                "ROOT_MENU_TYPE" => "top",
                                "USE_EXT" => "Y"
                        )
                );
                ?>
                <div class="socials-mobile"></div>
                <div class="header__accessibility-mobile"></div>
            </div>
        </div>
