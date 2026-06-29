<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class SponsorsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('sponsors'); 

        // Associations from CakePHP 2
        $this->hasMany('UserSponsors', ['foreignKey' => 'sponsor_id']);
    }

    public function getSponsor(): array
    {
        return $this->find()
            ->enableHydration(false)
            ->all()
            ->toList();
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('sign_contract');
        $validator->allowEmptyString('every_day');
        $validator->allowEmptyString('three_sequence_day');
        $validator->allowEmptyString('win_match_league');
        $validator->allowEmptyString('win_match_knockout');
        $validator->allowEmptyString('win_league');
        $validator->allowEmptyString('win_knockout');
        $validator->allowEmptyString('contract_period_day');
        $validator->allowEmptyString('minscore');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
