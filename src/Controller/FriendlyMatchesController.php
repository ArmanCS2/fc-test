<?php
declare(strict_types=1);

namespace App\Controller;

use App\Lib\ProcessLocker;
use Cake\Log\Log;

class FriendlyMatchesController extends AppController
{
    private function requireAuth(): ?array
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return null;
        }
        $userId = (int)$identity->get('id');
        $userInfo = $this->fetchTable('Users')->getUserInfo($userId);
        $teamId = (int)($userInfo['team_id'] ?? 0);
        return ['userId' => $userId, 'teamId' => $teamId];
    }

    public function getPendingsMatches()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $data = $this->fetchTable('FriendlyMatches')->getPendingMatches($auth['teamId']);
        $this->jsonSuccess($data);
    }

    public function showAllRequest()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $start = time();
        $end = $start + 10 * 24 * 3600;
        $data = $this->fetchTable('FriendlyMatches')->showAllRequest($auth['teamId'], $start, $end);
        $this->jsonSuccess($data);
    }

    public function newRequest()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $teamId = $auth['teamId'];
        $invitedTeamId = (int)$this->request->getData('invitedTeamId');
        if ($invitedTeamId <= 0) {
            $this->jsonFail('user does not existed');
            return;
        }
        if ($teamId === $invitedTeamId) {
            $this->jsonFail("you can't invite yourself");
            return;
        }

        $lockKey = 'lock:friendly:new-request:' . min($teamId, $invitedTeamId) . ':' . max($teamId, $invitedTeamId);
        $response = ProcessLocker::lock($lockKey, function () use ($teamId, $invitedTeamId) {
            $fmTable = $this->fetchTable('FriendlyMatches');
            $matchesTable = $this->fetchTable('Matches');
            $teamsTable = $this->fetchTable('Teams');
            $conn = $fmTable->getConnection();
            $conn->begin();

            try {
                if (!$teamsTable->exists(['id' => $invitedTeamId])) {
                    $conn->rollback();
                    return ['status' => 'fail', 'message' => 'user does not existed', 'data' => null];
                }

                $now = time();
                $future = $now + 7 * 24 * 3600;
                foreach ([$teamId, $invitedTeamId] as $tid) {
                    $count = $matchesTable->find()->where([
                        'matchtype' => 'friendly',
                        'matchtime <=' => $future,
                        'matchtime >=' => $now,
                        'OR' => [['home_team_id' => $tid], ['away_team_id' => $tid]],
                    ])->count();
                    if ($count >= 14) {
                        $conn->rollback();
                        return ['status' => 'fail', 'message' => 'your team has not free time for friendly match', 'data' => null];
                    }
                }

                $pending = $fmTable->find()->where([
                    'state' => 'pending',
                    'OR' => [
                        ['from_team_id' => $teamId, 'to_team_id' => $invitedTeamId],
                        ['from_team_id' => $invitedTeamId, 'to_team_id' => $teamId],
                    ],
                ])->count();
                if ($pending > 0) {
                    $conn->rollback();
                    return ['status' => 'fail', 'message' => 'pending request exists', 'data' => null];
                }

                $entity = $fmTable->newEntity([
                    'from_team_id' => $teamId,
                    'to_team_id'   => $invitedTeamId,
                    'time'         => $now,
                    'state'        => 'pending',
                ]);
                if (!$fmTable->save($entity)) {
                    throw new \RuntimeException('Friendly request save failed');
                }

                $invitedTeam = $teamsTable->getInfoSimple($invitedTeamId);
                $fromTeam = $teamsTable->getInfoSimple($teamId);
                $targetUserId = (int)($invitedTeam['user_id'] ?? 0);
                if ($targetUserId > 0) {
                    $fromUser = $this->fetchTable('Users')->getUserInfo((int)($fromTeam['user_id'] ?? 0));
                    $this->fetchTable('UserNotifications')->saveNotification(
                        $targetUserId,
                        0,
                        null,
                        (string)($fromUser['teamname'] ?? ''),
                        'friendly match request'
                    );
                }

                $conn->commit();
                return ['status' => 'success', 'message' => 'Done', 'data' => null];
            } catch (\Throwable $e) {
                $conn->rollback();
                Log::error('newRequest: ' . $e->getMessage());
                return ['status' => 'fail', 'message' => 'rollback', 'data' => null];
            }
        });

        if ($response === false) {
            $this->jsonFail('Friendly request is busy, try again');
            return;
        }
        $this->set('response', $response);
    }

    public function approveRequest()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $teamId = $auth['teamId'];
        $friendlymatchId = (int)$this->request->getData('friendlymatchId');
        $fmTable = $this->fetchTable('FriendlyMatches');

        $before = $fmTable->find()
            ->where([
                'id' => $friendlymatchId,
                'to_team_id' => $teamId,
                'state' => 'pending',
            ])
            ->enableHydration(false)
            ->first();

        if (!$before) {
            $this->jsonFail('No request for friendly match');
            return;
        }

        $targetTeamId = (int)$before['from_team_id'];
        $lockA = min($teamId, $targetTeamId);
        $lockB = max($teamId, $targetTeamId);

        $response = ProcessLocker::lock("lock:friendly:team:{$lockA}", function () use ($lockB, $teamId, $targetTeamId, $friendlymatchId) {
            return ProcessLocker::lock("lock:friendly:team:{$lockB}", function () use ($teamId, $targetTeamId, $friendlymatchId) {
                $fmTable = $this->fetchTable('FriendlyMatches');
                $matchesTable = $this->fetchTable('Matches');
                $settings = $this->fetchTable('Settings');
                $conn = $fmTable->getConnection();
                $conn->begin();

                try {
                    $request = $fmTable->find()
                        ->where([
                            'id' => $friendlymatchId,
                            'to_team_id' => $teamId,
                            'from_team_id' => $targetTeamId,
                            'state' => 'pending',
                        ])
                        ->enableHydration(false)
                        ->first();

                    if (!$request) {
                        $conn->rollback();
                        return ['status' => 'fail', 'message' => 'No request for friendly match', 'data' => null];
                    }

                    $matchTime = $matchesTable->findFreeTime($teamId, $targetTeamId);
                    if (!$matchTime) {
                        $conn->rollback();
                        return ['status' => 'fail', 'message' => 'No free time for friendly match', 'data' => null];
                    }

                    $season = (int)($settings->getSetting('season') ?? 0);
                    $matchId = $matchesTable->createNewMatch([
                        'home_team_id' => $targetTeamId,
                        'away_team_id' => $teamId,
                        'season'       => $season,
                        'matchType'    => 'friendly',
                        'matchTime'    => $matchTime,
                    ]);

                    if (!$matchId) {
                        throw new \RuntimeException('Friendly match was not created');
                    }

                    $fmTable->updateAll(
                        ['state' => 'approved', 'match_id' => $matchId],
                        ['id' => $friendlymatchId, 'state' => 'pending']
                    );

                    $conn->commit();
                    return ['status' => 'success', 'message' => 'Done', 'data' => null];
                } catch (\Throwable $e) {
                    $conn->rollback();
                    Log::error('approveRequest: ' . $e->getMessage());
                    return ['status' => 'fail', 'message' => 'rollback', 'data' => null];
                }
            });
        });

        if ($response === false) {
            $this->jsonFail('Friendly request is busy, try again');
            return;
        }
        $this->set('response', $response);
    }

    public function rejectRequest()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $teamId = $auth['teamId'];
        $targetTeamId = (int)$this->request->getData('targetTeamId');
        $this->fetchTable('FriendlyMatches')->updateAll(
            ['state' => 'rejected'],
            ['from_team_id' => $targetTeamId, 'to_team_id' => $teamId]
        );
        $this->jsonSuccess(null);
    }
}
