<?php

require_once __DIR__ . '/../include/news/request.php';
UcpNewsRequest::check(array_replace($_GET, $_POST));

define('STOP_STATISTICS', true);
define('NO_KEEP_STATISTIC', 'Y');
define('NO_AGENT_STATISTIC', 'Y');
define('DisableEventsCheck', true);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

use Bitrix\Main\Loader;

if (!Loader::includeModule('iblock')) {
    die();
}

$filterName = 'arrFilter';

require_once $_SERVER['DOCUMENT_ROOT'] . '/include/news/search.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/include/news/cache.php';
$newsRequest = array_replace($_GET, $_POST);
$newsState = UcpNewsSearch::state($newsRequest);
$GLOBALS[$filterName] = UcpNewsSearch::filter(UcpNewsSearch::IBLOCK_ID, $newsState);
$cacheList = UcpNewsCache::canCacheList(UcpNewsSearch::IBLOCK_ID, $newsState, $newsRequest);
?>
<?php $APPLICATION->IncludeComponent(
        "bitrix:news.list",
        "ajax_news",
        array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "AJAX_MODE" => "N",
                "AJAX_OPTION_ADDITIONAL" => "",
                "AJAX_OPTION_HISTORY" => "N",
                "AJAX_OPTION_JUMP" => "N",
                "AJAX_OPTION_STYLE" => "Y",
                "CACHE_FILTER" => $cacheList ? "Y" : "N",
                "CACHE_GROUPS" => "Y",
                "CACHE_TIME" => UcpNewsCache::LIST_TTL,
                "CACHE_TYPE" => $cacheList ? "Y" : "N",
                "CHECK_DATES" => "Y",
                "DETAIL_URL" => "",
                "DISPLAY_BOTTOM_PAGER" => "Y",
                "DISPLAY_DATE" => "Y",
                "DISPLAY_NAME" => "Y",
                "DISPLAY_PICTURE" => "Y",
                "DISPLAY_PREVIEW_TEXT" => "Y",
                "DISPLAY_TOP_PAGER" => "N",
                "FIELD_CODE" => array("", ""),
                "FILTER_NAME" => $filterName,
                "NEWS_FILTER_STATE" => $newsState,
                "HIDE_LINK_WHEN_NO_DETAIL" => "N",
                "IBLOCK_ID" => "2",
                "IBLOCK_TYPE" => "news",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "INCLUDE_SUBSECTIONS" => "Y",
                "MESSAGE_404" => "",
                "NEWS_COUNT" => "21",
                "PAGER_DESC_NUMBERING" => "N",
                "PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
                "PAGER_SHOW_ALL" => "N",
                "PAGER_SHOW_ALWAYS" => "N",
                "PAGER_TEMPLATE" => "pagination",
                "PAGER_TITLE" => "Новости",
                "PARENT_SECTION" => "",
                "PARENT_SECTION_CODE" => "",
                "PREVIEW_TRUNCATE_LEN" => "",
                "PROPERTY_CODE" => array("VIEW_ON_MAIN", "CATEGORY", "PROJECTS", "TAGS", "CONTENT", "ICON", "IS_PROJECT"),
                "SET_BROWSER_TITLE" => "N",
                "SET_LAST_MODIFIED" => "N",
                "SET_META_DESCRIPTION" => "N",
                "SET_META_KEYWORDS" => "N",
                "SET_STATUS_404" => "N",
                "SET_TITLE" => "N",
                "SHOW_404" => "N",
                "SORT_BY1" => "ACTIVE_FROM",
                "SORT_BY2" => "SORT",
                "SORT_ORDER1" => "DESC",
                "SORT_ORDER2" => "ASC",
                "STRICT_SECTION_CHECK" => "N",
                "PAGER_BASE_LINK_ENABLE" => "Y",
                "PAGER_BASE_LINK" => UcpNewsSearch::url($newsState),
        ),
); ?>
