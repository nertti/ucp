<?php /** @var $block array */ ?><?php
$image = Sprint\Editor\Blocks\Image::getImage(
    $block, [
        'width'  => 1024,
        'height' => 1024,
        'exact'  => 0,
        //'jpg_quality' => 75
    ]
);
?><?php if ($image) { ?>
    <img loading="lazy" alt="<?= $image['DESCRIPTION'] ?>" src="<?= $image['SRC'] ?>">
<?php } ?>
