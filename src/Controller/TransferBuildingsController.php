<?php
declare(strict_types=1);

namespace App\Controller;

class TransferBuildingsController extends AppController
{
    use BuildingCatalogTrait;

    public function getBuildings(): void
    {
        $this->getBuildingsCatalog('TransferBuildings', 'Transferbuilding');
    }
}
