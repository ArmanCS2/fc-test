<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\ORM\Locator\LocatorAwareTrait;

class UserQuestAppsTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_quest_apps');
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
        $this->belongsTo('Quests', ['foreignKey' => 'quest_id']);
    }

    public function giveReward(int $userId, int $questId): array
    {
        if ($this->exists(['user_id' => $userId, 'quest_id' => $questId])) {
            return [
                'status'  => 'fail',
                'data'    => null,
                'message' => 'tutorial reward gave once',
            ];
        }

        $rewards = $this->fetchTable('QuestRewards')->find()
            ->where(['quest_id' => $questId])
            ->enableHydration(false)
            ->all()
            ->toList();

        $this->save($this->newEntity([
            'user_id'  => $userId,
            'quest_id' => $questId,
            'time'     => time(),
        ]));

        foreach ($rewards as $reward) {
            $data = [
                'user_id' => $userId,
                'service' => 'tutorial_reward',
            ];
            if (($reward['reward'] ?? '') === 'coin') {
                $data['coin'] = (int)($reward['rewardamount'] ?? 0);
            } else {
                $data['diamond'] = (int)($reward['rewardamount'] ?? 0);
            }
            $this->fetchTable('Users')->updateUserInfo($data);
        }

        return [
            'status'  => 'success',
            'data'    => null,
            'message' => 'Done',
        ];
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('quest_id');
        $validator->allowEmptyString('time');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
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
