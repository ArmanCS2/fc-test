<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class StadiaTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('stadia');
    
        // Associations from CakePHP 2
        $this->hasMany('DressingStadiumIds', ['foreignKey' => 'stadium_id', 'className' => 'Dressings']);
        $this->hasMany('PitchGrasses', ['foreignKey' => 'stadium_id']);
        $this->hasMany('MuseumStadiumIds', ['foreignKey' => 'stadium_id', 'className' => 'Museums']);
        $this->hasMany('RestaurantStadiumIds', ['foreignKey' => 'stadium_id', 'className' => 'Restaurants']);
        $this->hasMany('ScoreboardStadiumIds', ['foreignKey' => 'stadium_id', 'className' => 'Scoreboards']);
        $this->hasMany('SeatStadiumIds', ['foreignKey' => 'stadium_id', 'className' => 'Seats']);
        $this->hasMany('ParkingStadiumIds', ['foreignKey' => 'stadium_id', 'className' => 'Parkings']);
        $this->hasMany('UserStadiums', ['foreignKey' => 'stadium_id']);
}

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('name')->maxLength('name', 250);
        $validator->allowEmptyString('level')->maxLength('level', 1);
        $validator->allowEmptyString('capacity');
        $validator->allowEmptyString('ticket_price');
        $validator->allowEmptyString('maintenance_coin');
        $validator->allowEmptyString('maintenance_diamond');
        $validator->allowEmptyString('fee_coin');
        $validator->allowEmptyString('fee_diamond');
        $validator->allowEmptyString('rnd');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
