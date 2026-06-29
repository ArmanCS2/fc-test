<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class CrossPromotionTrackersTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('cross_promotion_trackers');     }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('link')->maxLength('link', 255);
        $validator->allowEmptyString('package')->maxLength('package', 80);
        $validator->allowEmptyString('video')->maxLength('video', 50);
        $validator->allowEmptyString('event')->maxLength('event', 50);
        $validator->allowEmptyString('shortLink')->maxLength('shortLink', 100);
        $validator->allowEmptyString('active');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
