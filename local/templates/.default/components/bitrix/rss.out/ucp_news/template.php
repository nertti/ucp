<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */
$this->setFrameMode(false);

$escapeXml = static fn ($value): string => htmlspecialchars(
        (string) $value,
        ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE | ENT_DISALLOWED,
        SITE_CHARSET
);
$escapeItem = static fn ($value): string => $escapeXml(htmlspecialcharsback((string) $value));
$plainText = static function (string $html): string {
    // HTML source line breaks are whitespace. Block tags and <br> mark visible breaks.
    if (preg_match('~<[a-z][a-z0-9]*\b[^>]*>~i', $html)) {
        $html = str_replace(["\r\n", "\r", "\n"], ' ', $html);
    }

    $html = preg_replace(
            ['~</?(?:p|div|h[1-6]|blockquote|ul|ol)\b[^>]*>~i', '~<br\b[^>]*>|</li\s*>~i'],
            ["\n\n", "\n"],
            $html
    ) ?? $html;
    $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, SITE_CHARSET);
    $text = preg_replace(['/\h+/u', '/ *\R */u', '/\n{3,}/'], [' ', "\n", "\n\n"], $text) ?? $text;

    return trim($text);
};

$serverName = $arResult['~SERVER_NAME'] ?: $arResult['SERVER_NAME'];
$siteUrl = CHTTP::URN2URI('/', $serverName);
$feedUrl = CHTTP::URN2URI('/rss/', $serverName);
$logoUrl = CHTTP::URN2URI('/rss/logo.png', $serverName);
$title = 'RSS УГЗ МЧС Беларуси';
$channelDescription = $plainText((string) $arResult['~DESCRIPTION']) ?: 'Новости Университета гражданской защиты МЧС Беларуси';
$latestPubDate = $arResult['ITEMS'][0]['pubDate'] ?? '';

echo '<?xml version="1.0" encoding="' . SITE_CHARSET . '"?>' . "\n";
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <atom:link href="<?= $escapeXml($feedUrl) ?>" rel="self" type="application/rss+xml"/>
        <link><?= $escapeXml($siteUrl) ?></link>
        <title><?= $escapeXml($title) ?></title>
        <language>ru-ru</language>
        <description><?= $escapeXml($channelDescription) ?></description>
        <copyright>© Университет гражданской защиты МЧС Беларуси, <?= date('Y') ?></copyright>
        <category>Новости</category>
        <?php if ($latestPubDate !== ''): ?>
            <pubDate><?= $escapeItem($latestPubDate) ?></pubDate>
        <?php endif; ?>
        <lastBuildDate><?= date(DATE_RSS) ?></lastBuildDate>
        <ttl><?= (int) $arResult['RSS_TTL'] ?></ttl>
        <image>
            <url><?= $escapeXml($logoUrl) ?></url>
            <title><?= $escapeXml($title) ?></title>
            <link><?= $escapeXml($siteUrl) ?></link>
            <height>114</height>
            <width>114</width>
        </image>
        <?php foreach ($arResult['ITEMS'] as $item): ?>
            <?php
            $description = $plainText(htmlspecialcharsback($item['description']));
            if ($description === '') {
                $description = $plainText($item['ELEMENT']['DETAIL_TEXT'] ?? '');
            }
            $descriptionHtml = htmlspecialchars($description, ENT_NOQUOTES | ENT_SUBSTITUTE, SITE_CHARSET);
            if ($descriptionHtml !== '') {
                // Preserve line breaks for readers that strip HTML tags.
                $descriptionHtml = '<p>' . strtr($descriptionHtml, [
                                "\n\n" => "</p>\n\n<p>",
                                "\n" => "<br>\n",
                        ]) . '</p>';
            }
            $link = $escapeItem($item['link']);
            $photo = null;
            foreach (['arr_PREVIEW_PICTURE', 'arr_DETAIL_PICTURE'] as $field) {
                $picture = $item['ELEMENT'][$field] ?? null;
                if (!empty($picture['SRC'])
                        && (int) ($picture['FILE_SIZE'] ?? 0) > 0
                        && stripos($picture['CONTENT_TYPE'] ?? '', 'image/') === 0) {
                    $photo = $picture;
                    break;
                }
            }
            ?>
            <item>
                <title><?= $escapeItem($item['title']) ?></title>
                <description><?= $escapeXml($descriptionHtml) ?></description>
                <guid><?= $link ?></guid>
                <link><?= $link ?></link>
                <category><?= $escapeItem(trim($item['category']) ?: 'Новости') ?></category>
                <pubDate><?= $escapeItem($item['pubDate']) ?></pubDate>
                <?php if ($photo !== null): ?>
                    <enclosure url="<?= $escapeXml(CHTTP::URN2URI($photo['SRC'], $serverName)) ?>" length="<?= (int) $photo['FILE_SIZE'] ?>" type="<?= $escapeXml($photo['CONTENT_TYPE']) ?>"/>
                <?php endif; ?>
            </item>
        <?php endforeach; ?>
    </channel>
</rss>
