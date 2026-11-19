<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */
$this->setFrameMode(false);

$escapeXml = static fn ($value): string => htmlspecialchars(
    (string) $value,
    ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE | ENT_DISALLOWED,
    SITE_CHARSET
);
// rss.out already HTML-escapes its item fields.
$escapeItem = static fn ($value): string => $escapeXml(htmlspecialcharsback((string) $value));

$serverName = $arResult['~SERVER_NAME'] ?: $arResult['SERVER_NAME'];
$siteUrl = CHTTP::URN2URI('', $serverName);
$withYandex = $arParams['YANDEX'];
$picture = $arResult['PICTURE'];

echo '<?xml version="1.0" encoding="' . SITE_CHARSET . '"?>' . "\n";
?>
<rss version="2.0"<?php if ($withYandex): ?> xmlns:yandex="<?= $escapeXml($arResult['PROTOCOL'] . 'news.yandex.ru') ?>"<?php endif; ?>>
<channel>
    <title><?= $escapeXml($arResult['~NAME']) ?></title>
    <link><?= $escapeXml($siteUrl) ?></link>
    <description><?= $escapeXml($arResult['~DESCRIPTION']) ?></description>
    <lastBuildDate><?= date(DATE_RSS) ?></lastBuildDate>
    <ttl><?= (int) $arResult['RSS_TTL'] ?></ttl>
    <?php if (is_array($picture)): ?>
        <?php $imageUrl = CHTTP::URN2URI($picture['SRC'], $serverName); ?>
        <?php if ($withYandex): ?>
            <yandex:logo><?= $escapeXml($imageUrl) ?></yandex:logo>
            <?php
            $squareSize = min((int) $picture['WIDTH'], (int) $picture['HEIGHT']);
            $squarePicture = $squareSize > 0 ? CFile::ResizeImageGet(
                $picture,
                ['width' => $squareSize, 'height' => $squareSize],
                BX_RESIZE_IMAGE_EXACT
            ) : false;
            ?>
            <?php if ($squarePicture): ?>
                <yandex:logo type="square"><?= $escapeXml(CHTTP::URN2URI($squarePicture['src'], $serverName)) ?></yandex:logo>
            <?php endif; ?>
        <?php else: ?>
            <image>
                <title><?= $escapeXml($arResult['~NAME']) ?></title>
                <url><?= $escapeXml($imageUrl) ?></url>
                <link><?= $escapeXml($siteUrl) ?></link>
                <width><?= (int) $picture['WIDTH'] ?></width>
                <height><?= (int) $picture['HEIGHT'] ?></height>
            </image>
        <?php endif; ?>
    <?php endif; ?>
    <?php foreach ($arResult['ITEMS'] as $item): ?>
        <?php $description = trim($item['description']) !== '' ? $item['description'] : ($item['full-text'] ?? ''); ?>
        <item>
            <title><?= $escapeItem($item['title']) ?></title>
            <link><?= $escapeItem($item['link']) ?></link>
            <description><?= $escapeItem($description) ?></description>
            <?php if (is_array($item['enclosure'])): ?>
                <enclosure url="<?= $escapeItem($item['enclosure']['url']) ?>" length="<?= $escapeItem($item['enclosure']['length']) ?>" type="<?= $escapeItem($item['enclosure']['type']) ?>"/>
            <?php endif; ?>
            <?php if ($item['category'] !== ''): ?>
                <category><?= $escapeItem($item['category']) ?></category>
            <?php endif; ?>
            <?php if ($withYandex): ?>
                <yandex:full-text><?= $escapeItem($item['full-text']) ?></yandex:full-text>
            <?php endif; ?>
            <pubDate><?= $escapeItem($item['pubDate']) ?></pubDate>
        </item>
    <?php endforeach; ?>
</channel>
</rss>
