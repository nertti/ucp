<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/include/services/question.php';
$e = 'htmlspecialcharsbx';
$questionButton = UcpServiceQuestion::triggerText();
$query = $view['queryState'];
$sectionUrl = static fn(int $id, bool $deselect = false): string => UcpServicesCatalog::sectionUrl($query, $id, $deselect);
$path = $view['path'];
?>
<div data-catalog-fragment data-catalog-url="<?= $e(UcpServicesCatalog::url($query)) ?>"
     data-path="<?= $e(implode(',', $path)) ?>" data-selected-sections="<?= $e(implode(',', $view['selectedSections'])) ?>">
    <div data-catalog-tiles>
        <?php if ($view['levels'][0]['options']): ?>
            <section class="services-wrapper services__container" aria-label="Направления услуг">
                <?php if ($path): ?>
                    <a class="catalog-jump" href="#services-list" data-catalog-jump>К списку услуг (<?= $view['count'] ?>)</a>
                <?php endif; ?>
                <div class="services-cards<?= $path ? ' has-selection' : '' ?>">
                    <?php foreach ($view['levels'][0]['options'] as $id => $name):
                        if ($name === 'Задать вопрос' && $questionButton !== '') {
                            continue;
                        }
                        $section = $catalog->sections[$id];
                        $selected = ($path[0] ?? 0) === $id;
                        $style = '--card-bg:' . $section['color'] . ';--card-fg:' . $section['foreground'];
                        if ($section['background'] !== '') {
                            $image = str_replace(['\\', '"', "\r", "\n"], ['%5C', '%22', '', ''], $section['background']);
                            $style .= ';background-image:url("' . $image . '")';
                        }
                        ?>
                        <a class="services-card<?= $selected ? ' --active' : '' ?><?= $section['background'] !== '' ? ' has-background' : '' ?>"
                           href="<?= $e($sectionUrl($selected ? 0 : $id, $selected)) ?>#service-catalog-filters"
                           data-catalog-link="tile-<?= $id ?>" style="<?= $e($style) ?>"
                           <?= $selected ? 'aria-current="true"' : '' ?>>
                            <span class="services-card-top">
                                <span class="services-card-top-icon" aria-hidden="true">
                                    <?php if ($section['tileIconName'] !== ''): ?>
                                        <?= ucpSiteIcon($section['tileIconName']) ?>
                                    <?php elseif ($section['icon'] !== ''): ?>
                                        <img src="<?= $e($section['icon']) ?>" alt="">
                                    <?php else: ?>
                                        <?= ucpSiteIcon('lucide:briefcase-business') ?>
                                    <?php endif; ?>
                                </span>
                                <span class="services-card-check" aria-hidden="true">
                                    <?php if ($selected): ?><?= ucpSiteIcon('akar-icons:circle-check-fill') ?><?php endif; ?>
                                </span>
                            </span>
                            <span class="services-card-bottom">
                                <span><?= $e($name) ?></span>
                                <span class="chevron-right"><?= ucpSiteIcon('lucide:chevron-right') ?></span>
                            </span>
                        </a>
                    <?php endforeach; ?>
                    <?php if ($questionButton !== ''): ?>
                        <button type="button" class="services-card" data-service-question="0" aria-haspopup="dialog" style="--card-bg:#287BB8">
                            <span class="services-card-top">
                                <span class="services-card-top-icon"><?= ucpSiteIcon('uix:chat-question') ?></span>
                                <span class="services-card-check" aria-hidden="true"></span>
                            </span>
                            <span class="services-card-bottom">
                                <span><?= $e($questionButton) ?></span>
                                <span class="chevron-right"><?= ucpSiteIcon('lucide:chevron-right') ?></span>
                            </span>
                        </button>
                    <?php endif; ?>
                </div>
                <?php foreach (array_slice($view['levels'], 1) as $index => $level):
                    if (!isset($level['parent']) || !$level['options']) {
                        continue;
                    }
                    $isCategoryLevel = $index === 0;
                    $selectedIds = $level['selectedIds'];
                    ?>
                    <div class="services-content <?= $index === 0 ? 'sub-level' : 'details-level' ?>">
                        <h2 class="<?= $index === 0 ? 'sub-title' : 'details-title' ?>"
                            data-catalog-next-for="tile-<?= $level['parent'] ?>" tabindex="-1"><?= $e($catalog->sections[$level['parent']]['name']) ?></h2>
                        <div class="<?= $isCategoryLevel ? 'sub-list' : 'details-grid' ?><?= $selectedIds ? ' has-selection' : '' ?>">
                            <?php foreach ($level['options'] as $id => $name):
                                $section = $catalog->sections[$id];
                                $selected = in_array($id, $selectedIds, true);
                                ?>
                                <a class="<?= $index === 0 ? 'sub-item' : 'detail-card' ?><?= $selected ? ' --active' : '' ?>"
                                   href="<?= $e($catalog->toggleSectionUrl($view, $id)) ?>#service-catalog-filters"
                                   data-catalog-link="tile-<?= $id ?>" style="--card-bg:<?= $e($section['color']) ?>;--card-fg:<?= $e($section['foreground']) ?>"
                                   <?= $selected && count($selectedIds) === 1 ? 'aria-current="true"' : '' ?>
                                   <?= $selected ? 'aria-label="' . $e('Снять отметку: ' . $name) . '"' : '' ?>>
                                    <?php if ($section['iconName'] !== ''): ?>
                                        <iconify-icon icon="<?= $e($section['iconName']) ?>" class="sub-icon" aria-hidden="true"></iconify-icon>
                                    <?php elseif ($section['icon'] !== ''): ?>
                                        <img src="<?= $e($section['icon']) ?>" alt="" class="sub-icon">
                                    <?php endif; ?>
                                    <span><?= $e($name) ?></span>
                                    <iconify-icon icon="<?= $selected ? 'akar-icons:circle-check-fill' : 'lucide:chevron-right' ?>" class="sub-check" aria-hidden="true"></iconify-icon>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </div>

    <div class="catalog-results-header" data-catalog-summary>
        <h2 class="title-two" data-catalog-count tabindex="-1">Найдено услуг: <?= $view['count'] ?></h2>
        <a href="/services/" data-catalog-link="reset">Сбросить фильтры</a>
    </div>

    <div data-catalog-fields class="services-actions-category" role="group" aria-label="Фильтры услуг" tabindex="-1">
        <?php foreach (['section', 'section_stop', 'categories', 'form', 'city', 'tag', 'institute'] as $key): ?>
            <?php if (isset($query[$key])): ?>
                <input type="hidden" form="service-catalog-search" name="<?= $key ?>" value="<?= $e($query[$key]) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
        <?php foreach ($view['levels'] as $index => $level):
            $key = $level['key'] ?? 'section';
            $parent = $level['parent'] ?? 0;
            $options = $level['options'];
            $selected = (string)($level['selected'] ?: '');
            $hasMultipleSections = count($level['selectedIds'] ?? []) > 1;
            $defaultLabel = match ($index) {
                0 => 'Все направления',
                1 => $options ? 'Все категории' : 'Не выбрано',
                default => 'Не выбрано',
            };
            $selectionLabel = $options[$selected] ?? ($hasMultipleSections ? 'Выберите один пункт' : $defaultLabel);
            $fieldId = 'catalog-filter-' . $index;
            if ($options && ($parent || !$level['automatic'])) {
                $options = ['' => $defaultLabel] + $options;
            }
            ?>
            <div class="sort-block">
                <span class="sort-block-label" id="<?= $fieldId ?>-label"><?= $e($level['label']) ?></span>
                <?php if ($options): ?>
                    <details class="catalog-filter" name="catalog-filters">
                        <summary class="catalog-filter-trigger" id="<?= $fieldId ?>" aria-labelledby="<?= $fieldId ?>-label <?= $fieldId ?>-value"
                                 <?= $selected !== '' ? 'data-catalog-selected' : '' ?>>
                            <span id="<?= $fieldId ?>-value"><?= $e($selectionLabel) ?></span>
                            <?= ucpSiteIcon('lucide:chevron-down', '20', '20') ?>
                        </summary>
                        <ul class="catalog-filter-options" aria-labelledby="<?= $fieldId ?>-label">
                            <?php foreach ($options as $value => $label):
                                $url = match (true) {
                                    $key !== 'section' => UcpServicesCatalog::url($query, [$key => $value, 'page' => '']),
                                    $parent > 0 => UcpServicesCatalog::sectionSelectionUrl($query, $parent, $value === '' ? [] : [$value]),
                                    default => $sectionUrl((int)$value, $value === ''),
                                };
                                ?>
                                <li>
                                    <label>
                                        <input type="radio" name="<?= $fieldId ?>" data-catalog-option value="<?= $e($url) ?>"
                                               <?= !$hasMultipleSections && (string)$value === $selected ? 'checked' : '' ?>>
                                        <span><?= $e($label) ?></span>
                                    </label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </details>
                <?php else: ?>
                    <button class="catalog-filter-trigger" type="button" aria-labelledby="<?= $fieldId ?>-label <?= $fieldId ?>-value" disabled>
                        <span id="<?= $fieldId ?>-value"><?= $e($selectionLabel) ?></span>
                        <?= ucpSiteIcon('lucide:chevron-down', '20', '20') ?>
                    </button>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div data-catalog-results class="services__list-wrapper" id="services-list" tabindex="-1" aria-label="Список услуг">
        <?php if ($view['tag'] !== '' || $view['institute'] !== ''): ?>
            <ul class="hashtags catalog-active-tags">
                <?php if ($view['tag'] !== ''): ?>
                    <li class="hashtags__item"><a href="<?= $e(UcpServicesCatalog::url($query, ['tag' => '', 'page' => ''])) ?>" data-catalog-link="remove-tag" aria-label="Снять тег <?= $e($view['tagName']) ?>">#<?= $e($view['tagName']) ?> ×</a></li>
                <?php endif; ?>
                <?php if ($view['institute'] !== ''): ?>
                    <li class="hashtags__item"><a href="<?= $e(UcpServicesCatalog::url($query, ['institute' => '', 'page' => ''])) ?>" data-catalog-link="remove-institute">Снять фильтр по подразделению ×</a></li>
                <?php endif; ?>
            </ul>
        <?php endif; ?>
        <?php if (!$view['items']): ?>
            <p class="catalog-empty">По вашему запросу ничего не найдено. <a href="/services/" data-catalog-link="reset">Сбросить фильтры</a></p>
        <?php else: ?>
            <ul class="services__list">
                <?php
                $cardWords = $view['words'];
                $cardQuery = $query;
                $editId = '';
                foreach ($view['items'] as $card) {
                    require $_SERVER['DOCUMENT_ROOT'] . '/include/services/card.php';
                }
                ?>
            </ul>
            <?php if ($view['pageCount'] > 1) require __DIR__ . '/catalog-pagination.php'; ?>
        <?php endif; ?>
    </div>
</div>
