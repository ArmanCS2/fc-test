<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class UserRankingsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('user_rankings'); 

        // Associations from CakePHP 2
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
        $this->belongsTo('Leagues', ['foreignKey' => 'league_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('league_id');
        $validator->allowEmptyString('rank');
        $validator->allowEmptyString('time');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['league_id'], 'Leagues'), [
            'errorField' => 'league_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
