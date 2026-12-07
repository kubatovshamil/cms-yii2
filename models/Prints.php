<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "prints".
 *
 * @property int $id_print
 * @property int $id_print_pb
 * @property string $caption
 * @property string $dop_caption
 * @property string $art
 * @property int $id_collection_pb
 * @property int $id_parent_collection_pb
 * @property int $is_my_print
 * @property int id_my_collection
 * @property int id_my_parent_collection
 * @property int $is18plus
 * @property string|null $date_bp
 * @property int $visible
 * @property int $sort
 * @property string $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 * @property int $is_deleted
 */
class Prints extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'prints';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_print_pb', 'caption', 'dop_caption', 'art', 'id_collection_pb', 'id_parent_collection_pb'], 'required'],
            [['id_print_pb', 'id_collection_pb', 'id_parent_collection_pb', 'is18plus', 'visible', 'sort', 'is_deleted'], 'integer'],
            [['date_bp', 'created_at', 'updated_at', 'deleted_at'], 'safe'],
            [['caption', 'dop_caption'], 'string', 'max' => 255],
            [['art'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_print' => 'Id Print',
            'id_print_pb' => 'Id Print Pb',
            'caption' => 'Caption',
            'dop_caption' => 'Dop Caption',
            'art' => 'Art',
            'id_collection_pb' => 'Id Collection Pb',
            'id_parent_collection_pb' => 'Id Parent Collection Pb',
            'is18plus' => 'Is18plus',
            'date_bp' => 'Date Bp',
            'visible' => 'Visible',
            'sort' => 'Sort',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'deleted_at' => 'Deleted At',
            'is_deleted' => 'Is Deleted',
        ];
    }
}
