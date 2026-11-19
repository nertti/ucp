<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

/**
 * @global CMain $APPLICATION
 */

$APPLICATION->SetTitle("Обучающие курсы для лиц, имеющих профессионально-техническое и общее среднее образование (ЗАОЧНАЯ (ДИСТАНЦИОННАЯ) ФОРМА ОБУЧЕНИЯ)");
?><? $APPLICATION->IncludeComponent("sprint.editor:blocks", "constructor", [
    'IBLOCK_TYPE' => 'static_pages',
    'IBLOCK_CODE' => 'static_pages',
    'ELEMENT_CODE' => '5-3-obuchayushchie-kursy-dlya-lits-imeyushchikh-professionalno-tekhnicheskoe-i-obshchee-srednee-obra',
    'PROPERTY_CODE' => 'EDITOR',
    'SHOW_AREAS' => 'Y',
]); ?>
