<?php
define('SITE_TEMPLATE_ID', 'new_ucp');
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/include/search/site.php';

$APPLICATION->SetTitle('Расширенный поиск');
$query = UcpSearchText::query($_GET['q'] ?? '');
$category = is_string($_GET['type'] ?? null) ? $_GET['type'] : '';
$category = isset(UcpSiteSearch::CATEGORIES[$category]) ? $category : 'news';
$navParameter = 'PAGEN_' . ((int)($GLOBALS['NavNum'] ?? 0) + 1);
$page = max(1, (int)filter_var($_GET[$navParameter] ?? $_GET['page'] ?? 1, FILTER_VALIDATE_INT));
$results = new CDBResult();
$results->InitFromArray(iterator_to_array(UcpSiteSearch::results($category, UcpSearchText::words($query)), false));
$results->NavStart(20, false, $page);
?>
<main class="page site-search-page">
    <div class="page__container">
        <aside class="page__sidebar" aria-label="Баннеры">
            <?php $APPLICATION->IncludeFile('/include/left/banners.php', [], ['MODE' => 'html']); ?>
        </aside>
        <div class="page__content">
            <h1 class="site-search-title">Расширенный поиск</h1>
            <form class="site-search-controls" action="/search/" method="get" role="search" aria-label="Расширенный поиск">
                <div class="page__sidebar-search-input">
                    <button type="submit" class="page__sidebar-search-btn" name="type" value="<?= $category ?>" aria-label="Найти">
                        <?= ucpSiteIcon('lucide:search', '18', '18') ?>
                    </button>
                    <input type="search" name="q" value="<?= htmlspecialcharsbx($query) ?>" maxlength="200" placeholder="Введите запрос" aria-label="Поисковый запрос">
                </div>
                <nav aria-label="Разделы поиска">
                    <ul class="site-search-tabs">
                        <?php foreach (UcpSiteSearch::CATEGORIES as $key => $label): ?>
                            <li>
                                <button type="submit" name="type" value="<?= $key ?>"<?= $key === $category ? ' aria-current="page"' : '' ?>>
                                    <?= $label ?>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            </form>

            <?php if ($results->NavRecordCount > 0): ?>
                <ul class="site-search-results">
                    <?php while ($item = $results->Fetch()): ?>
                        <li class="text-block">
                            <h2 class="title-four"><a href="<?= htmlspecialcharsbx($item['url']) ?>"><?= $item['titleHtml'] ?></a></h2>
                            <p><?= $item['excerptHtml'] ?: $item['titleHtml'] ?></p>
                        </li>
                    <?php endwhile; ?>
                </ul>
                <?php
                $navComponent = null;
                echo $results->GetPageNavStringEx($navComponent, 'Результаты поиска', 'pagination', false, null, [
                    'BASE_LINK' => UcpSiteSearch::url($query, $category),
                ]);
                ?>
            <?php elseif ($query !== ''): ?>
                <p class="site-search-empty">По вашему запросу ничего не найдено</p>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>
