<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\ORM\TableRegistry;

class FinanceCommand extends Command
{
    public static function defaultName(): string
    {
        return 'finance';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Remove finance rows older than 30 days (batch of 100)')
            ->addOption('dbname', [
                'short'   => 'd',
                'help'    => 'Database name (legacy parity)',
                'default' => 'persian',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        unset($args, $io);
        TableRegistry::getTableLocator()->get('Finances')->financeRemover();

        return static::CODE_SUCCESS;
    }
}
