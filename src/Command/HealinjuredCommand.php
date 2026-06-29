<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\ORM\TableRegistry;

class HealinjuredCommand extends Command
{
    public static function defaultName(): string
    {
        return 'healinjured';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Heal players whose injury timer has expired')
            ->addOption('dbname', [
                'short'   => 'd',
                'help'    => 'Database name (legacy parity)',
                'default' => 'persian',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        unset($args, $io);
        ini_set('memory_limit', '2048M');
        TableRegistry::getTableLocator()->get('UserPlayers')->healInjured();

        return static::CODE_SUCCESS;
    }
}
