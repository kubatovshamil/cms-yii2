<?php


namespace app\components;
use app\models\PrintProducts;
use yii\web\UrlRule;

class ProductUrl extends UrlRule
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
        if(!empty($pathInfo[0]) && $pathInfo[0] == 'product'){
            if(!empty($pathInfo[1]) && in_array($pathInfo[1],['men','woman','boy','girl'])){
                if(!empty($pathInfo[2])){
                    return [
                        'product/sex-ident',
                        [
                            'sex' => $pathInfo[1],
                            'ident' => $pathInfo[2]
                        ]
                    ];
                }
            }else{
                if(!empty($pathInfo[1]) && empty($pathInfo[2])){
                    return [
                        'product/product',
                        [
                            'ident' => $pathInfo[1]
                        ]
                    ];
                }
            }
        }else{
            if(!empty($pathInfo[0])){
                $model = PrintProducts::findOne([
                    'url' => $pathInfo[0]
                ]);
                if(!$model){
                    $model = PrintProducts::findOne([
                        'ident' => $pathInfo[0]
                    ]);
                }
                if($model){
                    return [
                        'product/product-by-model',
                        [
                            'model' => $model
                        ]
                    ];
                }
            }
        }
        return false;  // это правило не подходит
    }
}