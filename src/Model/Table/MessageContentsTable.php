<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;


class MessageContentsTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('message_contents');
        $this->belongsTo('Messages', ['foreignKey' => 'message_id']);
    }

    public function threadForMessage(int $messageId): array
    {
        $rows = $this->find()
            ->where(['message_id' => $messageId])
            ->orderBy(['date' => 'ASC', 'id' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->toList();

        return array_map(fn(array $row) => ['Messagecontent' => $row], $rows);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('message_id');
        $validator->allowEmptyString('content');
        $validator->allowEmptyString('date');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['message_id'], 'Messages'), [
            'errorField' => 'message_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
