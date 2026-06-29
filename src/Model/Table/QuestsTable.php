<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\ORM\Locator\LocatorAwareTrait;

class QuestsTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('quests');

        $this->belongsTo('QuestGivers', ['foreignKey' => 'questgiver_id']);
        $this->hasMany('QuestTasks', ['foreignKey' => 'quest_id']);
        $this->hasMany('QuestPrerequisites', ['foreignKey' => 'quest_id']);
        $this->hasMany('UserTasks', ['foreignKey' => 'quest_id']);
        $this->hasMany('QuestRewards', ['foreignKey' => 'quest_id']);
        $this->hasOne('PrevQuests', ['foreignKey' => 'nextquest_id', 'className' => 'Quests']);
    }

    public function getAllTutorialQuest(): array
    {
        $rows = $this->find()
            ->where(['Quests.id <' => 12])
            ->contain([
                'QuestTasks' => fn($q) => $q->select(['id', 'description', 'quest_id']),
                'QuestRewards' => fn($q) => $q->select(['id', 'reward', 'rewardamount', 'quest_id']),
            ])
            ->select(['id', 'title', 'description', 'description_passed'])
            ->enableHydration(false)
            ->all()
            ->toList();

        $out = [];
        foreach ($rows as $row) {
            $out[] = [
                'Quest' => [
                    'id'                  => $row['id'],
                    'title'               => $row['title'],
                    'description'         => $row['description'],
                    'description_passed'  => $row['description_passed'],
                ],
                'Questtask'  => $row['quest_tasks'] ?? $row['questtasks'] ?? [],
                'Questreward' => $row['quest_rewards'] ?? $row['questrewards'] ?? [],
            ];
        }

        return $out;
    }

    public function validateQuestState(int $questId, int $userId): bool
    {
        return $this->fetchTable('UserTasks')->exists([
            'user_id'  => $userId,
            'quest_id' => $questId,
            'state <'  => 4,
        ]);
    }

    public function setQuestState(int $questId, int $userId, int $state): void
    {
        $quest = $this->fetchTable('UserTasks')->getQuestForUser($questId, $userId);
        if ($quest) {
            $this->changeQuestState($userId, $quest, $state);
        }
    }

    public function changeQuestState(int $userId, array $quest, int $state): int
    {
        $ids = [];
        foreach ($quest['Usertask'] as $usertask) {
            if ((int)$usertask['state'] < $state) {
                $ids[] = (int)$usertask['id'];
            }
        }
        $this->fetchTable('UserTasks')->changeStateTasks($userId, $ids, $state);

        if ($state === 4 || $state === 5) {
            if ($state === 5) {
                $arr = ['user_id' => $userId];
                foreach ($quest['Quest']['Questreward'] ?? [] as $reward) {
                    $arr[$reward['reward']] = $reward['rewardamount'];
                }
                $this->fetchTable('Users')->updateUserInfo($arr);
            }

            return $this->assignQuest($userId, (int)$quest['Quest']['id']);
        }

        return 0;
    }

    public function assignQuest(int $userId, int $questId): int
    {
        $nextQuest = 0;
        $quests = $this->fetchTable('QuestPrerequisites')->getQuests($questId);
        $userTasks = $this->fetchTable('UserTasks');

        foreach ($quests as $quest) {
            $nextQuest = (int)$quest['id'];
            $userTasks->assignTasks($userId, $nextQuest, $quest['Questtask'] ?? []);
        }

        return $nextQuest;
    }

    public function abortQuest(int $userId, int $questId): int
    {
        $quest = $this->fetchTable('UserTasks')->getQuestForUser($questId, $userId);
        if (!$quest) {
            return 0;
        }

        return $this->changeQuestState($userId, $quest, 4);
    }

    public function assignFirstQuest(int $userId): void
    {
        if ($this->mobileTutorialStarted($userId)) {
            return;
        }

        $userTasks = $this->fetchTable('UserTasks');
        if ($userTasks->exists(['user_id' => $userId])) {
            return;
        }

        $quest = $this->find()
            ->where(['Quests.id' => 1])
            ->contain(['QuestTasks'])
            ->first();

        $questTasks = $quest->quest_tasks ?? $quest->questtasks ?? [];
        if (!$quest || $questTasks === []) {
            return;
        }

        $taskRows = [];
        foreach ($questTasks as $qt) {
            $taskRows[] = ['id' => $qt->get('id')];
        }
        $userTasks->assignTasks($userId, 1, $taskRows);
    }

    private function mobileTutorialStarted(int $userId): bool
    {
        $user = $this->fetchTable('Users')->find()
            ->select(['tutorial_step'])
            ->where(['id' => $userId, 'tutorial_step >' => 0])
            ->first();

        return $user !== null;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('questgiver_id');
        $validator->allowEmptyString('title')->maxLength('title', 60);
        $validator->allowEmptyString('description');
        $validator->allowEmptyString('description_passed');
        $validator->allowEmptyString('photo')->maxLength('photo', 255);
        $validator->allowEmptyString('isinformer');
        $validator->allowEmptyString('skippable');
        $validator->allowEmptyString('enabled');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['questgiver_id'], 'QuestGivers'), [
            'errorField' => 'questgiver_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
