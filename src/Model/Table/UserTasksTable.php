<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\ORM\Locator\LocatorAwareTrait;

class UserTasksTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_tasks');
        $this->belongsTo('QuestTasks', ['foreignKey' => 'questtask_id']);
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
        $this->belongsTo('Quests', ['foreignKey' => 'quest_id']);
        $this->hasMany('UserTaskItems', ['foreignKey' => 'usertask_id']);
    }

    public function getActiveTaskOfUser(int $userId, int $isAgain = 0, int $force = 0): array
    {
        $assigned = $this->getTasksOfUserInState($userId, 0, (bool)($isAgain || $force));
        $viewed   = $this->getTasksOfUserInState($userId, 1);
        $accepted = $this->getTasksOfUserInState($userId, 2);
        $done     = $this->getTasksOfUserInState($userId, 3);

        if ($assigned === [] && $viewed === [] && $accepted === [] && $done === []) {
            $this->fetchTable('Quests')->assignFirstQuest($userId);
            if ($isAgain === 0) {
                return $this->getActiveTaskOfUser($userId, 1);
            }
            return [];
        }

        return [
            'assigned' => $assigned,
            'viewed'   => $viewed,
            'accepted' => $accepted,
            'done'     => $done,
        ];
    }

    public function getTasksOfUserInState(int $userId, int $stateId, bool $force = false): array
    {
        $userActiveQuests = $this->loadActiveQuests($userId);
        $seen = [];
        for ($i = 0; $i < count($userActiveQuests); $i++) {
            if (isset($seen[$i])) {
                continue;
            }
            if (($userActiveQuests[$i]['Questtask']['controller'] ?? '') === 'js') {
                $userActiveQuests[$i]['Usertask']['state'] = 3;
            }
            $userActiveQuests[$i]['Questtask'] = [$userActiveQuests[$i]['Questtask']];
            $userActiveQuests[$i]['Usertask'] = [$userActiveQuests[$i]['Usertask']];

            for ($j = $i + 1; $j < count($userActiveQuests); $j++) {
                if (($userActiveQuests[$i]['Quest']['id'] ?? null) === ($userActiveQuests[$j]['Quest']['id'] ?? null)) {
                    if (($userActiveQuests[$j]['Questtask']['controller'] ?? '') === 'js') {
                        $userActiveQuests[$j]['Usertask']['state'] = 3;
                    }
                    $userActiveQuests[$i]['Usertask'][] = $userActiveQuests[$j]['Usertask'];
                    $userActiveQuests[$i]['Questtask'][] = $userActiveQuests[$j]['Questtask'];
                    foreach ($userActiveQuests[$j]['Usertaskitem'] ?? [] as $item) {
                        $userActiveQuests[$i]['Usertaskitem'][] = $item;
                    }
                    $seen[$j] = true;
                }
            }
        }

        $userActiveQuests = $this->setQuestsState($userActiveQuests);
        $response = [];
        foreach ($userActiveQuests as $temp) {
            if ((int)($temp['Quest']['state'] ?? -1) === $stateId) {
                $response[] = $temp;
            }
        }

        return $response;
    }

    public function getQuestForUser(int $questId, int $userId): ?array
    {
        $userActiveQuests = $this->loadActiveQuests($userId);
        $merged = null;
        $seen = [];

        for ($i = 0; $i < count($userActiveQuests); $i++) {
            if (isset($seen[$i])) {
                continue;
            }
            if ((int)($userActiveQuests[$i]['Quest']['id'] ?? 0) !== $questId) {
                continue;
            }
            if (($userActiveQuests[$i]['Questtask']['controller'] ?? '') === 'js') {
                $userActiveQuests[$i]['Usertask']['state'] = 3;
            }
            $userActiveQuests[$i]['Questtask'] = [$userActiveQuests[$i]['Questtask']];
            $userActiveQuests[$i]['Usertask'] = [$userActiveQuests[$i]['Usertask']];

            for ($j = 0; $j < count($userActiveQuests); $j++) {
                if ($i === $j) {
                    continue;
                }
                if (($userActiveQuests[$i]['Quest']['id'] ?? null) === ($userActiveQuests[$j]['Quest']['id'] ?? null)) {
                    if (($userActiveQuests[$j]['Questtask']['controller'] ?? '') === 'js') {
                        $userActiveQuests[$j]['Usertask']['state'] = 3;
                    }
                    $userActiveQuests[$i]['Usertask'][] = $userActiveQuests[$j]['Usertask'];
                    $userActiveQuests[$i]['Questtask'][] = $userActiveQuests[$j]['Questtask'];
                    foreach ($userActiveQuests[$j]['Usertaskitem'] ?? [] as $item) {
                        $userActiveQuests[$i]['Usertaskitem'][] = $item;
                    }
                    $seen[$j] = true;
                }
            }
            $merged = $userActiveQuests[$i];
            break;
        }

        if ($merged === null) {
            return null;
        }

        $withState = $this->setQuestsState([$merged]);

        return $withState[0] ?? null;
    }

    public function assignTasks(int $userId, int $questId, array $questtaskRows): void
    {
        $entities = [];
        foreach ($questtaskRows as $quest) {
            $qtId = is_array($quest) ? (int)($quest['id'] ?? 0) : (int)$quest->get('id');
            if ($qtId <= 0) {
                continue;
            }
            $entities[] = $this->newEntity([
                'user_id'      => $userId,
                'quest_id'     => $questId,
                'questtask_id' => $qtId,
                'accepttime'   => time(),
                'state'        => 0,
            ]);
        }
        if ($entities !== []) {
            $this->saveMany($entities);
        }
        $this->getActiveTaskOfUser($userId);
    }

    public function changeStateTasks(int $userId, array $usertaskIds, int $state): void
    {
        if ($usertaskIds === []) {
            return;
        }
        $this->updateAll(
            ['state' => $state],
            ['id IN' => $usertaskIds, 'user_id' => $userId]
        );

        if ($state === 4 || $state === 5) {
            $this->getActiveTaskOfUser($userId, 0, 1);
        }
    }

    public function hasTask(string $controller, string $action, $id, int $userId)
    {
        $res = $this->getTasksOfUserInState($userId, 2);
        foreach ($res as $quest) {
            foreach ($quest['Questtask'] as $task) {
                if (
                    $task['controller'] === $controller
                    && $task['action'] === $action
                    && (!$task['action_id'] || $id === -1 || (int)$task['action_id'] === (int)$id)
                ) {
                    foreach ($quest['Usertask'] as $usertask) {
                        if ((int)$usertask['questtask_id'] === (int)$task['id']) {
                            return ['Questtask' => $task, 'Usertask' => $usertask];
                        }
                    }
                }
            }
        }

        return 0;
    }

    public function taskDone(array $options)
    {
        $usertaskId = (int)($options['usertask_id'] ?? 0);
        $taskUniqueId = $options['task_unique_id'] ?? null;

        $row = $this->find()
            ->where(['UserTasks.id' => $usertaskId])
            ->contain([
                'QuestTasks' => ['fields' => ['id', 'num', 'quest_id']],
                'UserTaskItems' => ['fields' => ['id', 'task_unique']],
            ])
            ->first();

        if (!$row) {
            return false;
        }

        $items = $row->user_task_items ?? $row->usertaskitems ?? [];
        foreach ($items as $item) {
            if ($item->get('task_unique') == $taskUniqueId) {
                return false;
            }
        }

        $itemsTable = $this->UserTaskItems;
        $itemsTable->save($itemsTable->newEntity([
            'task_unique'  => $taskUniqueId,
            'usertask_id'  => $usertaskId,
        ]));

        $questTask = $row->quest_task ?? $row->questtask ?? null;
        $num = (int)($questTask?->get('num') ?? 0);
        $itemCount = count($items) + 1;
        if ($itemCount >= $num || $num === 0) {
            $row->set(['state' => 3, 'finishtime' => time()]);
            $this->save($row);
        }

        return $row->toArray();
    }

    private function loadActiveQuests(int $userId): array
    {
        $rows = $this->find()
            ->where(['UserTasks.user_id' => $userId, 'UserTasks.state <' => 4])
            ->contain([
                'QuestTasks',
                'Quests' => ['QuestGivers', 'QuestRewards'],
                'UserTaskItems' => ['fields' => ['id', 'usertask_id', 'task_unique']],
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $quests = [];
        foreach ($rows as $row) {
            $usertask = $row;
            $taskItems = $row['user_task_items'] ?? [];
            unset($usertask['questtask'], $usertask['quest_task'], $usertask['quest'], $usertask['user_task_items']);
            $quest = $this->legacyQuestKeys($row['quest'] ?? []);
            unset($quest['enabled'], $quest['title']);
            $quests[] = [
                'Usertask'     => $usertask,
                'Questtask'    => $row['quest_task'] ?? $row['questtask'] ?? [],
                'Quest'        => $quest,
                'Usertaskitem' => $taskItems,
            ];
        }

        return $quests;
    }

    private function legacyQuestKeys(array $quest): array
    {
        if (isset($quest['quest_rewards']) || isset($quest['questrewards'])) {
            $quest['Questreward'] = $quest['quest_rewards'] ?? $quest['questrewards'];
            unset($quest['quest_rewards'], $quest['questrewards']);
        }
        if (isset($quest['quest_giver']) || isset($quest['questgiver'])) {
            $quest['Questgiver'] = $quest['quest_giver'] ?? $quest['questgiver'];
            unset($quest['quest_giver'], $quest['questgiver']);
        }
        foreach (['isinformer', 'skippable', 'enabled'] as $boolKey) {
            if (array_key_exists($boolKey, $quest)) {
                $quest[$boolKey] = (bool)$quest[$boolKey];
            }
        }

        return $quest;
    }

    private function setQuestsState(array $res): array
    {
        $response = [];
        foreach ($res as $value) {
            if ($value === null) {
                continue;
            }
            $qState = -1;
            $usertasks = $value['Usertask'] ?? [];
            if (isset($usertasks[0])) {
                foreach ($usertasks as $id) {
                    if ($qState === -1 || $qState === 3) {
                        $qState = (int)$id['state'];
                    }
                }
            } elseif (!empty($usertasks['state'])) {
                $qState = (int)$usertasks['state'];
            }
            $value['Quest']['state'] = $qState;
            $response[] = $value;
        }

        return $response;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('quest_id');
        $validator->allowEmptyString('questtask_id');
        $validator->allowEmptyString('state');
        $validator->allowEmptyString('accepttime');
        $validator->allowEmptyString('finishtime');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['questtask_id'], 'QuestTasks'), [
            'errorField' => 'questtask_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['quest_id'], 'Quests'), [
            'errorField' => 'quest_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
