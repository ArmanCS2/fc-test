<?php
declare(strict_types=1);

namespace App\Controller;

class TransportsController extends AppController
{
    use BuildingCatalogTrait;

    public function getBuildings(): void
    {
        $this->getBuildingsCatalog('Transports', 'Transport');
    }
}
