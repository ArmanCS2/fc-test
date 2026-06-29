<?php
declare(strict_types=1);

namespace App\Command;

use App\Lib\LegacyShell;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\ORM\TableRegistry;

class RndpointCommand extends Command
{
    public static function defaultName(): string
    {
        return 'rndpoint';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Daily RND building income for users')
            ->addArgument('action', [
                'help'    => 'Rndpointgiver (chunk worker)',
                'required' => false,
            ])
            ->addArgument('start', [
                'help'    => 'Offset for Rndpointgiver',
                'required' => false,
            ])
            ->addArgument('length', [
                'help'    => 'Batch size for Rndpointgiver',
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
        set_time_limit(2000);

        $action = $args->getArgument('action');
        if (LegacyShell::actionIs($action, 'Rndpointgiver')) {
            TableRegistry::getTableLocator()->get('UserBuildings')->giveRndPoint(
                (int)($args->getArgument('start') ?? 0),
                (int)($args->getArgument('length') ?? 10000)
            );
            return static::CODE_SUCCESS;
        }

        $startTime = time();
        $buildingsTable = TableRegistry::getTableLocator()->get('UserBuildings');

        if (LegacyShell::isServerMode()) {
            $lastId = (int)($buildingsTable->find()
                ->select(['id'])
                ->orderBy(['id' => 'DESC'])
                ->enableHydration(false)
                ->first()['id'] ?? 0);
            $startId = 0;
            $length = 10000;
            do {
                LegacyShell::dispatchBackground('Rndpoint', 'Rndpointgiver', [$startId, $length]);
                $startId += $length;
                sleep(1);
            } while ($startId < $lastId);
        } else {
            $buildingsTable->giveRndPoint();
        }

        $io->out(LegacyShell::elapsed($startTime));

        return static::CODE_SUCCESS;
    }
}
