<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

require_once __DIR__ . '/form.php';

final class UcpServiceQuestion
{
    public const IBLOCK = 'service_question_form';
    public const CONFIGURATION = 'QUESTION_CONFIGURATION';
    public const HL_BLOCK = 'ServiceQuestions';
    public const EVENT = 'UCP_SERVICE_QUESTION';
    public const DEFAULT_FIELDS = [
        'NAME' => ['enabled' => true, 'required' => true, 'sort' => 10, 'label' => 'ФИО', 'placeholder' => 'ФИО'],
        'PHONE' => ['enabled' => true, 'required' => true, 'sort' => 20, 'placeholder' => '+375 (__) ___ - __ - __'],
        'FAQ' => ['enabled' => true, 'sort' => 30],
        'QUESTION' => [
            'enabled' => true, 'sort' => 40, 'label' => 'Ваш вопрос',
            'placeholder' => 'Например: подходит ли курс для инженера по охране труда?',
        ],
    ];

    public static function dictionary(): array
    {
        $fields = UcpServiceForm::dictionary();
        $fields['FAQ'] = ['label' => 'Частые вопросы', 'type' => 'checkboxes', 'sort' => 30, 'options' => []];
        return $fields;
    }

    public static function settings($stored, ?array $dictionary = null): array
    {
        return UcpServiceForm::settings($dictionary ?? self::dictionary(), $stored ?: json_encode(self::DEFAULT_FIELDS), [], false);
    }

    private static function element(array $select): ?array
    {
        $iblockId = UcpServiceForm::iblockId(self::IBLOCK);
        if (!$iblockId) {
            return null;
        }
        $element = CIBlockElement::GetList(['SORT' => 'ASC', 'ID' => 'ASC'], [
            'IBLOCK_ID' => $iblockId, 'IBLOCK_LID' => SITE_ID, 'ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y',
            'CHECK_PERMISSIONS' => 'N',
        ], false, ['nTopCount' => 1], $select)->Fetch();
        return $element ?: null;
    }

    public static function triggerText(): string
    {
        $element = self::element(['ID', 'PROPERTY_TRIGGER_TEXT']);
        return trim((string)($element['PROPERTY_TRIGGER_TEXT_VALUE'] ?? ''));
    }

    public static function config(): ?array
    {
        $element = self::element(['ID', 'IBLOCK_ID', 'NAME']);
        if (!$element) {
            return null;
        }
        $config = ['NAME' => $element['NAME']];
        foreach (UcpServiceForm::properties((int)$element['IBLOCK_ID'], (int)$element['ID']) as $code => $property) {
            $value = $property['VALUE'] ?? '';
            $config[$code] = is_array($value) ? UcpServiceForm::choices($value) : trim((string)$value);
        }
        return $config;
    }

    public static function load(int $serviceId): ?array
    {
        $config = self::config();
        $service = $serviceId ? UcpServiceForm::findService($serviceId) : null;
        if (!$config || ($serviceId && !$service)) {
            return null;
        }
        $fields = [];
        foreach (self::settings($config[self::CONFIGURATION] ?? null) as $code => $field) {
            if (!$field['enabled']) {
                continue;
            }
            if ($code === 'FAQ' || $code === 'CATEGORY') {
                $field['options'] = (array)($config[$code . '_OPTIONS'] ?? []);
            }
            if (in_array($field['type'], ['select', 'checkboxes'], true) && !$field['options']) {
                if ($field['required']) {
                    return null;
                }
                continue;
            }
            if ($field['type'] === 'phone') {
                $field['type'] = 'tel';
            }
            $fields[$code] = $field;
        }
        $contacts = [];
        $labels = [];
        foreach (['heading', 'name', 'phone', 'email', 'hours', 'address'] as $key) {
            $contacts[$key] = $config['CONTACT_' . strtoupper($key)] ?? '';
            $labels[$key] = $config['LABEL_' . strtoupper($key)] ?? '';
        }
        $policy = $config['POLICY_URL'] ?? '';
        if (!preg_match('~^(?:/(?!/)|https?://)[^\s\\\\]+$~iD', $policy)) {
            $policy = UcpServiceForm::POLICY;
        }
        return [
            'id' => $serviceId,
            'serviceName' => $service['NAME'] ?? '',
            'name' => $service ? str_replace('#SERVICE_NAME#', $service['NAME'], $config['SERVICE_TITLE'] ?: '#SERVICE_NAME#') : $config['NAME'],
            'info' => $config['FORM_INFO'] ?? '',
            'button' => $config['SUBMIT_TEXT'],
            'contactOverrides' => $contacts,
            'contactLabels' => $labels,
            'consent' => $config['CONSENT_TEXT'],
            'policyLabel' => $config['POLICY_TEXT'],
            'policy' => $policy,
            'successTitle' => $config['SUCCESS_TITLE'],
            'successMessage' => $config['SUCCESS_MESSAGE'],
            'recipients' => UcpServiceForm::recipients(implode(',', (array)($config['EMAIL_TO'] ?? []))),
            'ready' => $fields !== [],
            'fields' => $fields,
        ];
    }

    public static function save(array $form, array $values, string $mailRows): int
    {
        if (!\Bitrix\Main\Loader::includeModule('highloadblock')) {
            throw new RuntimeException('Модуль highloadblock не установлен');
        }
        $answers = [];
        foreach ($values as $code => $value) {
            $answers[] = $form['fields'][$code]['label'] . ': ' . $value;
        }
        $date = new \Bitrix\Main\Type\DateTime();
        $id = setHLData(self::HL_BLOCK, [
            'UF_CREATED_AT' => $date,
            'UF_SERVICE_ID' => $form['id'],
            'UF_SERVICE_NAME' => $form['serviceName'],
            'UF_NAME' => $values['NAME'] ?? '',
            'UF_PHONE' => $values['PHONE'] ?? '',
            'UF_EMAIL' => $values['EMAIL'] ?? '',
            'UF_FAQ' => $values['FAQ'] ?? '',
            'UF_QUESTION' => $values['QUESTION'] ?? '',
            'UF_ANSWERS' => implode("\n\n", $answers),
            'UF_CONSENT' => $form['consent'] . ' ' . $form['policyLabel'] . ' ' . $form['policy'],
            'UF_RECIPIENTS' => $form['recipients'],
            'UF_MAIL_STATUS' => 'Ожидает отправки',
        ]);
        if ($id < 1) {
            throw new RuntimeException('Не удалось сохранить вопрос');
        }

        // После записи в HL повторная отправка посетителем создала бы дубликат.
        $eventId = false;
        try {
            $template = CEventMessage::GetList('id', 'asc', [
                'TYPE_ID' => self::EVENT, 'SITE_ID' => SITE_ID, 'ACTIVE' => 'Y',
            ])->Fetch();
            if ($template && $form['recipients'] !== '') {
                $eventId = CEvent::Send(self::EVENT, SITE_ID, [
                    'EMAIL_TO' => $form['recipients'],
                    'QUESTION_ID' => $id,
                    'SERVICE_ID' => $form['id'],
                    'SERVICE_NAME' => htmlspecialcharsbx($form['serviceName'] ?: $form['name']),
                    'MAIL_FIELDS_HTML' => $mailRows,
                    'DATE' => $date->format('d.m.Y H:i:s'),
                ], 'N', (int)$template['ID']);
            }
        } catch (Throwable $exception) {
            AddMessage2Log('Ошибка почтового события вопроса №' . $id, self::EVENT);
        }
        try {
            $updated = updateHLData(self::HL_BLOCK, $id, [
                'UF_MAIL_STATUS' => $eventId ? 'В очереди' : 'Ошибка постановки в очередь',
                'UF_MAIL_EVENT' => (int)$eventId,
            ]);
            if (!$updated || !$eventId) {
                AddMessage2Log('Проверьте уведомление по вопросу №' . $id, self::EVENT);
            }
        } catch (Throwable $exception) {
            AddMessage2Log('Не удалось обновить статус вопроса №' . $id, self::EVENT);
        }
        return $id;
    }
}
