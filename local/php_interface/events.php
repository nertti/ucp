<?php
require_once __DIR__ . '/include/ServiceFormProperty.php';
require_once __DIR__ . '/include/SearchPageContent.php';

$eventManager = \Bitrix\Main\EventManager::getInstance();

$eventManager->addEventHandlerCompatible('iblock', 'OnIBlockPropertyBuildList', [UcpServiceFormProperty::class, 'description']);
$eventManager->addEventHandlerCompatible('search', 'OnSearchGetFileContent', [UcpSearchPageContent::class, 'index']);

$eventManager->addEventHandler('iblock',
    'OnAfterIBlockElementAdd',
    'onAfterIBlockElementAddHandler');
