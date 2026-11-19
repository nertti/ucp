<?php /** @var $block array */ ?>
<?php if (!empty($block['title']) && !empty($block['url']) && preg_match('#^(https?:|mailto:|/)#i', (string)$block['url'])): ?>
<div class="button-wrapper">
    <a href="<?= htmlspecialcharsbx($block['url']) ?>" class="button-blue" <?php if (!empty($block['target'])): ?>target="<?= htmlspecialcharsbx($block['target']) ?>" <?php endif; ?>>
        <span><?= htmlspecialcharsbx($block['title']) ?></span>
        <?= ucpSiteIcon('lucide:chevron-right', '24', '24') ?>
    </a>
</div>
<?php endif;?>