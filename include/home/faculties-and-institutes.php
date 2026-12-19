<?php
$tiles = [
    ["Институт профессиональ\u{00AD}ного образования", 'institut-professionalnogo-obrazovaniya', 'universitiesBranches1.webp'],
    ['Институт переподготовки и повышения квалификации', 'institut-perepodgotovki-i-povysheniya-kvalifikatsii', 'universitiesBranches2.webp'],
    ["Институт теории и практики безопасности жизнедеятель\u{00AD}ности", 'institut-teorii-i-praktiki-bezopasnosti-zhiznedeyatelnosti', 'universitiesBranches3.webp'],
    ["Научно-исследователь\u{00AD}ский институт пожарной безопасности и чрезвычайных ситуаций", 'nauchno-issledovatelskiy-institut-pozharnoy-bezopasnosti-i-problem-chrezvychaynykh-situatsiy', 'universitiesBranches4.webp'],
    ['Лицей МЧС', 'litsey-mchs', 'universitiesBranches5.webp'],
    ['Факультеты', 'faculties', 'universities.webp'],
];
?>
<section class="home-institutes" aria-labelledby="home-institutes-title">
    <h2 class="title-two" id="home-institutes-title">Факультеты и институты</h2>
    <ul class="home-institutes__grid">
        <?php foreach ($tiles as [$name, $section, $image]): ?>
            <li class="home__feed-news-item">
                <a href="/structure/<?= htmlspecialcharsbx($section) ?>/">
                    <div class="home__feed-news-item-img">
                        <img src="<?= SITE_TEMPLATE_PATH ?>/assets/img/main/<?= htmlspecialcharsbx($image) ?>" alt="" loading="lazy" decoding="async">
                    </div>
                    <div class="home__feed-news-info">
                        <p><?= htmlspecialcharsbx($name) ?></p>
                    </div>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
