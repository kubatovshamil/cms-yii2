<?php


namespace app\components\GeoIp;
use yii\httpclient\Client;

class SxGeo {
    public $url = 'http://api.sypexgeo.net/json/';
    public function getCity($ip)
    {
        $client = new Client();
        $resp = $client->createRequest()->setHeaders([
            'Accept: application/json',
            'Content-Type: application/json',
        ])->setUrl($this->url.$ip)->send();
        return $resp->getData();
    }
}