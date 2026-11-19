<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

/**
 * @global CMain $APPLICATION
 */

$APPLICATION->SetTitle("Библиотека");
?><?$APPLICATION->IncludeComponent(
	"sprint.editor:blocks",
	"constructor",
	Array(
		"ELEMENT_CODE" => "virtualnaya-spravochnaya-sluzhba-",
		"IBLOCK_CODE" => "static_pages",
		"IBLOCK_TYPE" => "static_pages",
		"PROPERTY_CODE" => "EDITOR",
		"SHOW_AREAS" => "Y"
	)
);?>