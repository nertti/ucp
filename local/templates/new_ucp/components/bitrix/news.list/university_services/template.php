<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$this->setFrameMode(true);
?>
<?php if($arResult["ITEMS"]):?>
<section class="page__services">
    <div class="title-block">
        <h2 class="title-two">
            <a href="">Услуги</a>
        </h2>
        <a href="/services/?institute=<?=$arParams["SECTION_SERVICES"]?>" class="button-all">
            <span>Все услуги</span>
            <iconify-icon icon="lucide:chevron-right" width="24" height="24" noobserver=""></iconify-icon>
        </a>
    </div>
    <ul class="services__main-list">
        <?php require $_SERVER['DOCUMENT_ROOT'] . '/include/services/component-cards.php'; ?>
    </ul>
</section>
<?php endif; ?>
