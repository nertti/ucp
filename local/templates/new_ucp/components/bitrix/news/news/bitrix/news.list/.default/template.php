<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
require_once $_SERVER['DOCUMENT_ROOT'] . '/include/news/search.php';
$newsState = $arParams['NEWS_FILTER_STATE'] ?? UcpNewsSearch::state([]);
$words = UcpSearchText::words(UcpNewsSearch::query($newsState));
?>
<?php if (!empty($arResult["ITEMS"])): ?>
    <ul class="news__list">
        <?php foreach ($arResult["ITEMS"] as $arItem):
            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
            $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
            ?>
            <li id="<?= $this->GetEditAreaId($arItem['ID']); ?>" class="news__list-item<?= $words ? ' search-matched-result' : '' ?>">
                <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="news__list-item-img">
                    <img src="<?= $arItem['PREVIEW_PICTURE']['SRC'] ?>" alt="<?= $arItem['NAME'] ?>"
                         title="<?= $arItem['NAME'] ?>" loading="lazy"/>
                    <?php if (!empty($arItem['ICON'])): ?>
                        <div class="icon">
                            <?= $arItem['ICON'] ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($arItem['PROPERTIES']['VIEW_ON_MAIN']['VALUE_XML_ID'] == 'Y'): ?>
                        <div class="label">
                            <span>Главная новость</span>
                        </div>
                    <?php endif; ?>

                </a>
                <div class="news__list-item-info">
                    <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="news__list-item-info-content">
                        <div class="date">
                            <iconify-icon icon="lsicon:calendar-outline" width="18" height="18"
                                          noobserver></iconify-icon>
                            <span><?= htmlspecialcharsbx($arItem['DISPLAY_ACTIVE_FROM'] ?: FormatDate('d.m.Y', MakeTimeStamp($arItem['DATE_CREATE']))) ?></span>
                        </div>
                        <h5>
                            <?= UcpSearchText::highlight($arItem['~NAME'] ?? $arItem['NAME'], $words) ?>
                        </h5>
                        <p>
                            <?= $words
                                ? UcpSearchText::highlight(UcpSearchText::excerpt(UcpNewsSearch::paragraphs($arItem), $words), $words)
                                : htmlspecialcharsbx($arItem['TEXT']) ?>
                        </p>
                    </a>
                    <?php if (!empty($arItem['HASHTAGS']['TAGS'])): ?>
                        <ul class="hashtags">
                            <?php foreach ($arItem['HASHTAGS']['TAGS'] as $hashtagTag): ?>
                                <li class="hashtags__item">
                                    <?php $tagId = (string)$hashtagTag['UF_XML_ID']; ?>
                                    <a
                                            class="news-filter-tag"
                                            data-tag="<?= htmlspecialcharsbx($tagId) ?>"
                                            data-name="<?= htmlspecialcharsbx($hashtagTag['NAME']) ?>"
                                            href="<?= htmlspecialcharsbx(UcpNewsSearch::url($newsState, [
                                                'tag' => in_array($tagId, $newsState['tag'], true) ? [] : [$tagId],
                                                'tag_search' => '',
                                            ])) ?>"
                                    >
                                        #<?= UcpSearchText::highlight($hashtagTag['NAME'], $words) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>


                    <?php if (!empty($arItem['HASHTAGS']['PROJECTS'])): ?>
                        <ul class="hashtags">
                            <?php foreach ($arItem['HASHTAGS']['PROJECTS'] as $hashtagProject): ?>
                                <li class="hashtags__item">
                                    <a
                                            class="news-filter-project"
                                            data-project="<?= htmlspecialcharsbx($hashtagProject['UF_XML_ID']) ?>"
                                            data-name="<?= htmlspecialcharsbx($hashtagProject['NAME']) ?>"
                                            href="<?= htmlspecialcharsbx(UcpNewsSearch::url($newsState, ['project' => [(string)$hashtagProject['UF_XML_ID']]])) ?>"
                                    >
                                        #<?= htmlspecialcharsbx($hashtagProject['NAME']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if (!empty($arItem['PROPERTIES']['IS_PROJECT']['VALUE_XML_ID']) && false): //Принято скрыть из списка, но вдруг пригодится?>
                        <ul class="hashtags">
                            <li class="hashtags__item">
                                <a
                                        class="news-filter-project"
                                        data-is-project="126"
                                        href="<?= htmlspecialcharsbx(UcpNewsSearch::url($newsState, [
                                            'is-project' => in_array('126', $newsState['is-project'], true) ? [] : ['126'],
                                        ])) ?>"
                                >
                                    #Проект
                                </a>
                            </li>
                        </ul>
                    <?php endif; ?>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php if ($arParams["DISPLAY_BOTTOM_PAGER"]): ?>
        <?php echo $arResult["NAV_STRING"]; ?>
    <?php endif; ?>
<?php else: ?>
    <p class="text">По вашему запросу ничего не найдено</p>
<?php endif; ?>
