<?php
declare(strict_types=1);

namespace App\Command;

use App\Service\BotService;
use App\Service\BotUserService;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;

class BotCommand extends Command
{
    public static function defaultName(): string
    {
        return 'bot';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Create or remove bot users (native fc5)')
            ->addArgument('action', [
                'help'    => 'create|creator|remover',
                'required' => false,
            ])
            ->addArgument('arg1', ['help' => 'howMany|limit', 'required' => false])
            ->addArgument('arg2', ['help' => 'margin|dryRun', 'required' => false])
            ->addArgument('arg3', ['help' => 'safe (remover)', 'required' => false])
            ->addArgument('arg4', ['help' => 'startUserId (remover)', 'required' => false])
            ->addOption('dbname', [
                'short'   => 'd',
                'help'    => 'Database name (legacy parity)',
                'default' => 'persian',
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        ini_set('memory_limit', '16048M');
        set_time_limit(0);

        $action = $args->getArgument('action') ?: 'main';
        $dbName = (string)$args->getOption('dbname');
        $service = new BotService();

        switch ($action) {
            case 'create':
                return $this->runCreate($service, $args, $io, $dbName);
            case 'creator':
                return $this->runCreator($args, $io);
            case 'remover':
                return $this->runRemover($args, $io);
            default:
                return $this->showHelp($io);
        }
    }

    private function runCreate(BotService $service, Arguments $args, ConsoleIo $io, string $dbName): int
    {
        $howMany = (int)($args->getArgument('arg1') ?: 0);
        if ($howMany <= 0) {
            $io->err('create requires howMany bots');
            return static::CODE_ERROR;
        }

        $service->create($howMany, $dbName);

        return static::CODE_SUCCESS;
    }

    private function runCreator(Arguments $args, ConsoleIo $io): int
    {
        $howMany = (int)($args->getArgument('arg1') ?: 0);
        $margin = (int)($args->getArgument('arg2') ?: 0);
        if ($howMany <= 0) {
            $io->err('creator requires howMany');
            return static::CODE_ERROR;
        }

        $created = (new BotUserService())->creator($howMany, $margin);
        $io->out(json_encode($created, JSON_UNESCAPED_UNICODE));

        return $created === [] ? static::CODE_ERROR : static::CODE_SUCCESS;
    }

    private function runRemover(Arguments $args, ConsoleIo $io): int
    {
        $limit = (int)($args->getArgument('arg1') ?: 100);
        $dryRun = (int)($args->getArgument('arg2') ?: 1) === 1;
        $safe = (int)($args->getArgument('arg3') ?: 1) === 1;
        $startUserId = (int)($args->getArgument('arg4') ?: 0);

        $result = (new BotUserService())->remover($limit, $dryRun, $safe, $startUserId);
        $io->out(json_encode($result, JSON_UNESCAPED_UNICODE));

        return ($result['errors'] ?? 0) > 0 ? static::CODE_ERROR : static::CODE_SUCCESS;
    }

    private function showHelp(ConsoleIo $io): int
    {
        $io->out('Call: bot create <howMany> | bot creator <howMany> <margin> | bot remover <limit> <dryRun> <safe> [startUserId]');
        return static::CODE_SUCCESS;
    }
}
