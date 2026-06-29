<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class EventAnimPlayersTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('event_anim_players'); 

        // Associations from CakePHP 2
        $this->hasMany('EventPlayers', ['foreignKey' => 'eventanimplayer_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('position');
        $validator->allowEmptyString('foot');
        $validator->allowEmptyString('pspeed');
        $validator->allowEmptyString('pacc');
        $validator->allowEmptyString('speed');
        $validator->allowEmptyString('power');
        $validator->allowEmptyString('accuracy');
        $validator->allowEmptyString('dexterity');
        $validator->allowEmptyString('placekick');
        $validator->allowEmptyString('tackling');
        $validator->allowEmptyString('curve');
        $validator->allowEmptyString('balance');
        $validator->allowEmptyString('amenity');
        $validator->allowEmptyString('control');
        $validator->allowEmptyString('marking');
        $validator->allowEmptyString('playmaking');
        $validator->allowEmptyString('teamwork');
        $validator->allowEmptyString('stamina');
        $validator->allowEmptyString('confidence');
        $validator->allowEmptyString('wfaccuracy');
        $validator->allowEmptyString('wfusage');
        $validator->allowEmptyString('talent');
        $validator->allowEmptyString('gktake');
        $validator->allowEmptyString('gkthrow');
        $validator->allowEmptyString('gkhandle');
        $validator->allowEmptyString('gkreflex');
        $validator->allowEmptyString('form');
        $validator->allowEmptyString('cond');
        $validator->allowEmptyString('iscaptain');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
