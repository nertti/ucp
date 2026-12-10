<?php

namespace Sprint\Migration;

class ServiceForms20261209213000 extends Version
{
    protected $description = 'Справочники заявок, настройки формы услуги и почтовое событие';
    protected $moduleVersion = '5.13.0';

    public function up()
    {
        require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/ServiceFormProperty.php';
        $helper = $this->getHelperManager();
        $iblock = $helper->Iblock();
        $servicesId = $iblock->getIblockId('services', 'services');
        $sites = [];
        $bindings = \CIBlock::GetSite($servicesId);
        while ($row = $bindings->Fetch()) {
            $sites[] = $row['LID'];
        }
        $directory = [
            'IBLOCK_TYPE_ID' => 'services',
            'LID' => $sites,
            'ACTIVE' => 'Y',
            'GROUP_ID' => \CIBlock::GetGroupPermissions($servicesId),
            'WORKFLOW' => 'N',
        ];
        $fieldsId = $iblock->addIblockIfNotExists($directory + [
            'CODE' => \UcpServiceForm::FIELD_IBLOCK, 'NAME' => 'Поля и вопросы форм услуг',
            'FIELDS' => ['CODE' => ['IS_REQUIRED' => 'Y', 'DEFAULT_VALUE' => [
                'UNIQUE' => 'Y', 'TRANSLITERATION' => 'Y', 'TRANS_LEN' => 60,
                'TRANS_CASE' => 'L', 'TRANS_SPACE' => '-', 'TRANS_OTHER' => '-', 'TRANS_EAT' => 'Y', 'USE_GOOGLE' => 'N',
            ]]],
        ]);
        $types = [];
        foreach (\UcpServiceForm::TYPES as $code => $name) {
            $types[] = ['VALUE' => $name, 'XML_ID' => $code, 'DEF' => $code === 'text' ? 'Y' : 'N'];
        }
        $typeId = $iblock->addPropertyIfNotExists($fieldsId, [
            'CODE' => 'FIELD_TYPE', 'NAME' => 'Тип поля', 'PROPERTY_TYPE' => 'L', 'VALUES' => $types, 'IS_REQUIRED' => 'Y',
        ]);
        $iblock->addPropertyIfNotExists($fieldsId, [
            'CODE' => 'FIELD_OPTIONS', 'NAME' => 'Варианты ответа для списка', 'PROPERTY_TYPE' => 'S', 'MULTIPLE' => 'Y',
        ]);
        $enums = [];
        $rows = \CIBlockPropertyEnum::GetList([], ['PROPERTY_ID' => $typeId]);
        while ($row = $rows->Fetch()) {
            $enums[$row['XML_ID']] = (int)$row['ID'];
        }
        $sort = 0;
        foreach (\UcpServiceForm::DEFAULT_FIELDS as $code => [$name, $type, $options]) {
            $sort += 100;
            $iblock->addElementIfNotExists($fieldsId, [
                'CODE' => $code, 'NAME' => $name, 'ACTIVE' => 'Y', 'SORT' => $sort,
            ], ['FIELD_TYPE' => $enums[$type], 'FIELD_OPTIONS' => $options]);
        }
        $contactsId = $iblock->addIblockIfNotExists($directory + [
            'CODE' => \UcpServiceForm::CONTACT_IBLOCK, 'NAME' => 'Контакты в формах услуг',
        ]);
        foreach ([
            'CONTACT_ADDRESS' => 'Адрес', 'CONTACT_PHONE' => 'Телефон',
            'CONTACT_EMAIL' => 'Электронная почта', 'CONTACT_HOURS' => 'Режим работы',
        ] as $code => $name) {
            $iblock->addPropertyIfNotExists($contactsId, ['CODE' => $code, 'NAME' => $name, 'PROPERTY_TYPE' => 'S']);
        }
        $contacts = \UcpServiceForm::DEFAULT_CONTACTS;
        $iblock->addElementIfNotExists($contactsId, [
            'CODE' => 'university', 'NAME' => $contacts['name'], 'ACTIVE' => 'Y',
        ], [
            'CONTACT_ADDRESS' => $contacts['address'], 'CONTACT_PHONE' => $contacts['phone'], 'CONTACT_EMAIL' => $contacts['email'],
        ]);

        $formFields = [];
        foreach ([
            'REQUEST' => ['Заявка', ['PROPERTY_TYPE' => 'L', 'VALUES' => [['VALUE' => 'Да', 'XML_ID' => 'Y']]]],
            'EMAIL_TO' => ['Куда отправлять заявку', []],
            'FORM_BUTTON' => ['Текст кнопки формы', ['HINT' => 'Например, «Записаться» или «Задать вопрос».']],
            'FORM_PURPOSE' => ['Назначение формы', ['HINT' => 'Отображается в форме и передаётся сотруднику в письме.']],
            'FORM_CONFIGURATION' => ['Поля и вопросы заявки', ['USER_TYPE' => \UcpServiceFormProperty::TYPE]],
            'FORM_LISTENER_CHOICES' => ['Категории слушателей программы', ['MULTIPLE' => 'Y', 'HINT' => 'Каждый вариант — отдельное значение. В форме они доступны только для этой услуги.']],
        ] as $code => [$name, $settings]) {
            $id = $iblock->addPropertyIfNotExists($servicesId, $settings + [
                'CODE' => $code, 'NAME' => $name, 'PROPERTY_TYPE' => 'S', 'SORT' => 535,
            ]);
            $formFields['PROPERTY_' . $id] = $name;
        }
        $this->addFieldsToEditor($servicesId, $formFields);
        $event = $helper->Event();
        $event->addEventTypeIfNotExists(\UcpServiceForm::EVENT, [
            'LID' => 'ru', 'EVENT_TYPE' => 'email', 'NAME' => 'Заявка на услугу УГЗ',
            'DESCRIPTION' => "#EMAIL_TO# — получатель\n#SERVICE_ID# — ID услуги\n#SERVICE_NAME# — название\n#PURPOSE# — назначение\n#DATE# — дата\n#MAIL_FIELDS_HTML# — поля заявки",
        ]);
        $event->addEventMessageIfNotExists(\UcpServiceForm::EVENT, [
            'LID' => $sites, 'ACTIVE' => 'Y', 'LANGUAGE_ID' => 'ru',
            'EMAIL_FROM' => '#DEFAULT_EMAIL_FROM#', 'EMAIL_TO' => '#EMAIL_TO#',
            'SUBJECT' => 'Заявка на услугу № #SERVICE_ID#', 'BODY_TYPE' => 'html',
            'MESSAGE' => '<h2>#SERVICE_NAME#</h2><p>Услуга № #SERVICE_ID#</p><p>#PURPOSE#</p>'
                . '<p>Дата заявки: #DATE#</p><table>#MAIL_FIELDS_HTML#</table>'
                . '<p>Согласие на обработку персональных данных получено.</p>',
        ]);
        \CIBlock::clearIblockTagCache($servicesId);
    }

    private function addFieldsToEditor(int $iblockId, array $fields): void
    {
        $form = 'form_element_' . $iblockId;
        $options = \CUserOptions::GetList([], ['CATEGORY' => 'form', 'NAME' => $form]);
        while ($row = $options->Fetch()) {
            $settings = unserialize($row['VALUE'], ['allowed_classes' => false]);
            if (empty($settings['tabs'])) {
                continue;
            }
            $tabs = explode(';', $settings['tabs']);
            foreach ($fields as $code => $name) {
                if (!preg_match('/(?:^|,)[-*]*' . preg_quote($code, '/') . '[-*]*#/', $settings['tabs'])) {
                    $tabs[0] .= ',--' . $code . '--#--' . $name . '--';
                }
            }
            $settings['tabs'] = implode(';', $tabs);
            if (!\CUserOptions::SetOption('form', $form, $settings, $row['COMMON'] === 'Y', (int)$row['USER_ID'])) {
                throw new \RuntimeException('Не удалось сохранить настройки формы редактирования услуг');
            }
        }
    }
}
