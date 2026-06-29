<?php
declare(strict_types=1);

namespace App\Command;

use App\Lib\LegacyShell;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\ORM\TableRegistry;

class SponsorCommand extends Command
{
    public static function defaultName(): string
    {
        return 'sponsor';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Daily sponsor reward for active sponsor contracts (id 1 and 4)')
            ->addOption('dbname', [
                'short'   => 'd',
                'help'    => 'Database name (legacy parity)',
                'default' => 'persian',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        unset($args);
        ini_set('memory_limit', '2048M');
        set_time_limit(200);

        $startTime = time();
        TableRegistry::getTableLocator()->get('UserSponsors')->giveSponsorReward();
        $io->out(LegacyShell::elapsed($startTime));

        return static::CODE_SUCCESS;
    }
}
