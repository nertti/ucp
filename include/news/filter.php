<?php

$categories = $filterOptions['category'];
$sections = $filterOptions['section'];
?>

<div class="page__sidebar-content" data-fls-dynamic=".page__sidebar-content-mobile,950, 1">

    <div data-fls-spollers class="spollers">

        <!-- Категории -->
        <details class="spollers__item" data-fls-spollers-open>
            <summary class="spollers__title">
                Категории новостей
            </summary>

            <div class="spollers__body">
                <ul>
                    <?php foreach ($categories as $category):
                        $id = (string)$category['ID'];
                        $selected = in_array($id, $newsState['category'], true);
                        $next = $selected ? array_diff($newsState['category'], [$id]) : [...$newsState['category'], $id];
                        ?>
                        <li>
                            <a
                                    href="<?= htmlspecialcharsbx(UcpNewsSearch::url($newsState, ['category' => array_values($next)])) ?>"
                                    class="news-filter-category<?= $selected ? ' checked' : '' ?>"
                                    <?= $selected ? 'aria-current="true"' : '' ?>
                                    data-category="<?= (int)$category['ID'] ?>"
                            >
                                <span><?= htmlspecialcharsbx($category['VALUE']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>

                </ul>
            </div>
        </details>


        <!-- Институты и филиалы -->
        <details class="spollers__item" data-fls-spollers-open>
            <summary class="spollers__title">
                Институты
            </summary>

            <div class="spollers__body">
                <ul>
                    <?php foreach ($sections as $section):
                        $id = (string)$section['ID'];
                        $selected = in_array($id, $newsState['section'], true);
                        $next = $selected ? array_diff($newsState['section'], [$id]) : [...$newsState['section'], $id];
                        ?>
                        <li>
                            <a
                                    href="<?= htmlspecialcharsbx(UcpNewsSearch::url($newsState, ['section' => array_values($next)])) ?>"
                                    class="news-filter-section<?= $selected ? ' checked' : '' ?>"
                                    <?= $selected ? 'aria-current="true"' : '' ?>
                                    data-section="<?= (int)$section['ID'] ?>"
                            >
                                <span><?= htmlspecialcharsbx($section['NAME']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>

                </ul>
            </div>
        </details>

    </div>
</div>