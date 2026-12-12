<?php
$tags = UcpNewsSearch::tags();
?>
<form class="news-search-form" method="get" action="/news/" role="search" aria-label="Поиск по новостям">
    <div hidden data-news-search-filters>
        <?php foreach (['category', 'section', 'tag', 'project', 'is-project'] as $key): ?>
            <?php foreach ($newsState[$key] as $value): ?>
                <input type="hidden" name="<?= $key ?>[]" value="<?= htmlspecialcharsbx($value) ?>">
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
    <div class="news-search-fields">
        <div class="page__sidebar-search-input">
            <?= ucpSiteIcon('lucide:search', '18', '18') ?>
            <input type="search" name="tag_search" value="<?= htmlspecialcharsbx(UcpNewsSearch::query($newsState)) ?>" maxlength="200"
                   list="news-tag-options" autocomplete="off" placeholder="Название, текст или тег" aria-label="Поиск по названию, содержанию или тегу">
        </div>
        <fieldset>
            <legend class="text-caption">Дата публикации</legend>
            <div class="news-search-dates">
                <label class="text-caption">
                    С
                    <span class="page__sidebar-search-input"><input type="date" name="date_from" value="<?= htmlspecialcharsbx($newsState['date_from']) ?>"></span>
                </label>
                <label class="text-caption">
                    По
                    <span class="page__sidebar-search-input"><input type="date" name="date_to" value="<?= htmlspecialcharsbx($newsState['date_to']) ?>"></span>
                </label>
            </div>
        </fieldset>
        <button type="submit" class="button-blue"><span>Найти</span></button>
    </div>
    <datalist id="news-tag-options">
        <?php foreach ($tags as $id => $label): ?>
            <option value="<?= htmlspecialcharsbx($label) ?>" data-tag-id="<?= htmlspecialcharsbx((string)$id) ?>"></option>
        <?php endforeach; ?>
    </datalist>
    <a class="button-border" href="/news/" data-news-search-reset<?= array_filter($newsState) ? '' : ' hidden' ?>>
        <span>Сбросить фильтры</span>
    </a>
</form>
