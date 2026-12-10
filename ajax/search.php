<?php

define('STOP_STATISTICS', true);
define('NO_KEEP_STATISTIC', 'Y');
define('NO_AGENT_STATISTIC', 'Y');
define('PUBLIC_AJAX_MODE', true);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/include/search/site.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: private, no-store');

$query = UcpSearchText::query($_GET['q'] ?? '');
$words = UcpSearchText::words($query);
$items = [];
if (mb_strlen($query, 'UTF-8') >= 2 && $words) {
    foreach (array_keys(UcpSiteSearch::CATEGORIES) as $category) {
        $count = 0;
        foreach (UcpSiteSearch::results($category, $words) as $item) {
            $items[] = $item;
            if (++$count === 2) {
                break;
            }
        }
    }
}
echo json_encode(['success' => true, 'items' => $items], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
