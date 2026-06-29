<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class NotificationTasksTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('notification_tasks');     }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('job_id')->maxLength('job_id', 5);
        $validator->allowEmptyString('user_ids');
        $validator->allowEmptyString('time')->maxLength('time', 128);
        $validator->allowEmptyString('is_done');
        $validator->allowEmptyString('type')->maxLength('type', 127);
        $validator->allowEmptyString('extra')->maxLength('extra', 100);
        $validator->allowEmptyString('title')->maxLength('title', 255);
        $validator->allowEmptyString('content');
        $validator->allowEmptyString('sent_num');
        $validator->allowEmptyString('error');
        $validator->allowEmptyString('ok');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
