<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "app_config".
 *
 * @property int $id
 * @property string|null $site_name
 * @property int|null $shop_id
 * @property string|null $api_key
 * @property string|null $css_prefix
 * @property string|null $theme
 * @property string|null $site_logo
 * @property string|null $site_about
 * @property string $created_at
 * @property string|null $updated_at
 */
class AppConfig extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'app_config';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['shop_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['site_name', 'api_key'], 'string', 'max' => 255],
            [['css_prefix','theme','site_logo'], 'string', 'max' => 50],
            [['site_about'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'site_name' => 'Site Name',
            'shop_id' => 'Shop ID',
            'api_key' => 'Api Key',
            'css_prefix' => 'Css Prefix',
			'theme' => 'Theme',
            'site_logo' => 'Site Logo',
            'site_about' => 'About',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
