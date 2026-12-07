<?php


namespace app\components\GeoIp;
use app\components\StrHelper;
use Yii;

class GeoIp
{
    public static function getRecord($ip='')
    {
        if(!$ip) $ip = Yii::$app->request->userIP;
        $data = [
            'ip' => $ip,
            'country' => '',
            'city' => '',
            'region' => '',
            'api' => ''
        ];
        $record = (new IpGeoBase())->getRecord($ip);
        if(!empty($record) && is_array($record)){
            $record = StrHelper::iconvArrValues($record,'CP1251','UTF-8');
            $data['country'] = !empty($record['cc']) ? strtolower($record['cc']) : '';
            $data['city'] = !empty($record['city']) ? $record['city'] : '';
            $data['region'] = !empty($record['region']) ? $record['region'] : '';
            $data['api'] = 'IpGeoBase';
        }
        if(empty($data['city'])){
            $record = (new SxGeo())->getCity($ip);
            $data['country'] = !empty($record['country']) ? strtolower($record['country']['iso']) : '';
            $data['city'] = !empty($record['city']) ? $record['city']['name_ru'] : '';
            $data['region'] = !empty($record['region']) ? $record['region']['name_ru'] : '';
            $data['api'] = 'SxGeo';
        }
        return $data;
    }
}