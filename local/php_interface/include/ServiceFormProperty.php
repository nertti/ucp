<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/include/services/question.php';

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
        $question = ($property['CODE'] ?? '') === UcpServiceQuestion::CONFIGURATION;
        $elementId = (int)($_REQUEST['ID'] ?? 0);
        $legacy = [];
        if (!$question && $elementId > 0 && !$stored) {
            $legacy = (array)(UcpServiceForm::properties((int)$property['IBLOCK_ID'], $elementId)['FORM_FIELDS']['VALUE_XML_ID'] ?? []);
        }
        $dictionary = $question ? UcpServiceQuestion::dictionary() : UcpServiceForm::dictionary();
        $fields = $question ? UcpServiceQuestion::settings($stored, $dictionary) : UcpServiceForm::settings($dictionary, $stored, $legacy);
        ob_start();
        ?>
        <p>Поля и общие варианты ответов редактируются в инфоблоке «Поля и вопросы форм услуг».
            <?php if ($question): ?>
                Варианты частых вопросов и категории слушателей задаются ниже в этой форме.
            <?php else: ?>
                Категории слушателей задаются в свойстве этой услуги «Категории слушателей программы».
            <?php endif; ?>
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
                    <?php if ($question): ?><th scope="col">Подсказка в поле</th><?php endif; ?>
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
                            <?php if (!$question && in_array($code, UcpServiceForm::FIXED_ORDER, true)): ?>
                                <?= array_search($code, UcpServiceForm::FIXED_ORDER, true) + 1 ?>
                            <?php else: ?>
                                <input type="number" min="0" max="99999" name="<?= $prefix ?>[sort]" value="<?= $field['sort'] ?>" aria-label="Порядок: <?= $e($dictionary[$code]['label']) ?>" style="width: 75px">
                            <?php endif; ?>
                        </td>
                        <td><input type="text" name="<?= $prefix ?>[label]" value="<?= $e($field['customLabel']) ?>"
                                   maxlength="200" placeholder="<?= $e($dictionary[$code]['label']) ?>"
                                   aria-label="Подпись: <?= $e($dictionary[$code]['label']) ?>"></td>
                        <?php if ($question): ?>
                            <td>
                                <?php if ($field['type'] !== 'checkboxes'): ?>
                                    <input type="text" name="<?= $prefix ?>[placeholder]" maxlength="300"
                                           value="<?= $e($field['placeholder']) ?>" aria-label="Подсказка: <?= $e($field['label']) ?>">
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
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
        $question = ($property['CODE'] ?? '') === UcpServiceQuestion::CONFIGURATION;
        $dictionary = $question ? UcpServiceQuestion::dictionary() : UcpServiceForm::dictionary();
        foreach (array_intersect_key((array)($input['fields'] ?? []), $dictionary) as $code => $row) {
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
            if ($question && is_string($row['placeholder'] ?? null)) {
                $rows[$code]['placeholder'] = mb_substr(trim($row['placeholder']), 0, 300);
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
