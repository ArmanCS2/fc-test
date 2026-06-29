<?php
declare(strict_types=1);

namespace App\Controller;

trait BuildingCatalogTrait
{
    protected function getBuildingsCatalog(string $table, string $legacyKey): void
    {
        $rows = $this->fetchTable($table)->find()
            ->orderBy(['id' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->toList();

        $data = [];
        foreach ($rows as $row) {
            $data[] = [$legacyKey => $row];
        }

        $this->jsonSuccess($data);
    }
}
