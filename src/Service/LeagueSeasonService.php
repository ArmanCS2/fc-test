<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\TableRegistry;

class LeagueSeasonService
{
    public function getNextLeagueStartTime(?int $now = null): int
    {
        $now = $now ?? time();
        $tz = new \DateTimeZone('Asia/Tehran');
        $nowTehran = new \DateTime('@' . $now);
        $nowTehran->setTimezone($tz);

        $weekDay = (int)$nowTehran->format('N');
        $daysUntilSaturday = $weekDay === 6 ? 0 : (6 - $weekDay + 7) % 7;

        if ($daysUntilSaturday > 0) {
            $nowTehran->modify('+' . $daysUntilSaturday . ' days');
        }

        return gmmktime(
            0,
            0,
            0,
            (int)$nowTehran->format('n'),
            (int)$nowTehran->format('j'),
            (int)$nowTehran->format('Y')
        );
    }

    /**
     * @return bool|null true=migrated, null=skipped (unfinished matches), false=error
     */
    public function migrate(?string $dbName = null): ?bool
    {
        return (new LeagueSeasonMigrateService())->migrate($dbName);
    }

    public function leagueFixer(): int
    {
        return TableRegistry::getTableLocator()->get('LeagueTables')->leagueFixer();
    }

    public function knockoutFixer(): int
    {
        return TableRegistry::getTableLocator()->get('Knockouts')->knockoutFixer();
    }
}
