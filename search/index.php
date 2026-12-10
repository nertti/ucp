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
        <div class="page__content">
            <header class="page__content-header">
                <h1 class="title-two">Расширенный поиск</h1>
                <form class="page__content-header" action="/search/" method="get" role="search" aria-label="Расширенный поиск">
                    <div class="site-search-form">
                        <div class="page__sidebar-search-input">
                            <?= ucpSiteIcon('lucide:search', '18', '18') ?>
                            <input type="search" name="q" value="<?= htmlspecialcharsbx($query) ?>" maxlength="200" placeholder="Введите запрос" aria-label="Поисковый запрос">
                        </div>
                        <button type="submit" class="button-blue" name="type" value="<?= $category ?>"><span>Найти</span></button>
                    </div>
                    <nav aria-label="Разделы поиска">
                        <ul class="tabs site-search-tabs">
                            <?php foreach (UcpSiteSearch::CATEGORIES as $key => $label): ?>
                                <li class="tabs__item<?= $key === $category ? ' _active' : '' ?>">
                                    <button type="submit" name="type" value="<?= $key ?>" <?= $key === $category ? 'aria-current="page"' : '' ?>>
                                        <span><?= $label ?></span>
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>
                </form>
            </header>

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
                <p class="text">По вашему запросу ничего не найдено.</p>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>
