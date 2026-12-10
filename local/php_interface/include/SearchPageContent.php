<?php

use Bitrix\Main\Loader;
use Sprint\Editor\PackBuilder;

final class UcpSearchPageContent
{
    public static function index(string $file): array|false
    {
        if (!str_ends_with($file, '.php')) {
            return false;
        }
        $source = file_get_contents($file);
        if ($source === false || !str_contains($source, 'sprint.editor:blocks')) {
            return false;
        }
        preg_match_all('~[\'"]sprint\.editor:blocks[\'"]\s*,\s*[\'"]constructor[\'"]\s*,\s*(?:\[|array\s*\()(.*?)(?:\]|\))\s*[,)]~s', $source, $components);
        if (!$components[1]) {
            return false;
        }

        require_once $_SERVER['DOCUMENT_ROOT'] . '/include/search/text.php';
        $paragraphs = [];
        foreach ($components[1] as $component) {
            preg_match_all('~[\'"]([A-Z_]+)[\'"]\s*=>\s*[\'"]([\w-]+)[\'"]~u', $component, $pairs, PREG_SET_ORDER);
            $params = array_column($pairs, 2, 1);
            array_push($paragraphs, ...UcpSearchText::editorParagraphs(self::loadEditorContent($params)));
        }
        if (!$paragraphs) {
            return false;
        }
        $page = ParseFileContent($source);
        $page['CONTENT'] .= ' ' . htmlspecialcharsbx(implode(' ', $paragraphs));
        return $page;
    }

    private static function loadEditorContent(array $params): string
    {
        if (!empty($params['PACK_ID']) && Loader::includeModule('sprint.editor')) {
            return (string)PackBuilder::getPackJson($params['PACK_ID']);
        }
        if (empty($params['IBLOCK_TYPE']) || empty($params['IBLOCK_CODE']) || empty($params['ELEMENT_CODE']) ||
            empty($params['PROPERTY_CODE']) || !Loader::includeModule('iblock')) {
            return '';
        }
        static $iblocks = [];
        $key = $params['IBLOCK_TYPE'] . '/' . $params['IBLOCK_CODE'];
        $iblocks[$key] ??= (int)(CIBlock::GetList([], [
            '=TYPE' => $params['IBLOCK_TYPE'], '=CODE' => $params['IBLOCK_CODE'], 'ACTIVE' => 'Y',
        ])->Fetch()['ID'] ?? 0);
        if (!$iblocks[$key]) {
            return '';
        }

        $property = 'PROPERTY_' . strtoupper($params['PROPERTY_CODE']);
        $element = CIBlockElement::GetList(['SORT' => 'ASC'], [
            'IBLOCK_ID' => $iblocks[$key], '=CODE' => $params['ELEMENT_CODE'], 'ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y',
        ], false, ['nTopCount' => 1], ['ID', 'IBLOCK_ID', $property])->Fetch();
        return (string)($element[$property . '_VALUE'] ?? '');
    }
}
