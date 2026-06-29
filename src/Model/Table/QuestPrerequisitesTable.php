<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;


class QuestPrerequisitesTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('quest_prerequisites');

        $this->belongsTo('Quests', ['foreignKey' => 'quest_id']);
        $this->belongsTo('PrerequisiteQuests', ['foreignKey' => 'quest_id_prerequisite', 'className' => 'Quests']);
    }

    public function getQuests(int $questId): array
    {
        if ($questId <= 0) {
            return [];
        }

        $rows = $this->find()
            ->where(['QuestPrerequisites.quest_id_prerequisite' => $questId])
            ->contain([
                'Quests' => [
                    'QuestTasks' => fn($q) => $q->select(['id', 'controller', 'quest_id']),
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $out = [];
        foreach ($rows as $row) {
            $quest = $row['quest'] ?? [];
            if ($quest === []) {
                continue;
            }
            $questTasks = $quest['quest_tasks'] ?? $quest['questtasks'] ?? null;
            if ($questTasks !== null) {
                $quest['Questtask'] = $questTasks;
                unset($quest['quest_tasks'], $quest['questtasks']);
            }
            $out[] = $quest;
        }

        return $out;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('quest_id');
        $validator->allowEmptyString('quest_id_prerequisite');
        $validator->allowEmptyString('level');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['quest_id'], 'Quests'), [
            'errorField' => 'quest_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['quest_id_prerequisite'], 'PrerequisiteQuests'), [
            'errorField' => 'quest_id_prerequisite',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
