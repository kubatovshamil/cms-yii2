<?php


namespace app\components;
use app\models\StaticPages;
use yii\web\UrlRule;

class StaticPagesUrl extends UrlRule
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
            $model = StaticPages::findOne([
                'ident' => $pathInfo[0]
            ]);
            if($model){
                return [
                    'page/page-by-model',
                    [
                        'model' => $model
                    ]
                ];
            }
        }
        return false;  // это правило не подходит
    }
}