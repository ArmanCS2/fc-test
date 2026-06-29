<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class AwardGiftsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('award_gifts'); 

        // Associations from CakePHP 2
        $this->belongsTo('Awards', ['foreignKey' => 'award_id']);
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('award_id');
        $validator->allowEmptyString('reward')->maxLength('reward', 250);

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['award_id'], 'Awards'), [
            'errorField' => 'award_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
