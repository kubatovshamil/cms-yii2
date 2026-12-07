<?php

namespace app\models;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "print_products".
 *
 * @property int $id_product
 * @property int $id_product_pb
 * @property int $id_print
 * @property int $id_print_pb
 * @property string $art
 * @property int $id_type
 * @property int $id_sex
 * @property string|null $m_photo
 * @property string|null $b_photo
 * @property int $price
 * @property int $old_price
 * @property string $ident
 * @property int $visible
 * @property int $is_my_product
 * @property int $sort
 * @property string $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 * @property int $is_deleted
 * @property int $is_main_page
 * @property string|null $url
 * @property string|null $title
 * @property string|null $h1
 * @property string|null $keywords
 * @property string|null $content
 * @property string|null $description
 * @property string|null $colors_ar
 */
class PrintProducts extends \yii\db\ActiveRecord
{
    public $discount;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'print_products';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_product_pb', 'art', 'id_type', 'id_sex', 'price', 'old_price', 'ident', 'id_print','id_print_pb'], 'required'],
            [['id_product_pb', 'id_type', 'id_sex', 'price', 'old_price', 'visible', 'sort', 'is_deleted','id_print','id_print_pb','type_child'], 'integer'],
            [['created_at', 'updated_at', 'deleted_at','b_photo'], 'safe'],
            [['art'], 'string', 'max' => 100],
            [['m_photo', 'ident'], 'string', 'max' => 255],
            [['url', 'title','h1'], 'string', 'max' => 255],
            [['keywords', 'content','description','colors_ar'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_product' => 'Id Product',
            'id_product_pb' => 'Id Product Pb',
            'art' => 'Артикул',
            'id_type' => 'Тип',
            'id_sex' => 'Пол',
            'm_photo' => 'M Photo',
            'b_photo' => 'B Photo',
            'price' => 'Цена',
            'old_price' => 'Старая Цена',
            'ident' => 'Ident',
            'visible' => 'Показывать',
            'sort' => 'Сортировка',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'deleted_at' => 'Deleted At',
            'is_deleted' => 'Is Deleted',
            'id_my_collection' => 'Коллекция'
        ];
    }

    /**
     * @param array $products
     * @param int $is_my_product
     * @return array|\yii\db\ActiveRecord[]
     */
    public static function getPrintProductsInPrintBar(array $products,$is_my_product=0)
    {
        $ids = [];
        if(!empty($products)){
            foreach ($products as $product) {
                $ids[] = $product['id_product'];
            }
            $products = self::find()->where([
                'is_deleted'=> 0,
                'is_my_product'=> $is_my_product
            ])->andWhere(['id_product_pb'=>$ids])->asArray()->all();
        }
        return $products ? $products : [];
    }

    public static function getCollectionsCount()
    {
         $res_db = self::find()
            ->select([
                Prints::tableName().'.id_collection_pb',
                'COUNT('.self::tableName().'.id_product) AS length'
            ])
            ->leftJoin(Prints::tableName(),self::tableName().'.id_print='.Prints::tableName().'.id_print')
            ->groupBy([Prints::tableName().'.id_collection_pb'])
            ->asArray()
            ->all();
         return $res_db ? ArrayHelper::map($res_db,'id_collection_pb','length') : [];
    }
}
