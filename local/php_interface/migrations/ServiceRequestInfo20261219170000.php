<?php

namespace Sprint\Migration;

class ServiceRequestInfo20261219170000 extends Version
{
    protected $description = 'Индивидуальный текст и контакты в форме заявки на услугу';
    protected $moduleVersion = '5.13.0';

    public function up(): void
    {
        $iblock = $this->getHelperManager()->Iblock();
        $iblockId = $iblock->getIblockIdIfExists('services', 'services');
        $defaultHint = 'Оставьте поле пустым, чтобы использовать общие контакты.';
        $fields = [];
        foreach ([
            'FORM_INFO' => ['Текст перед полями заявки', 4, 'Информация для посетителя только в форме этой услуги. Можно использовать несколько строк.'],
            'FORM_CONTACT_HEADING' => ['Заголовок блока контактов', 1, $defaultHint],
            'FORM_CONTACT_NAME' => ['Организация или подразделение', 1, $defaultHint],
            'FORM_CONTACT_PHONE' => ['Телефон в форме заявки', 1, $defaultHint],
            'FORM_CONTACT_EMAIL' => ['Электронная почта в форме заявки', 1, 'Получатель заявки задаётся в поле «Куда отправлять заявку». ' . $defaultHint],
            'FORM_CONTACT_HOURS' => ['Режим работы в форме заявки', 2, $defaultHint],
            'FORM_CONTACT_ADDRESS' => ['Адрес в форме заявки', 2, 'Показывается под названием услуги и в контактах. ' . $defaultHint],
        ] as $code => [$name, $rows, $hint]) {
            $id = $iblock->addPropertyIfNotExists($iblockId, [
                'CODE' => $code, 'NAME' => $name, 'HINT' => $hint, 'SORT' => 540 + count($fields),
                'ACTIVE' => 'Y', 'PROPERTY_TYPE' => 'S', 'MULTIPLE' => 'N', 'IS_REQUIRED' => 'N',
                'ROW_COUNT' => $rows, 'COL_COUNT' => 55, 'FILTRABLE' => 'N',
            ]);
            $fields['PROPERTY_' . $id] = $name;
        }

        $this->addToRequestTab($iblockId, $iblock->getPropertyId($iblockId, 'REQUEST'), $fields);
        \CIBlock::clearIblockTagCache($iblockId);
    }

    private function addToRequestTab(int $iblockId, int $requestId, array $fields): void
    {
        $form = 'form_element_' . $iblockId;
        $options = \CUserOptions::GetList([], ['CATEGORY' => 'form', 'NAME' => $form]);
        while ($row = $options->Fetch()) {
            $settings = unserialize($row['VALUE'], ['allowed_classes' => false]);
            if (empty($settings['tabs'])) {
                continue;
            }
            $tabs = explode(';', $settings['tabs']);
            $target = 0;
            $missing = $fields;
            foreach ($tabs as $index => $tab) {
                foreach (explode(',', $tab) as $entry) {
                    $code = trim(explode('#', $entry, 2)[0], '-*');
                    if ($code === 'PROPERTY_' . $requestId) {
                        $target = $index;
                    }
                    unset($missing[$code]);
                }
            }
            if (!$missing) {
                continue;
            }
            foreach ($missing as $code => $name) {
                $tabs[$target] .= ',--' . $code . '--#--' . $name . '--';
            }
            $settings['tabs'] = implode(';', $tabs);
            if (!\CUserOptions::SetOption('form', $form, $settings, $row['COMMON'] === 'Y', (int)$row['USER_ID'])) {
                throw new \RuntimeException('Не удалось сохранить настройки формы редактирования услуг');
            }
        }
    }
}
