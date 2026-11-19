<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

/**
 * @global CMain $APPLICATION
 */

$APPLICATION->SetTitle("Обучающие курсы по программе «МОНТАЖ, НАЛАДКА И ТЕХНИЧЕСКОЕ ОБСЛУЖИВАНИЕ СИСТЕМ АВТОМАТИЧЕСКОЙ ПОЖАРНОЙ СИГНАЛИЗАЦИИ, СИСТЕМ АВТОМАТИЧЕСКОГО ПОЖАРОТУШЕНИЯ, СИСТЕМ ПРОТИВОДЫМНОЙ ЗАЩИТЫ, СИСТЕМ ПЕРЕДАЧИ ИЗВЕЩЕНИЙ, СИСТЕМ ОПОВЕЩЕНИЯ О ПОЖАРЕ И УПРАВЛЕНИЯ");
?><? $APPLICATION->IncludeComponent("sprint.editor:blocks", "constructor", [
    'IBLOCK_TYPE' => 'static_pages',
    'IBLOCK_CODE' => 'static_pages',
    'ELEMENT_CODE' => '5-3-1obuchayushchie-kursy-po-programme-montazh-naladka-i-tekhnicheskoe-obsluzhivanie-sistem-avtomati',
    'PROPERTY_CODE' => 'EDITOR',
    'SHOW_AREAS' => 'Y',
]); ?>
