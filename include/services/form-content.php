<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$e = 'htmlspecialcharsbx';
$isQuestion = $isQuestion ?? false;
$questionButton = $questionButton ?? '';
$renderQuestionButton = static function () use ($service, $questionButton, $e): void {
    if ($questionButton === '') {
        return;
    }
    ?>
    <button type="button" class="button-border service-question-open" data-service-question="<?= (int)$service['id'] ?>" aria-haspopup="dialog">
        <span><?= $e($questionButton) ?></span>
        <?= ucpSiteIcon('lucide:chevron-right') ?>
    </button>
    <?php
};
// Resolve service and shared contacts first so both columns use the same address.
ob_start();
require __DIR__ . '/service-request-contacts.php';
$contactsHtml = ob_get_clean();
?>
<div class="service-request-layout<?= $isQuestion ? ' service-question' : '' ?>" data-service-request-content>
    <div class="service-request-main">
        <header class="service-request-header">
            <?php if (!$isQuestion): ?>
                <p class="service-request-purpose"><?= $e($service['purpose']) ?></p>
            <?php endif; ?>
            <h2 class="title-three" id="service-request-title"><?= $e($service['name']) ?></h2>
            <?php if (!$isQuestion && $contacts['address'] !== ''): ?>
                <address class="service-request-address">
                    <?= ucpSiteIcon('mdi:map-marker', '20', '20') ?>
                    <span><?= $e($contacts['address']) ?></span>
                </address>
            <?php endif; ?>
            <?php if ($service['info'] !== ''): ?>
                <p class="service-request-info"><?= $e($service['info']) ?></p>
            <?php endif; ?>
        </header>
        <form action="/ajax/send-course-form.php" method="post" class="service-request-form">
            <?= bitrix_sessid_post() ?>
            <input type="hidden" name="service_id" value="<?= $service['id'] ?>">
            <?php if ($isQuestion): ?>
                <input type="hidden" name="form_kind" value="question">
            <?php endif; ?>
            <p class="service-request-message" data-service-request-message role="alert" hidden></p>
            <div class="service-request-fields">
                <?php foreach ($service['fields'] as $code => $field):
                    $id = 'service-request-' . $code;
                    $name = 'fields[' . $code . ']';
                    $required = $field['required'] ? 'required' : '';
                    ?>
                    <div class="service-request-field" data-request-field="<?= $e($code) ?>">
                        <?php if ($field['type'] === 'checkboxes'): ?>
                            <fieldset class="service-question-options" aria-describedby="<?= $e($id) ?>-error">
                                <legend><?= $e($field['label']) ?><?php if ($required): ?> <span class="service-request-required" aria-hidden="true">*</span><?php endif; ?></legend>
                                <?php foreach ($field['options'] as $index => $option): ?>
                                    <label>
                                        <input type="checkbox" name="<?= $e($name) ?>[]" id="<?= $e($id) ?>-<?= $index ?>"
                                               value="<?= $e($option) ?>" aria-describedby="<?= $e($id) ?>-error">
                                        <span><?= $e($option) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </fieldset>
                        <?php else: ?>
                            <label for="<?= $e($id) ?>"><?= $e($field['label']) ?><?php if ($required): ?> <span class="service-request-required" aria-hidden="true">*</span><?php endif; ?></label>
                        <?php endif; ?>
                        <?php if ($field['type'] === 'select'): ?>
                            <select class="input" id="<?= $e($id) ?>" name="<?= $e($name) ?>" <?= $required ?> aria-describedby="<?= $e($id) ?>-error">
                                <option value=""><?= $e($field['placeholder'] ?: 'Выберите вариант') ?></option>
                                <?php foreach ($field['options'] as $option): ?>
                                    <option value="<?= $e($option) ?>"><?= $e($option) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php elseif ($field['type'] === 'textarea'): ?>
                            <textarea class="input" rows="4" id="<?= $e($id) ?>" name="<?= $e($name) ?>" maxlength="3000" <?= $required ?>
                                      placeholder="<?= $e($field['placeholder']) ?>" aria-describedby="<?= $e($id) ?>-error"></textarea>
                        <?php elseif ($field['type'] === 'phone'): ?>
                            <div class="service-request-phone">
                                <input class="input" type="tel" name="phone_codes[<?= $e($code) ?>]" value="+375"
                                       pattern="\+[1-9][0-9]{0,2}" maxlength="4" inputmode="tel" autocomplete="tel-country-code" aria-label="Код страны">
                                <input class="input" type="tel" id="<?= $e($id) ?>" name="<?= $e($name) ?>" autocomplete="tel-national"
                                       maxlength="30" <?= $required ?> aria-describedby="<?= $e($id) ?>-error">
                            </div>
                        <?php elseif ($field['type'] === 'tel'): ?>
                            <input class="input" type="tel" id="<?= $e($id) ?>" name="<?= $e($name) ?>" autocomplete="tel"
                                   placeholder="<?= $e($field['placeholder']) ?>" maxlength="30" <?= $required ?> aria-describedby="<?= $e($id) ?>-error">
                        <?php elseif ($field['type'] !== 'checkboxes'): ?>
                            <input class="input" type="<?= $e($field['type']) ?>" id="<?= $e($id) ?>" name="<?= $e($name) ?>"
                                   placeholder="<?= $e($field['placeholder']) ?>"
                                   <?php if ($code === 'NAME' || $field['type'] === 'email'): ?>autocomplete="<?= $code === 'NAME' ? 'name' : 'email' ?>"<?php endif; ?>
                                   maxlength="<?= $field['type'] === 'email' ? 254 : 300 ?>" <?= $required ?> aria-describedby="<?= $e($id) ?>-error">
                        <?php endif; ?>
                        <span class="service-request-message" id="<?= $e($id) ?>-error" data-request-error hidden></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="service-request-field" data-request-field="consent">
                <div class="service-request-consent">
                    <input type="checkbox" id="service-request-consent" name="consent" value="Y" required aria-describedby="service-request-consent-error">
                    <label for="service-request-consent">
                        <?php if ($isQuestion): ?>
                            <?= $e($service['consent']) ?>
                            <a href="<?= $e($service['policy']) ?>" target="_blank" rel="noopener"><?= $e($service['policyLabel']) ?></a>
                        <?php else: ?>
                            Даю согласие на обработку персональных данных согласно
                            <a href="<?= $e(UcpServiceForm::POLICY) ?>" target="_blank" rel="noopener">политике обработки персональных данных</a>.
                        <?php endif; ?>
                    </label>
                </div>
                <span class="service-request-message" id="service-request-consent-error" data-request-error hidden></span>
            </div>
            <button type="submit" class="button-blue">
                <span><?= $e($service['button']) ?></span>
                <?= ucpSiteIcon('lucide:chevron-right') ?>
            </button>
            <?php $renderQuestionButton(); ?>
        </form>
    </div>
    <?= $contactsHtml ?>
</div>
