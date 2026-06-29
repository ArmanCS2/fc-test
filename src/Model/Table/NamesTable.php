<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class NamesTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('names');
    }

    public function getRandomByType(string $type, ?string $fallback = null): ?string
    {
        $row = $this->find()
            ->select(['name'])
            ->where(['type' => $type])
            ->orderBy('RAND()')
            ->enableHydration(false)
            ->first();

        return $row['name'] ?? $fallback;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('type');
        $validator->allowEmptyString('name')->maxLength('name', 30);

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
