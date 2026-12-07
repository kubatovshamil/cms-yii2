<?php

namespace app\models;

use Yii;
use app\components\PrintBarApi;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "types".
 *
 * @property int $id_type
 * @property string $caption
 * @property string $scaption
 * @property string $ident
 * @property string $part_art
 * @property string|null $wom_sizes
 * @property string|null $men_sizes
 * @property string|null $children_sizes
 * @property int $child
 * @property int $weight
 * @property int $visible
 * @property int $sort
 * @property int $id_type_pb
 * @property string $created_at
 * @property string|null $updated_at
 */
class Types extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'types';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['caption', 'ident'], 'required'],
            [['child', 'weight', 'visible', 'sort', 'id_type_pb'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['caption', 'ident', 'wom_sizes', 'men_sizes'], 'string', 'max' => 255],
            [['part_art'], 'string', 'max' => 10],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_type' => 'Id Type',
            'caption' => 'Caption',
            'ident' => 'Ident',
            'wom_sizes' => 'Wom Sizes',
            'men_sizes' => 'Men Sizes',
            'child' => 'Child',
            'weight' => 'Weight',
            'visible' => 'Visible',
            'sort' => 'Sort',
            'id_type_pb' => 'Id Type Pb',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public static function getPbTypes()
    {
        $api = new PrintBarApi();
        $types = $api->request('getTypes')->get();
        if(!empty($types) && !isset($types['errors'])){
            return $types;
        }
        return [];
    }

    public static function getTypesList()
    {
        $types = self::find()->select(['id_type','scaption'])->all();
        return $types ? ArrayHelper::map($types,'id_type','scaption') : [];
    }

    public static function getByIdent($ident,$visible=true)
    {
        $find = [
            'ident'=>$ident,
        ];
        if($visible) $find['visible'] = '1';
        return self::findOne($find);
    }
}
