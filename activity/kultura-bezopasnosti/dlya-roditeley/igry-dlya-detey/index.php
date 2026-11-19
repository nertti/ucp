<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Формирование культуры безопасности жизнедеятельности");
?><?$APPLICATION->IncludeComponent(
	"sprint.editor:blocks",
	"constructor",
	Array(
		"ELEMENT_CODE" => "3-3-1-3-dlya-roditeley",
		"IBLOCK_CODE" => "static_pages",
		"IBLOCK_TYPE" => "static_pages",
		"PROPERTY_CODE" => "EDITOR",
		"SHOW_AREAS" => "Y"
	)
);?>








<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>