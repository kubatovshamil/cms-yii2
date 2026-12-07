<?php


namespace app\components;


use app\models\Types;
use app\models\Prices;
use yii\helpers\ArrayHelper;

class ManagePrice
{
    public $prices_list = [];

    public function __construct()
    {
        $this->setPricesList();
    }

    public function setPricesList()
    {
        $list =  Prices::find()->asArray()->all();
        if(!empty($list)){
            foreach ($list as $price){
                $this->prices_list[$price['id_type']] = $price;
            }
        }
    }

    public function getLabels()
    {
        return [
            'id_type' => [
                'title' => 'ID типа',
                'visible' => true
            ],
            'caption' => [
                'title' => 'Тип',
                'visible' => true
            ],
            'price' => [
                'title' => 'Новая цена',
                'visible' => true
            ],
            'old_price' => [
                'title' => 'Старая цена',
                'visible' => true
            ],
            'discount' => [
                'title' => 'Скидка %',
                'visible' => true
            ],
            'kit' => [
                'title' => 'Комплект',
                'visible' => false
            ],
            'id_products' => [
                'title' => 'ID продуктов',
                'visible' => false
            ],
            'created_at' => [
                'title' => 'Дата создания',
                'visible' => false
            ],
            'updated_at' => [
                'title' => 'Дата обновления',
                'visible' => false
            ],
        ];
    }

    public static function getPriceData()
    {

        $types = Types::find()->select([
            'types.id_type',
            'types.caption',
            'prices.price',
            'prices.old_price',
            'prices.discount',
            'prices.kit',
            'prices.id_products',
            'prices.created_at',
            'prices.updated_at'
        ])->leftJoin('prices','types.id_type=prices.id_type')->asArray()->all();

        return $types;
    }

    public function getProductPrice($product)
    {
        if(is_array($product)){
            $product['discount'] = 0;
            $product = (object) $product;
        }
        $product->discount = 0;
        $price_list = !empty($this->prices_list[$product->id_type]) ? $this->prices_list[$product->id_type] : false;
        if($price_list){
            $product->price = !empty($price_list['price']) ? $price_list['price'] : $product->price;
            $product->old_price = !empty($price_list['old_price']) ? $price_list['old_price'] : $product->old_price;
            $product->discount = !empty($price_list['discount']) ? $price_list['discount'] : $product->discount;
            if(!$product->discount && $product->old_price){
                $product->discount = (($product->old_price - $product->price) / $product->old_price) * 100;
                $product->discount = ceil($product->discount);
            }
        }
        return $product;
    }
}