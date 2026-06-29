<?php
declare(strict_types=1);

namespace App\Service;

use App\Engine\EngineRuntime;
use App\Lib\ProcessLocker;
use Cake\Datasource\ConnectionManager;
use Cake\Log\Log;
use Cake\ORM\TableRegistry;

class MatchEngineService
{
    public function runLaunch(int $matchId): bool
    {
        $matchesTable = TableRegistry::getTableLocator()->get('Matches');
        $matchInfo = $matchesTable->find()
            ->select(['home_team_id', 'away_team_id'])
            ->where(['id' => $matchId])
            ->enableHydration(false)
            ->first();

        if ($matchInfo) {
            $userPlayers = TableRegistry::getTableLocator()->get('UserPlayers');
            $homeTeamId = (int)$matchInfo['home_team_id'];
            $awayTeamId = (int)$matchInfo['away_team_id'];
            if ($homeTeamId > 0) {
                $userPlayers->fixLineups($homeTeamId);
            }
            if ($awayTeamId > 0) {
                $userPlayers->fixLineups($awayTeamId);
            }
        }

        $loader = new MatchEngineLoaderService();
        $match = $loader->loadForEngine($matchId);
        if (!$match) {
            Log::debug("MatchEngineService: ready match not found matchId={$matchId}");

            return false;
        }

        $this->startBetterEngine($match);

        return true;
    }

    public function startBetterEngine(array $match, ?array $checkpoint = null): void
    {
        $matchId = (int)$match['Match']['id'];

        ProcessLocker::lock("lock:match:start:{$matchId}", function () use ($match, $checkpoint, $matchId) {
            EngineRuntime::boot();

            $connection = ConnectionManager::get('game');
            $transactionStarted = false;

            try {
                if (!$this->checkMatchState($matchId, 0)) {
                    Log::debug("startBetterEngine skipped: matchId={$matchId} state is not 0");

                    return;
                }

                $launcher = new \betterEngine\launcher();
                $engineResult = $launcher->calculateEngine($match, false);
                $newdata = $engineResult['dbData'];
                $outputFileData = $engineResult['outputFileData'];
                $matchId = (int)$newdata['Match']['id'];

                $conditions = [];
                foreach ($newdata['Userplayer'] ?? [] as $userplayer) {
                    $row = $userplayer;
                    $row['userplayer_id'] = $row['id'];
                    $row['match_id'] = $matchId;
                    unset($row['id']);
                    $conditions[] = $row;
                }
                unset($newdata['Userplayer']);
                $newdata['Userplayeraftermatchcondition'] = $conditions;

                $writeShard = $matchId % 4;
                ProcessLocker::lock("lock:match:start:write-shard:{$writeShard}", function () use (
                    $checkpoint,
                    $newdata,
                    $matchId,
                    &$transactionStarted,
                    $connection
                ) {
                    $connection->begin();
                    $transactionStarted = true;

                    if ($checkpoint) {
                        TableRegistry::getTableLocator()->get('MatchStops')->deleteAll([
                            'match_id' => $checkpoint['match_id'],
                            'time >' => $checkpoint['time'],
                        ]);
                    }

                    $this->persistEngineData($newdata, $matchId);
                    $connection->commit();
                    $transactionStarted = false;
                });

                try {
                    $this->writeCommittedEngineOutputFile($outputFileData, false);
                } catch (\Throwable $e) {
                    Log::error('startBetterEngine output file write failed after commit for matchId=' . $matchId . ' message=' . $e->getMessage());
                }
            } catch (\Throwable $e) {
                if ($transactionStarted) {
                    $connection->rollback();
                }
                Log::error('startBetterEngine failed for matchId=' . $matchId . ' message=' . $e->getMessage());
                throw $e;
            }
        });
    }

    private function persistEngineData(array $newdata, int $matchId): void
    {
        $locator = TableRegistry::getTableLocator();

        if (!empty($newdata['Match'])) {
            $matches = $locator->get('Matches');
            $entity = $matches->get($matchId);
            $matches->save($matches->patchEntity($entity, $newdata['Match'], ['fields' => array_keys($newdata['Match'])]));
        }

        if (!empty($newdata['Matchevent'])) {
            $table = $locator->get('MatchEvents');
            foreach ($newdata['Matchevent'] as $row) {
                $table->save($table->newEntity($row));
            }
        }

        if (!empty($newdata['Matchesubistute'])) {
            $table = $locator->get('MatchSubstitutes');
            foreach ($newdata['Matchesubistute'] as $row) {
                $table->save($table->newEntity($row));
            }
        }

        if (!empty($newdata['Matchestop'])) {
            $table = $locator->get('MatchStops');
            foreach ($newdata['Matchestop'] as $row) {
                if (isset($row['matchdata']) && is_array($row['matchdata'])) {
                    $row['matchdata'] = json_encode($row['matchdata']);
                }
                $table->save($table->newEntity($row));
            }
        }

        if (!empty($newdata['Userplayeraftermatchcondition'])) {
            $table = $locator->get('UserPlayerAfterMatchConditions');
            foreach ($newdata['Userplayeraftermatchcondition'] as $row) {
                $table->save($table->newEntity($row));
            }
        }
    }

    private function checkMatchState(int $matchId, int $checkState): bool
    {
        return TableRegistry::getTableLocator()->get('Matches')->exists([
            'id' => $matchId,
            'state' => $checkState,
        ]);
    }

    private function writeCommittedEngineOutputFile(array $outputFileData, bool $server): void
    {
        if (empty($outputFileData['match_id']) || !isset($outputFileData['season']) || empty($outputFileData['matchtype'])) {
            throw new \RuntimeException('Output file payload is incomplete.');
        }

        $webRootPath = WWW_ROOT;
        $baseDir = rtrim($webRootPath, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR . 'files'
            . DIRECTORY_SEPARATOR . 'matches'
            . DIRECTORY_SEPARATOR . $outputFileData['season']
            . DIRECTORY_SEPARATOR . $outputFileData['matchtype'];

        if (!is_dir($baseDir) && !mkdir($baseDir, 0775, true) && !is_dir($baseDir)) {
            throw new \RuntimeException('Unable to create match output directory: ' . $baseDir);
        }

        $finalPath = $baseDir . DIRECTORY_SEPARATOR . $outputFileData['match_id'];
        $tmpPath = $finalPath . '.tmp.' . uniqid('', true);

        $json = json_encode([
            'home'   => $outputFileData['home'],
            'away'   => $outputFileData['away'],
            'events' => $outputFileData['events'],
        ]);

        if ($json === false) {
            throw new \RuntimeException('Failed to encode committed match output JSON.');
        }

        if (file_put_contents($tmpPath, $json, LOCK_EX) === false) {
            throw new \RuntimeException('Unable to write temp match output file: ' . $tmpPath);
        }

        if (!rename($tmpPath, $finalPath)) {
            @unlink($tmpPath);
            throw new \RuntimeException('Unable to move temp match output file to final path: ' . $finalPath);
        }
    }
}
