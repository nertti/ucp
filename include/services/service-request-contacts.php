<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

// Общие значения для услуг, у которых соответствующее поле на вкладке «Заявка» пустое.
// null — использовать значение из справочника «Контакты в формах услуг».
// Укажите текст в кавычках, чтобы заменить значение, или '' для пустого поля.
$overrides = [
    'heading' => 'Свяжитесь с нами',
    'name' => null,    // Название организации
    'phone' => null,   // Телефон
    'email' => null,   // Электронная почта
    'hours' => null,   // Режим работы
    'address' => null, // Адрес
];
$contacts = ($service['contactOverrides'] ?? []) + array_filter($overrides, 'is_string') + $contacts;
$e = 'htmlspecialcharsbx';
?>
<aside class="service-request-contacts" aria-label="Контакты университета">
    <div class="service-request-contacts-header">
        <h3><?= $e($contacts['heading']) ?></h3>
        <p><?= $e($contacts['name']) ?></p>
    </div>
    <dl class="service-request-contacts-list">
        <?php if ($contacts['phone'] !== ''): ?>
            <div>
                <dt><?= $e($service['contactLabels']['phone'] ?? 'Телефон') ?></dt>
                <dd>
                    <?= ucpSiteIcon('carbon:phone-filled') ?>
                    <a href="tel:<?= $e(preg_replace('/[^+0-9]/', '', $contacts['phone'])) ?>"><?= $e($contacts['phone']) ?></a>
                </dd>
            </div>
        <?php endif; ?>
        <?php if ($contacts['email'] !== ''): ?>
            <div>
                <dt><?= $e($service['contactLabels']['email'] ?? 'Электронная почта') ?></dt>
                <dd>
                    <?= ucpSiteIcon('ic:baseline-mail') ?>
                    <a href="mailto:<?= $e($contacts['email']) ?>"><?= $e($contacts['email']) ?></a>
                </dd>
            </div>
        <?php endif; ?>
        <?php if ($contacts['hours'] !== ''): ?>
            <div>
                <dt><?= $e($service['contactLabels']['hours'] ?? 'Режим работы') ?></dt>
                <dd>
                    <?= ucpSiteIcon('lucide:clock') ?>
                    <span><?= $e($contacts['hours']) ?></span>
                </dd>
            </div>
        <?php endif; ?>
        <?php if ($contacts['address'] !== ''): ?>
            <div>
                <dt><?= $e($service['contactLabels']['address'] ?? 'Адрес') ?></dt>
                <dd>
                    <?= ucpSiteIcon('mdi:map-marker') ?>
                    <address><?= $e($contacts['address']) ?></address>
                </dd>
            </div>
        <?php endif; ?>
    </dl>
    <?php if (isset($renderQuestionButton)) { $renderQuestionButton(); } ?>
</aside>
