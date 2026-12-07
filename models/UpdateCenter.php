<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "update_center".
 *
 * @property int $id
 * @property string $code
 * @property int $install
 * @property string|null $params
 * @property string $created_at
 * @property string|null $updated_at
 */
class UpdateCenter extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'update_center';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code'], 'required'],
            [['install'], 'integer'],
            [['params'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['code'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'code' => 'Code',
            'install' => 'Install',
            'params' => 'Params',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
