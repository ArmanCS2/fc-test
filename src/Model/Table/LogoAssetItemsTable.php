<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class LogoAssetItemsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('logo_asset_items');     }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('item_id')->maxLength('item_id', 100);
        $validator->allowEmptyString('item_type')->maxLength('item_type', 50);
        $validator->allowEmptyString('category');
        $validator->allowEmptyString('platform')->maxLength('platform', 30);
        $validator->allowEmptyString('bundle_id')->maxLength('bundle_id', 100);
        $validator->allowEmptyString('asset_name')->maxLength('asset_name', 150);
        $validator->allowEmptyString('front_asset_name')->maxLength('front_asset_name', 150);
        $validator->allowEmptyString('texture_array_json');
        $validator->allowEmptyString('colors_json');
        $validator->allowEmptyString('depth');
        $validator->allowEmptyString('front_depth');
        $validator->allowEmptyString('can_be_none');
        $validator->allowEmptyString('use_base_color_index');
        $validator->allowEmptyString('sort_order');
        $validator->allowEmptyString('enabled');
        $validator->allowEmptyString('created_at');
        $validator->allowEmptyString('updated_at');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
