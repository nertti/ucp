<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/include/services/form.php';

final class UcpServiceFormProperty
{
    public const TYPE = 'ucp_service_form';

    public static function description(): array
    {
        return [
            'PROPERTY_TYPE' => 'S',
            'USER_TYPE' => self::TYPE,
            'DESCRIPTION' => 'Настройка полей заявки на услугу',
            'GetPropertyFieldHtml' => [self::class, 'edit'],
            'ConvertToDB' => [self::class, 'toDatabase'],
            'GetLength' => [self::class, 'length'],
        ];
    }

    public static function edit(array $property, array $value, array $control): string
    {
        $e = 'htmlspecialcharsbx';
        $name = $e($control['VALUE']);
        $stored = $value['VALUE'] ?? null;
        $elementId = (int)($_REQUEST['ID'] ?? 0);
        $legacy = [];
        if ($elementId > 0 && !$stored) {
            $legacy = (array)(UcpServiceForm::properties((int)$property['IBLOCK_ID'], $elementId)['FORM_FIELDS']['VALUE_XML_ID'] ?? []);
        }
        $dictionary = UcpServiceForm::dictionary();
        $fields = UcpServiceForm::settings($dictionary, $stored, $legacy);
        ob_start();
        ?>
        <p>Поля и общие варианты ответов редактируются в инфоблоке «Поля и вопросы форм услуг».
            Категории слушателей задаются в свойстве этой услуги «Категории слушателей программы».
            После сохранения этой таблицы форма использует выбранные здесь поля.</p>
        <input type="hidden" name="<?= $name ?>[configured]" value="Y">
        <table class="adm-list-table">
            <thead>
                <tr>
                    <th scope="col">Поле</th>
                    <th scope="col">Показывать</th>
                    <th scope="col">Обязательное</th>
                    <th scope="col">Порядок</th>
                    <th scope="col">Подпись в этой форме</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fields as $code => $field):
                    $prefix = $name . '[fields][' . $e($code) . ']';
                    ?>
                    <tr>
                        <th scope="row"><?= $e($dictionary[$code]['label']) ?></th>
                        <td><input type="checkbox" name="<?= $prefix ?>[enabled]" value="Y" aria-label="Показывать: <?= $e($dictionary[$code]['label']) ?>" <?= $field['enabled'] ? 'checked' : '' ?>></td>
                        <td><input type="checkbox" name="<?= $prefix ?>[required]" value="Y" aria-label="Обязательное: <?= $e($dictionary[$code]['label']) ?>" <?= $field['required'] ? 'checked' : '' ?>></td>
                        <td>
                            <?php if (in_array($code, UcpServiceForm::FIXED_ORDER, true)): ?>
                                <?= array_search($code, UcpServiceForm::FIXED_ORDER, true) + 1 ?>
                            <?php else: ?>
                                <input type="number" min="0" max="99999" name="<?= $prefix ?>[sort]" value="<?= $field['sort'] ?>" aria-label="Порядок: <?= $e($dictionary[$code]['label']) ?>" style="width: 75px">
                            <?php endif; ?>
                        </td>
                        <td><input type="text" name="<?= $prefix ?>[label]" value="<?= $e($field['customLabel']) ?>"
                                   maxlength="200" placeholder="<?= $e($dictionary[$code]['label']) ?>"
                                   aria-label="Подпись: <?= $e($dictionary[$code]['label']) ?>"></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
        return ob_get_clean();
    }

    public static function toDatabase(array $property, array $value): array
    {
        $input = $value['VALUE'] ?? null;
        if (!is_array($input)) {
            return $value;
        }
        $rows = [];
        foreach (array_intersect_key((array)($input['fields'] ?? []), UcpServiceForm::dictionary()) as $code => $row) {
            if (!is_array($row)) {
                continue;
            }
            $rows[$code] = [
                'enabled' => ($row['enabled'] ?? '') === 'Y',
                'required' => ($row['required'] ?? '') === 'Y',
                'label' => is_string($row['label'] ?? null) ? mb_substr(trim($row['label']), 0, 200) : '',
            ];
            if (isset($row['sort'])) {
                $rows[$code]['sort'] = max(0, min(99999, (int)$row['sort']));
            }
        }
        $value['VALUE'] = json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
        return $value;
    }

    public static function length(array $property, array $value): int
    {
        return is_array($value['VALUE'] ?? null) ? 1 : strlen((string)($value['VALUE'] ?? ''));
    }
}
