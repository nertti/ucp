<?php

namespace Sprint\Migration;

class HomeServices20261129150000 extends Version
{
    protected $description = 'Фоны направлений и порядок популярных услуг на главной';
    protected $moduleVersion = '5.13.0';

    public function up()
    {
        $helper = $this->getHelperManager();
        $iblockId = $helper->Iblock()->getIblockId('services', 'services');

        $visibilityLabel = 'Отображать на главной странице';
        $orderLabel = 'Порядок карточки на главной';
        $backgroundLabel = 'Фоновое изображение плитки на главной';

        $visibilityId = $helper->Iblock()->getPropertyId($iblockId, 'VIEW_ON_MAIN');
        if ($visibilityId) {
            $property = new \CIBlockProperty();
            if (!$property->Update($visibilityId, ['NAME' => $visibilityLabel, 'LIST_TYPE' => 'C'])) {
                throw new \RuntimeException($property->LAST_ERROR);
            }
        } else {
            $visibilityId = $helper->Iblock()->saveProperty($iblockId, [
                'CODE' => 'VIEW_ON_MAIN',
                'NAME' => $visibilityLabel,
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'C',
                'MULTIPLE' => 'N',
                'VALUES' => [['VALUE' => 'Да', 'XML_ID' => 'Y', 'DEF' => 'N']],
            ]);
        }

        $orderId = $helper->Iblock()->saveProperty($iblockId, [
            'CODE' => 'HOME_CARD_SORT',
            'NAME' => $orderLabel,
            'PROPERTY_TYPE' => 'N',
            'MULTIPLE' => 'N',
            'SORT' => 510,
            'HINT' => 'Чем меньше число, тем раньше карточка. Карточки без номера идут после карточек с заданным порядком.',
        ]);

        $helper->UserTypeEntity()->saveUserTypeEntity([
            'ENTITY_ID' => 'IBLOCK_' . $iblockId . '_SECTION',
            'FIELD_NAME' => 'UF_HOME_TILE_BACKGROUND',
            'USER_TYPE_ID' => 'file',
            'MULTIPLE' => 'N',
            'MANDATORY' => 'N',
            'SORT' => 510,
            'EDIT_FORM_LABEL' => ['ru' => $backgroundLabel, 'en' => 'Homepage tile background'],
            'LIST_COLUMN_LABEL' => ['ru' => $backgroundLabel, 'en' => 'Homepage tile background'],
            'SETTINGS' => ['EXTENSIONS' => ['jpg' => 'jpg', 'jpeg' => 'jpeg', 'png' => 'png', 'webp' => 'webp']],
        ]);

        $this->updateAdminForm('form_element_' . $iblockId, [
            'PROPERTY_' . $visibilityId => $visibilityLabel,
            'PROPERTY_' . $orderId => $orderLabel,
        ]);
        $this->updateAdminForm('form_section_' . $iblockId, [
            'UF_HOME_TILE_BACKGROUND' => $backgroundLabel,
        ]);

        $this->setInitialCardOrder($iblockId);
        \CIBlock::clearIblockTagCache($iblockId);
    }

    private function updateAdminForm(string $formName, array $labels): void
    {
        $options = \CUserOptions::GetList([], ['CATEGORY' => 'form', 'NAME' => $formName]);
        while ($option = $options->Fetch()) {
            $value = unserialize($option['VALUE'], ['allowed_classes' => false]);
            if (empty($value['tabs'])) {
                continue;
            }

            $tabs = explode(';', $value['tabs']);
            $missing = $labels;
            foreach ($tabs as &$tab) {
                $fields = explode(',', $tab);
                foreach ($fields as $index => $field) {
                    if ($index === 0 || !str_contains($field, '#')) {
                        continue;
                    }
                    [$fieldCode] = explode('#', $field, 2);
                    $code = trim($fieldCode, '-*');
                    if (isset($labels[$code])) {
                        $fields[$index] = $fieldCode . '#--' . $labels[$code] . '--';
                        unset($missing[$code]);
                    }
                }
                $tab = implode(',', $fields);
            }
            unset($tab);

            foreach ($missing as $code => $label) {
                $tabs[0] .= ',--' . $code . '--#--' . $label . '--';
            }
            $value['tabs'] = implode(';', $tabs);

            if (!\CUserOptions::SetOption('form', $formName, $value, $option['COMMON'] === 'Y', (int)$option['USER_ID'])) {
                throw new \RuntimeException('Не удалось сохранить настройки формы ' . $formName);
            }
        }
    }

    private function setInitialCardOrder(int $iblockId): void
    {
        $serviceCodes = [
            'Ispytaniya-kabelej-provodov-i-shnurov',
            'Ispytaniya-plastmass',
            'Ispytaniya-penoobrazovatelej-i-smachivatelej',
            'Ispytaniya-komponentov-sistem-pozharotusheniya',
            'Ispytaniya-dverej',
            'obuchayushchie-kursy-distantsionno-platno',
            'montazh-naladka-i-tekhnicheskoe-obsluzhivanie-sistem-pozharnoy-avtomatiki',
            'proektirovanie-sistem-pozharnoy-avtomatiki',
            'ustroystvo-okonechnoe-obektovoe-molniya',
            'obespechenie-pozharnoy-bezopasnosti-na-obektakh-respubliki-belarus',
        ];
        $orderByCode = array_flip($serviceCodes);
        $visible = \CIBlockProperty::GetPropertyEnum('VIEW_ON_MAIN', [], [
            'IBLOCK_ID' => $iblockId,
            'XML_ID' => 'Y',
        ])->Fetch();
        if (!$visible) {
            return;
        }

        $elements = \CIBlockElement::GetList([], [
            'IBLOCK_ID' => $iblockId,
            '=CODE' => $serviceCodes,
            '=PROPERTY_VIEW_ON_MAIN' => (int)$visible['ID'],
            'PROPERTY_HOME_CARD_SORT' => false,
        ], false, false, ['ID', 'CODE']);
        while ($element = $elements->Fetch()) {
            $code = $element['CODE'];
            if (isset($orderByCode[$code])) {
                \CIBlockElement::SetPropertyValuesEx((int)$element['ID'], $iblockId, [
                    'HOME_CARD_SORT' => ($orderByCode[$code] + 1) * 100,
                ]);
            }
        }
    }
}
