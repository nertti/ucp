<?php

$image = ucpResponsiveImage(
    ($newsCard['PREVIEW_PICTURE'] ?? 0) ?: ($newsCard['DETAIL_PICTURE'] ?? 0),
    [400, 800],
    '(max-width: 650px) 100vw, (max-width: 1024px) 50vw, 400px',
    ''
);
$date = MakeTimeStamp(($newsCard['DATE_ACTIVE_FROM'] ?? '') ?: ($newsCard['DATE_CREATE'] ?? ''));
$icon = $newsCard['ICON'] ?? '';
$tags = $newsCard['HASHTAGS'] ?? [];
$newsUrl = $e($item['url']);
?>
<li class="news__list-item site-search-news-card">
    <a class="news__list-item-img site-search-news-card__cover" href="<?= $newsUrl ?>" aria-label="<?= $e($item['name']) ?>" tabindex="-1">
        <?php if ($image !== ''): ?>
            <?= $image ?>
            <?php if ($icon !== ''): ?>
                <span class="icon" aria-hidden="true"><?= $icon ?></span>
            <?php endif; ?>
            <?php if (($newsCard['PROPERTIES']['VIEW_ON_MAIN']['VALUE_XML_ID'] ?? '') === 'Y'): ?>
                <span class="label"><span>Главная новость</span></span>
            <?php endif; ?>
        <?php else: ?>
            <span class="site-search-news-card__placeholder" aria-hidden="true"><?= ucpSiteIcon('lucide:book-open', '32', '32') ?></span>
        <?php endif; ?>
    </a>
    <div class="news__list-item-info">
        <a class="news__list-item-info-content" href="<?= $newsUrl ?>">
            <?php if ($date): ?>
                <span class="date">
                    <?= ucpSiteIcon('lsicon:calendar-outline', '18', '18') ?>
                    <span><time datetime="<?= $e(FormatDate('Y-m-d', $date)) ?>"><?= $e(FormatDate('d.m.Y', $date)) ?></time></span>
                </span>
            <?php endif; ?>
            <h2><?= $item['titleHtml'] ?></h2>
            <?php if ($item['excerptHtml'] !== $item['titleHtml']): ?>
                <p><?= $item['excerptHtml'] ?></p>
            <?php endif; ?>
        </a>
        <?php if (!empty($tags['TAGS']) || !empty($tags['PROJECTS'])): ?>
            <ul class="hashtags" aria-label="Теги новости">
                <?php foreach (['TAGS' => 'tag', 'PROJECTS' => 'project'] as $group => $filter): ?>
                    <?php foreach ($tags[$group] as $tag): ?>
                        <li class="hashtags__item">
                            <a href="<?= $e(UcpNewsSearch::url([], [$filter => [$tag['UF_XML_ID']]])) ?>">#<?= UcpSearchText::highlight(ltrim($tag['NAME'], '#'), $words) ?></a>
                        </li>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</li>
