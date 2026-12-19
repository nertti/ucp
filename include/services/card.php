<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$e = 'htmlspecialcharsbx';
$image = ucpResponsiveImage(
    $card['picture'],
    [360, 720],
    '(max-width: 530px) 100vw, (max-width: 740px) 50vw, (max-width: 980px) 33vw, 310px',
    ''
);
$iconName = $card['iconName'] ?: 'lucide:briefcase-business';
$visibleTags = array_slice($card['tags'], 0, 3, true);
$headingTag = ($cardHeading ?? '') === 'h2' ? 'h2' : 'h4';
$description = $card['excerpt'] ?? $card['description'];
?>
<li class="service-card<?= $card['foreground'] === '#000000' ? ' service-card--light' : '' ?><?= $cardWords ? ' search-matched-result' : '' ?>"
    data-service-id="<?= (int)$card['id'] ?>" style="--card-bg:<?= $e($card['color']) ?>;--card-fg:<?= $e($card['foreground']) ?>"
    <?= $editId !== '' ? 'id="' . $e($editId) . '"' : '' ?>>
    <div class="service-card__cover<?= $image !== '' ? '' : ' service-card__cover--placeholder' ?>">
        <?= $image ?>
        <span class="service-card__icon" aria-hidden="true">
            <?php if ($card['icon'] !== ''): ?>
                <img src="<?= $e($card['icon']) ?>" alt="" loading="lazy" decoding="async">
            <?php else: ?>
                <?= ucpSiteIcon($iconName, '24', '24') ?>
            <?php endif; ?>
        </span>
        <?php if ($card['badge'] !== ''): ?>
            <span class="service-card__badge"><?= $e($card['badge']) ?></span>
        <?php endif; ?>
    </div>
    <div class="service-card__body">
        <div class="service-card__text">
            <<?= $headingTag ?>><?= UcpSearchText::highlight($card['name'], $cardWords) ?></<?= $headingTag ?>>
            <?php if ($description !== ''): ?>
                <p><?= UcpSearchText::highlight($description, $cardWords) ?></p>
            <?php endif; ?>
        </div>
        <?php if ($visibleTags): ?>
            <ul class="service-card__tags" aria-label="Теги услуги">
                <?php foreach ($visibleTags as $tagId => $tagName): ?>
                    <?php
                    $label = '#' . ltrim($tagName, '#');
                    $useLegacyFilter = ($legacyTagFilter ?? false) && !str_starts_with((string)$tagId, 'text:');
                    ?>
                    <li>
                        <a href="<?= $e(UcpServicesCatalog::url($cardQuery ?? [], ['tag' => (string)$tagId, 'page' => ''])) ?>"
                           <?php if ($cardQuery !== null): ?>data-catalog-link="tag-<?= (int)$card['id'] ?>-<?= $e((string)$tagId) ?>"<?php endif; ?>
                           <?php if ($useLegacyFilter): ?>class="services-filter-tag" data-tag="<?= $e((string)$tagId) ?>" data-name="<?= $e($tagName) ?>"<?php endif; ?>
                           title="<?= $e($label) ?>"><?= UcpSearchText::highlight($label, $cardWords) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <?php if ($card['formButton'] !== '' || $card['url'] !== ''): ?>
            <div class="service-card__actions">
                <?php if ($card['formButton'] !== ''): ?>
                    <button type="button" class="service-card__button service-card__form-button"
                            data-service-form="<?= (int)$card['id'] ?>" aria-haspopup="dialog"
                            aria-label="<?= $e($card['formButton'] . ' — ' . $card['name']) ?>">
                        <?= ucpSiteIcon('lsicon:calendar-outline', '16', '16') ?>
                        <span><?= $e($card['formButton']) ?></span>
                    </button>
                <?php endif; ?>
                <?php if ($card['url'] !== ''): ?>
                    <a class="service-card__button service-card__details" href="<?= $e($card['url']) ?>"
                       aria-label="<?= $e('Подробнее об услуге «' . $card['name'] . '»') ?>">
                        <span>Подробнее</span>
                        <?= ucpSiteIcon('lucide:chevron-right', '16', '16') ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</li>
