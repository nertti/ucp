<?php

namespace Sprint\Migration;

class ServiceSectionColor20261219180000 extends Version
{
    protected $description = 'Цвет плитки и карточек услуг в разделах каталога, проверка формата и наследование';
    protected $moduleVersion = '5.13.0';

    public function up(): void
    {
        $helper = $this->getHelperManager();
        $iblockId = $helper->Iblock()->getIblockIdIfExists('services', 'services');
        $entity = 'IBLOCK_' . $iblockId . '_SECTION';
        $field = $helper->UserTypeEntity()->getUserTypeEntity($entity, 'UF_CATALOG_COLOR');
        if ($field && ($field['USER_TYPE_ID'] !== 'string' || $field['MULTIPLE'] !== 'N')) {
            throw new \RuntimeException('Для UF_CATALOG_COLOR требуется одиночное строковое поле.');
        }

        $name = 'Цвет категории в каталоге';
        $labels = ['ru' => $name, 'en' => 'Category color'];
        $helper->UserTypeEntity()->saveUserTypeEntity([
            'ENTITY_ID' => $entity,
            'FIELD_NAME' => 'UF_CATALOG_COLOR',
            'USER_TYPE_ID' => 'string',
            'MULTIPLE' => 'N',
            'MANDATORY' => 'N',
            'SORT' => $field['SORT'] ?? 530,
            'EDIT_FORM_LABEL' => ($field['EDIT_FORM_LABEL'] ?? []) + $labels,
            'LIST_COLUMN_LABEL' => ($field['LIST_COLUMN_LABEL'] ?? []) + $labels,
            'LIST_FILTER_LABEL' => $field['LIST_FILTER_LABEL'] ?? [],
            'HELP_MESSAGE' => [
                'ru' => 'Цвет плитки и карточек услуг в формате #RRGGBB, например #123A9C. Оставьте поле пустым, чтобы наследовать цвет родительского раздела.',
                'en' => 'Tile and service card color, e.g. #123A9C. Leave blank to inherit the parent section color.',
            ] + ($field['HELP_MESSAGE'] ?? []),
            'ERROR_MESSAGE' => [
                'ru' => 'Укажите цвет в формате #RRGGBB или оставьте поле пустым.',
                'en' => 'Enter a color in #RRGGBB format or leave the field blank.',
            ] + ($field['ERROR_MESSAGE'] ?? []),
            'SETTINGS' => ['SIZE' => 12, 'MAX_LENGTH' => 7, 'REGEXP' => '/^#[0-9a-f]{6}$/iD'],
        ]);

        $form = 'form_section_' . $iblockId;
        $options = \CUserOptions::GetList([], ['CATEGORY' => 'form', 'NAME' => $form]);
        while ($row = $options->Fetch()) {
            $settings = unserialize($row['VALUE'], ['allowed_classes' => false]);
            if (empty($settings['tabs']) || preg_match('/(?:^|,)[-*]*UF_CATALOG_COLOR[-*]*#/', $settings['tabs'])) {
                continue;
            }
            $tabs = explode(';', $settings['tabs']);
            $tabs[0] .= ',--UF_CATALOG_COLOR--#--' . $name . '--';
            $settings['tabs'] = implode(';', $tabs);
            if (!\CUserOptions::SetOption('form', $form, $settings, $row['COMMON'] === 'Y', (int)$row['USER_ID'])) {
                throw new \RuntimeException('Не удалось добавить цвет в форму ' . $form);
            }
        }
        \CIBlock::clearIblockTagCache($iblockId);
    }
}
