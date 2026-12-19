<?php

namespace Sprint\Migration;

use UcpServiceForm;
use UcpServiceFormProperty;
use UcpServiceQuestion;

class ServiceQuestions20261219190000 extends Version
{
    protected $description = 'Форма «Задать вопрос» в каталоге услуг, журнал вопросов и уведомления';
    protected $moduleVersion = '5.13.0';

    public function up(): void
    {
        require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/ServiceFormProperty.php';
        $helper = $this->getHelperManager();
        $iblock = $helper->Iblock();
        $servicesId = $iblock->getIblockIdIfExists('services', 'services');
        $iblock->getIblockIdIfExists(UcpServiceForm::FIELD_IBLOCK, 'services');
        $sites = [];
        $bindings = \CIBlock::GetSite($servicesId);
        while ($row = $bindings->Fetch()) {
            $sites[] = $row['LID'];
        }
        $this->createJournal();
        $this->createMailTemplate($sites);

        $formId = $iblock->addIblockIfNotExists([
            'IBLOCK_TYPE_ID' => 'services', 'LID' => $sites,
            'CODE' => UcpServiceQuestion::IBLOCK, 'NAME' => 'Форма «Задать вопрос»',
            'GROUP_ID' => [1 => 'X', 2 => 'D'], 'VERSION' => 1,
            'INDEX_ELEMENT' => 'N', 'INDEX_SECTION' => 'N', 'WORKFLOW' => 'N',
        ]);
        $required = ['IS_REQUIRED' => 'Y'];
        $contacts = UcpServiceForm::DEFAULT_CONTACTS;
        $tabs = [
            'Форма|edit1' => [
                'EMAIL_TO' => ['Куда отправлять вопросы', ['d.neretin@itg-soft.by'], $required + [
                    'MULTIPLE' => 'Y', 'HINT' => 'По одному адресу в строке. Можно также разделять адреса запятой или точкой с запятой.',
                ]],
                'TRIGGER_TEXT' => ['Кнопка в заявке и плитка в каталоге', 'Задать вопрос', $required],
                'SERVICE_TITLE' => ['Заголовок для конкретной услуги', '#SERVICE_NAME#', $required + [
                    'HINT' => 'Вместо #SERVICE_NAME# будет подставлено название услуги.',
                ]],
                'FORM_INFO' => ['Текст перед полями', '', ['ROW_COUNT' => 3]],
                'SUBMIT_TEXT' => ['Кнопка отправки', 'Задать вопрос', $required],
                'CONSENT_TEXT' => ['Согласие до ссылки', 'Согласен на обработку персональных данных в соответствии с', $required],
                'POLICY_TEXT' => ['Текст ссылки на политику', 'политикой университета', $required],
                'POLICY_URL' => ['Ссылка на политику', UcpServiceForm::POLICY, $required],
                'SUCCESS_TITLE' => ['Заголовок после отправки', 'Вопрос принят', $required],
                'SUCCESS_MESSAGE' => ['Сообщение после отправки', 'Спасибо! Мы свяжемся с вами.', $required + ['ROW_COUNT' => 2]],
            ],
            'Поля и вопросы|edit2' => [
                UcpServiceQuestion::CONFIGURATION => [
                    'Поля формы', json_encode(UcpServiceQuestion::DEFAULT_FIELDS, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    ['USER_TYPE' => UcpServiceFormProperty::TYPE],
                ],
                'FAQ_OPTIONS' => ['Частые вопросы', [
                    'Сколько стоит?', 'Когда ближайшая группа?', 'Какие нужны документы?',
                    'Можно ли дистанционно?', 'Нужна консультация специалиста',
                ], ['MULTIPLE' => 'Y', 'HINT' => 'Каждый вариант — отдельное значение. Посетитель может выбрать несколько.']],
                'CATEGORY_OPTIONS' => ['Категории слушателей', [], ['MULTIPLE' => 'Y']],
            ],
            'Контакты|edit3' => [
                'CONTACT_HEADING' => ['Заголовок', 'Свяжитесь с нами', []],
                'CONTACT_NAME' => ['Организация', $contacts['name'], []],
                'LABEL_PHONE' => ['Подпись телефона', 'Телефон', []],
                'CONTACT_PHONE' => ['Телефон', $contacts['phone'], []],
                'LABEL_EMAIL' => ['Подпись почты', 'Электронная почта', []],
                'CONTACT_EMAIL' => ['Публичная почта', $contacts['email'], ['HINT' => 'Получатели вопросов настраиваются на вкладке «Форма».']],
                'LABEL_HOURS' => ['Подпись режима работы', 'Режим работы', []],
                'CONTACT_HOURS' => ['Режим работы', 'Пн-Пт, 8:30-17:00', ['ROW_COUNT' => 2]],
                'LABEL_ADDRESS' => ['Подпись адреса', 'Адрес', []],
                'CONTACT_ADDRESS' => ['Адрес', $contacts['address'], ['ROW_COUNT' => 2]],
            ],
        ];
        $editor = ['Форма|edit1' => ['ACTIVE' => 'Активность', 'NAME' => 'Заголовок при открытии из каталога']];
        $defaults = [];
        foreach ($tabs as $tab => $fields) {
            foreach ($fields as $code => [$name, $value, $options]) {
                $iblock->addPropertyIfNotExists($formId, $options + [
                    'CODE' => $code, 'NAME' => $name, 'SORT' => 100 + count($defaults),
                    'PROPERTY_TYPE' => 'S', 'COL_COUNT' => 55, 'FILTRABLE' => 'N',
                ]);
                $editor[$tab]['PROPERTY_' . $code] = $name;
                $defaults[$code] = $value;
            }
        }
        $iblock->addElementIfNotExists($formId, [
            'CODE' => 'question', 'NAME' => 'Задать вопрос', 'ACTIVE' => 'Y',
        ], $defaults);
        $helper->UserOptions()->saveElementForm($formId, $editor);
        \CIBlock::clearIblockTagCache($formId);
    }

    private function createJournal(): void
    {
        $helper = $this->getHelperManager();
        $id = $helper->Hlblock()->addHlblockIfNotExists([
            'NAME' => UcpServiceQuestion::HL_BLOCK, 'TABLE_NAME' => 'ucp_service_questions',
            'LANG' => ['ru' => ['NAME' => 'Вопросы по услугам']],
        ]);
        $sort = 100;
        foreach ([
            'UF_CREATED_AT' => ['Дата обращения', 'datetime'],
            'UF_SERVICE_ID' => ['ID услуги', 'integer'],
            'UF_SERVICE_NAME' => ['Услуга', 'string'],
            'UF_NAME' => ['ФИО', 'string'],
            'UF_PHONE' => ['Телефон', 'string'],
            'UF_EMAIL' => ['E-mail', 'string'],
            'UF_FAQ' => ['Частые вопросы', 'string', 5],
            'UF_QUESTION' => ['Вопрос', 'string', 5],
            'UF_ANSWERS' => ['Все поля обращения', 'string', 12],
            'UF_CONSENT' => ['Принятое согласие', 'string', 3],
            'UF_RECIPIENTS' => ['Получатели', 'string'],
            'UF_MAIL_STATUS' => ['Уведомление', 'string'],
            'UF_MAIL_EVENT' => ['ID почтового события', 'integer'],
        ] as $code => $field) {
            $label = ['ru' => $field[0], 'en' => $field[0]];
            $helper->UserTypeEntity()->addUserTypeEntityIfNotExists('HLBLOCK_' . $id, $code, [
                'USER_TYPE_ID' => $field[1], 'SORT' => $sort++, 'SHOW_IN_LIST' => 'Y', 'EDIT_IN_LIST' => 'N',
                'EDIT_FORM_LABEL' => $label, 'LIST_COLUMN_LABEL' => $label, 'LIST_FILTER_LABEL' => $label,
                'SETTINGS' => $field[1] === 'string' ? ['SIZE' => 60, 'ROWS' => $field[2] ?? 1] : [],
            ]);
        }
    }

    private function createMailTemplate(array $sites): void
    {
        $event = $this->getHelperManager()->Event();
        $event->addEventTypeIfNotExists(UcpServiceQuestion::EVENT, [
            'LID' => 'ru', 'EVENT_TYPE' => 'email', 'NAME' => 'Вопрос по услугам УГЗ',
            'DESCRIPTION' => "#EMAIL_TO# — получатели\n#QUESTION_ID# — номер вопроса\n#SERVICE_ID# — ID услуги\n"
                . "#SERVICE_NAME# — услуга или заголовок формы\n#DATE# — дата\n#MAIL_FIELDS_HTML# — все ответы",
        ]);
        $event->addEventMessageIfNotExists(UcpServiceQuestion::EVENT, [
            'LID' => $sites, 'ACTIVE' => 'Y', 'LANGUAGE_ID' => 'ru',
            'EMAIL_FROM' => '#DEFAULT_EMAIL_FROM#', 'EMAIL_TO' => '#EMAIL_TO#',
            'SUBJECT' => 'Вопрос по услугам УГЗ № #QUESTION_ID#', 'BODY_TYPE' => 'html',
            'MESSAGE' => '<h2>#SERVICE_NAME#</h2><p>Вопрос № #QUESTION_ID# от #DATE#</p>'
                . '<table>#MAIL_FIELDS_HTML#</table><p>Согласие на обработку персональных данных получено.</p>',
        ]);
    }
}
