<?php

define('STOP_STATISTICS', true);
define('NO_KEEP_STATISTIC', 'Y');
define('NO_AGENT_STATISTIC', 'Y');
define('DisableEventsCheck', true);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

use Bitrix\Main\Loader;

header('Content-Type: application/json; charset=UTF-8');

/**
 * Ответ в формате JSON
 */
$sendJson = static function (array $data): void {
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
};

/**
 * Проверка метода запроса
 */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $sendJson([
        'success' => false,
        'message' => 'Некорректный метод запроса.'
    ]);
}

/**
 * Подключение инфоблоков
 */
if (!Loader::includeModule('iblock')) {
    $sendJson([
        'success' => false,
        'message' => 'Не удалось подключить модуль инфоблоков.'
    ]);
}

/**
 * Получение списка полей формы
 */
$formFields = $_POST['FORM_FIELDS'] ?? [];

if (!is_array($formFields)) {
    $formFields = [$formFields];
}

$formFields = array_map(
    static fn($value): string => trim((string)$value),
    $formFields
);

/**
 * Разрешённые поля формы
 */
$availableFields = [
    'NAME',
    'PHONE',
    'EMAIL',
    'ADDRESS',
    'ORGANIZATION',
    'ORGANIZATION_ADDRESS',
    'ENTERPRISE',
    'POSITION',
    'CATEGORY',
];

/**
 * Оставляем только разрешённые поля
 */
$formFields = array_values(
    array_intersect($formFields, $availableFields)
);

/**
 * Проверка наличия поля в форме
 */
$hasField = static function (string $xmlId) use ($formFields): bool {
    return in_array($xmlId, $formFields, true);
};

/**
 * Получение данных формы
 */
$serviceName = trim((string)($_POST['SERVICE_NAME'] ?? ''));
$emailTo = trim((string)($_POST['EMAIL_TO'] ?? ''));

$name = trim((string)($_POST['name'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));

$address = trim((string)($_POST['address'] ?? ''));

$organization = trim((string)($_POST['organization'] ?? ''));

$organizationAddress = trim(
    (string)($_POST['organization_address'] ?? '')
);

$enterprise = trim((string)($_POST['enterprise'] ?? ''));
$position = trim((string)($_POST['position'] ?? ''));

$category = trim(
    (string)($_POST['form_dropdown_category'] ?? '')
);

/**
 * Валидация
 */
$errors = [];

/**
 * ФИО
 */
if ($hasField('NAME') && $name === '') {
    $errors[] = 'Укажите ФИО.';
}

/**
 * Телефон
 */
if ($hasField('PHONE') && $phone === '') {
    $errors[] = 'Укажите телефон.';
}

/**
 * Email
 */
if ($hasField('EMAIL')) {
    if ($email === '') {
        $errors[] = 'Укажите электронную почту.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Укажите корректный адрес электронной почты.';
    }
}

/**
 * Образование
 */
if ($hasField('ENTERPRISE') && $enterprise === '') {
    $errors[] = 'Выберите образование.';
}

/**
 * Категория
 */
if ($hasField('CATEGORY') && $category === '') {
    $errors[] = 'Выберите категорию слушателя.';
}

/**
 * Проверка получателя
 */
if (
    $emailTo === ''
    || !filter_var($emailTo, FILTER_VALIDATE_EMAIL)
) {
    $errors[] = 'Не указан корректный получатель письма.';
}

/**
 * Возвращаем ошибки
 */
if (!empty($errors)) {
    $sendJson([
        'success' => false,
        'message' => implode(' ', $errors)
    ]);
}

/**
 * Расшифровка образования
 */
$enterpriseList = [
    'Высшее' => 'Высшее образование',
    'Среднее специальное' => 'Среднее специальное (техникум, колледж)',
    'Профессионально-техническое' => 'Профессионально-техническое',
    'Среднее' => 'Среднее',
];

$enterpriseName = $enterpriseList[$enterprise] ?? $enterprise;

/**
 * Экранирование HTML
 */
$htmlEscape = static function ($value): string {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

/**
 * Формирование HTML строки письма.
 *
 * Пустые поля не отображаются.
 * Учитывается также наличие поля в форме.
 */
$makeMailField = static function (
    string $xmlId,
    string $label,
    $value,
    bool $last = false
) use ($hasField, $htmlEscape): string {

    if (!$hasField($xmlId)) {
        return '';
    }

    $value = trim((string)$value);

    if ($value === '') {
        return '';
    }

    $border = $last
        ? ''
        : 'border-bottom:1px solid #e5e8ed;';

    return '
        <tr>
            <td style="padding:14px 0;' . $border . '">
                <div style="font-size:12px; line-height:18px; color:#737b8c; margin-bottom:4px;">
                    ' . $htmlEscape($label) . '
                </div>
                <div style="font-size:15px; line-height:22px; color:#2b2f33; overflow-wrap:anywhere;">
                    ' . nl2br($htmlEscape($value)) . '
                </div>
            </td>
        </tr>
    ';
};

/**
 * Формирование динамического блока.
 *
 * Поля выводятся только тогда, когда:
 * 1. Поле разрешено для формы.
 * 2. Значение не пустое.
 */
$mailFieldsHtml = '';

$mailFieldsHtml .= $makeMailField('NAME', 'ФИО', $name);
$mailFieldsHtml .= $makeMailField('PHONE', 'Телефон', $phone);
$mailFieldsHtml .= $makeMailField('EMAIL', 'Email', $email);
$mailFieldsHtml .= $makeMailField('ADDRESS', 'Адрес', $address);

$mailFieldsHtml .= $makeMailField(
    'ORGANIZATION',
    'Организация',
    $organization
);

$mailFieldsHtml .= $makeMailField(
    'ORGANIZATION_ADDRESS',
    'Адрес организации',
    $organizationAddress
);

$mailFieldsHtml .= $makeMailField(
    'ENTERPRISE',
    'Образование',
    $enterpriseName
);

$mailFieldsHtml .= $makeMailField(
    'POSITION',
    'Должность',
    $position
);

$mailFieldsHtml .= $makeMailField(
    'CATEGORY',
    'Категория слушателя',
    $category,
    true
);

/**
 * Поля почтового события
 */
$arFields = [
    'EMAIL_TO' => $emailTo,

    'NAME' => $name,
    'PHONE' => $phone,
    'EMAIL' => $email,

    'ADDRESS' => $address,

    'ORGANIZATION' => $organization,
    'ORGANIZATION_ADDRESS' => $organizationAddress,

    'ENTERPRISE' => $enterpriseName,
    'POSITION' => $position,

    'CATEGORY' => $category,

    'SERVICE_NAME' => $serviceName,

    'DATE' => date('d.m.Y H:i:s'),

    /**
     * Готовый HTML динамических полей.
     */
    'MAIL_FIELDS_HTML' => $mailFieldsHtml,
];

/**
 * Отправка почтового события
 */
$eventId = CEvent::Send(
    'SEND_SERVICE_MAIL',
    SITE_ID,
    $arFields
);

/**
 * Проверяем результат отправки в очередь Битрикс.
 *
 * CEvent::Send() не гарантирует фактическую доставку письма:
 * письмо может быть поставлено в очередь на отправку.
 */
if (!$eventId) {
    $sendJson([
        'success' => false,
        'message' => 'Не удалось отправить заявку. Попробуйте ещё раз.'
    ]);
}

/**
 * Успешный результат
 */
$sendJson([
    'success' => true,
    'message' => 'Заявка успешно отправлена!'
]);