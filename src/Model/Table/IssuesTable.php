<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;


class IssuesTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('issues');
        $this->belongsTo('RequesterUsers', ['foreignKey' => 'requsteruser_id', 'className' => 'Users']);
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
        $this->belongsTo('IssueCategories', ['foreignKey' => 'issuecategory_id']);
        $this->hasMany('IssueTracks', ['foreignKey' => 'issue_id']);
    }

    public function unreadCount(int $userId): int
    {
        return $this->find()
            ->where(['requsteruser_id' => $userId, 'Issues.state' => 2])
            ->count();
    }

    public function getIssueListForUser(int $userId): array
    {
        $rows = $this->find()
            ->select(['id', 'subject', 'issuecategory_id', 'state'])
            ->where(['Issues.state IN' => [0, 1, 2, 3, 4], 'Issues.requsteruser_id' => $userId])
            ->contain([
                'RequesterUsers' => ['fields' => ['id', 'teamname']],
                'Users'          => ['fields' => ['id', 'teamname']],
                'IssueTracks'    => [
                    'fields' => ['issue_id', 'user_id', 'content', 'date'],
                    'Users'  => ['fields' => ['teamname', 'group_id']],
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        return $this->formatIssueList($rows);
    }

    public function getAllIssuesForRole(string $role): array
    {
        $categoriesTable = $this->getTableLocator()->get('IssueCategories');
        $allCategories = $categoriesTable->find()
            ->select(['id', 'user_role'])
            ->enableHydration(false)
            ->all()
            ->toList();

        $allowed = [];
        foreach ($allCategories as $category) {
            $roles = array_map('trim', explode(',', (string)($category['user_role'] ?? '')));
            if (in_array($role, $roles, true)) {
                $allowed[] = (int)$category['id'];
            }
        }

        if ($allowed === []) {
            return [];
        }

        $rows = $this->find()
            ->select(['id', 'subject', 'issuecategory_id', 'state'])
            ->where(['Issues.state IN' => [0, 1, 2, 3, 4, 5], 'Issues.issuecategory_id IN' => $allowed])
            ->contain([
                'RequesterUsers' => ['fields' => ['id', 'teamname']],
                'Users'          => ['fields' => ['id', 'teamname']],
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        return $this->formatIssueList($rows);
    }

    public function submitNewIssueByUser(int $userId, string $teamname, string $subject, string $content, int $categoryId): ?int
    {
        $time = time();
        $issue = $this->newEntity([
            'requsteruser_id'  => $userId,
            'user_id'          => $userId,
            'issuecategory_id' => $categoryId,
            'teamname'         => $teamname,
            'userstate'        => 0,
            'subject'          => $subject,
            'date'             => $time,
            'issue_tracks'     => [[
                'user_id' => $userId,
                'content' => $content,
                'date'    => $time,
            ]],
        ]);

        $saved = $this->save($issue, ['associated' => ['IssueTracks']]);

        return $saved ? (int)$issue->id : null;
    }

    public function submitAdminChangeRequest(int $requesterUserId, array $fields): ?int
    {
        $time = time();
        $explaination = trim((string)($fields['explaination'] ?? ''));
        $tracks = [];
        if ($explaination !== '') {
            $tracks[] = [
                'user_id' => $requesterUserId,
                'content' => $explaination,
                'date'    => $time,
            ];
        }

        $issue = $this->newEntity([
            'requsteruser_id'  => $requesterUserId,
            'user_id'          => (int)($fields['userid'] ?? 0),
            'issuecategory_id' => 6,
            'teamname'         => (string)($fields['teamname'] ?? ''),
            'userstate'        => (int)($fields['userstate'] ?? 0),
            'coin'             => (int)($fields['newcoin'] ?? 0),
            'diamond'          => (int)($fields['newdiamond'] ?? 0),
            'score'            => (int)($fields['newscore'] ?? 0),
            'weeklyscore'      => (int)($fields['newweeklyscore'] ?? 0),
            'rnd'              => (int)($fields['newrndpoints'] ?? 0),
            'subject'          => '',
            'date'             => $time,
            'issue_tracks'     => $tracks,
        ]);

        $saved = $this->save($issue, ['associated' => ['IssueTracks']]);

        return $saved ? (int)$issue->id : null;
    }

    public function submitAdminNewIssue(int $requesterUserId, array $fields): ?int
    {
        $time = time();
        $explaination = trim((string)($fields['explaination'] ?? ''));
        $tracks = [];
        if ($explaination !== '') {
            $tracks[] = [
                'user_id' => $requesterUserId,
                'content' => $explaination,
                'date'    => $time,
            ];
        }

        $issue = $this->newEntity([
            'requsteruser_id'  => $requesterUserId,
            'user_id'          => (int)($fields['userid'] ?? 0),
            'issuecategory_id' => 6,
            'teamname'         => (string)($fields['teamname'] ?? ''),
            'userstate'        => 0,
            'subject'          => '',
            'date'             => $time,
            'issue_tracks'     => $tracks,
        ]);

        $saved = $this->save($issue, ['associated' => ['IssueTracks']]);

        return $saved ? (int)$issue->id : null;
    }

    public function getIssueDetail(int $issueId): ?array
    {
        $row = $this->find()
            ->where(['Issues.id' => $issueId])
            ->contain([
                'IssueCategories',
                'IssueTracks' => [
                    'Users' => ['fields' => ['teamname']],
                ],
            ])
            ->enableHydration(false)
            ->first();

        if (!$row) {
            return null;
        }

        $issue = $row;
        unset($issue['issue_category'], $issue['issue_tracks']);
        $issue['content'] = null;

        $tracks = [];
        foreach ($row['issue_tracks'] ?? [] as $track) {
            $user = $track['user'] ?? [];
            unset($track['user']);
            $tracks[] = array_merge($track, [
                'User' => ['teamname' => $user['teamname'] ?? null],
            ]);
        }

        if ($tracks !== [] && ($issue['content'] === null || $issue['content'] === '')) {
            $issue['content'] = $tracks[0]['content'] ?? null;
        }

        return [
            'Issue'          => $issue,
            'Issuecategory'  => $row['issue_category'] ?? null,
            'Issuetrack'     => $tracks,
        ];
    }

    public function changeTicketStatus(string $issueIds, string $priority, string $state): void
    {
        $ids = array_filter(array_map('intval', explode(',', $issueIds)));
        foreach ($ids as $id) {
            $entity = $this->get($id);
            $patch = [];
            if ($priority !== '-') {
                $patch['priority'] = $priority;
            }
            if ($state !== '-') {
                $patch['state'] = (int)$state;
            }
            if ($patch !== []) {
                $this->save($this->patchEntity($entity, $patch));
            }
        }
    }

    public function changeIssueState(int $issueId, int $state): void
    {
        $this->updateAll(['state' => $state], ['id' => $issueId]);
    }

    private function formatIssueList(array $rows): array
    {
        $issues = [];
        foreach ($rows as $row) {
            $requester = $row['requester_user'] ?? [];
            $user = $row['user'] ?? [];
            $tracks = $row['issue_tracks'] ?? [];
            unset($row['requester_user'], $row['user'], $row['issue_tracks']);

            $issue = [
                'id'                 => $row['id'],
                'subject'            => $row['subject'] ?? null,
                'issuecategory_id'   => $row['issuecategory_id'] ?? null,
                'state'              => $this->stateLabel((int)($row['state'] ?? 0)),
                'requster_id'        => $requester['id'] ?? null,
                'requster_teamname'  => $requester['teamname'] ?? null,
                'user_id'            => $user['id'] ?? null,
                'user_teamname'      => $user['teamname'] ?? null,
            ];

            $categoryId = (int)($row['issuecategory_id'] ?? 0);
            if ($categoryId >= 1 && $categoryId <= 6) {
                $issue['issuecategory'] = $this->categoryLabel($categoryId);
            }

            $issueTracks = [];
            foreach ($tracks as $track) {
                $trackUser = $track['user'] ?? [];
                unset($track['user']);
                $issueTracks[] = [
                    'content'  => $track['content'] ?? null,
                    'date'     => $track['date'] ?? null,
                    'group'    => $trackUser['group_id'] ?? null,
                    'teamname' => $trackUser['teamname'] ?? null,
                ];
            }
            if ($issueTracks !== []) {
                $issue['Issuetrack'] = $issueTracks;
            }

            $issues[] = $issue;
        }

        return $issues;
    }

    private function stateLabel(int $state): string
    {
        return match ($state) {
            0 => (string)__('Waiting for response'),
            1 => (string)__('Read by administrator'),
            2 => (string)__('Answered by administrator'),
            3 => (string)__('Solved'),
            4 => (string)__('Closed'),
            5 => (string)__('Deleted'),
            default => (string)$state,
        };
    }

    private function categoryLabel(int $categoryId): string
    {
        return match ($categoryId) {
            1 => (string)__('Bad Picture issue'),
            2 => (string)__('Bad Words issue'),
            3 => (string)__('Multi Report issue'),
            4 => (string)__('Miscellaneous issue'),
            5 => (string)__('Payments issue'),
            6 => (string)__('Change assets issue'),
            default => '',
        };
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('requsteruser_id');
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('issuecategory_id');
        $validator->allowEmptyString('subject')->maxLength('subject', 150);
        $validator->allowEmptyString('teamname')->maxLength('teamname', 50);
        $validator->allowEmptyString('userstate');
        $validator->allowEmptyString('coin');
        $validator->allowEmptyString('diamond');
        $validator->allowEmptyString('score');
        $validator->allowEmptyString('weeklyscore');
        $validator->allowEmptyString('rnd');
        $validator->allowEmptyString('date');
        $validator->allowEmptyString('priority');
        $validator->allowEmptyString('state');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['requsteruser_id'], 'RequesterUsers'), [
            'errorField' => 'requsteruser_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['issuecategory_id'], 'IssueCategories'), [
            'errorField' => 'issuecategory_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
