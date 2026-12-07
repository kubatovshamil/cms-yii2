<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "prices".
 *
 * @property int $id
 * @property int|null $id_price
 * @property int|null $id_type
 * @property int|null $price
 * @property int|null $old_price
 * @property int|null $discount
 * @property int|null $kit
 * @property string|null $id_products
 * @property string|null $created_at
 * @property string|null $updated_at
 */
class Prices extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'prices';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_price', 'id_type', 'price', 'old_price', 'discount', 'kit'], 'integer'],
            [['id_products','created_at','updated_at'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_price' => 'Id Price',
            'id_type' => 'Id Type',
            'price' => 'Price',
            'old_price' => 'Old Price',
            'discount' => 'Discount',
            'kit' => 'Kit',
            'id_products' => 'Id Products',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public static function getPricesList()
    {
        $list = [];
        $list_db = self::find()->asArray()->all();
        if(!empty($list_db)){
            foreach ($list_db as $li){
                $list[$li['id_type']] = $li;
            }
        }
        return $list;
    }

    public static function addOrUpdate($id_type,$data)
    {
        $price = self::findOne(['id_type' => $id_type]);
        if(!$price){
            $price = new Prices();
        }else{
            $price->updated_at = date('Y-m-d H:i:s');
        }
        $price->id_type = $id_type;
        $price->price = !empty($data['price']) ? $data['price'] : '';
        $price->old_price = !empty($data['old_price']) ? $data['old_price'] : '';
        $price->discount = !empty($data['discount']) ? $data['discount'] : '';
        $price->save(false);
    }
}
