<?php

namespace app\models;
use Yii;
use app\components\PrintBarApi;
use yii\helpers\ArrayHelper;


/**
 * This is the model class for table "sizes".
 *
 * @property int $id_size
 * @property string $caption
 * @property string $rus_caption_men
 * @property string $rus_caption_wom
 * @property int $children
 * @property int $visible
 * @property int $sort
 * @property int $id_size_pb
 * @property string $created_at
 * @property string|null $updated_at
 */
class Sizes extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sizes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['caption', 'rus_caption_men', 'rus_caption_wom'], 'required'],
            [['children', 'visible', 'sort', 'id_size_pb'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['caption', 'rus_caption_men', 'rus_caption_wom'], 'string', 'max' => 10],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_size' => 'Id Size',
            'caption' => 'Caption',
            'rus_caption_men' => 'Rus Caption Men',
            'rus_caption_wom' => 'Rus Caption Wom',
            'children' => 'Children',
            'visible' => 'Visible',
            'sort' => 'Sort',
            'id_size_pb' => 'Id Size Pb',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public static function getPbSizes()
    {
        $api = new PrintBarApi();
        $sizes = $api->request('getSizes')->get();
        if($sizes){
            return $sizes;
        }
        return [];
    }

    public static function getSizesList()
    {
        $sizes = self::find()->select(['id_size','caption'])->all();
        return $sizes ? ArrayHelper::map($sizes,'id_size','caption') : [];
    }
}
