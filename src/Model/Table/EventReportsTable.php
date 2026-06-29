<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class EventReportsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('event_reports'); 

        // Associations from CakePHP 2
        $this->belongsTo('Events', ['foreignKey' => 'event_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('event_id');
        $validator->allowEmptyString('eventplayer_1');
        $validator->allowEmptyString('eventplayer_2');
        $validator->allowEmptyString('keyframe');
        $validator->allowEmptyString('reporttype');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['event_id'], 'Events'), [
            'errorField' => 'event_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
