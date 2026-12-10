<?php

use Bitrix\Main\Loader;

if (!Loader::includeModule('iblock')) {
    return;
}

$iblockId = (int)$arParams['IBLOCK_ID'];

// Получаем ID свойства CATEGORY
$categoryPropertyId = 0;

$propertyRes = CIBlockProperty::GetList(
        [],
        [
                'IBLOCK_ID' => $iblockId,
                'CODE' => 'CATEGORY',
        ]
);

if ($property = $propertyRes->Fetch()) {
    $categoryPropertyId = (int)$property['ID'];
}

// Получаем значения CATEGORY
$categories = [];

if ($categoryPropertyId) {
    $enumRes = CIBlockPropertyEnum::GetList(
            ['SORT' => 'ASC'],
            ['PROPERTY_ID' => $categoryPropertyId]
    );

    while ($enum = $enumRes->GetNext()) {
        $categories[] = $enum;
    }
}

// Получаем разделы первого уровня
$sections = [];

$sectionRes = CIBlockSection::GetList(
        ['SORT' => 'ASC', 'NAME' => 'ASC'],
        [
                'IBLOCK_ID' => $iblockId,
                'ACTIVE' => 'Y',
                'DEPTH_LEVEL' => 1,
        ],
        false,
        [
                'ID',
                'NAME',
                'SORT',
        ]
);

while ($section = $sectionRes->GetNext()) {
    $sections[] = $section;
}
?>

<div class="page__sidebar-content" data-fls-dynamic=".page__sidebar-content-mobile,950, 1">

    <div data-fls-spollers class="spollers">

        <!-- Категории -->
        <details class="spollers__item" data-fls-spollers-open>
            <summary class="spollers__title">
                Категории новостей
            </summary>

            <div class="spollers__body">
                <ul>
                    <?php foreach ($categories as $category):
                        $id = (string)$category['ID'];
                        $selected = in_array($id, $newsState['category'], true);
                        $next = $selected ? array_diff($newsState['category'], [$id]) : [...$newsState['category'], $id];
                        ?>
                        <li>
                            <a
                                    href="<?= htmlspecialcharsbx(UcpNewsSearch::url($newsState, ['category' => array_values($next)])) ?>"
                                    class="news-filter-category<?= $selected ? ' checked' : '' ?>"
                                    <?= $selected ? 'aria-current="true"' : '' ?>
                                    data-category="<?= (int)$category['ID'] ?>"
                            >
                                <span><?= htmlspecialcharsbx($category['VALUE']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>

                </ul>
            </div>
        </details>


        <!-- Институты и филиалы -->
        <details class="spollers__item" data-fls-spollers-open>
            <summary class="spollers__title">
                Институты
            </summary>

            <div class="spollers__body">
                <ul>
                    <?php foreach ($sections as $section):
                        $id = (string)$section['ID'];
                        $selected = in_array($id, $newsState['section'], true);
                        $next = $selected ? array_diff($newsState['section'], [$id]) : [...$newsState['section'], $id];
                        ?>
                        <li>
                            <a
                                    href="<?= htmlspecialcharsbx(UcpNewsSearch::url($newsState, ['section' => array_values($next)])) ?>"
                                    class="news-filter-section<?= $selected ? ' checked' : '' ?>"
                                    <?= $selected ? 'aria-current="true"' : '' ?>
                                    data-section="<?= (int)$section['ID'] ?>"
                            >
                                <span><?= htmlspecialcharsbx($section['NAME']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>

                </ul>
            </div>
        </details>

    </div>
</div>