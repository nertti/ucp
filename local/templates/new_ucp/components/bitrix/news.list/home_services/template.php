<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$this->setFrameMode(true);
$catalogUrl = '/services/';
$assetPath = $templateFolder . '/assets/';
?>

<div class="home-services-content">
    <div class="title-block home-services-title">
        <h2 class="title-two">Услуги</h2>
        <a href="<?= $catalogUrl ?>" class="button-all">
            <span>Все услуги</span>
            <?= ucpSiteIcon('lucide:arrow-right', '22', '22') ?>
        </a>
    </div>

    <ul class="home-service-directions">
        <?php foreach ($arResult['DIRECTIONS'] as $direction): ?>
            <?php
            [$fallbackImage, $iconName] = $direction['TILE_DESIGN'] ?? [null, 'lucide:briefcase-business'];
            $sectionImage = ucpResponsiveImage(
                (int)($direction['UF_HOME_TILE_BACKGROUND'] ?? 0),
                [360, 720],
                '(max-width: 670px) 50vw, (max-width: 980px) 33vw, 310px',
                '',
                ['class' => 'home-service-direction__image']
            );
            ?>
            <li>
                <a href="<?= $catalogUrl ?>?section%5B%5D=<?= (int)$direction['ID'] ?>" class="home-service-direction">
                    <?php if ($sectionImage !== ''): ?>
                        <?= $sectionImage ?>
                    <?php elseif ($fallbackImage !== null): ?>
                        <img class="home-service-direction__image" src="<?= htmlspecialcharsbx($assetPath . $fallbackImage) ?>" alt="" loading="lazy" decoding="async">
                    <?php endif; ?>
                    <span class="home-service-direction__icon"><?= ucpSiteIcon($iconName, '44', '44') ?></span>
                    <span class="home-service-direction__title"><?= htmlspecialcharsbx($direction['NAME']) ?></span>
                    <span class="home-service-direction__arrow"><?= ucpSiteIcon('lucide:arrow-right', '20', '20') ?></span>
                </a>
            </li>
        <?php endforeach; ?>
        <li>
            <a href="<?= $catalogUrl ?>" class="home-service-direction home-service-direction--all">
                <img class="home-service-direction__image" src="<?= htmlspecialcharsbx($assetPath . 'all-services.webp') ?>" alt="" loading="lazy" decoding="async">
                <span class="home-service-direction__title">Все услуги</span>
                <span class="home-service-direction__arrow"><?= ucpSiteIcon('lucide:arrow-right', '22', '22') ?></span>
            </a>
        </li>
    </ul>

    <?php if ($arResult['ITEMS']): ?>
        <section class="home-popular-services" aria-labelledby="home-popular-services-title" data-home-services-carousel>
            <div class="title-block home-services-title">
                <h3 class="title-two" id="home-popular-services-title">Популярные услуги</h3>
                <a href="<?= $catalogUrl ?>" class="button-all home-popular-services__catalog-link">
                    <span>Все услуги</span>
                    <?= ucpSiteIcon('lucide:arrow-right', '22', '22') ?>
                </a>
                <div class="home-popular-services__controls" data-carousel-controls hidden>
                    <button type="button" data-carousel-prev aria-label="Предыдущие услуги" aria-controls="home-popular-services-track">
                        <?= ucpSiteIcon('lucide:chevron-left', '26', '26') ?>
                    </button>
                    <button type="button" data-carousel-next aria-label="Следующие услуги" aria-controls="home-popular-services-track">
                        <?= ucpSiteIcon('lucide:chevron-right', '26', '26') ?>
                    </button>
                </div>
            </div>
            <ul class="home-popular-services__track" id="home-popular-services-track" data-carousel-track>
                <?php
                $cardWords = [];
                $cardQuery = null;
                foreach ($arResult['ITEMS'] as $item) {
                    $this->AddEditAction($item['ID'], $item['EDIT_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_EDIT'));
                    $direction = $item['HOME_DIRECTION'];
                    $iconName = strtolower($direction['CODE'] ?? '') === 'ispytatelnaya-deyatelnost'
                        ? 'famicons:flask-outline' : ($direction['TILE_DESIGN'][1] ?? '');
                    $card = [
                        'id' => $item['ID'],
                        'name' => trim($item['~NAME'] ?? $item['NAME']),
                        'url' => $item['DETAIL_PAGE_URL'],
                        'picture' => ($item['PREVIEW_PICTURE'] ?? null) ?: ($item['DETAIL_PICTURE'] ?? null),
                        'icon' => '',
                        'iconName' => $iconName,
                        'badge' => (string)($item['PROPERTIES']['TAG']['~VALUE'] ?? $item['PROPERTIES']['TAG']['VALUE'] ?? ''),
                        'description' => $item['HOME_DESCRIPTION'],
                        'tags' => $item['HOME_TAGS'],
                        'formButton' => UcpServiceForm::buttonLabel($item['PROPERTIES']),
                    ];
                    $editId = $this->GetEditAreaId($item['ID']);
                    require $_SERVER['DOCUMENT_ROOT'] . '/include/services/card.php';
                }
                ?>
            </ul>
        </section>
    <?php endif; ?>
</div>
