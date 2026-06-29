<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ShopItem Entity
 *
 * @property int $id
 * @property string $itemtype
 * @property string $itemname
 * @property string $storeid
 * @property int $diamond
 * @property int $discount
 * @property int $price
 * @property int $priceafterdiscount
 * @property string $currency
 * @property string $storename
 * @property string|null $building
 */
class ShopItem extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'itemtype' => true,
        'itemname' => true,
        'storeid' => true,
        'diamond' => true,
        'discount' => true,
        'price' => true,
        'priceafterdiscount' => true,
        'currency' => true,
        'storename' => true,
        'building' => true,
    ];
}
