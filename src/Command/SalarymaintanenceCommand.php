<?php
declare(strict_types=1);

namespace App\Command;

use App\Service\SalaryMaintenanceService;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;

class SalarymaintanenceCommand extends Command
{
    public static function defaultName(): string
    {
        return 'salarymaintanence';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Pay staff salaries, player salaries, and building maintenance')
            ->addArgument('language', [
                'help'    => 'Locale for salary descriptions (default fa)',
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
        ini_set('memory_limit', '2048M');
        set_time_limit(200);

        $language = (string)($args->getArgument('language') ?: 'fa');
        $dbName = (string)$args->getOption('dbname');
        $startTime = time();

        (new SalaryMaintenanceService())->run($language, $dbName);

        $takeTime = time() - $startTime;
        $io->out("Hello, all salaries, maintenance paid ! time={$takeTime}");

        return static::CODE_SUCCESS;
    }
}
