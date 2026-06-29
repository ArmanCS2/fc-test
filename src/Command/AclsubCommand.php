<?php
declare(strict_types=1);

namespace App\Command;

use App\Service\AclInitService;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;

class AclsubCommand extends Command
{
    public static function defaultName(): string
    {
        return 'aclsub';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('ACL maintenance (fc5 applyRules; aco_sync needs AclExtras plugin)')
            ->addArgument('action', [
                'help'    => 'applyRules',
                'required' => false,
            ])
            ->addOption('dbname', [
                'short'   => 'd',
                'help'    => 'Database name (parity)',
                'default' => 'persian',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $action = $args->getArgument('action') ?: 'applyRules';

        if ($action !== 'applyRules') {
            $io->err('Unknown action. Use: aclsub applyRules');
            return static::CODE_ERROR;
        }

        (new AclInitService())->applyDefaultRules();
        $io->out('ACL default rules applied');

        return static::CODE_SUCCESS;
    }
}
