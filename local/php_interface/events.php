<?php
require_once __DIR__ . '/include/ServiceFormProperty.php';
require_once __DIR__ . '/include/SearchPageContent.php';
require_once __DIR__ . '/include/ContentTypography.php';

$eventManager = \Bitrix\Main\EventManager::getInstance();

$eventManager->addEventHandlerCompatible('iblock', 'OnIBlockPropertyBuildList', [UcpServiceFormProperty::class, 'description']);
$eventManager->addEventHandlerCompatible('search', 'OnSearchGetFileContent', [UcpSearchPageContent::class, 'index']);
$eventManager->addEventHandlerCompatible('main', 'OnProlog', [UcpContentTypography::class, 'loadEditorScript']);
$eventManager->addEventHandlerCompatible('iblock', 'OnBeforeIBlockElementAdd', [UcpContentTypography::class, 'normalizeElementText']);
$eventManager->addEventHandlerCompatible('iblock', 'OnBeforeIBlockElementUpdate', [UcpContentTypography::class, 'normalizeElementText']);

$eventManager->addEventHandler('iblock',
    'OnAfterIBlockElementAdd',
    'onAfterIBlockElementAddHandler');
