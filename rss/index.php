<?php

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

// Interpret publication dates from the news infoblock in Minsk local time.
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
        'RSS_TTL' => '60',
        'YANDEX' => 'Y',
        'SORT_BY1' => 'ACTIVE_FROM',
        'SORT_ORDER1' => 'DESC',
        'SORT_BY2' => 'SORT',
        'SORT_ORDER2' => 'ASC',
        'CACHE_TYPE' => 'Y',
        'CACHE_TIME' => '3600',
        'CACHE_GROUPS' => 'Y',
    ],
    false
);
