<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

/**
 * @global CMain $APPLICATION
 */

$APPLICATION->SetTitle("Повышение квалификации");
?><?$APPLICATION->IncludeComponent(
	"sprint.editor:blocks",
	"constructor",
	Array(
		"ELEMENT_CODE" => "3-1-4-2-1-spravochnaya-informatsiya",
		"IBLOCK_CODE" => "static_pages",
		"IBLOCK_TYPE" => "static_pages",
		"PROPERTY_CODE" => "EDITOR",
		"SHOW_AREAS" => "Y"
	)
);?>