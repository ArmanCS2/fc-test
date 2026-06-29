<?php
declare(strict_types=1);

namespace App\Command;

use App\Service\MatchApplyService;
use App\Service\MatchEngineDispatchService;
use App\Service\MatchEngineService;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\ORM\TableRegistry;

class MatchenginefarCommand extends Command
{
    public static function defaultName(): string
    {
        return 'matchenginefar';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Match engine cron (fc5 dispatch + workers)')
            ->addArgument('action', [
                'help'    => 'main|launch|apply|applylaunch',
                'required' => false,
            ])
            ->addArgument('matchId', ['help' => 'Match id for launch/applylaunch', 'required' => false])
            ->addArgument('userAction', ['help' => 'User action flag for launch', 'required' => false])
            ->addArgument('limit', ['help' => 'Batch limit for main/apply', 'required' => false])
            ->addOption('dbname', [
                'short'   => 'd',
                'help'    => 'Database name',
                'default' => 'persian',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        ini_set('memory_limit', '8048M');
        set_time_limit(0);

        $action = $args->getArgument('action') ?: 'main';
        $dbName = (string)$args->getOption('dbname');
        $dispatch = new MatchEngineDispatchService($dbName);
        $matchesTable = TableRegistry::getTableLocator()->get('Matches');

        switch ($action) {
            case 'launch':
                return $this->runLaunch($args, $io);
            case 'apply':
                return $this->runApplyDispatch($args, $io, $matchesTable, $dispatch);
            case 'applylaunch':
                return $this->runApplyLaunch($args, $io, $matchesTable);
            default:
                return $this->runMainDispatch($args, $io, $matchesTable, $dispatch);
        }
    }

    private function runMainDispatch(Arguments $args, ConsoleIo $io, $matchesTable, MatchEngineDispatchService $dispatch): int
    {
        $limit = (int)($args->getArgument('limit') ?: 100);
        $matches = $matchesTable->findReadyMatches($limit);

        if ($matches === []) {
            $io->out('There is no match for running');
            return static::CODE_SUCCESS;
        }

        $this->spreadDispatch($matches, $io, function (array $match) use ($dispatch, $io) {
            $matchId = (int)$match['Match']['id'];
            $userAction = (int)($match['Match']['useraction'] ?? 0);
            $io->out('Start match dispatch for ID = ' . $matchId);
            $dispatch->dispatchLaunch($matchId, $userAction);
        });

        return static::CODE_SUCCESS;
    }

    private function runLaunch(Arguments $args, ConsoleIo $io): int
    {
        set_time_limit(60);
        $matchId = (int)$args->getArgument('matchId');
        if ($matchId <= 0) {
            $io->err('Invalid match id');
            return static::CODE_ERROR;
        }

        $io->out("Running fc5 engine for match {$matchId}");
        try {
            $ok = (new MatchEngineService())->runLaunch($matchId);
            if (!$ok) {
                $io->err('Ready match not found or engine skipped');
                return static::CODE_ERROR;
            }
        } catch (\Throwable $e) {
            $io->err('Engine failed: ' . $e->getMessage());
            return static::CODE_ERROR;
        }

        return static::CODE_SUCCESS;
    }

    private function runApplyDispatch(Arguments $args, ConsoleIo $io, $matchesTable, MatchEngineDispatchService $dispatch): int
    {
        $limit = (int)($args->getArgument('limit') ?: 1000);
        $matches = $matchesTable->findCompletedMatches($limit);

        if ($matches === []) {
            $io->out('There is no completed match for applying');
            return static::CODE_SUCCESS;
        }

        $this->spreadDispatch($matches, $io, function (array $match) use ($dispatch, $io) {
            $matchId = (int)$match['Match']['id'];
            $io->out('Dispatch apply for match #' . $matchId);
            $dispatch->dispatchApply($matchId);
        }, 'apply_dispatch_time');

        return static::CODE_SUCCESS;
    }

    private function runApplyLaunch(Arguments $args, ConsoleIo $io, $matchesTable): int
    {
        set_time_limit(60);
        $matchId = (int)$args->getArgument('matchId');
        if ($matchId <= 0) {
            $io->err('Invalid match id');
            return static::CODE_ERROR;
        }

        $matches = $matchesTable->findCompletedMatches(1, $matchId);
        if ($matches === []) {
            $io->out('Completed match not found or not ready for apply: ' . $matchId);
            return static::CODE_SUCCESS;
        }

        $io->out('Applying match #' . $matchId . ' via fc5');

        try {
            (new MatchApplyService())->applyMatchResult($matches[0]);
        } catch (\Throwable $e) {
            $io->err('Apply failed: ' . $e->getMessage());
            return static::CODE_ERROR;
        }

        return static::CODE_SUCCESS;
    }

    private function spreadDispatch(array $matches, ConsoleIo $io, callable $dispatch, string $label = 'dispatch_time'): void
    {
        $totalMatches = count($matches);
        $startTime = microtime(true);
        $maxSpreadSeconds = 45.0;
        $actualSpreadSeconds = min($maxSpreadSeconds, max(0, $totalMatches - 1) * 0.05);

        $io->out("Dispatching {$totalMatches} matches over up to {$actualSpreadSeconds} seconds");

        foreach ($matches as $index => $match) {
            $dispatch($match);

            if ($index < $totalMatches - 1 && $actualSpreadSeconds > 0) {
                $targetElapsed = (($index + 1) / ($totalMatches - 1)) * $actualSpreadSeconds;
                $currentElapsed = microtime(true) - $startTime;
                $sleepUs = (int)(($targetElapsed - $currentElapsed) * 1000000);
                if ($sleepUs > 0) {
                    usleep($sleepUs);
                }
            }
        }

        $io->out($label . '=' . round(microtime(true) - $startTime, 3));
    }
}
