<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\TableRegistry;

class PlayerLogoFixerService
{
    public static function fix(int $userplayerId): ?array
    {
        if ($userplayerId <= 0) {
            return null;
        }

        return TableRegistry::getTableLocator()
            ->get('UserPlayerLogos')
            ->ensureLayoutForUserplayerId($userplayerId);
    }
}
