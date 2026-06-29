<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\ORM\TableRegistry;

class TrainedtimeresetfarCommand extends Command
{
    public static function defaultName(): string
    {
        return 'trainedtimeresetfar';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Daily reset of team/player trained time counters')
            ->addOption('dbname', [
                'short'   => 'd',
                'help'    => 'Database name (legacy parity)',
                'default' => 'persian',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        unset($args);
        ini_set('memory_limit', '8048M');
        set_time_limit(300);

        TableRegistry::getTableLocator()->get('Teams')->resetTrainedTime();
        TableRegistry::getTableLocator()->get('UserPlayers')->resetTrainedUserplayer();
        $io->out('Hello, all trained time rested!');

        return static::CODE_SUCCESS;
    }
}
