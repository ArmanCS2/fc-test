<?php
declare(strict_types=1);

namespace App\Command;

use App\Lib\LegacyShell;
use App\Service\TransferAuctionService;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;

class TransferCommand extends Command
{
    public static function defaultName(): string
    {
        return 'transfer';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Transfer auction cron (create + apply winners)')
            ->addArgument('action', [
                'help'    => 'applyAuction|createAuction',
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
        set_time_limit(600);

        $action = $args->getArgument('action') ?: 'main';
        $service = new TransferAuctionService();
        $startTime = time();

        if (LegacyShell::actionIs($action, 'createAuction')) {
            $service->createAuction();
            $io->out(LegacyShell::elapsed($startTime));
            return static::CODE_SUCCESS;
        }

        if (LegacyShell::actionIs($action, 'applyAuction')) {
            $service->applyAuction();
            $io->out(LegacyShell::elapsed($startTime));
            return static::CODE_SUCCESS;
        }

        $io->out('Call this function by right params');
        return static::CODE_SUCCESS;
    }
}
