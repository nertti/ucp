<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

/**
 * @global CMain $APPLICATION
 */

$APPLICATION->SetTitle("Специальности");
?><?$APPLICATION->IncludeComponent(
"sprint.editor:blocks",
"constructor",
Array(
"ELEMENT_CODE" => "0-1-spetsialnosti",
"IBLOCK_CODE" => "static_pages",
"IBLOCK_TYPE" => "static_pages",
"PROPERTY_CODE" => "EDITOR",
"SHOW_AREAS" => "Y"
)
);?>