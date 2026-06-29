<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class LogoAssetBundlesTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('logo_asset_bundles');     }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('bundle_id')->maxLength('bundle_id', 100);
        $validator->allowEmptyString('platform')->maxLength('platform', 30);
        $validator->allowEmptyString('url')->maxLength('url', 512);
        $validator->allowEmptyString('hash128')->maxLength('hash128', 64);
        $validator->allowEmptyString('crc');
        $validator->allowEmptyString('version');
        $validator->allowEmptyString('size_bytes');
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
