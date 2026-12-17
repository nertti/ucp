<?php
require_once __DIR__ . '/include/ServiceFormProperty.php';
require_once __DIR__ . '/include/SearchPageContent.php';
require_once __DIR__ . '/include/ContentTypography.php';

$eventManager = \Bitrix\Main\EventManager::getInstance();

$eventManager->addEventHandlerCompatible('iblock', 'OnIBlockPropertyBuildList', [UcpServiceFormProperty::class, 'description']);
$eventManager->addEventHandlerCompatible('search', 'OnSearchGetFileContent', [UcpSearchPageContent::class, 'index']);
$eventManager->addEventHandlerCompatible('main', 'OnProlog', [UcpContentTypography::class, 'loadEditorScript']);
$eventManager->addEventHandlerCompatible('main', 'OnProlog', static function (): void {
    global $APPLICATION;

    if (
        (defined('ADMIN_SECTION') && ADMIN_SECTION === true)
        || (defined('BX_PUBLIC_MODE') && BX_PUBLIC_MODE === 1)
        || $APPLICATION->GetShowIncludeAreas()
    ) {
        $APPLICATION->SetAdditionalCSS('/local/php_interface/css/editor-hints.css');
    }
});
$eventManager->addEventHandlerCompatible('iblock', 'OnBeforeIBlockElementAdd', [UcpContentTypography::class, 'normalizeElementText']);
$eventManager->addEventHandlerCompatible('iblock', 'OnBeforeIBlockElementUpdate', [UcpContentTypography::class, 'normalizeElementText']);

$eventManager->addEventHandler('iblock',
    'OnAfterIBlockElementAdd',
    'onAfterIBlockElementAddHandler');
