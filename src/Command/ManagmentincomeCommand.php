<?php
declare(strict_types=1);

namespace App\Command;

use App\Lib\LegacyShell;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\ORM\TableRegistry;

class ManagmentincomeCommand extends Command
{
    public static function defaultName(): string
    {
        return 'managmentincome';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Daily management building coin income')
            ->addArgument('action', [
                'help'    => 'Managmentincomegiver (chunk worker)',
                'required' => false,
            ])
            ->addArgument('start', [
                'help'    => 'Offset for chunk worker',
                'required' => false,
            ])
            ->addArgument('length', [
                'help'    => 'Batch size for chunk worker',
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

        $action = $args->getArgument('action');
        if (LegacyShell::actionIs($action, 'Managmentincomegiver')) {
            $startTime = time();
            TableRegistry::getTableLocator()->get('UserBuildings')->managmentIncome(
                (int)($args->getArgument('start') ?? 0),
                (int)($args->getArgument('length') ?? 1000)
            );
            $io->out('Managment income paid ! ' . LegacyShell::elapsed($startTime));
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
            $length = 1000;
            do {
                LegacyShell::dispatchBackground('Managmentincome', 'Managmentincomegiver', [$startId, $length]);
                $startId += $length;
                sleep(1);
            } while ($startId < $lastId);
        } else {
            $buildingsTable->managmentIncome();
        }

        $io->out('Managment income paid ! ' . LegacyShell::elapsed($startTime));

        return static::CODE_SUCCESS;
    }
}
