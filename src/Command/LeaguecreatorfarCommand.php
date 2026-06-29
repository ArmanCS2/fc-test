<?php
declare(strict_types=1);

namespace App\Command;

use App\Service\LeagueSeasonOpsService;
use App\Service\LeagueSeasonService;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;

class LeaguecreatorfarCommand extends Command
{
    public static function defaultName(): string
    {
        return 'leaguecreatorfar';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('League season migrate + league/knockout fixers + season ops')
            ->addArgument('action', [
                'help'    => 'migrate|leagueFixer|knockoutFixer|removeSeason|removePastSeason|firstLeagueCreator|rollbackCurrentSeason|scheduleNextSeasonOnly',
                'required' => false,
            ])
            ->addArgument('startTime', [
                'help'    => 'Unix timestamp for firstLeagueCreator (optional)',
                'required' => false,
            ])
            ->addOption('dbname', [
                'short'   => 'd',
                'help'    => 'Database name',
                'default' => 'persian',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        ini_set('memory_limit', '16000M');
        set_time_limit(3000);

        $action = $args->getArgument('action') ?: 'main';
        $dbName = (string)$args->getOption('dbname');
        $seasonService = new LeagueSeasonService();
        $opsService = new LeagueSeasonOpsService();
        $start = microtime(true);

        return match ($action) {
            'migrate' => $this->runMigrate($seasonService, $dbName, $io, $start),
            'leagueFixer' => $this->runLeagueFixer($seasonService, $io, $start),
            'knockoutFixer' => $this->runKnockoutFixer($seasonService, $io, $start),
            'removeSeason' => $this->runRemoveSeason($opsService, $io),
            'removePastSeason' => $this->runRemovePastSeason($opsService, $io),
            'firstLeagueCreator' => $this->runFirstLeagueCreator($opsService, $args, $io),
            'rollbackCurrentSeason' => $this->runRollbackCurrentSeason($opsService, $io),
            'scheduleNextSeasonOnly' => $this->runScheduleNextSeasonOnly($opsService, $dbName, $io),
            default => $this->showHelp($io),
        };
    }

    private function runMigrate(LeagueSeasonService $service, string $dbName, ConsoleIo $io, float $start): int
    {
        unset($start);
        $result = $service->migrate($dbName);
        if ($result === null) {
            $io->out('some matches in league not done yet, call this method later.');
            return static::CODE_SUCCESS;
        }
        if (!$result) {
            $io->out('migrate failed');
            return static::CODE_ERROR;
        }

        $io->out('migrated ' . date('Y/m/d h:i:s A'));
        return static::CODE_SUCCESS;
    }

    private function runLeagueFixer(LeagueSeasonService $service, ConsoleIo $io, float $start): int
    {
        unset($io, $start);
        $service->leagueFixer();

        return static::CODE_SUCCESS;
    }

    private function runKnockoutFixer(LeagueSeasonService $service, ConsoleIo $io, float $start): int
    {
        unset($io, $start);
        $service->knockoutFixer();

        return static::CODE_SUCCESS;
    }

    private function runRemoveSeason(LeagueSeasonOpsService $service, ConsoleIo $io): int
    {
        $removed = $service->removeSeason();
        $io->out("removed {$removed} past season(s)");

        return static::CODE_SUCCESS;
    }

    private function runRemovePastSeason(LeagueSeasonOpsService $service, ConsoleIo $io): int
    {
        $removed = $service->removePastSeason();
        $io->out("removed {$removed} old season(s)");

        return static::CODE_SUCCESS;
    }

    private function runFirstLeagueCreator(LeagueSeasonOpsService $service, Arguments $args, ConsoleIo $io): int
    {
        $startTime = $args->getArgument('startTime');
        $startTimeLeague = $startTime !== null && $startTime !== '' ? (int)$startTime : null;

        $io->out('First League creator Running');
        $service->firstLeagueCreator($startTimeLeague);
        $io->out('season 1 created');

        return static::CODE_SUCCESS;
    }

    private function runRollbackCurrentSeason(LeagueSeasonOpsService $service, ConsoleIo $io): int
    {
        if (!$service->rollbackCurrentSeason()) {
            $io->err('rollbackCurrentSeason failed');
            return static::CODE_ERROR;
        }

        $io->out('rollbackCurrentSeason done');
        return static::CODE_SUCCESS;
    }

    private function runScheduleNextSeasonOnly(LeagueSeasonOpsService $service, string $dbName, ConsoleIo $io): int
    {
        if (!$service->scheduleNextSeasonOnly($dbName)) {
            $io->err('scheduleNextSeasonOnly failed');
            return static::CODE_ERROR;
        }

        $io->out('scheduleNextSeasonOnly done');
        return static::CODE_SUCCESS;
    }

    private function showHelp(ConsoleIo $io): int
    {
        $io->out('Call: leaguecreatorfar migrate | leagueFixer | knockoutFixer | removeSeason | removePastSeason | firstLeagueCreator | rollbackCurrentSeason | scheduleNextSeasonOnly');
        return static::CODE_SUCCESS;
    }
}
