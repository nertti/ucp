<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$e = 'htmlspecialcharsbx';
$query = $view['queryState'];
$sectionUrl = static fn(int $id): string => UcpServicesCatalog::url($query, [
    'section' => $id ?: '', 'page' => '',
]);
$path = $view['path'];
?>
<div data-catalog-fragment data-catalog-url="<?= $e(UcpServicesCatalog::url($query)) ?>" data-path="<?= $e(implode(',', $path)) ?>">
    <div data-catalog-tiles>
        <?php if ($view['levels'][0]['options']): ?>
            <section class="services-wrapper services__container" aria-label="Направления услуг">
                <?php if ($path): ?>
                    <a class="catalog-jump" href="#services-list" data-catalog-jump>К списку услуг (<?= $view['count'] ?>)</a>
                <?php endif; ?>
                <div class="services-cards<?= $path ? ' has-selection' : '' ?>">
                    <?php foreach ($view['levels'][0]['options'] as $id => $name):
                        $section = $catalog->sections[$id];
                        $selected = ($path[0] ?? 0) === $id;
                        $style = '--card-bg:' . $section['color'] . ';--card-fg:' . $section['foreground'];
                        if ($section['background'] !== '') {
                            $image = str_replace(['\\', '"', "\r", "\n"], ['%5C', '%22', '', ''], $section['background']);
                            $style .= ';background-image:url("' . $image . '")';
                        }
                        ?>
                        <a class="services-card<?= $selected ? ' --active' : '' ?><?= $section['background'] !== '' ? ' has-background' : '' ?>"
                           href="<?= $e($sectionUrl($selected ? 0 : $id)) ?>"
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
                    <?php if (!in_array('Задать вопрос', $view['levels'][0]['options'], true)): ?>
                        <a class="services-card" href="/contacts/kontakty/" style="--card-bg:#287BB8">
                            <span class="services-card-top">
                                <span class="services-card-top-icon"><?= ucpSiteIcon('uix:chat-question') ?></span>
                                <span class="services-card-check" aria-hidden="true"></span>
                            </span>
                            <span class="services-card-bottom">
                                <span>Задать вопрос</span>
                                <span class="chevron-right"><?= ucpSiteIcon('lucide:chevron-right') ?></span>
                            </span>
                        </a>
                    <?php endif; ?>
                </div>
                <?php foreach (array_slice($view['levels'], 1) as $index => $level):
                    if (!isset($level['parent']) || !$level['options']) {
                        continue;
                    }
                    ?>
                    <div class="services-content <?= $index === 0 ? 'sub-level' : 'details-level' ?>" data-catalog-branch="<?= $level['parent'] ?>">
                        <h2 class="<?= $index === 0 ? 'sub-title' : 'details-title' ?>"><?= $e($catalog->sections[$level['parent']]['name']) ?></h2>
                        <div class="<?= $index === 0 ? 'sub-list' : 'details-grid' ?><?= $level['selected'] ? ' has-selection' : '' ?>">
                            <?php foreach ($level['options'] as $id => $name):
                                $section = $catalog->sections[$id];
                                $selected = $level['selected'] === $id;
                                ?>
                                <a class="<?= $index === 0 ? 'sub-item' : 'detail-card' ?><?= $selected ? ' --active' : '' ?>"
                                   href="<?= $e($sectionUrl($selected ? $level['parent'] : $id)) ?>"
                                   data-catalog-link="tile-<?= $id ?>" style="--card-bg:<?= $e($section['color']) ?>;--card-fg:<?= $e($section['foreground']) ?>"
                                   <?= $selected ? 'aria-current="true"' : '' ?>>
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

    <div data-catalog-fields class="services-actions-category">
        <?php foreach (['section', 'form', 'city', 'tag', 'institute'] as $key): ?>
            <?php if (isset($query[$key])): ?>
                <input type="hidden" form="service-catalog-search" name="<?= $key ?>" value="<?= $e($query[$key]) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
        <?php foreach ($view['levels'] as $index => $level):
            $key = $level['key'] ?? 'section';
            $selected = (string)$level['selected'];
            $default = $key === 'section' ? $sectionUrl($level['parent']) : UcpServicesCatalog::url($query, [
                $key => '', 'page' => '',
            ]);
            ?>
            <label class="sort-block">
                <span class="sort-block-label"><?= $e($level['label']) ?></span>
                <select class="catalog-select" data-catalog-select="level-<?= $index ?>" <?= isset($level['options'][$selected]) ? 'data-catalog-selected' : '' ?>
                        <?= $level['options'] ? '' : 'disabled' ?>>
                    <?php if (!$level['automatic']): ?>
                        <option value="<?= $e($default) ?>" <?= $selected === '0' || $selected === '' ? 'selected' : '' ?>><?= $index === 0 ? 'Все направления' : 'Не выбрано' ?></option>
                    <?php endif; ?>
                    <?php foreach ($level['options'] as $value => $label):
                        $url = $key === 'section' ? $sectionUrl($value) : UcpServicesCatalog::url($query, [
                            $key => $value, 'page' => '',
                        ]);
                        ?>
                        <option value="<?= $e($url) ?>" <?= (string)$value === $selected ? 'selected' : '' ?>><?= $e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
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
                <?php foreach ($view['items'] as $item):
                    $linkTag = $item['url'] === '' ? 'div' : 'a';
                    $href = $item['url'] === '' ? '' : ' href="' . $e($item['url']) . '"';
                    ?>
                    <li class="services__list-item<?= $view['words'] ? ' search-matched-result' : '' ?>" data-service-id="<?= $item['id'] ?>">
                        <?php if ($item['picture'] !== '' || $item['icon'] !== '' || $item['iconName'] !== '' || $item['badge'] !== ''): ?>
                            <<?= $linkTag . $href ?> class="services__list-item-img" <?= $href ? 'aria-label="' . $e($item['name']) . '"' : '' ?>>
                                <?php if ($item['picture'] !== ''): ?>
                                    <img src="<?= $e($item['picture']) ?>" alt="" loading="lazy" decoding="async">
                                <?php endif; ?>
                                <span class="services__list-item-badge">
                                    <?php if ($item['icon'] !== '' || $item['iconName'] !== ''): ?>
                                        <span class="icon">
                                            <?php if ($item['icon'] !== ''): ?>
                                                <img src="<?= $e($item['icon']) ?>" alt="">
                                            <?php else: ?>
                                                <iconify-icon icon="<?= $e($item['iconName']) ?>" aria-hidden="true"></iconify-icon>
                                            <?php endif; ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($item['badge'] !== ''): ?><span class="label"><?= $e($item['badge']) ?></span><?php endif; ?>
                                </span>
                            </<?= $linkTag ?>>
                        <?php endif; ?>
                        <div class="services__list-item-info">
                            <<?= $linkTag . $href ?> class="services__list-item-info-content">
                                <h4><?= UcpSearchText::highlight($item['name'], $view['words']) ?></h4>
                                <?php if ($item['description'] !== ''): ?><p><?= UcpSearchText::highlight($item['description'], $view['words']) ?></p><?php endif; ?>
                            </<?= $linkTag ?>>
                            <?php if ($item['tags']): ?>
                                <ul class="hashtags">
                                    <?php foreach ($item['tags'] as $id => $name): ?>
                                        <li class="hashtags__item"><a href="<?= $e(UcpServicesCatalog::url($query, ['tag' => $id, 'page' => ''])) ?>" data-catalog-link="tag-<?= $item['id'] ?>-<?= $e($id) ?>">#<?= UcpSearchText::highlight($name, $view['words']) ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <?php if ($item['formButton'] !== '' || $href): ?>
                                <div class="services__list-item-bottom">
                                    <?php if ($item['formButton'] !== ''): ?>
                                        <button type="button" class="button-blue" data-service-form="<?= $item['id'] ?>"
                                                aria-haspopup="dialog" aria-label="<?= $e($item['formButton'] . ' — ' . $item['name']) ?>">
                                            <span><?= $e($item['formButton']) ?></span>
                                            <?= ucpSiteIcon('lsicon:calendar-outline', '18', '18') ?>
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($href): ?>
                                        <a<?= $href ?> class="button-border" aria-label="<?= $e('Подробнее об услуге «' . $item['name'] . '»') ?>">
                                            <span>Подробнее</span>
                                            <?= ucpSiteIcon('lucide:chevron-right', '18', '18') ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <?php if ($view['pageCount'] > 1) require __DIR__ . '/catalog-pagination.php'; ?>
        <?php endif; ?>
    </div>
</div>
