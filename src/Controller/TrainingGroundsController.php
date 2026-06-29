<?php
declare(strict_types=1);

namespace App\Controller;

class TrainingGroundsController extends AppController
{
    use BuildingCatalogTrait;

    public function getBuildings(): void
    {
        $this->getBuildingsCatalog('TrainingGrounds', 'Trainingground');
    }
}
