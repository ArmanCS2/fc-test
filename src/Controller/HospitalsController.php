<?php
declare(strict_types=1);

namespace App\Controller;

class HospitalsController extends AppController
{
    use BuildingCatalogTrait;

    public function getBuildings(): void
    {
        $this->getBuildingsCatalog('Hospitals', 'Hospital');
    }
}
