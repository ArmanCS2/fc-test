<?php
declare(strict_types=1);

namespace App\Command;

use App\Service\MatchEngineService;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;

class StartengineCommand extends Command
{
    public static function defaultName(): string
    {
        return 'startengine';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Run match engine for a single match id (legacy alias of matchenginefar launch)')
            ->addArgument('matchId', [
                'help'    => 'Match id to run',
                'required' => false,
            ])
            ->addOption('dbname', [
                'short'   => 'd',
                'help'    => 'Database name (legacy parity)',
                'default' => 'persian',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        ini_set('memory_limit', '8048M');
        set_time_limit(60);

        $matchId = (int)($args->getArgument('matchId') ?: 0);
        if ($matchId <= 0) {
            $io->out('Call: startengine <matchId>  (dispatched by matchenginefar launch in normal cron flow)');
            return static::CODE_SUCCESS;
        }

        $startTime = time();
        try {
            $ok = (new MatchEngineService())->runLaunch($matchId);
            if (!$ok) {
                $io->err('Ready match not found or engine skipped for match ' . $matchId);
                return static::CODE_ERROR;
            }
        } catch (\Throwable $e) {
            $io->err('Engine failed: ' . $e->getMessage());
            return static::CODE_ERROR;
        }

        $io->out('startenginetime=' . (time() - $startTime));
        return static::CODE_SUCCESS;
    }
}
