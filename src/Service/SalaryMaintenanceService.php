<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\TableRegistry;

class SalaryMaintenanceService
{
    public function run(string $language = 'fa', ?string $dbName = null): void
    {
        unset($dbName);
        LocaleService::apply($language);

        (new StaffSalaryPayService())->runAll();

        TableRegistry::getTableLocator()->get('UserPlayers')->payUserplayerSalary(100);

        (new BuildingMaintenancePayService())->runAll();
    }
}
