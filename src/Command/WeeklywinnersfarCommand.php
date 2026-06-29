<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\ORM\TableRegistry;

class WeeklywinnersfarCommand extends Command
{
    public static function defaultName(): string
    {
        return 'weeklywinnersfar';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Weekly top-5 weeklyscore winners get diamonds; reset weekly scores')
            ->addOption('dbname', [
                'short'   => 'd',
                'help'    => 'Database name (legacy parity)',
                'default' => 'persian',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        unset($args);
        $io->out('Hello, all weekly scores rested !');
        TableRegistry::getTableLocator()->get('Users')->weeklyWinners();

        return static::CODE_SUCCESS;
    }
}
