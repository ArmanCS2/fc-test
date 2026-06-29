<?php
declare(strict_types=1);

namespace App\Command;

use App\Lib\LegacyShell;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\ORM\TableRegistry;

class UserplayerCommand extends Command
{
    public static function defaultName(): string
    {
        return 'userplayer';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Userplayer cron actions (Cake2 UserplayerShell parity)')
            ->addArgument('action', [
                'help'    => 'healInjured|energyIncreaser|formChanger|ageChecker|sellPlayerTimeCheck|fixLineups|...',
                'required' => false,
            ])
            ->addArgument('arg1', ['help' => 'fixLineups: ownerType (bot|user)', 'required' => false])
            ->addArgument('arg2', ['help' => 'fixLineups: teamId', 'required' => false])
            ->addArgument('arg3', ['help' => 'fixLineups: limit', 'required' => false])
            ->addOption('dbname', [
                'short'   => 'd',
                'help'    => 'Database name (legacy parity)',
                'default' => 'persian',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $action = strtolower((string)($args->getArgument('action') ?: 'main'));

        switch ($action) {
            case 'healinjured':
                return $this->runHealInjured($io);
            case 'energyincreaser':
                return $this->runEnergyIncreaser($io);
            case 'formchanger':
                return $this->runFormChanger($io);
            case 'agechecker':
                return $this->runAgeChecker($io);
            case 'sellplayertimecheck':
                return $this->runSellPlayerTimeCheck();
            case 'lessthanormorethanelevenplayer':
                return $this->runLessThanOrMoreThanElevenPlayer($io);
            case 'makebotuserplayerweak':
                return $this->runMakeBotUserplayerWeak($io);
            case 'fixlineups':
                return $this->runFixLineups($args, $io);
            default:
                return $this->showHelp($io);
        }
    }

    private function runHealInjured(ConsoleIo $io): int
    {
        ini_set('memory_limit', '8048M');
        set_time_limit(600);

        $startTime = time();
        TableRegistry::getTableLocator()->get('UserPlayers')->healInjured();
        $io->out(LegacyShell::elapsed($startTime));

        return static::CODE_SUCCESS;
    }

    private function runEnergyIncreaser(ConsoleIo $io): int
    {
        ini_set('memory_limit', '16048M');
        set_time_limit(600);

        $startTime = time();
        TableRegistry::getTableLocator()->get('UserPlayers')->energyIncreaser(35);
        $io->out('Userplayer energies increased !');
        $io->out(LegacyShell::elapsed($startTime));

        return static::CODE_SUCCESS;
    }

    private function runFormChanger(ConsoleIo $io): int
    {
        ini_set('memory_limit', '8048M');
        set_time_limit(600);

        $startTime = time();
        TableRegistry::getTableLocator()->get('UserPlayers')->formChanger();
        $io->out('Userplayer form changed !');
        $io->out(LegacyShell::elapsed($startTime));

        return static::CODE_SUCCESS;
    }

    private function runAgeChecker(ConsoleIo $io): int
    {
        ini_set('memory_limit', '8048M');
        set_time_limit(60);

        $startTime = time();
        $table = TableRegistry::getTableLocator()->get('UserPlayers');
        $table->ageChecker(1000);
        $table->oldPlayerToYoung(1000);
        $io->out(LegacyShell::elapsed($startTime));

        return static::CODE_SUCCESS;
    }

    private function runSellPlayerTimeCheck(): int
    {
        TableRegistry::getTableLocator()->get('UserPlayers')->sellPlayerTimeCheck();

        return static::CODE_SUCCESS;
    }

    private function runLessThanOrMoreThanElevenPlayer(ConsoleIo $io): int
    {
        ini_set('memory_limit', '8048M');
        set_time_limit(600);

        $startTime = time();
        TableRegistry::getTableLocator()->get('UserPlayers')->lessThanOrMoreThanElevenPlayer();
        $io->out(LegacyShell::elapsed($startTime));

        return static::CODE_SUCCESS;
    }

    private function runMakeBotUserplayerWeak(ConsoleIo $io): int
    {
        ini_set('memory_limit', '8048M');
        set_time_limit(600);

        $startTime = time();
        TableRegistry::getTableLocator()->get('UserPlayers')->makeBotUserplayerWeak();
        $io->out('Userplayer makeBotUserplayerWeak');
        $io->out(LegacyShell::elapsed($startTime));

        return static::CODE_SUCCESS;
    }

    private function runFixLineups(Arguments $args, ConsoleIo $io): int
    {
        ini_set('memory_limit', '8048M');
        set_time_limit(0);

        $ownerArg = $args->getArgument('arg1');
        $ownerType = ($ownerArg !== null && $ownerArg !== '') ? (string)$ownerArg : null;
        $teamId = (int)($args->getArgument('arg2') ?: 0);
        $limit = (int)($args->getArgument('arg3') ?: 0);

        $report = TableRegistry::getTableLocator()->get('UserPlayers')->fixLineups($teamId, $limit, $ownerType);
        $io->out(json_encode($report));

        return static::CODE_SUCCESS;
    }

    private function showHelp(ConsoleIo $io): int
    {
        $io->out('Call this function by right params');
        return static::CODE_SUCCESS;
    }
}
