<?php

define('STOP_STATISTICS', true);
define('NO_KEEP_STATISTIC', 'Y');
define('NO_AGENT_STATISTIC', 'Y');
define('DisableEventsCheck', true);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/include/services/form.php';

header('Cache-Control: private, no-store');

$respond = static function (int $status, string $message, array $errors = []): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['success' => $status === 200, 'message' => $message, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
    exit;
};

$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'GET' && $method !== 'POST') {
    header('Allow: GET, POST');
    $respond(405, 'Некорректный метод запроса.');
}
if ($method === 'POST' && !check_bitrix_sessid()) {
    $respond(403, 'Сессия истекла. Закройте форму и откройте её снова.');
}
if (!\Bitrix\Main\Loader::includeModule('iblock')) {
    $respond(503, 'Форма временно недоступна.');
}
$id = filter_var(($method === 'GET' ? $_GET : $_POST)['service_id'] ?? null, FILTER_VALIDATE_INT);
$service = $id ? UcpServiceForm::load($id) : null;
if (!$service || !$service['ready']) {
    $respond(404, 'Форма для этой услуги сейчас недоступна.');
}

if ($method === 'GET') {
    header('Content-Type: text/html; charset=UTF-8');
    $contacts = UcpServiceForm::contacts();
    require $_SERVER['DOCUMENT_ROOT'] . '/include/services/form-content.php';
    return;
}

$input = is_array($_POST['fields'] ?? null) ? $_POST['fields'] : [];
$countryCodes = is_array($_POST['phone_codes'] ?? null) ? $_POST['phone_codes'] : [];
[$values, $errors] = UcpServiceForm::validate($service['fields'], $input, $countryCodes);
if (($_POST['consent'] ?? null) !== 'Y') {
    $errors['consent'] = 'Подтвердите согласие на обработку персональных данных.';
}
if (!$values && !$errors) {
    $respond(422, 'Заполните хотя бы одно поле заявки.');
}
if ($errors) {
    $respond(422, 'Проверьте поля заявки.', $errors);
}
if ($service['recipients'] === '') {
    $respond(503, 'Отправка заявок на эту услугу временно недоступна.');
}
$template = CEventMessage::GetList('id', 'asc', [
    'TYPE_ID' => UcpServiceForm::EVENT, 'SITE_ID' => SITE_ID, 'ACTIVE' => 'Y',
])->Fetch();
if (!$template) {
    $respond(503, 'Отправка заявок на эту услугу временно недоступна.');
}

$rows = '';
foreach ($values as $code => $value) {
    $rows .= '<tr><th align="left" valign="top">' . htmlspecialcharsbx($service['fields'][$code]['label'])
        . '</th><td>' . nl2br(htmlspecialcharsbx($value)) . '</td></tr>';
}
$eventId = CEvent::Send(UcpServiceForm::EVENT, SITE_ID, [
    'EMAIL_TO' => $service['recipients'],
    'SERVICE_ID' => $service['id'],
    'SERVICE_NAME' => htmlspecialcharsbx($service['name']),
    'PURPOSE' => htmlspecialcharsbx($service['purpose']),
    'MAIL_FIELDS_HTML' => $rows,
    'DATE' => date('d.m.Y H:i:s'),
], 'N', (int)$template['ID']);

if (!$eventId) {
    $respond(503, 'Не удалось отправить заявку. Попробуйте ещё раз.');
}
$respond(200, 'Ваша заявка принята.');
