<?php
define('SITE_TEMPLATE_ID', 'new_ucp');
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/include/search/site.php';

$APPLICATION->SetTitle('Расширенный поиск');
$query = UcpSearchText::query($_GET['q'] ?? '');
$category = is_string($_GET['type'] ?? null) ? $_GET['type'] : '';
$category = isset(UcpSiteSearch::CATEGORIES[$category]) ? $category : 'news';
$words = UcpSearchText::words($query);
$navParameter = 'PAGEN_' . ((int)($GLOBALS['NavNum'] ?? 0) + 1);
$page = max(1, (int)filter_var($_GET[$navParameter] ?? $_GET['page'] ?? 1, FILTER_VALIDATE_INT));
$results = new CDBResult();
$results->InitFromArray(iterator_to_array(UcpSiteSearch::results($category, $words, true), false));
$results->NavStart(21, false, $page);
$items = [];
while ($item = $results->Fetch()) {
    $items[] = $item;
}

$newsCards = $category === 'news' ? UcpSiteSearch::newsCards(array_column($items, 'id')) : [];
if ($category === 'services' && $items) {
    \Bitrix\Main\Page\Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . '/dist/css/service-card.css');
    UcpServiceForm::addAssets();
}
$e = 'htmlspecialcharsbx';
?>
<main class="page site-search-page">
    <div class="page__container">
        <aside class="page__sidebar" aria-label="Баннеры">
            <?php $APPLICATION->IncludeFile('/include/left/banners.php', [], ['MODE' => 'html']); ?>
        </aside>
        <div class="page__content">
            <div class="page__content-header">
                <h1 class="title-two site-search-title"><?= $query === '' ? 'Расширенный поиск' : $e($query) ?></h1>
                <form class="site-search-controls" action="/search/" method="get" role="search" aria-label="Расширенный поиск">
                    <div class="page__sidebar-search-input">
                        <button type="submit" class="page__sidebar-search-btn" name="type" value="<?= $category ?>" aria-label="Найти">
                            <?= ucpSiteIcon('lucide:search', '18', '18') ?>
                        </button>
                        <input type="search" name="q" value="<?= $e($query) ?>" maxlength="200" placeholder="Поиск" aria-label="Поисковый запрос">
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
            </div>

            <?php if ($items): ?>
                <ul class="site-search-results site-search-results--<?= $category ?>">
                    <?php foreach ($items as $item): ?>
                        <?php if ($category === 'news'): ?>
                            <?php $newsCard = $newsCards[$item['id']] ?? []; ?>
                            <?php require __DIR__ . '/../include/search/news-card.php'; ?>
                        <?php elseif ($category === 'services'): ?>
                            <?php
                            $card = $item['card'];
                            $cardWords = $words;
                            $cardHeading = 'h2';
                            $cardQuery = null;
                            $editId = '';
                            require __DIR__ . '/../include/services/card.php';
                            ?>
                        <?php else: ?>
                            <?php $address = (string)parse_url($item['url'], PHP_URL_HOST) . rawurldecode((string)parse_url($item['url'], PHP_URL_PATH)); ?>
                            <li class="site-search-page-card">
                                <a href="<?= $e($item['url']) ?>" class="site-search-page-card__link">
                                    <span class="site-search-page-card__icon" aria-hidden="true"><?= ucpSiteIcon('lucide:file-badge') ?></span>
                                    <div class="site-search-page-card__body">
                                        <h2><?= $item['titleHtml'] ?></h2>
                                        <?php if ($item['excerptHtml'] !== ''): ?>
                                            <p><?= $item['excerptHtml'] ?></p>
                                        <?php endif; ?>
                                        <span class="site-search-page-card__address"><?= $e($address ?: '/') ?></span>
                                    </div>
                                    <span class="site-search-page-card__arrow" aria-hidden="true"><?= ucpSiteIcon('lucide:chevron-right', '18', '18') ?></span>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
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
