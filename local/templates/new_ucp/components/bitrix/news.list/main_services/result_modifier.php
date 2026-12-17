<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Iblock\Model\Section;

$arResult["PARENT_SECTIONS"] = [];

if (($arParams['HOME_CARDS_ONLY'] ?? 'N') === 'Y') {
    return;
}


// Создаем фабричную ORM-сущность именно для нашего инфоблока
$sectionEntity = Section::compileEntityByIblock($arParams["IBLOCK_ID"]);

$sectionsData = $sectionEntity::getList([
    'select' => [
        'ID',
        'NAME',
        'CODE',
        'IBLOCK_SECTION_ID',
        'UF_ICON_MAIN_1' // Теперь поле успешно выберется без ошибок
    ],
    'filter' => [
        '=ACTIVE' => 'Y',
        '=IBLOCK_SECTION_ID' => null // Выбираем только корневые разделы
    ],
    'order' => [
        'SORT' => 'ASC',
        'NAME' => 'ASC'
    ],
    'cache' => [
        'ttl' => 3600 // Кэширование на 1 час
    ]
]);

while ($section = $sectionsData->fetch()) {
    $arResult["PARENT_SECTIONS"][] = $section;
}
