<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class QuestGiversTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('quest_givers'); 

        // Associations from CakePHP 2
        $this->hasMany('Quests', ['foreignKey' => 'questgiver_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('name')->maxLength('name', 30);
        $validator->allowEmptyString('description')->maxLength('description', 255);
        $validator->allowEmptyString('photo')->maxLength('photo', 127);

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
