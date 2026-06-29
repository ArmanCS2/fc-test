<?php
declare(strict_types=1);

namespace App\Controller;

class ManageBuildingsController extends AppController
{
    use BuildingCatalogTrait;

    public function getBuildings(): void
    {
        $this->getBuildingsCatalog('ManageBuildings', 'Managebuilding');
    }
}
