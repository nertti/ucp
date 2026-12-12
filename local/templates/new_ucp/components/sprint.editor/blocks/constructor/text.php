<?php 
/** @var $block array */
?>
<div class="text">
<?= UcpContentTypography::sanitizeSprintText(trim((string)($block['value'] ?? ''))) ?>
</div>
