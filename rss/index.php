<?php
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';
date_default_timezone_set('Europe/Minsk');
CHTTP::SetStatus('200 OK');

$APPLICATION->IncludeComponent(
    'bitrix:rss.out',
    'ucp_news',
    [
        'IBLOCK_TYPE' => 'news',
        'IBLOCK_ID' => '2',
        'NUM_NEWS' => '100',
        'NUM_DAYS' => '180',
        'RSS_TTL' => '15',
        'SORT_BY1' => 'ACTIVE_FROM',
        'SORT_ORDER1' => 'DESC',
        'SORT_BY2' => 'SORT',
        'SORT_ORDER2' => 'ASC',
        'CACHE_TYPE' => 'Y',
        'CACHE_TIME' => '900',
        'CACHE_GROUPS' => 'Y',
    ],
    false
);

