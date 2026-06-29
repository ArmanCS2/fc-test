<?php
declare(strict_types=1);

namespace App\Controller;

class StadiaController extends AppController
{
    use BuildingCatalogTrait;

    public function getBuildings(): void
    {
        $this->getBuildingsCatalog('Stadia', 'Stadium');
    }
}
