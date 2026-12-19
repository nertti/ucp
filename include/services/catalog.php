<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

require_once __DIR__ . '/form.php';
require_once __DIR__ . '/../search/text.php';

final class UcpServicesCatalog
{
    public const PAGE_SIZE = 24;
    private const CATALOG_TTL = 120;
    public const SORTS = [
        'popular' => 'По популярности',
        'name_asc' => 'По названию (А–Я)',
        'name_desc' => 'По названию (Я–А)',
        'new' => 'Сначала новые',
    ];

    public array $sections = [];
    public array $children = [];
    private array $services = [];
    private array $tags = [];

    public function __construct(int $iblockId, string $detailUrl)
    {
        global $USER;

        // Only share public source data. Apply filters, sorting and pagination per request.
        if (!$USER || $USER->IsAuthorized()) {
            $this->load($iblockId, $detailUrl);
            return;
        }

        $path = '/ucp/services/catalog/' . SITE_ID . '/' . $iblockId;
        $key = 'v2-' . LANGUAGE_ID . '-' . sha1($detailUrl);
        $cache = \Bitrix\Main\Data\Cache::createInstance();
        $cache->noOutput();
        if (!$cache->startDataCache(self::CATALOG_TTL, $key, $path)) {
            [$this->sections, $this->children, $this->services, $this->tags] = $cache->getVars();
            return;
        }

        $taggedCache = defined('BX_COMP_MANAGED_CACHE')
            ? \Bitrix\Main\Application::getInstance()->getTaggedCache()
            : null;
        $taggedCache?->startTagCache($path);
        try {
            $this->load($iblockId, $detailUrl);
            $taggedCache?->registerTag('iblock_id_' . $iblockId);
        } catch (\Throwable $error) {
            $taggedCache?->abortTagCache();
            $cache->abortDataCache();
            throw $error;
        }
        $taggedCache?->endTagCache();
        $cache->endDataCache([$this->sections, $this->children, $this->services, $this->tags]);
    }

    public static function defaultColor(string $code): string
    {
        $colors = [
            'obrazovatelnye-i-prosvetitelskie-uslugi' => '#123A9C',
            'prosvetitelskie-uslugi' => '#176F83',
            'nauka-i-innovatsionnaya-produktsiya' => '#245DB5',
            'ispytatelnaya-deyatelnost' => '#A83930',
            'molniya' => '#234BA9',
            'ekspertnaya-deyatelnost' => '#304A91',
            'organ-po-sertifikatsii-produktsii' => '#A87520',
            'metrologicheskoe-obespechenie-deyatelnosti' => '#42419B',
            'poligraficheskie-i-servisnye-uslugi' => '#267565',
            'zadat-vopros' => '#287BB8',
        ];
        return $colors[strtolower($code)] ?? '#234BA9';
    }

    private function load(int $iblockId, string $detailUrl): void
    {
        $categoryIcons = [
            'kursy' => 'tabler:book-2',
            'vysshee-obrazovanie' => 'teenyicons:school-outline',
            'perepodgotovka' => 'hugeicons:book-edit',
            'bpla' => 'tabler:drone',
            'zashchita-ot-chs-i-go' => 'tabler:shield-check',
            'malomernye-suda' => 'tabler:ship',
            'okhrana-truda' => 'lucide:hard-hat',
            'pozharnaya-avtomatika' => 'lucide:alarm-smoke',
            'pozharnaya-bezopasnost' => 'lucide:flame',
            'pravovaya-gramotnost' => 'tabler:scale',
            'promyshlennaya-bezopasnost' => 'tabler:building-factory-2',
            'rabota-na-vysote' => 'tabler:ladder',
            'rabota-s-avariyno-spasatelnym-oborudovaniem' => 'tabler:lifebuoy',
            'yadernaya-i-radiatsionnaya-bezopasnost' => 'tabler:radioactive',
        ];
        $rows = CIBlockSection::GetList(['LEFT_MARGIN' => 'ASC'], [
            'IBLOCK_ID' => $iblockId, 'GLOBAL_ACTIVE' => 'Y', 'CHECK_PERMISSIONS' => 'Y',
        ], false, [
            'ID', 'IBLOCK_SECTION_ID', 'NAME', 'CODE', 'UF_ICON', 'UF_ICON_MAIN_1',
            'UF_CATALOG_COLOR', 'UF_CATALOG_BACKGROUND', 'UF_CATALOG_SUB_LABEL',
            'UF_CATALOG_FORM_LABEL', 'UF_CATALOG_CITY_LABEL',
        ]);
        while ($row = $rows->Fetch()) {
            $id = (int)$row['ID'];
            $parent = (int)$row['IBLOCK_SECTION_ID'];
            if ($parent && !isset($this->sections[$parent])) {
                continue;
            }
            $path = $this->sections[$parent]['path'] ?? [];
            $path[] = $id;
            $color = trim((string)($row['UF_CATALOG_COLOR'] ?? ''));
            if (!preg_match('/^#[0-9a-f]{6}$/iD', $color)) {
                $color = $this->sections[$parent]['color'] ?? self::defaultColor((string)$row['CODE']);
            }
            $iconPath = $this->filePath($row['UF_ICON'] ?? 0);
            preg_match('/\bicon=["\']([a-z0-9-]+:[a-z0-9-]+)["\']/i', $row['UF_ICON_MAIN_1'] ?? '', $icon);
            $defaultIcon = $row['NAME'] === 'Подготовка к проверке знаний' ? 'tabler:clipboard-check' : ($categoryIcons[$row['CODE']] ?? '');
            $iconName = $icon[1] ?? ($iconPath === '' ? $defaultIcon : '');
            $tileIconName = match ([$row['CODE'], $iconName]) {
                ['obrazovatelnye-i-prosvetitelskie-uslugi', ''] => 'streamline-plump:graduation-cap',
                ['prosvetitelskie-uslugi', ''],
                ['prosvetitelskie-uslugi', 'streamline-plump:graduation-cap'] => 'akar-icons:book',
                ['metrologicheskoe-obespechenie-deyatelnosti', ''],
                ['metrologicheskoe-obespechenie-deyatelnosti', 'lucide:file-badge'] => 'reicon:gauge',
                default => $iconName,
            };
            $this->sections[$id] = [
                'id' => $id,
                'name' => $row['NAME'],
                'path' => $path,
                'color' => $color,
                'foreground' => self::foreground($color),
                'background' => $this->filePath($row['UF_CATALOG_BACKGROUND'] ?? 0),
                'icon' => $iconPath,
                'iconName' => $iconName,
                'tileIconName' => $tileIconName,
                'subLabel' => trim((string)($row['UF_CATALOG_SUB_LABEL'] ?? '')),
                'formLabel' => trim((string)($row['UF_CATALOG_FORM_LABEL'] ?? '')),
                'cityLabel' => trim((string)($row['UF_CATALOG_CITY_LABEL'] ?? '')),
            ];
            $this->children[$parent][] = $id;
        }

        if (function_exists('getHLData') && \Bitrix\Main\Loader::includeModule('highloadblock')) {
            foreach (getHLData('TagsServices', [], ['UF_XML_ID', 'UF_NAME']) as $row) {
                $this->tags[(string)$row['UF_XML_ID']] = $row['UF_NAME'];
            }
        }

        $elements = [];
        $rows = CIBlockElement::GetList([], [
            'IBLOCK_ID' => $iblockId, 'IBLOCK_LID' => SITE_ID, 'ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y',
            'CHECK_PERMISSIONS' => 'Y', 'MIN_PERMISSION' => 'R',
        ], false, false, [
            'ID', 'IBLOCK_ID', 'IBLOCK_SECTION_ID', 'NAME', 'CODE', 'TAGS', 'SORT', 'SHOW_COUNTER',
            'DATE_CREATE', 'PREVIEW_TEXT', 'DETAIL_TEXT', 'PREVIEW_PICTURE', 'DETAIL_PICTURE',
        ]);
        while ($row = $rows->Fetch()) {
            $elements[(int)$row['ID']] = $row + ['PROPERTIES' => []];
        }
        if (!$elements) {
            return;
        }
        $ids = array_keys($elements);
        $groups = CIBlockElement::GetElementGroups($ids, true, ['ID', 'IBLOCK_ELEMENT_ID']);
        $linked = [];
        while ($group = $groups->Fetch()) {
            $linked[(int)$group['IBLOCK_ELEMENT_ID']][] = (int)$group['ID'];
        }
        CIBlockElement::GetPropertyValuesArray($elements, $iblockId, ['ID' => $ids], [
            'CODE' => ['TAGS', 'TAG', 'INSTITUTE', 'CONTENT', 'VIEWS', 'CATALOG_FORM', 'CATALOG_CITY', 'CATALOG_KEYWORDS', 'REQUEST', 'FORM_BUTTON'],
        ], ['GET_RAW_DATA' => 'Y']);

        foreach ($elements as $id => $row) {
            $primary = (int)$row['IBLOCK_SECTION_ID'];
            $sectionIds = array_unique(array_merge([$primary], $linked[$id] ?? []));
            $paths = [];
            $sectionNames = [];
            foreach ($sectionIds as $sectionId) {
                if (isset($this->sections[$sectionId])) {
                    $path = $this->sections[$sectionId]['path'];
                    $paths[] = $path;
                    foreach ($path as $ancestor) {
                        $sectionNames[$ancestor] = $this->sections[$ancestor]['name'];
                    }
                }
            }
            $props = $row['PROPERTIES'];
            $tags = self::serviceTags((array)($props['TAGS']['VALUE'] ?? []), (string)$row['TAGS'], $this->tags);
            $this->tags += $tags;
            $form = $this->listValues($props['CATALOG_FORM'] ?? []);
            $city = $this->listValues($props['CATALOG_CITY'] ?? []);
            $preview = UcpSearchText::paragraphs($row['PREVIEW_TEXT']);
            $detail = UcpSearchText::paragraphs($row['DETAIL_TEXT']);
            $content = UcpSearchText::editorParagraphs($props['CONTENT']['VALUE'] ?? '');
            $descriptions = array_merge($preview, $detail, $content);
            $badge = (string)($props['TAG']['VALUE'] ?? '');
            $this->services[$id] = [
                'id' => $id, 'name' => $row['NAME'], 'paths' => $paths,
                'url' => $row['CODE'] !== '' ? CIBlock::ReplaceDetailUrl($detailUrl, $row, false, 'E') : '',
                'picture' => (int)($row['PREVIEW_PICTURE'] ?: $row['DETAIL_PICTURE']),
                'sort' => (int)$row['SORT'],
                'views' => max((int)($props['VIEWS']['VALUE'] ?? 0), (int)$row['SHOW_COUNTER']),
                'date' => (int)MakeTimeStamp($row['DATE_CREATE']),
                'description' => mb_strimwidth(implode(' ', $preview ?: ($detail ?: $content)), 0, 170, '…', 'UTF-8'),
                'descriptions' => $descriptions,
                'formButton' => UcpServiceForm::buttonLabel($props),
                'badge' => $badge, 'tags' => $tags, 'form' => $form, 'city' => $city,
                'institute' => (string)($props['INSTITUTE']['VALUE_ENUM_ID'] ?? ''),
                'search' => UcpSearchText::normalize(implode(' ', [
                    $row['NAME'], implode(' ', $descriptions), $badge,
                    implode(' ', (array)($props['CATALOG_KEYWORDS']['VALUE'] ?? [])), implode(' ', $tags),
                    implode(' ', $form), implode(' ', $city), implode(' ', $sectionNames),
                ])),
            ];
        }
    }

    public function searchDescriptions(array $words, bool $withCards = false): Generator
    {
        foreach ($this->services as $item) {
            if ($item['url'] !== '' && UcpSearchText::matches(UcpSearchText::normalize($item['name'] . ' ' . implode(' ', $item['descriptions'])), $words)) {
                $result = [
                    'name' => $item['name'], 'url' => $item['url'],
                    'excerpt' => UcpSearchText::excerpt($item['descriptions'], $words),
                ];
                if ($withCards) {
                    $result['card'] = $this->withCardAppearance($item) + ['excerpt' => $result['excerpt']];
                }
                yield $result;
            }
        }
    }

    public function cardsById(array $ids, array $sectionIds = []): array
    {
        $cards = [];
        foreach ($ids as $id) {
            if (isset($this->services[$id])) {
                $cards[$id] = $this->withCardAppearance($this->services[$id], $sectionIds);
            }
        }

        return $cards;
    }

    public function view(array $query): array
    {
        $requestedSection = $query['section'] ?? '';
        $requestedId = (int)filter_var(is_array($requestedSection) ? reset($requestedSection) : $requestedSection, FILTER_VALIDATE_INT);
        $path = $this->sections[$requestedId]['path'] ?? [];
        $selectedChildren = [];
        if ($path && is_string($query['categories'] ?? null)) {
            $ids = explode(',', $query['categories']);
            $selectedChildren = array_values(array_intersect($this->children[$requestedId] ?? [], $ids));
            if (count($selectedChildren) === 1) {
                $requestedId = $selectedChildren[0];
                $path[] = $requestedId;
            }
        }
        $multipleSections = count($selectedChildren) > 1;
        // Keep a cleared section unchecked even when it is the only child.
        $stopAtSection = $path && !$selectedChildren && self::queryValue($query, 'section_stop') === '1';
        $root = $this->sections[$path[0] ?? 0] ?? [];
        $candidates = $this->services;
        $levels = [];
        $parent = 0;
        $depth = 0;
        $sectionPending = false;

        do {
            $label = match ($depth) {
                0 => 'Направление',
                1 => 'Категория',
                default => ($this->sections[$parent]['subLabel'] ?? '') ?: (($root['subLabel'] ?? '') ?: 'Подкатегория / программа'),
            };
            $options = $depth === 0 || $parent ? $this->sectionOptions($candidates, $parent, $depth) : [];
            $selected = $path[$depth] ?? 0;
            $selectingMultiple = $multipleSections && $parent === $requestedId;
            $automatic = $depth > 0 && !$selectingMultiple && !($stopAtSection && $parent === $requestedId)
                && count($options) === 1 && $this->covers($candidates, $options);
            if (!$selected && $automatic) {
                $selected = array_key_first($options);
                $path[] = $selected;
            }
            $selectedIds = $selectingMultiple ? $selectedChildren : ($selected ? [$selected] : []);
            $levels[] = compact('label', 'options', 'selected', 'selectedIds', 'automatic', 'parent');
            $sectionPending = $sectionPending || ($options && !$selectedIds);
            if ($selectingMultiple) {
                $selectedSet = array_fill_keys($selectedIds, true);
                $candidates = array_filter($candidates, static function (array $service) use ($depth, $selectedSet): bool {
                    foreach ($service['paths'] as $servicePath) {
                        if (isset($selectedSet[$servicePath[$depth] ?? 0])) {
                            return true;
                        }
                    }
                    return false;
                });
            } elseif ($selected) {
                $candidates = $this->inSection($candidates, $selected);
            }
            $parent = $selected;
            ++$depth;
        } while ($depth < 3 || ($parent && (($multipleSections && $parent === $requestedId)
            || $this->sectionOptions($candidates, $parent, $depth))));

        $queryState = [];
        $selectedSections = $path;
        if ($path) {
            $queryState['section'] = (string)$path[array_key_last($path)];
            if ($multipleSections) {
                $queryState['categories'] = implode(',', $selectedChildren);
                array_push($selectedSections, ...$selectedChildren);
            } elseif ($stopAtSection) {
                $queryState['section_stop'] = '1';
            }
        }
        foreach (['form' => 'Форма обучения', 'city' => 'Город'] as $key => $defaultLabel) {
            $label = ($root[$key . 'Label'] ?? '') ?: $defaultLabel;
            $options = [];
            if ($path && !$sectionPending) {
                foreach ($candidates as $service) {
                    $options += $service[$key];
                }
                uasort($options, [self::class, 'compareNames']);
            }
            $value = self::queryValue($query, $key);
            $selected = isset($options[$value]) ? $value : '';
            $automatic = count($options) === 1 && $this->covers($candidates, $options, $key);
            if ($selected === '' && $automatic) {
                $selected = (string)array_key_first($options);
            }
            $levels[] = compact('label', 'options', 'selected', 'automatic', 'key');
            if ($selected !== '') {
                $queryState[$key] = $selected;
                $candidates = array_filter($candidates, static fn(array $service): bool => isset($service[$key][$selected]));
            }
            $sectionPending = $sectionPending || ($options && $selected === '');
        }

        $search = UcpSearchText::query($query['search'] ?? '');
        $tag = self::queryValue($query, 'tag');
        $institute = self::queryValue($query, 'institute');
        $sort = self::queryValue($query, 'sort');
        $sort = isset(self::SORTS[$sort]) ? $sort : 'popular';
        foreach (compact('search', 'tag', 'institute', 'sort') as $key => $value) {
            if ($value !== '' && ($key !== 'sort' || $value !== 'popular')) {
                $queryState[$key] = $value;
            }
        }
        $words = UcpSearchText::words($search);
        $matches = array_filter($candidates, static function (array $service) use ($search, $words, $tag, $institute): bool {
            if (($tag !== '' && !isset($service['tags'][$tag])) || ($institute !== '' && $institute !== $service['institute'])) {
                return false;
            }
            return ($search === '' || $words) && UcpSearchText::matches($service['search'], $words);
        });
        usort($matches, static function (array $a, array $b) use ($sort): int {
            $order = match ($sort) {
                'name_asc' => self::compareNames($a['name'], $b['name']),
                'name_desc' => self::compareNames($b['name'], $a['name']),
                'new' => $b['date'] <=> $a['date'],
                default => ($b['views'] <=> $a['views']) ?: ($a['sort'] <=> $b['sort']),
            };
            return $order ?: ($a['id'] <=> $b['id']);
        });
        $count = count($matches);
        $pageCount = max(1, (int)ceil($count / self::PAGE_SIZE));
        $page = min($pageCount, self::requestedPage($query));
        if ($page > 1) {
            $queryState['page'] = (string)$page;
        }
        $items = array_slice($matches, ($page - 1) * self::PAGE_SIZE, self::PAGE_SIZE);
        $cardSections = $multipleSections ? $selectedChildren : array_slice($path, -1);
        foreach ($items as &$item) {
            $item = $this->withCardAppearance($item, $cardSections);
            if ($words) {
                $item['description'] = UcpSearchText::excerpt($item['descriptions'], $words, 170);
            }
        }
        unset($item);
        $tagName = $this->tags[$tag] ?? $tag;

        return compact('path', 'selectedSections', 'levels', 'items', 'count', 'page', 'pageCount', 'queryState', 'search', 'words', 'tag', 'tagName', 'institute', 'sort');
    }

    private function withCardAppearance(array $item, array $sectionIds = []): array
    {
        // The primary section comes first. A filter can select another branch of the same service.
        $path = $item['paths'][0] ?? [];
        if ($sectionIds) {
            foreach ($item['paths'] as $candidate) {
                if (array_intersect($candidate, $sectionIds)) {
                    $path = $candidate;
                    break;
                }
            }
        }
        $root = $this->sections[$path[0] ?? 0] ?? [];
        $section = $this->sections[end($path)] ?? [];
        return $item + [
            'icon' => $root['icon'] ?? '',
            'iconName' => $root['iconName'] ?? '',
            'color' => $section['color'] ?? self::defaultColor(''),
            'foreground' => $section['foreground'] ?? '#ffffff',
        ];
    }

    public static function serviceTags(array $ids, string $text, array $names): array
    {
        $tags = [];
        foreach ($ids as $id) {
            if ($id !== '' && $id !== false) {
                $tags[(string)$id] = $names[(string)$id] ?? (string)$id;
            }
        }
        foreach (preg_split('/\s*,\s*/u', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $tag) {
            if (!in_array($tag, $tags, true)) {
                $tags['text:' . $tag] = $tag;
            }
        }
        return $tags;
    }

    public static function sectionUrl(array $query, int $section, bool $deselect = false): string
    {
        $changes = [
            'section' => $section ?: '',
            'section_stop' => $deselect && $section ? '1' : '',
            'categories' => '',
            'page' => '',
        ];
        if ($deselect) {
            $changes += ['form' => '', 'city' => ''];
        }
        return self::url($query, $changes);
    }

    public function toggleSectionUrl(array $view, int $id): string
    {
        $path = $this->sections[$id]['path'];
        $query = $view['queryState'];
        $parent = $path[count($path) - 2] ?? 0;
        if (in_array($parent, $view['path'], true)) {
            $siblings = array_intersect($this->children[$parent], $view['selectedSections']);
            $selection = in_array($id, $siblings, true) ? array_diff($siblings, [$id]) : [...$siblings, $id];
            return self::sectionSelectionUrl($query, $parent, array_values($selection));
        }

        $selected = in_array($id, $view['selectedSections'], true);
        return self::sectionUrl($query, $selected ? $parent : $id, $selected);
    }

    public static function sectionSelectionUrl(array $query, int $parent, array $selectedIds): string
    {
        return self::url($query, [
            'section' => count($selectedIds) === 1 ? $selectedIds[0] : $parent,
            'section_stop' => $selectedIds ? '' : '1',
            'categories' => count($selectedIds) > 1 ? implode(',', $selectedIds) : '',
            'form' => '',
            'city' => '',
            'page' => '',
        ]);
    }

    public static function url(array $query = [], array $changes = []): string
    {
        $query = array_filter(array_replace($query, $changes), static fn($value): bool => $value !== '' && $value !== null);
        return '/services/' . ($query ? '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986) : '');
    }

    private static function requestedPage(array $query): int
    {
        $value = self::queryValue($query, 'page');
        if ($value === '') {
            foreach (array_keys($query) as $key) {
                if (preg_match('/^PAGEN_\d+$/D', (string)$key)) {
                    $value = self::queryValue($query, $key);
                    break;
                }
            }
        }
        return max(1, (int)$value);
    }

    private function sectionOptions(array $candidates, int $parent, int $depth): array
    {
        $available = [];
        foreach ($candidates as $service) {
            foreach ($service['paths'] as $path) {
                if (isset($path[$depth]) && ($depth === 0 || $path[$depth - 1] === $parent)) {
                    $available[$path[$depth]] = true;
                }
            }
        }
        $options = [];
        foreach ($this->children[$parent] ?? [] as $id) {
            if (isset($available[$id])) {
                $options[$id] = $this->sections[$id]['name'];
            }
        }
        return $options;
    }

    private function inSection(array $services, int $id): array
    {
        return array_filter($services, static function (array $service) use ($id): bool {
            foreach ($service['paths'] as $path) {
                if (in_array($id, $path, true)) {
                    return true;
                }
            }
            return false;
        });
    }

    private function covers(array $services, array $options, string $key = ''): bool
    {
        $id = array_key_first($options);
        return $key === ''
            ? count($this->inSection($services, $id)) === count($services)
            : !array_filter($services, static fn(array $service): bool => !isset($service[$key][$id]));
    }

    private function listValues(array $property): array
    {
        $values = [];
        $ids = (array)($property['VALUE_ENUM_ID'] ?? []);
        foreach ((array)($property['VALUE'] ?? []) as $index => $label) {
            if (isset($ids[$index]) && (int)$ids[$index] > 0 && $label !== '') {
                $values[(int)$ids[$index]] = (string)$label;
            }
        }
        return $values;
    }

    private function filePath($id): string
    {
        return (int)$id > 0 ? (string)CFile::GetPath((int)$id) : '';
    }

    private static function compareNames(string $a, string $b): int
    {
        static $collator;
        $collator ??= class_exists(\Collator::class) ? new \Collator('ru_RU') : false;
        return $collator ? $collator->compare($a, $b) : strcmp(UcpSearchText::normalize($a), UcpSearchText::normalize($b));
    }

    private static function foreground(string $color): string
    {
        $channels = array_map(static function (string $hex): float {
            $value = hexdec($hex) / 255;
            return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }, str_split(substr($color, 1), 2));
        $luminance = $channels[0] * 0.2126 + $channels[1] * 0.7152 + $channels[2] * 0.0722;
        return $luminance > 0.179 ? '#000000' : '#ffffff';
    }

    private static function queryValue(array $query, string $key, int $length = 120): string
    {
        return isset($query[$key]) && is_string($query[$key]) ? mb_substr(trim($query[$key]), 0, $length, 'UTF-8') : '';
    }
}
