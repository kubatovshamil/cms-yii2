<?php


namespace app\modules\cms\controllers;
use Yii;

class CustomizeIndexingController extends Controller
{
    public function actionIndex()
    {
        if(Yii::$app->request->isPost){
            $action = Yii::$app->request->post('action');
            switch ($action){
                case 'save_custom_robots':
                    file_put_contents(Yii::getAlias('@app/web/robots.txt'),Yii::$app->request->post('file_content'));
                    break;
                case 'save_custom_sitemap':
                    file_put_contents(Yii::getAlias('@app/web/sitemap.xml'),Yii::$app->request->post('file_content'));
                    break;
            }
            return $this->redirect(['index']);
        }
        return $this->render('index');
    }
}