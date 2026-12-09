<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$currentPage = $view['page'];
$lastPage = $view['pageCount'];
$pages = $lastPage <= 5
    ? range(1, $lastPage)
    : array_unique(array_merge([1], range(max(1, $currentPage - 1), min($lastPage, $currentPage + 1)), [$lastPage]));
$pageUrl = static fn(int $page): string => UcpServicesCatalog::url($view['queryState'], ['page' => $page === 1 ? '' : $page]);
$previousPage = 0;
?>
<nav class="pagination__nav catalog-pagination" aria-label="Навигация по страницам каталога">
    <ul class="pagination">
        <li class="pagination__item">
            <?php if ($currentPage > 1): ?>
                <a class="pagination__arrow _prev" href="<?= $e($pageUrl($currentPage - 1)) ?>" data-catalog-page aria-label="Предыдущая страница">
                    <iconify-icon icon="lucide:chevron-left" width="24" height="24" aria-hidden="true"></iconify-icon>
                </a>
            <?php else: ?>
                <span class="pagination__arrow _prev" aria-hidden="true"><iconify-icon icon="lucide:chevron-left" width="24" height="24"></iconify-icon></span>
            <?php endif; ?>
        </li>
        <?php foreach ($pages as $page): ?>
            <?php if ($page > $previousPage + 1): ?>
                <li class="pagination__item" aria-hidden="true"><span class="pagination__dots">…</span></li>
            <?php endif; ?>
            <li class="pagination__item">
                <?php if ($page === $currentPage): ?>
                    <span class="pagination__page _active" aria-current="page"><?= $page ?></span>
                <?php else: ?>
                    <a class="pagination__page" href="<?= $e($pageUrl($page)) ?>" data-catalog-page aria-label="Страница <?= $page ?>"><?= $page ?></a>
                <?php endif; ?>
            </li>
            <?php $previousPage = $page; ?>
        <?php endforeach; ?>
        <li class="pagination__item">
            <?php if ($currentPage < $lastPage): ?>
                <a class="pagination__arrow _next" href="<?= $e($pageUrl($currentPage + 1)) ?>" data-catalog-page aria-label="Следующая страница">
                    <iconify-icon icon="lucide:chevron-right" width="24" height="24" aria-hidden="true"></iconify-icon>
                </a>
            <?php else: ?>
                <span class="pagination__arrow _next" aria-hidden="true"><iconify-icon icon="lucide:chevron-right" width="24" height="24"></iconify-icon></span>
            <?php endif; ?>
        </li>
    </ul>
</nav>
