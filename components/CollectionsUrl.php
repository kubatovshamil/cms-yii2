<?php


namespace app\components;
use app\models\Collections;
use yii\web\UrlRule;

class CollectionsUrl extends UrlRule
{
    public $connectionID = '';
    public function init()
    {
        if ($this->name === null) {
            $this->name = __CLASS__;
        }
    }

    public function createUrl($manager, $route, $params)
    {
        return parent::createUrl($manager, $route, $params);
    }

    public function parseRequest($manager, $request)
    {
        $pathInfo = trim($request->getPathInfo(),'/');
        $pathInfo = explode('/',$pathInfo);
        if(!empty($pathInfo[0])){
            $model = Collections::findOne([
                'url' => $pathInfo[0]
            ]);
            if(!$model){
                $model = Collections::findOne([
                    'ident' => $pathInfo[0]
                ]);
            }
            if($model){
                return [
                    'products/collections',
                    [
                        'collection' => $pathInfo[0]
                    ]
                ];
            }
        }
        return false;  // это правило не подходит
    }
}