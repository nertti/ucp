<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetPageProperty("title", "Университет гражданской защиты");
$APPLICATION->SetTitle("Университет гражданской защиты");
?>
<main class="page">
    <div data-fls-index="" class="index">
        <!-- Секция: превью -->
        <?php
        $APPLICATION->IncludeComponent(
                "bitrix:news.list",
                "banner_slider",
                [
                        "IBLOCK_ID" => "89",
                        "NEWS_COUNT" => "5",
                        "SORT_BY1" => "SORT",
                        "SORT_ORDER1" => "ASC",
                        "CACHE_TYPE" => "Y",
                        "CACHE_TIME" => "360000",
                        "COMPONENT_TEMPLATE" => "banner_slider",
                        "TEMPLATE_REVISION" => "3",
                        "IBLOCK_TYPE" => "news",
                        "SORT_BY2" => "SORT",
                        "SORT_ORDER2" => "ASC",
                        "FILTER_NAME" => "",
                        "FIELD_CODE" => [
                                0 => "",
                                1 => "",
                        ],
                        "PROPERTY_CODE" => [
                                0 => "BUTTONS",
                                1 => "LINK",
                                2 => "",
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
                        "INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
                        "ADD_SECTIONS_CHAIN" => "Y",
                        "HIDE_LINK_WHEN_NO_DETAIL" => "N",
                        "PARENT_SECTION" => "",
                        "PARENT_SECTION_CODE" => "",
                        "INCLUDE_SUBSECTIONS" => "Y",
                        "STRICT_SECTION_CHECK" => "N",
                        "DISPLAY_DATE" => "Y",
                        "DISPLAY_NAME" => "Y",
                        "DISPLAY_PICTURE" => "Y",
                        "DISPLAY_PREVIEW_TEXT" => "Y",
                        "PAGER_TEMPLATE" => ".default",
                        "DISPLAY_TOP_PAGER" => "N",
                        "DISPLAY_BOTTOM_PAGER" => "N",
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
        <div class="home__wrapper">
            <nav class="home__subnav bvi-hide">
                <?php
                $APPLICATION->IncludeComponent(
                        "bitrix:news.list",
                        "main_links_left",
                        [
                                "IBLOCK_ID" => "85",
                                "NEWS_COUNT" => "8",
                                "SORT_BY1" => "SORT",
                                "SORT_ORDER1" => "ASC",
                                "CACHE_TYPE" => "Y",
                                "CACHE_TIME" => "360000",
                                "COMPONENT_TEMPLATE" => "main_links_left",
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
                                        1 => "ICON_MOBILE",
                                        2 => "",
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
                                "DISPLAY_BOTTOM_PAGER" => "N",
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
                <?php
                $APPLICATION->IncludeComponent(
                        "bitrix:news.list",
                        "main_links_right",
                        [
                                "IBLOCK_ID" => "86",
                                "NEWS_COUNT" => "8",
                                "SORT_BY1" => "SORT",
                                "SORT_ORDER1" => "ASC",
                                "CACHE_TYPE" => "Y",
                                "CACHE_TIME" => "360000",
                                "COMPONENT_TEMPLATE" => "main_links_right",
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
                                        2 => "",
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
                                "DISPLAY_BOTTOM_PAGER" => "N",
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
            </nav>

            <div class="home__content">
                <!-- Секция: новости и события -->
                <section class="home__feed">
                    <div class="home__container">
                        <nav class="home__feed-nav">
                            <?php
                            $APPLICATION->IncludeComponent(
                                    "bitrix:news.list",
                                    "main_links",
                                    [
                                            "IBLOCK_ID" => "85",
                                            "NEWS_COUNT" => "8",
                                            "SORT_BY1" => "SORT",
                                            "SORT_ORDER1" => "ASC",
                                            "CACHE_TYPE" => "Y",
                                            "CACHE_TIME" => "360000",
                                            "COMPONENT_TEMPLATE" => "main_links",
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
                                                    1 => "BACKGROUND",
                                                    2 => "ICON_DESKTOP",
                                                    3 => "",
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
                                            "DISPLAY_BOTTOM_PAGER" => "N",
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
                        </nav>


                        <div class="home__feed-content">
                            <div class="home__feed-news">
                                <div class="title-block">
                                    <h2 class="title-two"><a href="/news/">Новости</a></h2>
                                    <a href="/news/" class="button-all">
                                        <span>Все новости</span>
                                        <?= ucpSiteIcon('lucide:chevron-right', '24', '24') ?>
                                    </a>
                                </div>
                                <div class="home__feed-news-content">
                                    <?php
                                    global $mainNewsFilter;

                                    $mainNewsFilter = [
                                            '=PROPERTY_VIEW_ON_MAIN' => 119,
                                    ];

                                    $APPLICATION->IncludeComponent(
                                            "bitrix:news.list",
                                            "main_news",
                                            [
                                                    "IBLOCK_ID" => "2",
                                                    "NEWS_COUNT" => "5",
                                                    "SORT_BY1" => "ACTIVE_FROM",
                                                    "SORT_ORDER1" => "DESC",
                                                    "CACHE_TYPE" => "Y",
                                                    "CACHE_TIME" => "3600",
                                                    "COMPONENT_TEMPLATE" => "main_news",
                                                    "TEMPLATE_REVISION" => "2",
                                                    "IBLOCK_TYPE" => "news",
                                                    "SORT_BY2" => "SORT",
                                                    "SORT_ORDER2" => "ASC",
                                                    "FILTER_NAME" => "mainNewsFilter",
                                                    "FIELD_CODE" => [
                                                            0 => "DETAIL_TEXT",
                                                            1 => "PREVIEW_TEXT",
                                                    ],
                                                    "PROPERTY_CODE" => [
                                                            0 => "LINK",
                                                            1 => "BACKGROUND",
                                                            2 => "ICON_DESKTOP",
                                                            3 => "CONTENT",
                                                    ],
                                                    "CHECK_DATES" => "Y",
                                                    "DETAIL_URL" => "",
                                                    "AJAX_MODE" => "N",
                                                    "AJAX_OPTION_JUMP" => "N",
                                                    "AJAX_OPTION_STYLE" => "Y",
                                                    "AJAX_OPTION_HISTORY" => "N",
                                                    "AJAX_OPTION_ADDITIONAL" => "",
                                                    "CACHE_FILTER" => "Y",
                                                    "CACHE_GROUPS" => "Y",
                                                    "PREVIEW_TRUNCATE_LEN" => "",
                                                    "ACTIVE_DATE_FORMAT" => "d.m.Y",
                                                    "SET_TITLE" => "N",
                                                    "SET_BROWSER_TITLE" => "N",
                                                    "SET_META_KEYWORDS" => "N",
                                                    "SET_META_DESCRIPTION" => "N",
                                                    "SET_LAST_MODIFIED" => "N",
                                                    "INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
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
                                            false,
                                            [
                                                    "HIDE_ICONS" => "Y"
                                            ]
                                    );
                                    ?>
                                    <div class="home__feed-news-latest">
                                        <nav class="home__feed-news-nav">
                                            <ul class="home__feed-news-nav-list">
                                                <li class="home__feed-news-nav-item _active"
                                                    data-tab="Новости университета">
                                                    <button type="button">
                                                        <?= ucpSiteIcon('streamline-plump:graduation-cap', '24', '24') ?>
                                                        <p>Новости университета</p>
                                                    </button>
                                                </li>
                                                <li class="home__feed-news-nav-item" data-tab="Наука и инновации">
                                                    <button type="button">
                                                        <?= ucpSiteIcon('icon-park-outline:microscope-one', '24', '24') ?>
                                                        <p>Наука и инновации</p>
                                                    </button>
                                                </li>
                                                <li class="home__feed-news-nav-item"
                                                    data-tab="Безопасность жизнедеятельности">
                                                    <button type="button">
                                                        <?= ucpSiteIcon('lucide:shield-check', '24', '24') ?>
                                                        <p>Безопасность жизнедеятельности</p>
                                                    </button>
                                                </li>
                                            </ul>
                                        </nav>
                                        <ul class="home__feed-news-list">
                                            <?php
                                            global $mainNewsFilter1;

                                            $mainNewsFilter1 = [
                                                    '=PROPERTY_CATEGORY' => 120,
                                                    '!=PROPERTY_VIEW_ON_MAIN' => 119,
                                            ];

                                            $APPLICATION->IncludeComponent(
                                                    "bitrix:news.list",
                                                    "main_news_category",
                                                    [
                                                            "IBLOCK_ID" => "2",
                                                            "NEWS_COUNT" => "4",
                                                            "SORT_BY1" => "ACTIVE_FROM",
                                                            "SORT_ORDER1" => "DESC",
                                                            "CACHE_TYPE" => "Y",
                                                            "CACHE_TIME" => "3600",
                                                            "COMPONENT_TEMPLATE" => "main_news_category",
                                                            "TEMPLATE_REVISION" => "2",
                                                            "IBLOCK_TYPE" => "news",
                                                            "SORT_BY2" => "SORT",
                                                            "SORT_ORDER2" => "ASC",
                                                            "FILTER_NAME" => "mainNewsFilter1",
                                                            "FIELD_CODE" => [
                                                                    0 => "",
                                                                    1 => "",
                                                            ],
                                                            "PROPERTY_CODE" => [
                                                                    0 => "CATEGORY",
                                                            ],
                                                            "CHECK_DATES" => "Y",
                                                            "DETAIL_URL" => "",
                                                            "AJAX_MODE" => "N",
                                                            "AJAX_OPTION_JUMP" => "N",
                                                            "AJAX_OPTION_STYLE" => "Y",
                                                            "AJAX_OPTION_HISTORY" => "N",
                                                            "AJAX_OPTION_ADDITIONAL" => "",
                                                            "CACHE_FILTER" => "Y",
                                                            "CACHE_GROUPS" => "Y",
                                                            "PREVIEW_TRUNCATE_LEN" => "",
                                                            "ACTIVE_DATE_FORMAT" => "d.m.Y",
                                                            "SET_TITLE" => "N",
                                                            "SET_BROWSER_TITLE" => "N",
                                                            "SET_META_KEYWORDS" => "N",
                                                            "SET_META_DESCRIPTION" => "N",
                                                            "SET_LAST_MODIFIED" => "N",
                                                            "INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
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
                                                    false,
                                                    [
                                                            "HIDE_ICONS" => "Y"
                                                    ]
                                            );
                                            ?>

                                            <?php
                                            global $mainNewsFilter2;

                                            $mainNewsFilter2 = [
                                                    '=PROPERTY_CATEGORY' => 121,
                                                    '=!PROPERTY_VIEW_ON_MAIN' => 119,
                                            ];

                                            $APPLICATION->IncludeComponent(
                                                    "bitrix:news.list",
                                                    "main_news_category",
                                                    [
                                                            "IBLOCK_ID" => "2",
                                                            "NEWS_COUNT" => "4",
                                                            "SORT_BY1" => "ACTIVE_FROM",
                                                            "SORT_ORDER1" => "DESC",
                                                            "CACHE_TYPE" => "Y",
                                                            "CACHE_TIME" => "3600",
                                                            "COMPONENT_TEMPLATE" => "main_news_category",
                                                            "TEMPLATE_REVISION" => "2",
                                                            "IBLOCK_TYPE" => "news",
                                                            "SORT_BY2" => "SORT",
                                                            "SORT_ORDER2" => "ASC",
                                                            "FILTER_NAME" => "mainNewsFilter2",
                                                            "FIELD_CODE" => [
                                                                    0 => "",
                                                                    1 => "",
                                                            ],
                                                            "PROPERTY_CODE" => [
                                                                    0 => "CATEGORY",
                                                            ],
                                                            "CHECK_DATES" => "Y",
                                                            "DETAIL_URL" => "",
                                                            "AJAX_MODE" => "N",
                                                            "AJAX_OPTION_JUMP" => "N",
                                                            "AJAX_OPTION_STYLE" => "Y",
                                                            "AJAX_OPTION_HISTORY" => "N",
                                                            "AJAX_OPTION_ADDITIONAL" => "",
                                                            "CACHE_FILTER" => "Y",
                                                            "CACHE_GROUPS" => "Y",
                                                            "PREVIEW_TRUNCATE_LEN" => "",
                                                            "ACTIVE_DATE_FORMAT" => "d.m.Y",
                                                            "SET_TITLE" => "N",
                                                            "SET_BROWSER_TITLE" => "N",
                                                            "SET_META_KEYWORDS" => "N",
                                                            "SET_META_DESCRIPTION" => "N",
                                                            "SET_LAST_MODIFIED" => "N",
                                                            "INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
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
                                                    false,
                                                    [
                                                            "HIDE_ICONS" => "Y"
                                                    ]
                                            );
                                            ?>

                                            <?php
                                            global $mainNewsFilter3;

                                            $mainNewsFilter3 = [
                                                    '=PROPERTY_CATEGORY' => 122,
                                                    '=!PROPERTY_VIEW_ON_MAIN' => 119,
                                            ];

                                            $APPLICATION->IncludeComponent(
                                                    "bitrix:news.list",
                                                    "main_news_category",
                                                    [
                                                            "IBLOCK_ID" => "2",
                                                            "NEWS_COUNT" => "4",
                                                            "SORT_BY1" => "ACTIVE_FROM",
                                                            "SORT_ORDER1" => "DESC",
                                                            "CACHE_TYPE" => "Y",
                                                            "CACHE_TIME" => "3600",
                                                            "COMPONENT_TEMPLATE" => "main_news_category",
                                                            "TEMPLATE_REVISION" => "2",
                                                            "IBLOCK_TYPE" => "news",
                                                            "SORT_BY2" => "SORT",
                                                            "SORT_ORDER2" => "ASC",
                                                            "FILTER_NAME" => "mainNewsFilter3",
                                                            "FIELD_CODE" => [
                                                                    0 => "",
                                                                    1 => "",
                                                            ],
                                                            "PROPERTY_CODE" => [
                                                                    0 => "CATEGORY",
                                                            ],
                                                            "CHECK_DATES" => "Y",
                                                            "DETAIL_URL" => "",
                                                            "AJAX_MODE" => "N",
                                                            "AJAX_OPTION_JUMP" => "N",
                                                            "AJAX_OPTION_STYLE" => "Y",
                                                            "AJAX_OPTION_HISTORY" => "N",
                                                            "AJAX_OPTION_ADDITIONAL" => "",
                                                            "CACHE_FILTER" => "Y",
                                                            "CACHE_GROUPS" => "Y",
                                                            "PREVIEW_TRUNCATE_LEN" => "",
                                                            "ACTIVE_DATE_FORMAT" => "d.m.Y",
                                                            "SET_TITLE" => "N",
                                                            "SET_BROWSER_TITLE" => "N",
                                                            "SET_META_KEYWORDS" => "N",
                                                            "SET_META_DESCRIPTION" => "N",
                                                            "SET_LAST_MODIFIED" => "N",
                                                            "INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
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
                                                    false,
                                                    [
                                                            "HIDE_ICONS" => "Y"
                                                    ]
                                            );
                                            ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <?php
                            $APPLICATION->IncludeComponent(
                                    "bitrix:news.list",
                                    "main_events",
                                    [
                                            "IBLOCK_ID" => "82",
                                            "NEWS_COUNT" => "4",
                                            "SORT_BY1" => "SORT",
                                            "SORT_ORDER1" => "ASC",
                                            "CACHE_TYPE" => "A",
                                            "CACHE_TIME" => "3600",
                                            "COMPONENT_TEMPLATE" => "main_events",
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
                                                    0 => "TEXT",
                                                    1 => "",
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
                                            "SET_TITLE" => "Y",
                                            "SET_BROWSER_TITLE" => "Y",
                                            "SET_META_KEYWORDS" => "Y",
                                            "SET_META_DESCRIPTION" => "Y",
                                            "SET_LAST_MODIFIED" => "N",
                                            "INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
                                            "ADD_SECTIONS_CHAIN" => "Y",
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
                        </div>
                    </div>
                </section>
                <!-- Секция: о нас -->
                <section class="home__about">
                    <div class="home__container">
                        <?php
                        $APPLICATION->IncludeComponent(
                                "bitrix:news.list",
                                "about_company",
                                [
                                        "IBLOCK_ID" => "84",
                                        "NEWS_COUNT" => "7",
                                        "SORT_BY1" => "SORT",
                                        "SORT_ORDER1" => "ASC",
                                        "CACHE_TYPE" => "Y",
                                        "CACHE_TIME" => "360000",
                                        "COMPONENT_TEMPLATE" => "about_company",
                                        "IBLOCK_TYPE" => "news",
                                        "SORT_BY2" => "ACTIVE_FROM",
                                        "SORT_ORDER2" => "DESC",
                                        "FILTER_NAME" => "",
                                        "FIELD_CODE" => [
                                                0 => "",
                                                1 => "",
                                        ],
                                        "PROPERTY_CODE" => [
                                                0 => "TEXT",
                                                1 => "",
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
                                        "SET_TITLE" => "Y",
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
                                        "DISPLAY_BOTTOM_PAGER" => "N",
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
                    </div>
                </section>

                <!-- Секция: университеты -->
                <section class="home__universities">
                    <div class="home__container">
                        <?php require $_SERVER['DOCUMENT_ROOT'] . '/include/home/faculties-and-institutes.php'; ?>
                        <div class="home__universities-desktop">
                        <?php $APPLICATION->IncludeComponent("sprint.editor:blocks", "slider", [
                                'IBLOCK_TYPE' => 'main',
                                'IBLOCK_CODE' => 'include_areas',
                                'ELEMENT_CODE' => 'slayder-na-glavnoy',
                                'PROPERTY_CODE' => 'EDITOR',
                                'SHOW_AREAS' => 'Y',
                        ]); ?>


                        <?php
                        $APPLICATION->IncludeComponent(
                                "bitrix:news.list",
                                "universes",
                                [
                                        "IBLOCK_ID" => "91",
                                        "NEWS_COUNT" => "6",
                                        "SORT_BY1" => "SORT",
                                        "SORT_ORDER1" => "ASC",
                                        "CACHE_TYPE" => "Y",
                                        "CACHE_TIME" => "360000",
                                        "COMPONENT_TEMPLATE" => "universes",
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
                                                0 => "",
                                                1 => "TEXT",
                                                2 => "",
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
                                        "DISPLAY_BOTTOM_PAGER" => "N",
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
                        </div>
                    </div>
                </section>

                <section class="home__services">
                    <div class="home__container">
                        <?php

                        if (\Bitrix\Main\Loader::includeModule('iblock')) {
                            $servicesIblockId = 79;
                            $showOnHome = CIBlockProperty::GetPropertyEnum('VIEW_ON_MAIN', [], [
                                'IBLOCK_ID' => $servicesIblockId,
                                'XML_ID' => 'Y',
                            ])->Fetch();
                            $homeOrder = CIBlockProperty::GetList([], [
                                'IBLOCK_ID' => $servicesIblockId,
                                'CODE' => 'HOME_CARD_SORT',
                            ])->Fetch();
                            $GLOBALS['homePopularServicesFilter'] = $showOnHome
                                ? ['=PROPERTY_VIEW_ON_MAIN' => (int)$showOnHome['ID']]
                                : ['=ID' => -1];

                            UcpServiceForm::addAssets();
                            $APPLICATION->IncludeComponent('bitrix:news.list', 'home_services', [
                                'IBLOCK_ID' => $servicesIblockId,
                                'IBLOCK_TYPE' => 'services',
                                'NEWS_COUNT' => '10',
                                'SORT_BY1' => $homeOrder ? 'PROPERTY_HOME_CARD_SORT' : 'SORT',
                                'SORT_ORDER1' => $homeOrder ? 'ASC,NULLS' : 'ASC',
                                'SORT_BY2' => 'ID',
                                'SORT_ORDER2' => 'ASC',
                                'FILTER_NAME' => 'homePopularServicesFilter',
                                'FIELD_CODE' => ['DETAIL_PICTURE', 'DETAIL_TEXT'],
                                'PROPERTY_CODE' => ['CONTENT', 'TAGS', 'REQUEST', 'FORM_BUTTON'],
                                'TEMPLATE_REVISION' => '3',
                                'CHECK_DATES' => 'Y',
                                'CACHE_TYPE' => 'A',
                                'CACHE_TIME' => '3600',
                                'CACHE_FILTER' => 'Y',
                                'CACHE_GROUPS' => 'Y',
                                'DISPLAY_TOP_PAGER' => 'N',
                                'DISPLAY_BOTTOM_PAGER' => 'N',
                                'SET_TITLE' => 'N',
                                'SET_BROWSER_TITLE' => 'N',
                                'SET_META_KEYWORDS' => 'N',
                                'SET_META_DESCRIPTION' => 'N',
                                'INCLUDE_IBLOCK_INTO_CHAIN' => 'N',
                                'ADD_SECTIONS_CHAIN' => 'N',
                            ], false);
                        }
                        ?>
                    </div>
                </section>

                <!-- Секция: новости -->
                <section class="home__news">
                    <div class="home__container">
                        <?php
                        $APPLICATION->IncludeComponent(
                                "bitrix:news.list",
                                "projects",
                                [
                                        "IBLOCK_ID" => "83",
                                        "NEWS_COUNT" => "10",
                                        "SORT_BY1" => "SORT",
                                        "SORT_ORDER1" => "ASC",
                                        "CACHE_TYPE" => "A",
                                        "CACHE_TIME" => "3600",
                                        "COMPONENT_TEMPLATE" => "projects",
                                        "TEMPLATE_REVISION" => "2",
                                        "IBLOCK_TYPE" => "projects",
                                        "SORT_BY2" => "SORT",
                                        "SORT_ORDER2" => "ASC",
                                        "FILTER_NAME" => "",
                                        "FIELD_CODE" => [
                                                0 => "",
                                                1 => "",
                                        ],
                                        "PROPERTY_CODE" => [
                                                0 => "TEXT",
                                                1 => "",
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
                                        "SET_TITLE" => "Y",
                                        "SET_BROWSER_TITLE" => "Y",
                                        "SET_META_KEYWORDS" => "Y",
                                        "SET_META_DESCRIPTION" => "Y",
                                        "SET_LAST_MODIFIED" => "N",
                                        "INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
                                        "ADD_SECTIONS_CHAIN" => "Y",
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
                        <div class="news__recent-content">
                            <a href="/news/?is-project=126" class="button-all">
                                <span>Все проекты</span>
                                <?= ucpSiteIcon('lucide:chevron-right', '24', '24') ?>
                            </a>
                            <ul class="news__recent">
                                <?php
                                global $mainNewsFilter4;

                                $mainNewsFilter4 = [
                                        '=PROPERTY_IS_PROJECT' => 126,
                                ];

                                $APPLICATION->IncludeComponent(
                                        "bitrix:news.list",
                                        "news_line",
                                        [
                                                "IBLOCK_ID" => "2",
                                                "NEWS_COUNT" => "5",
                                                "SORT_BY1" => "ACTIVE_FROM",
                                                "SORT_ORDER1" => "DESC",
                                                "CACHE_TYPE" => "Y",
                                                "CACHE_TIME" => "3600",
                                                "COMPONENT_TEMPLATE" => "news_line",
                                                "TEMPLATE_REVISION" => "2",
                                                "IBLOCK_TYPE" => "news",
                                                "SORT_BY2" => "SORT",
                                                "SORT_ORDER2" => "ASC",
                                                "FILTER_NAME" => "mainNewsFilter4",
                                                "FIELD_CODE" => [
                                                        0 => "",
                                                        1 => "",
                                                ],
                                                "PROPERTY_CODE" => [
                                                        0 => "CATEGORY",
                                                ],
                                                "CHECK_DATES" => "Y",
                                                "DETAIL_URL" => "",
                                                "AJAX_MODE" => "N",
                                                "AJAX_OPTION_JUMP" => "N",
                                                "AJAX_OPTION_STYLE" => "Y",
                                                "AJAX_OPTION_HISTORY" => "N",
                                                "AJAX_OPTION_ADDITIONAL" => "",
                                                "CACHE_FILTER" => "Y",
                                                "CACHE_GROUPS" => "Y",
                                                "PREVIEW_TRUNCATE_LEN" => "",
                                                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                                                "SET_TITLE" => "N",
                                                "SET_BROWSER_TITLE" => "N",
                                                "SET_META_KEYWORDS" => "N",
                                                "SET_META_DESCRIPTION" => "N",
                                                "SET_LAST_MODIFIED" => "N",
                                                "INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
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
                                        false,
                                        [
                                                "HIDE_ICONS" => "Y"
                                        ]
                                );
                                ?>
                            </ul>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</main>
<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
?>
