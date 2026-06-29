<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;


class FinancesTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('finances');

        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
    }

    public function financeRemover(int $batchSize = 100): int
    {
        $cutoff = time() - 30 * 24 * 3600;
        $ids = $this->find()
            ->select(['id'])
            ->where(['time <=' => $cutoff])
            ->limit($batchSize)
            ->enableHydration(false)
            ->all()
            ->extract('id')
            ->map(fn($id) => (int)$id)
            ->toList();

        if ($ids === []) {
            return 0;
        }

        return $this->deleteAll(['id IN' => $ids]);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('amount');
        $validator->allowEmptyString('newamount');
        $validator->allowEmptyString('currency');
        $validator->allowEmptyString('description')->maxLength('description', 250);
        $validator->allowEmptyString('type');
        $validator->allowEmptyString('service');
        $validator->allowEmptyString('time');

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
