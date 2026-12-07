<?php


namespace app\components;

use Yii;
use app\models\AppConfig;

class PrintBarApi extends PrintBar
{
    public $config = [];
    public $config_path = '@app/api_config.json';
    public $cache_time = 60 * 60; //кеширование на 1 час
    public $cache_methods = [
        'getTypes',
        'getSizes',
        'getCollections',
        'getCatalogCollections',
        'getProducts',
        'getCatalog',
        'getTypeCharacteristic',
        'getShopData'
    ];

    public function __construct()
    {
        $this->config = AppConfig::find()->where(['id' => '1'])->asArray()->one();
        parent::__construct($this->getConfig('shop_id'),$this->getConfig('api_key'));
    }

    public function request($method, $params = [])
    {
        if(in_array($method,$this->cache_methods)){
            $cache  = Yii::$app->cache;
            $key = 'api_'.$method.json_encode($params);
            $data = $cache->get($key);
            if ($data === false) {
                $data = parent::request($method, $params);
                $cache->set($key, $data,$this->cache_time);
            }
            return $data;
        }
        return parent::request($method, $params);
    }

    public function getConfig($param,$default='')
    {
        if(!empty($this->config[$param])){
            return $this->config[$param];
        }
        return $default;
    }

}