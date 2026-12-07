<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "characteristics_type".
 *
 * @property int $id
 * @property string $title
 * @property string $ident
 * @property string $description
 * @property int $is_array
 * @property int $active
 * @property int $sort
 */
class CharacteristicsType extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'characteristics_type';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'ident', 'description'], 'required'],
            [['description'], 'string'],
            [['active', 'sort','is_array'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['ident'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'ident' => 'Ident',
            'description' => 'Description',
            'active' => 'Active',
            'sort' => 'Sort',
        ];
    }
}
