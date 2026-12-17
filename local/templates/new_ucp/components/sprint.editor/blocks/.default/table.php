<?php /** @var $block array */ ?>
<div class="page__info-group">
    <table>
        <?php foreach ($block['rows'] as $cols) { ?>
            <tr>
                <?php foreach ($cols as $col) {
                    $col = Sprint\Editor\Blocks\Table::prepareColumn($col, false); ?>
                    <td <?php if ($col['class']){ ?>class="<?= htmlspecialcharsbx($col['class']) ?>"<?php } ?>
                        <?php if ($col['style']){ ?>style="<?= htmlspecialcharsbx($col['style']) ?>"<?php } ?>
                        <?php if ($col['colspan']){ ?>colspan="<?= $col['colspan'] ?>"<?php } ?>
                        <?php if ($col['rowspan']){ ?>rowspan="<?= $col['rowspan'] ?>"<?php } ?>
                    ><?= UcpContentTypography::sanitizeSprintTableCell((string)($col['text'] ?? '')) ?></td>
                <?php } ?>
            </tr>
        <?php } ?>
    </table>
</div>
