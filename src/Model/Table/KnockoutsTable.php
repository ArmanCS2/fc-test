<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use App\Lib\ProcessLocker;
use App\Service\LocaleService;
use Cake\Log\Log;
use Cake\ORM\Locator\LocatorAwareTrait;
use RuntimeException;

class KnockoutsTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('knockouts');

        $this->belongsTo('Knockouts', ['foreignKey' => 'knockout_id']);
        $this->belongsTo('Leagues', ['foreignKey' => 'league_id']);
        $this->belongsTo('HomeMatches', ['foreignKey' => 'home_match_id', 'className' => 'Matches']);
        $this->belongsTo('AwayMatches', ['foreignKey' => 'away_match_id', 'className' => 'Matches']);
        $this->belongsTo('HomeTeams', ['foreignKey' => 'home_team_id', 'className' => 'Teams']);
        $this->belongsTo('AwayTeams', ['foreignKey' => 'away_team_id', 'className' => 'Teams']);
        $this->hasMany('KnockoutKnockoutIds', ['foreignKey' => 'knockout_id', 'className' => 'Knockouts']);
    }

    public function getKnockoutMatchIds(int $leagueId): array
    {
        $rows = $this->find()
            ->select(['home_match_id', 'away_match_id'])
            ->where(['Knockouts.league_id' => $leagueId])
            ->enableHydration(false)
            ->all()
            ->toList();

        $ids = [];
        foreach ($rows as $row) {
            if (!empty($row['home_match_id'])) {
                $ids[] = (int)$row['home_match_id'];
            }
            if (!empty($row['away_match_id'])) {
                $ids[] = (int)$row['away_match_id'];
            }
        }

        return array_values(array_filter($ids));
    }

    public function knockoutRank(int $leagueId, int $teamId): int
    {
        $row = $this->find()
            ->select(['level'])
            ->where([
                'Knockouts.league_id' => $leagueId,
                'OR'        => [
                    ['home_team_id' => $teamId],
                    ['away_team_id' => $teamId],
                ],
            ])
            ->orderBy(['level' => 'ASC'])
            ->enableHydration(false)
            ->first();

        return $row ? (int)$row['level'] : 8;
    }

    public function getKnockoutTable(int $leagueId): array
    {
        $rows = $this->find()
            ->where(['Knockouts.league_id' => $leagueId])
            ->contain([
                'HomeMatches' => [
                    'Home' => ['fields' => ['id', 'user_id'], 'Users' => ['fields' => ['id', 'hasphoto', 'teamname']]],
                    'Away' => ['fields' => ['id', 'user_id'], 'Users' => ['fields' => ['id', 'hasphoto', 'teamname']]],
                ],
                'AwayMatches' => [
                    'Home' => ['fields' => ['id', 'user_id'], 'Users' => ['fields' => ['id', 'hasphoto', 'teamname']]],
                    'Away' => ['fields' => ['id', 'user_id'], 'Users' => ['fields' => ['id', 'hasphoto', 'teamname']]],
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $result = [];
        foreach ($rows as $row) {
            $homeMatch = $this->formatKnockoutMatchSide($row['home_match'] ?? $row['home_matchs'] ?? null);
            $awayMatch = $this->formatKnockoutMatchSide($row['away_match'] ?? $row['away_matchs'] ?? null);
            unset($row['home_match'], $row['home_matchs'], $row['away_match'], $row['away_matchs']);

            $result[] = [
                'Knockout'  => $row,
                'HomeMatch' => $homeMatch,
                'AwayMatch' => $awayMatch,
            ];
        }

        return $result;
    }

    public function whoIsKnockoutWinner(array $match): void
    {
        $matchId = (int)$match['Match']['id'];
        $time = time();

        $knockout = $this->find()
            ->where([
                'OR' => [
                    ['home_match_id' => $matchId],
                    ['away_match_id' => $matchId],
                ],
            ])
            ->enableHydration(false)
            ->first();

        if (!$knockout) {
            Log::debug("Match {$matchId} is not in knockout table");
            return;
        }

        $knockoutId = (int)($knockout['knockout_id'] ?? 0);
        $winner = $this->resolveWinnerTeamId($match['Match']);
        $updatedField = (int)$knockout['home_match_id'] === $matchId ? 'home_team_id' : 'away_team_id';

        if ($knockoutId > 0) {
            $lockResult = ProcessLocker::lock(
                "lock:knockout:advance:{$knockoutId}",
                function () use ($knockoutId, $winner, $updatedField, $match) {
                    $dataKnockout = [$updatedField => $winner];
                    $skip = false;

                    $nextLevelKnockout = $this->getKnockoutForUpdate($knockoutId);
                    if (!$nextLevelKnockout) {
                        throw new RuntimeException('Knockout row not found for update');
                    }

                    if (empty($nextLevelKnockout['home_match_id']) && empty($nextLevelKnockout['away_match_id'])) {
                        if (!empty($nextLevelKnockout['home_team_id']) || !empty($nextLevelKnockout['away_team_id'])) {
                            $knockoutMatch = [];
                            if (!empty($nextLevelKnockout['home_team_id'])) {
                                $knockoutMatch = [
                                    'home_team_id' => (int)$nextLevelKnockout['home_team_id'],
                                    $updatedField  => $winner,
                                ];
                                if ($updatedField === 'home_team_id') {
                                    $skip = true;
                                }
                            } elseif (!empty($nextLevelKnockout['away_team_id'])) {
                                $knockoutMatch = [
                                    'away_team_id' => (int)$nextLevelKnockout['away_team_id'],
                                    $updatedField  => $winner,
                                ];
                                if ($updatedField === 'away_team_id') {
                                    $skip = true;
                                }
                            }

                            $knockoutMatch['season'] = $match['Match']['season'];
                            $knockoutMatch['league_id'] = $match['Match']['league_id'];
                            $knockoutMatch['matchType'] = 'knockout';
                            $knockoutMatch['matchTime'] = gmmktime(
                                16,
                                30,
                                0,
                                (int)gmdate('m'),
                                (int)gmdate('d') + 1,
                                (int)gmdate('Y')
                            );

                            if (!$skip) {
                                $hasBothTeams = !empty($nextLevelKnockout['home_team_id'])
                                    && !empty($nextLevelKnockout['away_team_id']);
                                if (!$hasBothTeams) {
                                    $newMatchId = $this->fetchTable('Matches')->createNewMatch($knockoutMatch);
                                    if ($newMatchId) {
                                        if (($nextLevelKnockout['side'] ?? '') === 'down') {
                                            $dataKnockout['away_match_id'] = $newMatchId;
                                        } else {
                                            $dataKnockout['home_match_id'] = $newMatchId;
                                        }
                                    }
                                }
                            }
                        }
                    }

                    if (!$skip) {
                        $this->updateAll($dataKnockout, ['id' => $knockoutId]);
                    }

                    return true;
                }
            );

            if ($lockResult === false) {
                throw new RuntimeException("Failed to acquire knockout advance lock for knockoutId={$knockoutId}");
            }
        } else {
            $diamondHome = 0;
            $diamondAway = 0;
            if ($winner === (int)$match['Match']['home_team_id']) {
                $diamondHome = $this->knockoutWinnerSponsorReward((int)$match['Home']['User']['id'], $time);
            } else {
                $diamondAway = $this->knockoutWinnerSponsorReward((int)$match['Away']['User']['id'], $time);
            }

            if ($diamondHome > 0) {
                $homeUserId = (int)$match['Home']['User']['id'];
                $description = LocaleService::withUserLanguage($homeUserId, function () {
                    return __('Knock out winner of winner sponsor reward');
                });
                $this->fetchTable('Users')->updateUserInfo([
                    'user_id'     => $homeUserId,
                    'diamond'     => $diamondHome,
                    'service'     => 'sponsor_reward',
                    'description' => $description,
                ]);
            }
            if ($diamondAway > 0) {
                $awayUserId = (int)$match['Away']['User']['id'];
                $description = LocaleService::withUserLanguage($awayUserId, function () {
                    return __('Knock out winner of winner sponsor reward');
                });
                $this->fetchTable('Users')->updateUserInfo([
                    'user_id'     => $awayUserId,
                    'diamond'     => $diamondAway,
                    'service'     => 'sponsor_reward',
                    'description' => $description,
                ]);
            }
        }
    }

    private function formatKnockoutMatchSide(?array $match): ?array
    {
        if (!$match || empty($match['id'])) {
            return null;
        }

        $home = $match['home'] ?? [];
        $away = $match['away'] ?? [];
        unset($match['home'], $match['away']);
        $homeUser = $home['user'] ?? $home['users'] ?? [];
        $awayUser = $away['user'] ?? $away['users'] ?? [];
        unset($home['user'], $home['users'], $away['user'], $away['users']);

        return array_merge($match, [
            'Home' => array_merge($home, ['User' => $homeUser]),
            'Away' => array_merge($away, ['User' => $awayUser]),
        ]);
    }

    private function resolveWinnerTeamId(array $matchRow): int
    {
        $goalsHome = (int)$matchRow['goalshome'];
        $penaltiesHome = (int)$matchRow['penaltieshome'];
        $goalsAway = (int)$matchRow['goalsaway'];
        $penaltiesAway = (int)$matchRow['penaltiesaway'];

        if ($goalsHome > $goalsAway || $penaltiesHome > $penaltiesAway) {
            return (int)$matchRow['home_team_id'];
        }
        if ($goalsHome < $goalsAway || $penaltiesHome < $penaltiesAway) {
            return (int)$matchRow['away_team_id'];
        }

        return rand(0, 1) ? (int)$matchRow['home_team_id'] : (int)$matchRow['away_team_id'];
    }

    private function getKnockoutForUpdate(int $knockoutId): ?array
    {
        $result = $this->getConnection()->execute(
            'SELECT * FROM `knockouts` WHERE `id` = :id FOR UPDATE',
            ['id' => $knockoutId]
        )->fetch('assoc');

        return $result ?: null;
    }

    private function knockoutWinnerSponsorReward(int $userId, int $time): int
    {
        $contract = $this->fetchTable('UserSponsors')->getContract($userId);
        if (!$contract) {
            return 0;
        }
        $sponsor = $contract['Usersponsor'] ?? [];
        if ((int)($sponsor['sponsor_id'] ?? 0) === 4 && (int)($sponsor['expiretime'] ?? 0) < $time) {
            return 25;
        }

        return 0;
    }

    public function createFirstLevelKnockoutAll(int $season): void
    {
        $leagues = $this->fetchTable('Leagues')->find()
            ->select(['id'])
            ->where(['season' => $season, 'type' => 'league'])
            ->orderBy(['division' => 'ASC', 'grp' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->toList();

        foreach ($leagues as $league) {
            $this->createFirstLevelKnockout((int)$league['id']);
        }
    }

    public function createFirstLevelKnockout(int $leagueId): void
    {
        $connection = $this->getConnection();
        $connection->begin();

        try {
            $levelIds = [];
            $league = $this->fetchTable('Leagues')->find()
                ->where(['Leagues.id' => $leagueId])
                ->contain(['LeagueTables' => ['fields' => ['team_id']]])
                ->enableHydration(false)
                ->first();

            $leagueTableRows = $league['league_tables'] ?? $league['leaguetables'] ?? [];
            if (!$league || $leagueTableRows === []) {
                $connection->rollback();
                return;
            }

            $leagueTables = $leagueTableRows;
            $currentTeam = 2;

            for ($currentLevel = 1; $currentLevel <= 8; $currentLevel *= 2) {
                for ($currentGroup = 1; $currentGroup <= $currentLevel; $currentGroup++) {
                    if ($currentLevel === 8 && !($currentGroup % 3)) {
                        continue;
                    }

                    $side = null;
                    $nextKnockoutGrpId = null;
                    $homeId = null;
                    $awayId = null;

                    if ($currentLevel !== 1) {
                        $side = ($currentGroup % 2) ? 'up' : 'down';
                        $nextKnockoutLevel = (int)($currentLevel / 2);
                        $nextKnockoutGrp = (int)floor(($currentGroup - 1) / 2) + 1;
                        $nextKnockoutGrpId = $levelIds[$nextKnockoutLevel][$nextKnockoutGrp] ?? null;
                    }

                    if ($currentLevel === 4) {
                        if ($currentGroup === 2) {
                            $homeId = (int)($leagueTables[0]['team_id'] ?? 0);
                        } elseif ($currentGroup === 3) {
                            $awayId = (int)($leagueTables[1]['team_id'] ?? 0);
                        }
                    } elseif ($currentLevel === 8) {
                        $homeId = (int)($leagueTables[$currentTeam]['team_id'] ?? 0);
                        $awayId = (int)($leagueTables[15 - $currentTeam]['team_id'] ?? 0);
                        $currentTeam++;
                    }

                    $entity = $this->newEntity([
                        'league_id'    => $leagueId,
                        'knockout_id'  => $nextKnockoutGrpId,
                        'home_team_id' => $homeId,
                        'away_team_id' => $awayId,
                        'level'        => $currentLevel,
                        'grp'          => $currentGroup,
                        'side'         => $side,
                    ], ['validate' => false]);
                    $this->saveOrFail($entity, ['checkRules' => false]);
                    $levelIds[$currentLevel][$currentGroup] = (int)$entity->get('id');
                }
            }

            $this->addKnockoutMatches($leagueId);
            $connection->commit();
        } catch (\Throwable $e) {
            $connection->rollback();
            Log::error('createFirstLevelKnockout failed leagueId=' . $leagueId . ' message=' . $e->getMessage());
        }
    }

    public function addKnockoutMatches(int $leagueId): void
    {
        $league = $this->fetchTable('Leagues')->find()
            ->where(['Leagues.id' => $leagueId])
            ->contain(['LeagueTables' => ['fields' => ['team_id']]])
            ->enableHydration(false)
            ->first();

        if (!$league) {
            return;
        }

        $activeLevelRow = $this->find()
            ->select(['level'])
            ->where([
                'league_id' => $leagueId,
                'home_team_id IS NOT' => null,
                'away_team_id IS NOT' => null,
            ])
            ->orderBy(['level' => 'ASC'])
            ->enableHydration(false)
            ->first();

        if (!$activeLevelRow) {
            return;
        }

        $activeLevel = (int)$activeLevelRow['level'];
        $matches = $this->find()
            ->where(['level' => $activeLevel, 'league_id' => $leagueId])
            ->enableHydration(false)
            ->all()
            ->toList();

        $division = (int)($league['division'] ?? 1);
        $weatherWeights = ['sunny' => 50, 'cloudy' => 25, 'rainy' => 15, 'snowy' => 10];
        $updates = [];

        foreach ($matches as $value) {
            $matchId = $this->fetchTable('Matches')->createNewMatch([
                'season'       => (int)$league['season'],
                'weather'      => $this->randomWeight($weatherWeights),
                'home_team_id' => (int)$value['home_team_id'],
                'away_team_id' => (int)$value['away_team_id'],
                'matchType'    => 'knockout',
                'matchTime'    => gmmktime(16, 30, 0, (int)gmdate('m'), (int)gmdate('d') + 1, (int)gmdate('Y'))
                    + ($division - 1) * 60,
            ]);

            if (!$matchId) {
                throw new RuntimeException('Failed to create knockout match');
            }

            $matchSide = ($value['side'] ?? '') === 'up' ? 'home_match_id' : 'away_match_id';
            $updates[] = ['id' => (int)$value['id'], $matchSide => $matchId];
        }

        foreach ($updates as $update) {
            $id = (int)$update['id'];
            unset($update['id']);
            $this->updateAll($update, ['id' => $id]);
        }
    }

    private function randomWeight(array $weights): string
    {
        $total = array_sum($weights);
        $rand = random_int(1, max(1, $total));
        $running = 0;
        foreach ($weights as $key => $weight) {
            $running += (int)$weight;
            if ($rand <= $running) {
                return (string)$key;
            }
        }

        return (string)array_key_first($weights);
    }

    public function knockoutFixer(?int $knockoutId = null): int
    {
        // Disabled in Cake2 as well (early return).
        return 0;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('knockout_id');
        $validator->allowEmptyString('league_id');
        $validator->allowEmptyString('home_match_id');
        $validator->allowEmptyString('away_match_id');
        $validator->allowEmptyString('home_team_id');
        $validator->allowEmptyString('away_team_id');
        $validator->allowEmptyString('level');
        $validator->allowEmptyString('grp');
        $validator->allowEmptyString('side');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['knockout_id'], 'Knockouts'), [
            'errorField' => 'knockout_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['league_id'], 'Leagues'), [
            'errorField' => 'league_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['home_match_id'], 'HomeMatches'), [
            'errorField' => 'home_match_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['away_match_id'], 'AwayMatches'), [
            'errorField' => 'away_match_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['home_team_id'], 'HomeTeams'), [
            'errorField' => 'home_team_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['away_team_id'], 'AwayTeams'), [
            'errorField' => 'away_team_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
