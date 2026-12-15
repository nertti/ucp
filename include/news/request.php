<?php

// This check runs before the Bitrix prolog, including for AJAX POST requests.
final class UcpNewsRequest
{
    public const LIMITS = [
        'category' => 100,
        'section' => 100,
        'tag' => 1,
        'project' => 1,
        'is-project' => 1,
    ];

    public static function isValid(array $input): bool
    {
        foreach (self::LIMITS as $field => $limit) {
            $values = (array)($input[$field] ?? []);
            if (count($values) > $limit) {
                return false;
            }
            foreach ($values as $value) {
                if (!is_string($value) || strlen($value) > ($field === 'project' ? 255 : 120)) {
                    return false;
                }
                if ($value !== '' && in_array($field, ['category', 'section', 'is-project'], true)
                    && !preg_match('/^[0-9]{1,10}$/D', $value)) {
                    return false;
                }
            }
        }

        foreach (['search', 'tag_search', 'date_from', 'date_to'] as $field) {
            if (isset($input[$field]) && !is_string($input[$field])) {
                return false;
            }
        }

        return true;
    }

    public static function check(array $input): void
    {
        if (!self::isValid($input)) {
            http_response_code(400);
            header('Content-Type: text/html; charset=UTF-8');
            header('Cache-Control: no-store');
            exit('Некорректные параметры фильтра. <a href="/news/">Перейти к новостям</a>');
        }
    }
}
