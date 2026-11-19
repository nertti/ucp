<?php
/**
 * @var $block array
 * @var $this SprintEditorBlocksComponent
 */
?>

<?php
//echo '<pre>';
//print_r($block);
//echo '</pre>';
//?>
<div class="swiper-slide _center">
    <div class="universities__slider-content">
        <div class="universities__slider-info">
            <h2 class="title-two">
                <a href="<?= $block['button_link']['url'] ?>"><?= $block['htag']['value'] ?></a>
            </h2>

            <?= $block['text']['value'] ?>

            <a href="<?= $block['button_link']['url'] ?>" class="button-detail">
                <span><?= $block['button_link']['title'] ?></span>
                <?= ucpSiteIcon('lucide:chevron-right', '24', '24') ?>
            </a>
        </div>
    </div>
    <div class="universities__slider-wrapper">
        <a href="#" class="universities__slider-img">
            <?= ucpResponsiveImage($block['image']['file'], [480, 768, 1280], '(max-width: 768px) 100vw, 650px', $block['image']['htag']['value'] ?? '', [], true) ?>
        </a>
        <div class="universities__slider-action">
            <button class="universities__slider-button-prev swiper-button-prev">
                <?= ucpSiteIcon('lucide:chevron-left', '24', '24') ?>
            </button>
            <button class="universities__slider-button-next swiper-button-next">
                <?= ucpSiteIcon('lucide:chevron-right', '24', '24') ?>
            </button>
        </div>
        <div class="universities__slider-slider-pagination"></div>
    </div>
</div>


