<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

/**
 * @global CMain $APPLICATION
 */

$APPLICATION->SetTitle("Повышение квалификации для руководящих работников и специалистов, имеющих высшее или среднее специальное образование (ЗАОЧНАЯ (ДИСТАНЦИОННАЯ) ФОРМА ОБУЧЕНИЯ)");
?>
<? $APPLICATION->IncludeComponent("sprint.editor:blocks", "constructor", [
    'IBLOCK_TYPE' => 'static_pages',
    'IBLOCK_CODE' => 'static_pages',
    'ELEMENT_CODE' => '5-2-povyshenie-kvalifikatsii-dlya-rukovodyashchikh-rabotnikov-i-spetsialistov-imeyushchikh-vysshee-i',
    'PROPERTY_CODE' => 'EDITOR',
    'SHOW_AREAS' => 'Y',
]); ?>