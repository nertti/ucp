<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

final class UcpServiceForm
{
    public const FIELD_IBLOCK = 'service_form_fields';
    public const CONTACT_IBLOCK = 'service_form_contacts';
    public const EVENT = 'UCP_SERVICE_APPLICATION';
    public const POLICY = '/university/politika-v-otnoshenii-obrabotki-personalnykh-dannykh/';
    public const FIXED_ORDER = ['NAME', 'EMAIL', 'PHONE'];
    public const TYPES = [
        'text' => 'Текст',
        'email' => 'E-mail',
        'phone' => 'Телефон с кодом страны',
        'select' => 'Выпадающий список',
        'textarea' => 'Многострочный текст',
    ];
    public const DEFAULT_CONTACTS = [
        'name' => 'Университет гражданской защиты',
        'address' => 'Республика Беларусь, г. Минск, 220118, ул. Машиностроителей, 25',
        'phone' => '+375 (17) 340-35-57',
        'email' => 'mail@ucp.by',
        'hours' => '',
    ];
    public const DEFAULT_FIELDS = [
        'NAME' => ['Фамилия, Имя, Отчество', 'text', []],
        'EMAIL' => ['E-mail', 'email', []],
        'PHONE' => ['Телефон', 'phone', []],
        'NAME_BE' => ['Прозвішча, Імя, Імя па бацьку', 'text', []],
        'ENTERPRISE' => ['Образование', 'select', ['Высшее', 'Среднее специальное (техникум, колледж)', 'Профессионально-техническое', 'Среднее']],
        'ORGANIZATION' => ['Полное наименование организации', 'text', []],
        'ORGANIZATION_ADDRESS' => ['Адрес расположения организации (область, район, н/п)', 'text', []],
        'POSITION' => ['Занимаемая должность по штату', 'text', []],
        'CATEGORY' => ['Выберите категорию слушателя по программе, которой будете обучаться', 'select', []],
        'QUESTION' => ['Задать вопрос', 'textarea', []],
    ];

    public static function buttonLabel(array $properties): string
    {
        return ($properties['REQUEST']['VALUE_XML_ID'] ?? '') === 'Y'
            ? trim((string)($properties['FORM_BUTTON']['~VALUE'] ?? $properties['FORM_BUTTON']['VALUE'] ?? '')) ?: 'Записаться'
            : '';
    }

    public static function addAssets(): void
    {
        $asset = \Bitrix\Main\Page\Asset::getInstance();
        $path = SITE_TEMPLATE_PATH . '/components/bitrix/news/services/';
        $asset->addCss($path . 'form.css');
        $asset->addJs($path . 'form.js');
    }

    public static function findService(int $id): ?array
    {
        $iblockId = self::iblockId('services');
        if ($id < 1 || !$iblockId) {
            return null;
        }
        $service = CIBlockElement::GetList([], [
            'ID' => $id, 'IBLOCK_ID' => $iblockId, 'IBLOCK_LID' => SITE_ID,
            'ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y', 'CHECK_PERMISSIONS' => 'Y',
        ], false, false, ['ID', 'IBLOCK_ID', 'NAME'])->Fetch();
        return $service ?: null;
    }

    public static function load(int $id): ?array
    {
        $service = self::findService($id);
        if (!$service) {
            return null;
        }
        $properties = self::properties((int)$service['IBLOCK_ID'], $id);
        $button = self::buttonLabel($properties);
        if ($button === '') {
            return null;
        }
        $fields = array_filter(self::settings(
            self::dictionary(),
            $properties['FORM_CONFIGURATION']['VALUE'] ?? null,
            (array)($properties['FORM_FIELDS']['VALUE_XML_ID'] ?? [])
        ), static fn(array $field): bool => $field['enabled']);
        if (isset($fields['CATEGORY'])) {
            $fields['CATEGORY']['options'] = self::choices((array)($properties['FORM_LISTENER_CHOICES']['VALUE'] ?? []));
        }
        $ready = true;
        foreach ($fields as $code => $field) {
            if ($field['type'] === 'select' && !$field['options']) {
                $ready = $ready && !$field['required'];
                unset($fields[$code]);
            }
        }
        $contactOverrides = [];
        foreach (['heading', 'name', 'phone', 'email', 'hours', 'address'] as $key) {
            $value = trim((string)($properties['FORM_CONTACT_' . strtoupper($key)]['VALUE'] ?? ''));
            if ($value !== '') {
                $contactOverrides[$key] = $value;
            }
        }
        return [
            'id' => $id,
            'name' => $service['NAME'],
            'button' => $button,
            'purpose' => trim((string)($properties['FORM_PURPOSE']['VALUE'] ?? '')) ?: 'Заявка на услугу',
            'info' => trim((string)($properties['FORM_INFO']['VALUE'] ?? '')),
            'contactOverrides' => $contactOverrides,
            'recipients' => self::recipients((string)($properties['EMAIL_TO']['VALUE'] ?? '')),
            'ready' => $ready && $fields !== [],
            'fields' => $fields,
        ];
    }

    public static function dictionary(): array
    {
        $iblockId = self::iblockId(self::FIELD_IBLOCK);
        if (!$iblockId) {
            $fields = [];
            $sort = 0;
            foreach (self::DEFAULT_FIELDS as $code => [$label, $type, $options]) {
                $sort += 100;
                $fields[$code] = compact('label', 'type', 'options', 'sort');
            }
            return $fields;
        }
        $elements = self::directoryElements($iblockId);
        if (!$elements) {
            return [];
        }
        CIBlockElement::GetPropertyValuesArray(
            $elements, $iblockId, ['ID' => array_keys($elements)], ['CODE' => ['FIELD_TYPE', 'FIELD_OPTIONS']],
            ['GET_RAW_DATA' => 'Y']
        );
        $fields = [];
        foreach ($elements as $element) {
            $code = strtoupper((string)$element['CODE']);
            $type = $element['PROPERTIES']['FIELD_TYPE']['VALUE_XML_ID'] ?? 'text';
            if (!preg_match('/^[A-Z0-9_\-]{1,60}$/D', $code)) {
                continue;
            }
            $fields[$code] = [
                'label' => $element['NAME'],
                'type' => self::DEFAULT_FIELDS[$code][1] ?? (isset(self::TYPES[$type]) ? $type : 'text'),
                'options' => self::choices((array)($element['PROPERTIES']['FIELD_OPTIONS']['VALUE'] ?? [])),
                'sort' => (int)$element['SORT'],
            ];
        }
        return $fields;
    }

    public static function settings(array $dictionary, $stored, array $legacy, bool $fixedOrder = true): array
    {
        $config = is_string($stored) && $stored !== '' ? json_decode($stored, true) : null;
        if (in_array('ADDRESS', $legacy, true)) {
            $legacy[] = 'ORGANIZATION_ADDRESS';
        }
        $fields = [];
        foreach ($dictionary as $code => $field) {
            $row = is_array($config[$code] ?? null) ? $config[$code] : [];
            $label = trim((string)($row['label'] ?? ''));
            $fields[$code] = array_replace($field, [
                'enabled' => is_array($config) ? !empty($row['enabled']) : in_array($code, $legacy, true),
                'required' => is_array($config) ? !empty($row['required']) : in_array($code, ['NAME', 'EMAIL', 'PHONE', 'ENTERPRISE', 'CATEGORY'], true),
                'label' => $label ?: $field['label'],
                'customLabel' => $label,
                'placeholder' => trim((string)($row['placeholder'] ?? '')),
                'sort' => isset($row['sort']) ? (int)$row['sort'] : $field['sort'],
            ]);
        }
        $fixed = $fixedOrder ? array_flip(self::FIXED_ORDER) : [];
        uksort($fields, static function (string $a, string $b) use ($fields, $fixed): int {
            return (($fixed[$a] ?? 3) <=> ($fixed[$b] ?? 3)) ?: ($fields[$a]['sort'] <=> $fields[$b]['sort']);
        });
        return $fields;
    }

    public static function contacts(): array
    {
        $iblockId = self::iblockId(self::CONTACT_IBLOCK);
        $contacts = self::DEFAULT_CONTACTS;
        if (!$iblockId) {
            return $contacts;
        }
        $entries = self::directoryElements($iblockId);
        $element = reset($entries) ?: null;
        if (!$element) {
            return $contacts;
        }
        $properties = self::properties($iblockId, (int)$element['ID']);
        return [
            'name' => $element['NAME'],
            'address' => trim((string)($properties['CONTACT_ADDRESS']['VALUE'] ?? '')),
            'phone' => trim((string)($properties['CONTACT_PHONE']['VALUE'] ?? '')),
            'email' => trim((string)($properties['CONTACT_EMAIL']['VALUE'] ?? '')),
            'hours' => trim((string)($properties['CONTACT_HOURS']['VALUE'] ?? '')),
        ];
    }

    public static function properties(int $iblockId, int $id): array
    {
        $properties = [];
        $rows = CIBlockElement::GetProperty($iblockId, $id, ['sort' => 'asc'], ['ACTIVE' => 'Y']);
        while ($row = $rows->Fetch()) {
            if ($row['MULTIPLE'] === 'Y') {
                foreach (['VALUE', 'VALUE_XML_ID'] as $key) {
                    if ($row[$key] !== false && $row[$key] !== null && $row[$key] !== '') {
                        $properties[$row['CODE']][$key][] = $row[$key];
                    }
                }
            } else {
                $properties[$row['CODE']] = $row;
            }
        }
        return $properties;
    }

    public static function validate(array $fields, array $input, array $countryCodes): array
    {
        $values = [];
        $errors = [];
        foreach ($fields as $code => $field) {
            if ($field['type'] === 'checkboxes') {
                $selected = $input[$code] ?? [];
                if (!is_array($selected) || count($selected) > count($field['options'])
                    || array_filter($selected, static fn($item) => !is_string($item) || !in_array($item, $field['options'], true))) {
                    $errors[$code] = 'Выберите варианты из списка.';
                } elseif ($selected) {
                    $values[$code] = implode("\n", array_unique($selected));
                } elseif ($field['required']) {
                    $errors[$code] = 'Выберите хотя бы один вариант.';
                }
                continue;
            }
            $value = is_string($input[$code] ?? null) ? trim($input[$code]) : '';
            if ($value === '') {
                if ($field['required'] || isset($input[$code]) && !is_string($input[$code])) {
                    $errors[$code] = 'Заполните поле.';
                }
                continue;
            }
            $phone = '';
            if ($field['type'] === 'phone' && is_string($countryCodes[$code] ?? null)) {
                $phone = self::phone(trim($countryCodes[$code]), $value);
            }
            if ($field['type'] === 'tel') {
                $phone = self::fullPhone($value);
            }
            $valid = match ($field['type']) {
                'select' => in_array($value, $field['options'], true),
                'email' => mb_strlen($value) <= 254 && filter_var($value, FILTER_VALIDATE_EMAIL),
                'phone', 'tel' => $phone !== '',
                'textarea' => mb_strlen($value) <= 3000,
                default => mb_strlen($value) <= 300,
            };
            if (!$valid) {
                $errors[$code] = match ($field['type']) {
                    'select' => 'Выберите вариант из списка.',
                    'email' => 'Укажите корректный E-mail.',
                    'phone', 'tel' => 'Укажите корректный код страны и номер телефона.',
                    default => 'Сократите текст.',
                };
                continue;
            }
            $values[$code] = $phone ?: $value;
        }
        return [$values, $errors];
    }

    public static function phone(string $countryCode, string $value): string
    {
        if (!preg_match('/^\+[1-9]\d{0,2}$/D', $countryCode) || !preg_match('/^[\d\s().-]{4,30}$/D', $value)) {
            return '';
        }
        $number = preg_replace('/\D/', '', $value);
        $length = strlen($countryCode . $number) - 1;
        return strlen($number) >= 4 && $length >= 7 && $length <= 15 ? $countryCode . $number : '';
    }

    private static function fullPhone(string $value): string
    {
        if (!preg_match('/^\+?[\d ().-]{7,30}$/D', $value)) {
            return '';
        }
        $digits = preg_replace('/\D/', '', $value);
        if (!str_starts_with($value, '+') && strlen($digits) === 9) {
            return '+375' . $digits;
        }
        if (str_starts_with($digits, '375')) {
            return strlen($digits) === 12 ? '+' . $digits : '';
        }
        return str_starts_with($value, '+') && preg_match('/^[1-9]\d{6,14}$/D', $digits) ? '+' . $digits : '';
    }

    public static function iblockId(string $code): int
    {
        return (int)(CIBlock::GetList([], ['TYPE' => 'services', 'CODE' => $code, 'ACTIVE' => 'Y', 'CHECK_PERMISSIONS' => 'N'])->Fetch()['ID'] ?? 0);
    }

    private static function directoryElements(int $iblockId): array
    {
        $elements = [];
        $rows = CIBlockElement::GetList(['SORT' => 'ASC', 'ID' => 'ASC'], [
            'IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y', 'CHECK_PERMISSIONS' => 'N',
        ], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'SORT', 'CODE']);
        while ($row = $rows->Fetch()) {
            $elements[(int)$row['ID']] = $row + ['PROPERTIES' => []];
        }
        return $elements;
    }

    public static function choices(array $values): array
    {
        return array_values(array_unique(array_filter(array_map('trim', $values), static fn(string $value): bool => $value !== '')));
    }

    public static function recipients(string $value): string
    {
        $emails = preg_split('/[\s;,]+/', trim($value), -1, PREG_SPLIT_NO_EMPTY);
        return implode(', ', array_unique(array_filter($emails, static fn(string $email): bool => (bool)filter_var($email, FILTER_VALIDATE_EMAIL))));
    }
}
