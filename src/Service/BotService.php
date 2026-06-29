<?php
declare(strict_types=1);

namespace App\Service;

use App\Lib\LegacyShell;
use Cake\Core\Configure;

class BotService
{
    public function create(int $howMany, ?string $dbName = null): void
    {
        $dbName = $dbName ?: (string)(Configure::read('Config.dbName') ?: 'persian');
        $numberOfBot = 100;
        $margin = 0;

        while ($howMany > 0) {
            if ($howMany > $numberOfBot) {
                $howMany -= 100;
            } else {
                $numberOfBot = $howMany;
                $howMany = 0;
            }

            $this->dispatchCreatorBackground($numberOfBot, $margin, $dbName);
            $margin += $numberOfBot;
        }
    }

    public function creator(int $howMany, int $margin = 0, ?string $dbName = null): int
    {
        unset($dbName);
        $created = (new BotUserService())->creator($howMany, $margin);

        return $created === [] ? 1 : 0;
    }

    public function remover(int $limit, bool $dryRun = true, bool $safe = true, int $startUserId = 0, ?string $dbName = null): int
    {
        unset($dbName);
        $result = (new BotUserService())->remover($limit, $dryRun, $safe, $startUserId);

        return ($result['errors'] ?? 0) > 0 ? 1 : 0;
    }

    private function dispatchCreatorBackground(int $howMany, int $margin, string $dbName): void
    {
        LegacyShell::dispatchBackground('Bot', 'creator', [$howMany, $margin], $dbName, 'logBot', 'errorBot');
    }
}
