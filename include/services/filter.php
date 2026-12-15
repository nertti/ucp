<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$renderServiceSections = static function (int $parent) use (&$renderServiceSections, $catalog, $view): void {
    foreach ($catalog->children[$parent] ?? [] as $id):
        $section = $catalog->sections[$id];
        $hasChildren = !empty($catalog->children[$id]);
        $selected = in_array($id, $view['selectedSections'], true);
        $url = $catalog->toggleSectionUrl($view, $id);
        ?>
        <li<?= $hasChildren ? ' class="catalog-section-parent"' : '' ?>>
            <a href="<?= htmlspecialcharsbx($url) ?>" class="spoller-link services-filter-section<?= $selected ? ' checked' : '' ?>"
               <?= $selected ? 'aria-label="' . htmlspecialcharsbx('Снять отметку: ' . $section['name']) . '"' : '' ?>
               data-catalog-section="<?= $id ?>" data-catalog-parent="<?= $parent ?>"
               <?= end($view['path']) === $id ? 'aria-current="true"' : '' ?>>
                <span><?= htmlspecialcharsbx($section['name']) ?></span>
            </a>
            <?php if ($hasChildren): ?>
                <details <?= $selected ? 'open' : '' ?>>
                    <summary class="catalog-section-toggle" aria-label="<?= htmlspecialcharsbx('Подкатегории: ' . $section['name']) ?>">
                        <?= ucpSiteIcon('lucide:chevron-down', '20', '20') ?>
                    </summary>
                    <div class="spollers__body">
                        <ul><?php $renderServiceSections($id); ?></ul>
                    </div>
                </details>
            <?php endif; ?>
        </li>
    <?php endforeach;
};
?>
<div class="page__sidebar-content" data-fls-dynamic=".page__sidebar-content-mobile,950,1">
    <div class="spollers">
        <details class="spollers__item" open>
            <summary class="spollers__title catalog-section-toggle">
                <span>Услуги</span>
                <?= ucpSiteIcon('lucide:chevron-down', '20', '20') ?>
            </summary>
            <div class="spollers__body">
                <ul><?php $renderServiceSections(0); ?></ul>
            </div>
        </details>
    </div>
</div>
