<?php
namespace app\modules\cms\controllers;

use app\components\PrintBarApi;
use yii\data\Pagination;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class Controller extends \yii\web\Controller
{
   public $layout = 'default';
   public $per_page = 50;
   protected $api;
   public function __construct($id, $module, $config = [])
   {
       $this->api = new PrintBarApi();
       parent::__construct($id, $module, $config);
   }

    public function beforeAction($action)
    {
        if(\Yii::$app->request->isAjax){
            \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        }
        if(\Yii::$app->user->isGuest && !in_array(\Yii::$app->controller->action->id,['login','logout'])){
            if(!\Yii::$app->request->isAjax){
                return $this->redirect('/cms/login/');
            }else{
                \Yii::$app->response->statusCode = 401;
                return ['success'=>false,'message'=>'401 Unauthorized'];
            }
        }
        return parent::beforeAction($action);
    }

    public function getPagination($count)
    {
        return new Pagination(['totalCount' => $count,'defaultPageSize'=>$this->per_page]);
    }

    public function getPage()
    {
        $page = \Yii::$app->request->get('page',1);
        return ($page - 1) * $this->per_page;
    }
}