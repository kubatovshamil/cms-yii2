<?php


namespace app\modules\cms\controllers;

use Yii;
use app\components\Helper;

class CustomizeCssJsController extends Controller
{
    public function actionIndex()
    {
        if(Yii::$app->request->isPost){
            $action = Yii::$app->request->post('action');
            switch ($action){
                case 'save_custom_css':
                    file_put_contents(Yii::getAlias('@app/web/css/custom.css'),Yii::$app->request->post('file_content'));
                break;
                case 'save_custom_js':
                    file_put_contents(Yii::getAlias('@app/web/js/custom.js'),Yii::$app->request->post('file_content'));
                break;
            }
            return $this->redirect(['index']);
        }
        return $this->render('index');
    }
}