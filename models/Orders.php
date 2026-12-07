<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orders".
 *
 * @property int $id_order
 * @property string $number
 * @property int|null $status
 * @property string|null $phone
 * @property string|null $email
 * @property string $name
 * @property string|null $delivery
 * @property float $delivery_cost
 * @property string|null $comment
 * @property string|null $address
 * @property string|null $address_detail
 * @property float $total_sum
 * @property string|null $payment_link
 * @property string $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 * @property int $is_deleted
 */
class Orders extends \yii\db\ActiveRecord
{
    public static $getStatusesData = [
        '1' => 'Новый'
    ];

    public static $getDeliveriesData = [
        1 =>  'Доставка СДЕК',
        2 =>  'Самовывоз',
        3 =>  'Почта России',
        4 =>  'Доставка DPD',
        5 =>  'EMS',
        6 =>  'Самовывоз Центральный Офис',
        7 =>  'Самовывоз Ногинск',
        8 =>  'ДРХ Сервис',
        9 =>  'Алем ТАТ',
        10 => 'Доставка USA',
        11 => 'DPD Поволжье',
        12 => 'Пятерочка',
    ];
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'orders';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['number', 'name'], 'required'],
            [['status', 'is_deleted'], 'integer'],
            [['delivery_cost', 'total_sum'], 'number'],
            [['comment', 'address_detail', 'payment_link'], 'string'],
            [['created_at', 'updated_at', 'deleted_at'], 'safe'],
            [['number', 'phone'], 'string', 'max' => 50],
            [['email'], 'string', 'max' => 192],
            [['name', 'address'], 'string', 'max' => 255],
            [['delivery'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_order' => 'ID',
            'number' => 'Номер',
            'status' => 'Статус',
            'phone' => 'Телефон',
            'email' => 'Email',
            'name' => 'ФИО',
            'delivery' => 'Доставка',
            'delivery_cost' => 'Сумма доставки',
            'comment' => 'Комментарий',
            'address' => 'Адрес',
            'address_detail' => 'Address Detail',
            'total_sum' => 'Сумма',
            'payment_link' => 'Ссылка на оплату',
            'created_at' => 'Создан',
            'updated_at' => 'Обновлен',
            'deleted_at' => 'Удален',
            'is_deleted' => 'Is Deleted',
        ];
    }

    public function getProducts()
    {
        $products = OrderProducts::find()->where(['id_order'=>$this->id_order])->all();
        return $products;
    }

    public static function addOrder($data){
        if(!empty($data['number'])){
            $order = Orders::findOne(['number'=>$data['number']]);
            if(!$order){
                $order = new Orders();
            }
        }else{
            $order = new Orders();
        }
        $order->number = !empty($data['number']) ? $data['number'] : '';
        $order->status = !empty($data['status']) ? $data['status'] : 1;
        $order->phone = !empty($data['phone']) ? $data['phone'] : '';
        $order->email = !empty($data['email']) ? $data['email'] : '';
        $order->name = !empty($data['name']) ? $data['name'] : '';
        $order->delivery = !empty($data['delivery']) ? $data['delivery'] : '';
        $order->delivery_cost = !empty($data['delivery_cost']) ? (int) $data['delivery_cost'] : 0;
        $order->comment = !empty($data['comment']) ? $data['comment'] : '';
        $order->address = !empty($data['address']) ? $data['address'] : '';
        $order->address_detail = !empty($data['address_detail']) ? json_encode($data['address_detail']) : '';
        $order->total_sum = !empty($data['total_sum']) ? (int) $data['total_sum'] : 0;
        $order->payment_link = !empty($data['payment_link']) ? $data['payment_link'] : '';
        $order->save(false);
        return $order;
    }

    public static function addOrderProducts(Orders $order,array $products){
        OrderProducts::deleteAll(['id_order'=>$order->id_order]);
        if(!empty($products)){
            foreach ($products as $product){
                OrderProducts::addProduct([
                    'id_product' => $product['id_product'],
                    'id_order' => $order->id_order,
                    'id_sex' => $product['sex'],
                    'id_size' => $product['size'],
                    'price' => $product['price'],
                    'quantity' => $product['count'],
                    'dops' => json_encode($product['dops']),
                ]);
            }
        }
    }
}
