<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$this->setFrameMode(true);
$projects = array_values($arResult['ITEMS'] ?? []);
if (!$projects) {
    return;
}

$previewProjects = array_slice($projects, 0, 5);
$allProjectsUrl = '/news/?is-project=126';
$newsUrls = [];
foreach ($projects as $index => $project) {
    $id = $project['ID'];
    $this->AddEditAction($id, $project['EDIT_LINK'], CIBlock::GetArrayByID($project['IBLOCK_ID'], 'ELEMENT_EDIT'));
    $this->AddDeleteAction($id, $project['DELETE_LINK'], CIBlock::GetArrayByID($project['IBLOCK_ID'], 'ELEMENT_DELETE'), [
        'CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM'),
    ]);

    $property = $project['PROPERTIES']['TAG'] ?? [];
    $tag = trim((string)($property['~VALUE'] ?? $property['VALUE'] ?? ''));
    $newsUrls[$index] = $tag !== '' ? '/news/?project=' . rawurlencode($tag) : '';
}
?>
<section class="home__news home-projects" aria-labelledby="home-projects-title" data-home-projects>
    <div class="home__container">
        <div class="news__slider swiper home-projects__preview" id="home-projects-preview">
            <div class="swiper-wrapper">
                <?php foreach ($previewProjects as $index => $project):
                    $newsUrl = htmlspecialcharsbx($newsUrls[$index]);
                    $image = ucpResponsiveImage($project['PREVIEW_PICTURE'] ?? null, [480, 768, 1280],
                        '(max-width: 768px) 100vw, 680px', $project['~NAME'] ?? $project['NAME'], [], true);
                    ?>
                    <div class="swiper-slide" id="<?= $this->GetEditAreaId($project['ID']) ?>" data-home-project-slide="<?= $index ?>">
                        <div class="news__slider-wrapper">
                            <?php if ($newsUrl && $image): ?>
                                <a href="<?= $newsUrl ?>" class="news__slider-img"><?= $image ?></a>
                            <?php else: ?>
                                <div class="news__slider-img"><?= $image ?></div>
                            <?php endif; ?>
                            <?php if (count($previewProjects) > 1): ?>
                                <div class="news__slider-action">
                                    <button type="button" class="news__slider-button-prev swiper-button-prev" aria-label="Предыдущий проект">
                                        <?= ucpSiteIcon('lucide:chevron-left', '24', '24') ?>
                                    </button>
                                    <button type="button" class="news__slider-button-next swiper-button-next" aria-label="Следующий проект">
                                        <?= ucpSiteIcon('lucide:chevron-right', '24', '24') ?>
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="news__slider-content">
                            <div class="news__slider-info">
                                <h2 class="title-two">
                                    <?php if ($newsUrl): ?>
                                        <a href="<?= $newsUrl ?>"><?= $project['NAME'] ?></a>
                                    <?php else: ?>
                                        <?= $project['NAME'] ?>
                                    <?php endif; ?>
                                </h2>
                                <div class="text"><?= $project['PREVIEW_TEXT'] ?></div>
                                <?php if ($newsUrl): ?>
                                    <a href="<?= $newsUrl ?>" class="button-detail">
                                        <span>Подробнее</span>
                                        <?= ucpSiteIcon('lucide:chevron-right', '24', '24') ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="news__recent-content">
            <a href="<?= $allProjectsUrl ?>" class="button-all" id="home-projects-title">
                <span>Все проекты</span>
                <?= ucpSiteIcon('lucide:chevron-right', '24', '24') ?>
            </a>
            <ul class="news__recent home-projects__list">
                <?php foreach ($projects as $index => $project): ?>
                    <?php if (isset($previewProjects[$index])): ?>
                        <li class="news__recent-item">
                    <?php else: ?>
                        <li class="news__recent-item home-projects__mobile-only" id="<?= $this->GetEditAreaId($project['ID']) ?>">
                    <?php endif; ?>
                        <a class="home-projects__link" href="<?= htmlspecialcharsbx($newsUrls[$index] ?: $allProjectsUrl) ?>"
                           data-home-project-index="<?= $index ?>">
                            <?= ucpResponsiveImage($project['PREVIEW_PICTURE'] ?? null, [240, 480],
                                '(max-width: 900px) 46vw, (max-width: 1300px) 32vw, 293px', '', [], true) ?>
                            <p><?= $project['NAME'] ?></p>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
