<?php
$tags = [];
if (\Bitrix\Main\Loader::includeModule('highloadblock')) {
    foreach (getHLData('TagsNews', [], ['UF_XML_ID', 'UF_NAME'], ['UF_NAME' => 'ASC']) as $row) {
        $tags[(string)$row['UF_XML_ID']] = $row['UF_NAME'];
    }
}
foreach ($newsState['tag'] as $tag) {
    $tags[$tag] ??= $tag;
}
?>
<form class="news-search-form" method="get" action="/news/" role="search" aria-label="Поиск по всем новостям">
    <?php foreach (['category', 'section', 'project', 'is-project'] as $key): ?>
        <?php foreach ($newsState[$key] as $value): ?>
            <input type="hidden" name="<?= $key ?>[]" value="<?= htmlspecialcharsbx($value) ?>">
        <?php endforeach; ?>
    <?php endforeach; ?>
    <div class="site-search-form">
        <div class="page__sidebar-search-input">
            <?= ucpSiteIcon('lucide:search', '18', '18') ?>
            <input type="search" name="search" value="<?= htmlspecialcharsbx($newsState['search']) ?>" maxlength="200"
                   placeholder="Поиск по всем новостям" aria-label="Поиск по всем новостям">
        </div>
        <button type="submit" class="button-blue"><span>Найти</span></button>
    </div>
    <div class="news-search-fields">
        <fieldset>
            <legend class="text-caption">Дата публикации</legend>
            <div class="news-search-dates">
                <label class="text-caption">
                    Дата
                    <span class="page__sidebar-search-input"><input type="date" name="date_from" value="<?= htmlspecialcharsbx($newsState['date_from']) ?>"></span>
                </label>
                <label class="text-caption">
                    По
                    <span class="page__sidebar-search-input"><input type="date" name="date_to" value="<?= htmlspecialcharsbx($newsState['date_to']) ?>"></span>
                </label>
            </div>
            <p class="text-caption">Заполните поле «По» для поиска за период.</p>
        </fieldset>
        <?php if ($tags): ?>
            <label class="news-search-tags text-caption">Теги
                <select name="tag[]" multiple size="3">
                    <?php foreach ($tags as $id => $label): ?>
                        <option value="<?= htmlspecialcharsbx((string)$id) ?>" <?= in_array((string)$id, $newsState['tag'], true) ? 'selected' : '' ?>><?= htmlspecialcharsbx($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>
    </div>
    <?php if (array_filter($newsState)): ?><a class="button-white" href="/news/"><span>Сбросить фильтры</span></a><?php endif; ?>
</form>
