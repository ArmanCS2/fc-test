<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\ORM\Locator\LocatorAwareTrait;

class IssueTracksTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('issue_tracks');
        $this->belongsTo('Issues', ['foreignKey' => 'issue_id']);
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
    }

    public function saveReply(int $userId, int $issueId, string $content, int $state): void
    {
        $this->save($this->newEntity([
            'issue_id' => $issueId,
            'user_id'  => $userId,
            'content'  => $content,
            'date'     => time(),
        ]));

        $this->fetchTable('Issues')->changeIssueState($issueId, $state);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('issue_id');
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('content');
        $validator->allowEmptyString('date');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['issue_id'], 'Issues'), [
            'errorField' => 'issue_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
