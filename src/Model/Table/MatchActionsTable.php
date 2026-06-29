<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class MatchActionsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('match_actions');     }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('match_id');
        $validator->allowEmptyString('team_id');
        $validator->allowEmptyString('player_id');
        $validator->allowEmptyString('round');
        $validator->allowEmptyString('header');
        $validator->allowEmptyString('movex');
        $validator->allowEmptyString('movey');
        $validator->allowEmptyString('content');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
