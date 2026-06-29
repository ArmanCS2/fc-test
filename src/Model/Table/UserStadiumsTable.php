<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class UserStadiumsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_stadiums');
    
        // Associations from CakePHP 2
        $this->belongsTo('Stadiums', ['foreignKey' => 'stadium_id', 'className' => 'Stadia']);
        $this->belongsTo('PitchGrasses', ['foreignKey' => 'pitchgrass_id']);
        $this->belongsTo('Seats', ['foreignKey' => 'seat_id']);
        $this->belongsTo('Restaurants', ['foreignKey' => 'restaurant_id']);
        $this->belongsTo('Scoreboards', ['foreignKey' => 'scoreboard_id']);
        $this->belongsTo('Dressings', ['foreignKey' => 'dressing_id']);
        $this->belongsTo('Museums', ['foreignKey' => 'museum_id']);
        $this->belongsTo('Parkings', ['foreignKey' => 'parking_id']);
        $this->hasMany('UserBuildings', ['foreignKey' => 'userstadium_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('stadium_id');
        $validator->allowEmptyString('pitchgrass_id');
        $validator->allowEmptyString('seat_id');
        $validator->allowEmptyString('restaurant_id');
        $validator->allowEmptyString('scoreboard_id');
        $validator->allowEmptyString('dressing_id');
        $validator->allowEmptyString('museum_id');
        $validator->allowEmptyString('parking_id');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['stadium_id'], 'Stadiums'), [
            'errorField' => 'stadium_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['pitchgrass_id'], 'PitchGrasses'), [
            'errorField' => 'pitchgrass_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['seat_id'], 'Seats'), [
            'errorField' => 'seat_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['restaurant_id'], 'Restaurants'), [
            'errorField' => 'restaurant_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['scoreboard_id'], 'Scoreboards'), [
            'errorField' => 'scoreboard_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['dressing_id'], 'Dressings'), [
            'errorField' => 'dressing_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['museum_id'], 'Museums'), [
            'errorField' => 'museum_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['parking_id'], 'Parkings'), [
            'errorField' => 'parking_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
