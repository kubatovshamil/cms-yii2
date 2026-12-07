<?php


namespace app\models;
use yii\base\Model;

class ConfigModel extends Model
{
    public $site_name;
    public $shop_id;
    public $api_key;

    public function rules()
    {
        return [
            [['site_name','shop_id','api_key'],'required'],
        ];
    }
}