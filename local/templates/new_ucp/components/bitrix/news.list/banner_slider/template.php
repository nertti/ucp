<section class="preview bvi-hide">
    <div class="preview-slider swiper" data-fls-slider>
        <div class="swiper-wrapper">
            <?php
            $firstBanner = reset($arResult['ITEMS']);
            $firstBackground = $firstBanner['PROPERTIES']['BACKGROUND_IMAGE']['VALUE'] ?? null;
            foreach ($arResult['ITEMS'] as $arItem):
                $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

                $properties = $arItem['PROPERTIES'];

                $firstSlide = $arItem['ID'] === $firstBanner['ID'];
                $backgroundImage = $properties['BACKGROUND_IMAGE']['VALUE'] ?? null;
                $image = $properties['IMAGE']['VALUE'] ?? null;
                $slideStyle = ($properties['VIEW_GRADIENT']['VALUE_XML_ID'] ?? '') === 'Y' ? '' : ' without-gradient';
                $backgroundAttributes = $firstSlide ? ['loading' => 'eager', 'fetchpriority' => 'high'] : [];

                $video = !empty($properties['VIDEO']['VALUE'])
                        ? CFile::GetPath($properties['VIDEO']['VALUE'])
                        : '';

                $buttons = [];

                if (!empty($properties['BUTTONS']['VALUE'])) {

                    $values = is_array($properties['BUTTONS']['VALUE'])
                            ? $properties['BUTTONS']['VALUE']
                            : [$properties['BUTTONS']['VALUE']];

                    $descriptions = is_array($properties['BUTTONS']['DESCRIPTION'])
                            ? $properties['BUTTONS']['DESCRIPTION']
                            : [$properties['BUTTONS']['DESCRIPTION']];

                    foreach ($values as $key => $value) {
                        if (trim($value) === '') {
                            continue;
                        }

                        $buttons[] = [
                                'TEXT' => $value,
                                'LINK' => $descriptions[$key] ?? '',
                        ];
                    }
                }
                if (empty($buttons) && !empty($properties['LINK']['VALUE'])) {
                    $buttons[] = [
                            'TEXT' => $arItem['NAME'],
                            'LINK' => $properties['LINK']['VALUE'],
                    ];
                }
                ?>
                <div id="<?= $this->GetEditAreaId($arItem['ID']); ?>" class="swiper-slide">
                    <?php if ($video): ?>
                        <div class="preview-slider-video<?= $slideStyle ?>">
                            <?= ucpResponsiveImage($backgroundImage ?: $firstBackground, [480, 768, 1280, 1920], '100vw', '',
                                $backgroundAttributes + ['class' => 'preview-slider-video-poster'], !$firstSlide) ?>
                            <video
                                    data-hero-video="<?= htmlspecialcharsbx($video) ?>"
                                    playsinline
                                    loop
                                    muted
                                    preload="none"
                            ></video>
                        </div>
                        <div class="preview-slider-logo-wrapper">
                            <div class="home__container">
                                <?= ucpResponsiveImage($image, [480, 960, 1440], '(max-width: 768px) 94vw, 1200px', $arItem['NAME'],
                                    ['class' => 'preview-slider-logo'], !$firstSlide) ?>
                                <button class="preview-slider-video-play" type="button" data-hero-play>
                                    <?= ucpSiteIcon('lucide:play', '20', '20') ?>
                                    <span>Воспроизвести видео</span>
                                </button>
                            </div>
                        </div>
                        <div class="preview-slider-video-mute-wrapper">
                            <div class="home__container">
                                <button class="preview-slider-video-mute" type="button" aria-label="Включить звук" data-hero-sound hidden>
                                    <?= ucpSiteIcon('mdi:mute', '24', '24') ?>
                                </button>
                            </div>
                        </div>
                    <?php elseif ($backgroundImage): ?>
                        <div class="preview-slider-img<?= $slideStyle ?>">
                            <?= ucpResponsiveImage($backgroundImage, [480, 768, 1280, 1920], '100vw', $arItem['NAME'],
                                $backgroundAttributes, !$firstSlide) ?>
                        </div>
                        <?php if ($image): ?>
                            <div class="preview-slider-logo-wrapper">
                                <div class="home__container">
                                    <?= ucpResponsiveImage($image, [480, 960, 1440], '(max-width: 768px) 94vw, 1200px', $arItem['NAME'],
                                        ['class' => 'preview-slider-logo'], !$firstSlide) ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php
                    // Текст и кнопки выводим только если нет VIDEO и IMAGE
                    if (!$video && !$image):
                        ?>
                        <div class="preview-slider-content">
                            <div class="preview__container">
                                <h1 class="title-one">
                                    <?= htmlspecialcharsbx($arItem['NAME']) ?>
                                </h1>
                                <?php if ($buttons): ?>
                                    <div class="preview-slider-content__action">
                                        <?php foreach ($buttons as $key => $button): ?>
                                            <?php if (!$button['LINK']) continue; ?>
                                            <a href="<?= htmlspecialcharsbx($button['LINK']) ?>"
                                               class="<?= $key === 0 ? 'button-blue' : 'button-white' ?>">
                                    <span>
                                        <?= htmlspecialcharsbx($button['TEXT']) ?>
                                    </span>
                                                <?= ucpSiteIcon('lucide:chevron-right', '24', '24') ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="preview-slider-pagination"></div>
    </div>
</section>
