<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("abiturientu", "абитуриенту");
$APPLICATION->SetTitle("Абитуриенту");
?><?$APPLICATION->IncludeComponent(
	"sprint.editor:blocks",
	"constructor",
	Array(
		"ELEMENT_CODE" => "1-priemnaya-kampaniya",
		"IBLOCK_CODE" => "static_pages",
		"IBLOCK_TYPE" => "static_pages",
		"PROPERTY_CODE" => "EDITOR",
		"SHOW_AREAS" => "Y"
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>