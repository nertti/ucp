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
                <?php foreach ($arResult['ITEMS'] as $item): ?>
                    <?php
                    $this->AddEditAction($item['ID'], $item['EDIT_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_EDIT'));
                    $url = $item['DETAIL_PAGE_URL'];
                    $name = trim($item['~NAME'] ?? $item['NAME']);
                    $direction = $item['HOME_DIRECTION'];
                    $iconName = $direction['TILE_DESIGN'][1] ?? 'lucide:briefcase-business';
                    $formButton = UcpServiceForm::buttonLabel($item['PROPERTIES']);
                    if (strtolower($direction['CODE'] ?? '') === 'ispytatelnaya-deyatelnost') {
                        $iconName = 'famicons:flask-outline';
                    }
                    ?>
                    <li class="home-service-card" id="<?= $this->GetEditAreaId($item['ID']) ?>">
                        <div class="home-service-card__cover">
                            <?= ucpResponsiveImage(
                                $item['PREVIEW_PICTURE'] ?: $item['DETAIL_PICTURE'],
                                [360, 720],
                                '(max-width: 530px) 100vw, (max-width: 740px) 50vw, (max-width: 980px) 33vw, 310px',
                                ''
                            ) ?>
                            <span class="home-service-card__icon"><?= ucpSiteIcon($iconName, '26', '26') ?></span>
                        </div>
                        <div class="home-service-card__content">
                            <h4 class="home-service-card__title"><?= htmlspecialcharsbx($name) ?></h4>
                            <?php if ($item['HOME_DESCRIPTION'] !== ''): ?>
                                <p class="home-service-card__description"><?= htmlspecialcharsbx($item['HOME_DESCRIPTION']) ?></p>
                            <?php endif; ?>
                            <?php if ($item['HOME_TAGS']): ?>
                                <ul class="home-service-card__tags">
                                    <?php foreach ($item['HOME_TAGS'] as $tag): ?>
                                        <li>#<?= htmlspecialcharsbx(ltrim($tag, '#')) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <div class="home-service-card__actions">
                                <?php if ($formButton !== ''): ?>
                                    <button type="button" class="home-service-card__button home-service-card__registration"
                                            data-service-form="<?= (int)$item['ID'] ?>" aria-haspopup="dialog"
                                            aria-label="<?= htmlspecialcharsbx($formButton . ' — ' . $name) ?>">
                                        <?= ucpSiteIcon('lsicon:calendar-outline', '19', '19') ?>
                                        <span><?= htmlspecialcharsbx($formButton) ?></span>
                                    </button>
                                <?php endif; ?>
                                <a class="home-service-card__button home-service-card__link<?= $formButton !== '' ? ' home-service-card__button--secondary' : '' ?>"
                                   href="<?= htmlspecialcharsbx($url) ?>"
                                   aria-label="<?= htmlspecialcharsbx('Подробнее об услуге «' . $name . '»') ?>">
                                    <?= ucpSiteIcon('lucide:external-link', '16', '16') ?>
                                    <span>Подробнее</span>
                                </a>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>
</div>
