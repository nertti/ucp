<?php

use Bitrix\Main\Application;
use Bitrix\Main\Data\Cache;
use Bitrix\Main\Loader;

final class UcpNewsCache
{
    public const LIST_TTL = 300;
    private const FILTER_OPTIONS_TTL = 300;
    private const DIRECTORY_TTL = 300;

    public static function tags(): array
    {
        return self::directory('TagsNews', 'UF_NAME', ['UF_NAME' => 'ASC']);
    }

    public static function projects(): array
    {
        return self::directory('projects', 'UF_NAME');
    }

    public static function icons(): array
    {
        return self::directory('IconsNews', 'UF_ICON');
    }

    // Fixed dictionaries only. Never create cache entries from arbitrary query strings.
    private static function directory(string $name, string $field, array $order = []): array
    {
        static $loaded = [];
        if (isset($loaded[$name])) {
            return $loaded[$name];
        }

        $cache = Cache::createInstance();
        $cache->noOutput();
        if (!$cache->startDataCache(self::DIRECTORY_TTL, $name, '/ucp/news/directories/' . SITE_ID)) {
            return $loaded[$name] = $cache->getVars();
        }

        try {
            if (!Loader::includeModule('highloadblock')) {
                $cache->abortDataCache();
                return $loaded[$name] = [];
            }
            $rows = getHLData($name, [], ['UF_XML_ID', $field], $order);
            $values = array_column($rows, $field, 'UF_XML_ID');
        } catch (\Throwable $error) {
            $cache->abortDataCache();
            throw $error;
        }
        $cache->endDataCache($values);
        return $loaded[$name] = $values;
    }

    public static function filterOptions(int $iblockId): array
    {
        global $USER;

        if (!Loader::includeModule('iblock')) {
            return ['category' => [], 'section' => []];
        }

        // The section query respects the visitor's permissions.
        if ($USER->IsAuthorized()) {
            return self::loadFilterOptions($iblockId);
        }

        $cachePath = '/ucp/news/filter-options/' . SITE_ID . '/' . $iblockId;
        $cache = Cache::createInstance();
        $cache->noOutput();
        if (!$cache->startDataCache(self::FILTER_OPTIONS_TTL, 'v1', $cachePath)) {
            return $cache->getVars();
        }

        $taggedCache = defined('BX_COMP_MANAGED_CACHE') ? Application::getInstance()->getTaggedCache() : null;
        $taggedCache?->startTagCache($cachePath);
        try {
            $options = self::loadFilterOptions($iblockId);
            $taggedCache?->registerTag('iblock_id_' . $iblockId);
        } catch (\Throwable $error) {
            $taggedCache?->abortTagCache();
            $cache->abortDataCache();
            throw $error;
        }
        $taggedCache?->endTagCache();
        $cache->endDataCache($options);

        return $options;
    }

    public static function canCacheList(int $iblockId, array $state, array $request, ?array $filterOptions = null): bool
    {
        global $USER, $NavNum;

        if ($USER->IsAuthorized()) {
            return false;
        }

        $pageKey = 'PAGEN_' . ((int)$NavNum + 1);
        if (array_diff_key($request, $state + [$pageKey => true])) {
            return false;
        }

        $active = array_filter($state, static fn($value) => $value !== '' && $value !== []);
        if ($active) {
            $field = array_key_first($active);
            if (count($active) !== 1 || !is_array($active[$field]) || count($active[$field]) !== 1) {
                return false;
            }
            $options = match ($field) {
                'category', 'section' => ($filterOptions ?? self::filterOptions($iblockId))[$field],
                'tag' => self::tags(),
                'project' => self::projects(),
                default => [],
            };
            if (!isset($options[$active[$field][0]])) {
                return false;
            }
        }

        // Bitrix can restore a different page number from the visitor's session.
        $navigation = CDBResult::GetNavParams(['bShowAll' => false]);
        return $navigation['PAGEN'] === 1;
    }

    private static function loadFilterOptions(int $iblockId): array
    {
        $categories = [];
        $property = CIBlockProperty::GetList([], ['IBLOCK_ID' => $iblockId, 'CODE' => 'CATEGORY'])->Fetch();
        if ($property) {
            $categoryRows = CIBlockPropertyEnum::GetList(['SORT' => 'ASC'], ['PROPERTY_ID' => $property['ID']]);
            while ($category = $categoryRows->GetNext()) {
                $categories[$category['ID']] = $category;
            }
        }

        $sections = [];
        $sectionRows = CIBlockSection::GetList(
            ['SORT' => 'ASC', 'NAME' => 'ASC'],
            ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y', 'DEPTH_LEVEL' => 1],
            false,
            ['ID', 'NAME']
        );
        while ($section = $sectionRows->GetNext()) {
            $sections[$section['ID']] = $section;
        }

        return ['category' => $categories, 'section' => $sections];
    }
}
