<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;


class UserInfosTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_infos');
        $this->setPrimaryKey('user_id');
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
    }

    public function upsertInfo(array $data): void
    {
        $userId = (int)$data['user_id'];
        $existing = $this->find()->where(['user_id' => $userId])->first();
        $entity = $existing ?? $this->newEntity(['user_id' => $userId]);
        $entity = $this->patchEntity($entity, $data);
        $this->save($entity);
    }

    public function getInfo(int $userId): ?array
    {
        $row = $this->find()
            ->where(['user_id' => $userId])
            ->enableHydration(false)
            ->first();

        return $row ?: null;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('name')->maxLength('name', 50);
        $validator->allowEmptyString('family')->maxLength('family', 50);
        $validator->allowEmptyString('sex');
        $validator->allowEmptyString('birthday');
        $validator->allowEmptyString('cellphone')->maxLength('cellphone', 30);
        $validator->allowEmptyString('address')->maxLength('address', 250);
        $validator->allowEmptyString('country')->maxLength('country', 50);

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
