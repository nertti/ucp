<?php
$tiles = [
    ['Институт профессионального образования', 'institut-professionalnogo-obrazovaniya', 'universitiesBranches1.webp'],
    ['Институт переподготовки и повышения квалификации', 'institut-perepodgotovki-i-povysheniya-kvalifikatsii', 'universitiesBranches2.webp'],
    ['Институт теории и практики безопасности жизнедеятельности', 'institut-teorii-i-praktiki-bezopasnosti-zhiznedeyatelnosti', 'universitiesBranches3.webp'],
    ['Научно-исследовательский институт пожарной безопасности и чрезвычайных ситуаций', 'nauchno-issledovatelskiy-institut-pozharnoy-bezopasnosti-i-problem-chrezvychaynykh-situatsiy', 'universitiesBranches4.webp'],
    ['Лицей МЧС', 'litsey-mchs', 'universitiesBranches5.webp'],
    ['Факультеты', 'faculties', 'universities.webp'],
];
?>
<section class="home-institutes" aria-labelledby="home-institutes-title">
    <h2 class="title-two" id="home-institutes-title">Факультеты и институты</h2>
    <ul class="home-institutes__grid">
        <?php foreach ($tiles as [$name, $section, $image]): ?>
            <li>
                <a href="/structure/<?= htmlspecialcharsbx($section) ?>/">
                    <img src="<?= SITE_TEMPLATE_PATH ?>/assets/img/main/<?= htmlspecialcharsbx($image) ?>" alt="" loading="lazy" decoding="async">
                    <span class="text-caption"><?= htmlspecialcharsbx($name) ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
