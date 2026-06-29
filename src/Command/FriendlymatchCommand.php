<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\ORM\TableRegistry;

class FriendlymatchCommand extends Command
{
    public static function defaultName(): string
    {
        return 'friendlymatch';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Remove stale friendly match requests (pending older than 1 week)')
            ->addOption('dbname', [
                'short'   => 'd',
                'help'    => 'Database name (legacy parity)',
                'default' => 'persian',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        unset($args, $io);
        $cutoff = time() - 7 * 24 * 3600;
        TableRegistry::getTableLocator()
            ->get('FriendlyMatches')
            ->removeFriendlyMatchRequest('pending', $cutoff);

        return static::CODE_SUCCESS;
    }
}
