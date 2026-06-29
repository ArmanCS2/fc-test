<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class EventPlayersTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('event_players'); 

        // Associations from CakePHP 2
        $this->belongsTo('Events', ['foreignKey' => 'event_id']);
        $this->belongsTo('EventAnimPlayers', ['foreignKey' => 'eventanimplayer_id']);
    }

    public function getEventPlayers(int $eventId): array
    {
        return $this->find()
            ->select(['id', 'eventanimplayer_id', 'importance', 'verticalpos', 'horizontalpos', 'gname'])
            ->where(['event_id' => $eventId])
            ->enableHydration(false)
            ->all()
            ->toList();
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('event_id');
        $validator->allowEmptyString('eventanimplayer_id');
        $validator->allowEmptyString('gname');
        $validator->allowEmptyString('importance');
        $validator->allowEmptyString('verticalpos');
        $validator->allowEmptyString('horizontalpos');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['event_id'], 'Events'), [
            'errorField' => 'event_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['eventanimplayer_id'], 'EventAnimPlayers'), [
            'errorField' => 'eventanimplayer_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
