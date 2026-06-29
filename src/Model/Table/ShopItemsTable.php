<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class ShopItemsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('shop_items');     }

    public function getItem(string $productId, string $storename): ?array
    {
        $row = $this->find()
            ->where(['storeid' => $productId, 'storename' => $storename])
            ->enableHydration(false)
            ->first();

        return $row ?: null;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('itemtype');
        $validator->allowEmptyString('itemname')->maxLength('itemname', 100);
        $validator->allowEmptyString('storeid')->maxLength('storeid', 100);
        $validator->allowEmptyString('diamond');
        $validator->allowEmptyString('discount');
        $validator->allowEmptyString('price');
        $validator->allowEmptyString('priceafterdiscount');
        $validator->allowEmptyString('currency');
        $validator->allowEmptyString('storename');
        $validator->allowEmptyString('building')->maxLength('building', 100);

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
