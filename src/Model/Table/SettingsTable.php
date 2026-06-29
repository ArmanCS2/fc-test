<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class SettingsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('settings');
    }

    /**
     * @return mixed
     */
    public function getSetting(string $name)
    {
        $row = $this->find()->select(['value'])->where(['title' => $name])->first();
        return $row ? $row->get('value') : null;
    }

    /**
     * @param int|string $value
     * @return int|string
     */
    public function setSetting(string $title, $value)
    {
        if (!$this->updateAll(['value' => (string)$value], ['title' => $title])) {
            throw new \RuntimeException('Failed to update setting: ' . $title);
        }

        return $value;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('title')->maxLength('title', 15);
        $validator->allowEmptyString('value')->maxLength('value', 25);

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
