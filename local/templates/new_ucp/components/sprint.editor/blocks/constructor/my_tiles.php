<?php
/**
 * @var $block array
 * @var $this SprintEditorBlocksComponent
 */

if (!empty($block['blocks'])):
    ?>

    <style>
        @media (max-width: 650px) {
            .home__feed-nav-item a p {
                font-size: 25px;
                line-height: 30px;
            }
        }
        @media (max-width: 950px) {
            .home__feed-nav-item a p {
                font-size: 15px;
                line-height: 18px;
            }
        }
        .home__feed-nav {
            width: 100%;
            min-width: 0;
        }

        .home__feed-nav-list {
            display: grid;

            /*
             * Карточка старается быть не меньше 220px.
             * При наличии свободного места карточки
             * равномерно растягиваются.
             */
            grid-template-columns: repeat(
            auto-fit,
            minmax(min(220px, 100%), 1fr)
        );

            gap: 16px;

            width: 100%;
            margin: 0;
            padding: 0;

            list-style: none;
        }

        /*
         * Карточка всегда примерно 16:10
         */
        .home__feed-nav-list > li {
            min-width: 0;
            aspect-ratio: 16 / 10;
        }

        /*
         * Растягиваем содержимое блока на всю карточку.
         */
        .home__feed-nav-list > li > * {
            width: 100%;
            height: 100%;
            min-width: 0;
        }


        /*
         * Узкие контейнеры.
         *
         * Если ширина самого блока меньше 450px,
         * автоматически показываем одну карточку.
         */
        @media (max-width: 449px) {
            .home__feed-nav-list {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }
    </style>

    <nav class="home__feed-nav">

        <ul class="home__feed-nav-list">

            <?php foreach ($block['blocks'] as $item): ?>

                <?php $this->includeBlock($item); ?>

            <?php endforeach; ?>

        </ul>

    </nav>

<?php endif; ?>