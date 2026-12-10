<?php
require_once __DIR__ . '/include/ServiceFormProperty.php';

$eventManager = \Bitrix\Main\EventManager::getInstance();

$eventManager->addEventHandlerCompatible('iblock', 'OnIBlockPropertyBuildList', [UcpServiceFormProperty::class, 'description']);

$eventManager->addEventHandler('iblock',
    'OnAfterIBlockElementAdd',
    'onAfterIBlockElementAddHandler');
