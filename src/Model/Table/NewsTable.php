<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;


class NewsTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('news');
    }

    public function findForStore(string $storename, string $version): array
    {
        $rows = $this->find()
            ->where([
                'News.storename LIKE' => '%' . $storename . '%',
                'News.version <='       => $version,
            ])
            ->limit(4)
            ->enableHydration(false)
            ->all()
            ->toList();

        $news = [];
        foreach ($rows as $row) {
            $news[] = $row;
        }

        return $news;
    }

    public function findAllLegacy(): array
    {
        $rows = $this->find()
            ->enableHydration(false)
            ->all()
            ->toList();

        $out = [];
        foreach ($rows as $row) {
            $out[] = ['News' => $row];
        }

        return $out;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('storename')->maxLength('storename', 50);
        $validator->allowEmptyString('version')->maxLength('version', 25);
        $validator->allowEmptyString('title')->maxLength('title', 100);
        $validator->allowEmptyString('content');
        $validator->allowEmptyString('image_url')->maxLength('image_url', 255);
        $validator->allowEmptyString('intent')->maxLength('intent', 100);
        $validator->allowEmptyString('extra')->maxLength('extra', 255);
        $validator->allowEmptyString('intentaction')->maxLength('intentaction', 100);

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
