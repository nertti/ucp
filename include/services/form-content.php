<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$e = 'htmlspecialcharsbx';
?>
<div class="service-request-layout" data-service-request-content>
    <div class="service-request-main">
        <header class="service-request-header">
            <p class="service-request-purpose"><?= $e($service['purpose']) ?></p>
            <h2 class="title-three" id="service-request-title"><?= $e($service['name']) ?></h2>
            <?php if ($contacts['address'] !== ''): ?>
                <address class="service-request-address">
                    <?= ucpSiteIcon('mdi:map-marker', '20', '20') ?>
                    <span><?= $e($contacts['address']) ?></span>
                </address>
            <?php endif; ?>
        </header>
        <form action="/ajax/send-course-form.php" method="post" class="service-request-form">
            <?= bitrix_sessid_post() ?>
            <input type="hidden" name="service_id" value="<?= $service['id'] ?>">
            <p class="service-request-message" data-service-request-message role="alert" hidden></p>
            <div class="service-request-fields">
                <?php foreach ($service['fields'] as $code => $field):
                    $id = 'service-request-' . $code;
                    $name = 'fields[' . $code . ']';
                    $required = $field['required'] ? 'required' : '';
                    ?>
                    <div class="service-request-field" data-request-field="<?= $e($code) ?>">
                        <label for="<?= $e($id) ?>"><?= $e($field['label']) ?><?php if ($required): ?> <span class="service-request-required" aria-hidden="true">*</span><?php endif; ?></label>
                        <?php if ($field['type'] === 'select'): ?>
                            <select class="input" id="<?= $e($id) ?>" name="<?= $e($name) ?>" <?= $required ?> aria-describedby="<?= $e($id) ?>-error">
                                <option value="">Выберите вариант</option>
                                <?php foreach ($field['options'] as $option): ?>
                                    <option value="<?= $e($option) ?>"><?= $e($option) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php elseif ($field['type'] === 'textarea'): ?>
                            <textarea class="input" rows="4" id="<?= $e($id) ?>" name="<?= $e($name) ?>" maxlength="3000" <?= $required ?>
                                      aria-describedby="<?= $e($id) ?>-error"></textarea>
                        <?php elseif ($field['type'] === 'phone'): ?>
                            <div class="service-request-phone">
                                <input class="input" type="tel" name="phone_codes[<?= $e($code) ?>]" value="+375"
                                       pattern="\+[1-9][0-9]{0,2}" maxlength="4" inputmode="tel" autocomplete="tel-country-code" aria-label="Код страны">
                                <input class="input" type="tel" id="<?= $e($id) ?>" name="<?= $e($name) ?>" autocomplete="tel-national"
                                       maxlength="30" <?= $required ?> aria-describedby="<?= $e($id) ?>-error">
                            </div>
                        <?php else: ?>
                            <input class="input" type="<?= $e($field['type']) ?>" id="<?= $e($id) ?>" name="<?= $e($name) ?>"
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
                        Даю согласие на обработку персональных данных согласно
                        <a href="<?= $e(UcpServiceForm::POLICY) ?>" target="_blank" rel="noopener">политике обработки персональных данных</a>.
                    </label>
                </div>
                <span class="service-request-message" id="service-request-consent-error" data-request-error hidden></span>
            </div>
            <button type="submit" class="button-blue">
                <span><?= $e($service['button']) ?></span>
                <?= ucpSiteIcon('lucide:chevron-right') ?>
            </button>
        </form>
    </div>
    <aside class="service-request-contacts" aria-label="Контакты университета">
        <div class="service-request-contacts-header">
            <h3>Свяжитесь с нами</h3>
            <p><?= $e($contacts['name']) ?></p>
        </div>
        <dl class="service-request-contacts-list">
            <?php if ($contacts['phone'] !== ''): ?>
                <div>
                    <dt>Телефон</dt>
                    <dd>
                        <?= ucpSiteIcon('carbon:phone-filled') ?>
                        <a href="tel:<?= $e(preg_replace('/[^+0-9]/', '', $contacts['phone'])) ?>"><?= $e($contacts['phone']) ?></a>
                    </dd>
                </div>
            <?php endif; ?>
            <?php if ($contacts['email'] !== ''): ?>
                <div>
                    <dt>Электронная почта</dt>
                    <dd>
                        <?= ucpSiteIcon('ic:baseline-mail') ?>
                        <a href="mailto:<?= $e($contacts['email']) ?>"><?= $e($contacts['email']) ?></a>
                    </dd>
                </div>
            <?php endif; ?>
            <?php if ($contacts['hours'] !== ''): ?>
                <div>
                    <dt>Режим работы</dt>
                    <dd>
                        <?= ucpSiteIcon('lucide:clock') ?>
                        <span><?= $e($contacts['hours']) ?></span>
                    </dd>
                </div>
            <?php endif; ?>
            <?php if ($contacts['address'] !== ''): ?>
                <div>
                    <dt>Адрес</dt>
                    <dd>
                        <?= ucpSiteIcon('mdi:map-marker') ?>
                        <address><?= $e($contacts['address']) ?></address>
                    </dd>
                </div>
            <?php endif; ?>
        </dl>
    </aside>
</div>
