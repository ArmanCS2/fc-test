<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\ORM\TableRegistry;

class TeamnamefixerCommand extends Command
{
    public static function defaultName(): string
    {
        return 'teamnamefixer';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Sync users.teamname from teams.name')
            ->addOption('dbname', [
                'short'   => 'd',
                'help'    => 'Database name (parity)',
                'default' => 'persian',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        unset($args);
        $updated = TableRegistry::getTableLocator()->get('Users')->teamNameFixer();
        $io->out("teamNameFixer updated {$updated} user(s)");

        return static::CODE_SUCCESS;
    }
}
