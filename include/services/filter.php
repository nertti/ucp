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
        <li>
            <?php if ($hasChildren): ?>
                <div data-fls-spollers class="spollers">
                    <details class="spollers__item" <?= $selected ? 'open data-fls-spollers-open' : '' ?>>
                        <summary class="spollers__title">
            <?php endif; ?>
            <a href="<?= htmlspecialcharsbx($url) ?>" class="spoller-link services-filter-section<?= $selected ? ' checked' : '' ?>"
               <?= $selected ? 'aria-label="' . htmlspecialcharsbx('Снять отметку: ' . $section['name']) . '"' : '' ?>
               data-catalog-section="<?= $id ?>" data-catalog-parent="<?= $parent ?>"
               <?= end($view['path']) === $id ? 'aria-current="true"' : '' ?>>
                <span><?= htmlspecialcharsbx($section['name']) ?></span>
            </a>
            <?php if ($hasChildren): ?>
                        </summary>
                        <div class="spollers__body">
                            <ul><?php $renderServiceSections($id); ?></ul>
                        </div>
                    </details>
                </div>
            <?php endif; ?>
        </li>
    <?php endforeach;
};
?>
<div
    class="page__sidebar-content"
    data-fls-dynamic=".page__sidebar-content-mobile,950,1"
>

    <div class="page__sidebar-search-content">

        <p>Быстрый поиск</p>

        <div class="page__sidebar-search">

            <div class="page__sidebar-search-input">

                <button
                    type="button"
                    class="page__sidebar-search-btn page__sidebar-search-btn--search" aria-label="Найти услуги"
                >
                    <div class="page__sidebar-search-btn-icon">
                        <iconify-icon
                            icon="lucide:search"
                            width="100%"
                            height="100%"
                            noobserver
                        ></iconify-icon>
                    </div>
                </button>

                <input
                    type="text"
                    name="service_search" aria-label="Быстрый поиск услуг" data-catalog-side-search
                    placeholder="Введите запрос..."
                    autocomplete="off" maxlength="200" value="<?= htmlspecialcharsbx($view['search']) ?>"
                />

                <button
                    type="button"
                    class="page__sidebar-search-btn page__sidebar-search-btn--clear" aria-label="Очистить поиск"
                >
                    <div class="page__sidebar-search-btn-icon">
                        <iconify-icon
                            icon="lucide:x"
                            width="100%"
                            height="100%"
                            noobserver
                        ></iconify-icon>
                    </div>
                </button>

            </div>

        </div>

    </div>


    <div data-fls-spollers class="spollers">

        <details class="spollers__item" data-fls-spollers-open>

            <summary class="spollers__title">
                Услуги
            </summary>

            <div class="spollers__body">

                <ul>

                    <?php $renderServiceSections(0); ?>

                </ul>

            </div>

        </details>

    </div>

</div>
