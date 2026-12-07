<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "order_products".
 *
 * @property int $id
 * @property int $id_product
 * @property int $id_order
 * @property int $id_sex
 * @property int $id_size
 * @property float $price
 * @property int $quantity
 * @property string|null $dops
 * @property string $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 * @property int $is_deleted
 */
class OrderProducts extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order_products';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_product', 'id_order', 'id_sex', 'id_size'], 'required'],
            [['id_product', 'id_order', 'id_sex', 'id_size', 'quantity', 'is_deleted'], 'integer'],
            [['price'], 'number'],
            [['dops'], 'string'],
            [['created_at', 'updated_at', 'deleted_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_product' => 'Id Product',
            'id_order' => 'Id Order',
            'id_sex' => 'Id Sex',
            'id_size' => 'Id Size',
            'price' => 'Price',
            'quantity' => 'Quantity',
            'dops' => 'Dops',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'deleted_at' => 'Deleted At',
            'is_deleted' => 'Is Deleted',
        ];
    }

    public function getProduct()
    {
        $product = PrintProducts::findOne(['id_product_pb'=>$this->id_product]);
        return $product;
    }

    public static function addProduct(array $data)
    {
        $product = new OrderProducts();
        $product->id_product = $data['id_product'];
        $product->id_order = $data['id_order'];
        $product->id_sex = $data['id_sex'];
        $product->id_size = $data['id_size'];
        $product->price = $data['price'];
        $product->quantity = $data['quantity'];
        $product->dops = $data['dops'];
        $product->save(false);
        return $product;
    }
}
