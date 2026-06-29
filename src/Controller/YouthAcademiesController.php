<?php
declare(strict_types=1);

namespace App\Controller;

class YouthAcademiesController extends AppController
{
    use BuildingCatalogTrait;

    public function getBuildings(): void
    {
        $this->getBuildingsCatalog('YouthAcademies', 'Youthacademy');
    }
}
