<?php

namespace Sprint\Migration;

class ServiceSectionPalette20261219180100 extends Version
{
    protected $description = 'Заполнение пустых цветов направлений услуг текущей палитрой каталога';
    protected $moduleVersion = '5.13.0';

    public function up(): void
    {
        $this->checkRequiredVersions(['ServiceSectionColor20261219180000']);
        require_once $_SERVER['DOCUMENT_ROOT'] . '/include/services/catalog.php';

        $iblockId = $this->getHelperManager()->Iblock()->getIblockIdIfExists('services', 'services');
        $entity = 'IBLOCK_' . $iblockId . '_SECTION';
        // Leave descendants empty so a later change to a parent propagates automatically.
        $rows = \CIBlockSection::GetList([], [
            'IBLOCK_ID' => $iblockId, 'DEPTH_LEVEL' => 1, 'CHECK_PERMISSIONS' => 'N',
        ], false, ['ID', 'CODE', 'UF_CATALOG_COLOR']);
        $updated = 0;
        while ($row = $rows->Fetch()) {
            if (trim((string)$row['UF_CATALOG_COLOR']) !== '') {
                continue;
            }
            $color = \UcpServicesCatalog::defaultColor((string)$row['CODE']);
            if (!$GLOBALS['USER_FIELD_MANAGER']->Update($entity, $row['ID'], ['UF_CATALOG_COLOR' => $color])) {
                throw new \RuntimeException('Не удалось сохранить цвет раздела ' . $row['ID']);
            }
            ++$updated;
        }
        \CIBlock::clearIblockTagCache($iblockId);
        $this->out('Заполнено направлений: ' . $updated);
    }
}
