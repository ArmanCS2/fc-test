<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class MatchTeamStrategiesTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('match_team_strategies');
    
        // Associations from CakePHP 2
        $this->belongsTo('Matches', ['foreignKey' => 'match_id']);
        $this->belongsTo('Teams', ['foreignKey' => 'team_id']);
}

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('match_id');
        $validator->allowEmptyString('team_id');
        $validator->allowEmptyString('strategy');
        $validator->allowEmptyString('RC');
        $validator->allowEmptyString('LC');
        $validator->allowEmptyString('LFK');
        $validator->allowEmptyString('SFK');
        $validator->allowEmptyString('PK');
        $validator->allowEmptyString('ATT');
        $validator->allowEmptyString('pressing');
        $validator->allowEmptyString('plsupport');
        $validator->allowEmptyString('suprange');
        $validator->allowEmptyString('defline');
        $validator->allowEmptyString('attdef');
        $validator->allowEmptyString('setbyengine');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['match_id'], 'Matches'), [
            'errorField' => 'match_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['team_id'], 'Teams'), [
            'errorField' => 'team_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
