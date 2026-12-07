<?php
namespace app\controllers;
use app\models\AppConfig;
use app\components\PrintBarApi;
use yii\data\Pagination;
use Yii;

class Controller extends \yii\web\Controller
{
    public $per_page = 40;
    protected $api;


    public function __construct($id, $module, $config = [])
    {
        $this->api = new PrintBarApi();
        parent::__construct($id, $module, $config);
    }

    public function beforeAction($action)
    {

        $conf = AppConfig::findOne(['id'=>1]);
        Yii::$app->params['theme'] = $conf->theme;
        $this->layout = Yii::getAlias('../'.Yii::$app->params['theme'].'/layouts/main');
        return parent::beforeAction($action);
    }

    public function getTemplate($catalog)
    {
        Yii::$app->params['top_block'] = true;
        return $this->render('@app/views/'.Yii::$app->params['theme'].'/products/products',[
            'products' => $catalog->getModels(),
            'pages'=> $catalog->getPagination()
        ]);
    }

    public function getPage()
    {
        $page = Yii::$app->request->get('page',1);
        return ($page - 1) * $this->per_page;
    }

    public function getCollectionByIdent($ident)
    {
        $collections = (new PrintBarApi())->request('getCollections')->get();
        if($collections){
            foreach ($collections as $collection){
                if(!empty($collection['sub_collections'])){
                    foreach ($collection['sub_collections'] as $sub_collection) {
                        if(isset($sub_collection['ident']) && $sub_collection['ident'] == $ident){
                            return $sub_collection;
                        }
                    }
                }
            }
        }
        return false;
    }

    public function getTypeByIdent($ident)
    {
        $types = (new PrintBarApi())->request('getTypes')->get();
        if($types){
            foreach ($types as $type){
                if(!empty($type['ident']) && $type['ident'] == $ident){
                    return $type;
                }
            }
        }
    }

    public function getPagination($count)
    {
        return new Pagination(['totalCount' => $count,'defaultPageSize'=>$this->per_page]);
    }

    public function redirectCollection($collection)
    {
        if($collection->url && $collection->ident == Yii::$app->request->getQueryParam('collection')){
            return $this->redirect('/'.Yii::$app->controller->id.'/'.$collection->url.'/', 301);
        }
    }

    public function redirectTypeCollection($type,$collection)
    {
        if($collection->url && $collection->ident == Yii::$app->request->getQueryParam('collection')){
            return $this->redirect('/'.Yii::$app->controller->id.'/collection/'.$type->ident.'/'.$collection->url.'/', 301);
        }
    }

    public function redirectSexProduct($product,$sex,$ident)
    {
        if($product->url && $product->ident == $ident){
            return $this->redirect('/'.Yii::$app->controller->id.'/'.$sex.'/'.$product->url.'/',301);
        }
    }

    public function redirectProduct($product,$ident)
    {
        if($product->url && $product->ident == $ident){
            return $this->redirect('/product/'.$product->url.'/',301);
        }
    }
}