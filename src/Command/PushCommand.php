<?php
declare(strict_types=1);

namespace App\Command;

use App\Lib\LegacyShell;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\ORM\TableRegistry;

class PushCommand extends Command
{
    public static function defaultName(): string
    {
        return 'push';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Send pending injury push notifications (legacy PushShell)')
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
        set_time_limit(2000);

        $startTime = time();
        TableRegistry::getTableLocator()->get('UserNotifications')->pusher();
        $io->out(LegacyShell::elapsed($startTime));

        return static::CODE_SUCCESS;
    }
}
