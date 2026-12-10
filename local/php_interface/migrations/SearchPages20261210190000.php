<?php

namespace Sprint\Migration;

use Bitrix\Main\Config\Option;
use Bitrix\Main\EventManager;
use Bitrix\Main\Loader;

class SearchPages20261210190000 extends Version
{
    private const SITE_ID = 's1';
    private const STATE_OPTION = 'ucp_search_pages_20261210190000';
    private const EXCLUDED_DIRECTORIES = [
        'ajax', 'bitrix', 'bitrix_personal', 'cgi-bin', 'dist', 'images', 'include', 'local', 'stats',
        't', 'test', 'testfolder', 'tst', 'upload', 'webstat', 'webstat.off',
    ];
    private const MAX_SOURCE_BYTES = 2 * 1024 * 1024;

    protected $description = 'Индексация страниц основного сайта для расширенного поиска';
    protected $moduleVersion = '5.13.0';

    public function up(): void
    {
        if (!Loader::includeModule('search')) {
            throw new \RuntimeException('Для индексации страниц требуется модуль «Поиск».');
        }

        $connection = \CDatabase::GetModuleConnection('search')->getConnection();
        if (!$connection->lock(self::STATE_OPTION)) {
            throw new \RuntimeException('Индексация уже выполняется в другом запросе.');
        }

        $events = EventManager::getInstance();
        $handler = null;
        $failed = false;
        $inTransaction = false;
        try {
            $site = \CSite::GetByID(self::SITE_ID)->Fetch();
            $documentRoot = rtrim((string)\CSite::GetSiteDocRoot(self::SITE_ID), '/\\');
            $siteDirectory = rtrim($site['DIR'] ?? '', '/');
            if (!$site || $documentRoot === '' || !is_readable($documentRoot . $siteDirectory)) {
                throw new \RuntimeException('Каталог основного сайта Bitrix недоступен для индексации.');
            }

            $state = json_decode(Option::get('sprint.migration', self::STATE_OPTION, '{}', self::SITE_ID), true, 512, JSON_THROW_ON_ERROR) + [
                'after' => '', 'checked' => 0, 'indexed' => 0, 'limited' => 0, 'oversized' => 0,
                'scanId' => bin2hex(random_bytes(16)),
            ];
            $packetBytes = (int)$connection->queryScalar('SELECT @@SESSION.max_allowed_packet');
            // Bitrix can include each field twice in an upsert. Allow for escaping and the uppercased search text.
            $overhead = min(16 * 1024, intdiv($packetBytes, 2));
            $textBytes = intdiv($packetBytes - $overhead, 16);
            if ($textBytes < 1) {
                throw new \RuntimeException('Не удалось определить доступный размер пакета MySQL для индексации.');
            }
            $handler = $events->addEventHandlerCompatible(
                'search', 'BeforeIndex', static function (array $fields) use ($textBytes, &$state): array {
                    return self::limitIndexFields($fields, $textBytes, $state['limited']);
                }, false, 1000
            );

            $connection->startTransaction();
            $inTransaction = true;
            $paused = $this->indexBatch($documentRoot, $siteDirectory, $state);
            $connection->commitTransaction();
            $inTransaction = false;
            if ($paused) {
                Option::set('sprint.migration', self::STATE_OPTION, json_encode($state, JSON_THROW_ON_ERROR), self::SITE_ID);
            } else {
                Option::delete('sprint.migration', ['name' => self::STATE_OPTION, 'site_id' => self::SITE_ID]);
            }
        } catch (\Throwable $error) {
            $failed = true;
            if ($inTransaction) {
                try {
                    $connection->rollbackTransaction();
                } catch (\Bitrix\Main\DB\SqlQueryException) {
                    // Report the original indexing error when MySQL has already closed the connection.
                }
            }
            throw $error;
        } finally {
            if ($handler !== null) {
                $events->removeEventHandler('search', 'BeforeIndex', $handler);
            }
            try {
                $connection->unlock(self::STATE_OPTION);
            } catch (\Bitrix\Main\DB\SqlQueryException $error) {
                if (!$failed) {
                    throw $error;
                }
            }
        }

        $this->outInfo('Проверено файлов: %d. Обработано записей индекса: %d. Последний файл: %s.',
            $state['checked'], $state['indexed'], htmlspecialcharsbx($state['after']));
        if ($paused) {
            $this->restart();
            return;
        }

        if ($state['limited'] > 0) {
            $this->outWarning('Текст ограничен у %d страниц из-за размера пакета MySQL.', $state['limited']);
        }
        if ($state['oversized'] > 0) {
            $this->outWarning('Пропущено %d файлов больше 2 МиБ. Пути указаны в журнале выполнения.', $state['oversized']);
        }
    }

    private function indexBatch(string $documentRoot, string $siteDirectory, array &$state): bool
    {
        $deadline = microtime(true) + 2.5;
        $count = 0;
        $currentPath = '';
        register_shutdown_function(static function () use (&$currentPath): void {
            $lastError = error_get_last();
            if ($currentPath !== '' && in_array($lastError['type'] ?? 0, [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
                error_log('UCP search index: ' . $currentPath);
            }
        });
        foreach (self::pageFiles($documentRoot, $siteDirectory, $state['after'], true) as $path) {
            $size = filesize($documentRoot . $path);
            if ($size > self::MAX_SOURCE_BYTES) {
                ++$state['oversized'];
                $this->outWarning('Пропущен большой файл: %s.', htmlspecialcharsbx($path));
            } else {
                $currentPath = $path;
                try {
                    if (\CSearch::ReindexFile([self::SITE_ID, $path], $state['scanId'])) {
                        ++$state['indexed'];
                    }
                } catch (\Throwable $error) {
                    throw new \RuntimeException('Ошибка индексации файла ' . $path . '. ' . $error->getMessage(), 0, $error);
                } finally {
                    $currentPath = '';
                }
            }
            $state['after'] = $path;
            ++$state['checked'];
            if (++$count === 50 || microtime(true) >= $deadline) {
                return true;
            }
        }
        return false;
    }

    private static function pageFiles(string $documentRoot, string $directory, string $after, bool $isRoot = false): \Generator
    {
        $prefix = $directory . '/';
        // Compare one path segment at a time so siblings such as /a and /a-b follow the traversal order.
        $cursor = str_starts_with($after, $prefix) ? explode('/', substr($after, strlen($prefix)), 2) : [''];
        $entries = scandir($documentRoot . $directory, SCANDIR_SORT_NONE);
        if ($entries === false) {
            return;
        }
        sort($entries, SORT_STRING);
        foreach ($entries as $entry) {
            if (str_starts_with($entry, '.')) {
                continue;
            }
            $order = strcmp($entry, $cursor[0]);
            if ($order < 0 || ($order === 0 && !isset($cursor[1]))) {
                continue;
            }
            $path = $prefix . $entry;
            $file = $documentRoot . $path;
            if (is_link($file)) {
                continue;
            }
            if (is_dir($file)) {
                $name = strtolower($entry);
                if ($isRoot && (in_array($name, self::EXCLUDED_DIRECTORIES, true) || str_starts_with($name, 'bxtemp'))) {
                    continue;
                }
                if (is_readable($file) && \CSearch::CheckPath($path . '/') !== false) {
                    yield from self::pageFiles($documentRoot, $path, $order === 0 ? $after : '');
                }
            } elseif ($order > 0 && is_file($file) && is_readable($file) && \CSearch::CheckPath($path)) {
                yield $path;
            }
        }
    }

    private static function limitIndexFields(array $fields, int $remaining, int &$limitedPages): array
    {
        if ($fields['MODULE_ID'] !== 'main' || !str_starts_with($fields['ITEM_ID'], self::SITE_ID . '|')) {
            return $fields;
        }
        $limited = false;
        foreach (['TITLE', 'TAGS', 'BODY'] as $name) {
            if (!isset($fields[$name])) {
                continue;
            }
            if (strlen($fields[$name]) > $remaining) {
                $fields[$name] = mb_strcut($fields[$name], 0, $remaining, 'UTF-8');
                $limited = true;
            }
            $remaining -= strlen($fields[$name]);
        }
        if ($limited) {
            ++$limitedPages;
        }
        return $fields;
    }
}
