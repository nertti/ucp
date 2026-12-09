<?php

namespace Sprint\Migration;

class ServicesCatalog20261209120000 extends Version
{
    protected $description = 'Настройки каталога услуг в разделах и элементах инфоблока';
    protected $moduleVersion = '5.13.0';

    public function up()
    {
        $helper = $this->getHelperManager();
        $iblockId = $helper->Iblock()->getIblockId('services', 'services');
        $properties = [
            'CATALOG_FORM' => ['Форма обучения', 'L', 'Y', 'Добавьте варианты в настройках свойства и выберите применимые для услуги.'],
            'CATALOG_CITY' => ['Город', 'L', 'Y', 'Добавьте города в настройках свойства и выберите применимые для услуги.'],
            'CATALOG_KEYWORDS' => ['Ключевые слова для поиска услуг', 'S', 'N', 'Укажите дополнительные слова и сокращения, по которым посетители могут найти услугу.'],
        ];
        $elementFields = [];
        foreach ($properties as $code => [$name, $type, $multiple, $hint]) {
            $id = $helper->Iblock()->addPropertyIfNotExists($iblockId, [
                'CODE' => $code, 'NAME' => $name, 'ACTIVE' => 'Y',
                'PROPERTY_TYPE' => $type, 'MULTIPLE' => $multiple, 'HINT' => $hint, 'SORT' => 530,
            ]);
            $elementFields['PROPERTY_' . $id] = $name;
        }

        $sectionFields = [
            'UF_CATALOG_COLOR' => ['Цвет категории в каталоге', 'string', 'Цвет плитки в формате #RRGGBB. Если поле пустое, наследуется цвет родительской категории.'],
            'UF_CATALOG_BACKGROUND' => ['Фоновое изображение плитки направления', 'file', 'Загрузите изображение с нужным цветом фона.'],
            'UF_CATALOG_SUB_LABEL' => ['Название поля подкатегории', 'string', 'На уровне направления задаёт название по умолчанию. В категории задаёт название списка её подразделов.'],
            'UF_CATALOG_FORM_LABEL' => ['Название поля формы обучения', 'string', 'Заполняется в направлении, если для него требуется другая подпись поля.'],
            'UF_CATALOG_CITY_LABEL' => ['Название поля города', 'string', 'Заполняется в направлении, если для него требуется другая подпись поля.'],
        ];
        $sectionForm = [];
        foreach ($sectionFields as $code => [$name, $type, $help]) {
            $helper->UserTypeEntity()->saveUserTypeEntity([
                'ENTITY_ID' => 'IBLOCK_' . $iblockId . '_SECTION',
                'FIELD_NAME' => $code, 'USER_TYPE_ID' => $type, 'MULTIPLE' => 'N', 'MANDATORY' => 'N', 'SORT' => 530,
                'EDIT_FORM_LABEL' => ['ru' => $name, 'en' => $name],
                'LIST_COLUMN_LABEL' => ['ru' => $name, 'en' => $name],
                'HELP_MESSAGE' => ['ru' => $help, 'en' => $help],
                'SETTINGS' => $type === 'file'
                    ? ['EXTENSIONS' => ['jpg' => 'jpg', 'jpeg' => 'jpeg', 'png' => 'png', 'webp' => 'webp', 'avif' => 'avif']]
                    : ['SIZE' => 40, 'MAX_LENGTH' => $code === 'UF_CATALOG_COLOR' ? 7 : 100],
            ]);
            $sectionForm[$code] = $name;
        }

        $this->addFieldsToForms('form_section_' . $iblockId, $sectionForm);
        $this->addFieldsToForms('form_element_' . $iblockId, $elementFields);
        \CIBlock::clearIblockTagCache($iblockId);
    }

    private function addFieldsToForms(string $form, array $fields): void
    {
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
                throw new \RuntimeException('Не удалось сохранить настройки формы ' . $form);
            }
        }
    }
}
