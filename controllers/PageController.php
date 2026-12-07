<?php


namespace app\controllers;
use app\models\StaticPages;
use Yii;

class PageController extends Controller
{
    public $meta_tags = '';

    public function actionPage($ident)
    {
        if($ident){
            $page = StaticPages::findOne([
                'ident' => $ident
            ]);
            if($page){
                Yii::$app->params['seo_meta_tags'] = !empty($page->meta) ? unserialize($page->meta) : '';
                return $this->render('@app/views/'.Yii::$app->params['theme'].'/page/page',[
                    'page' => $page
                ]);
            }
        }
        throw new \yii\web\NotFoundHttpException();
    }

    public function actionPageByModel($model)
    {
        Yii::$app->params['seo_meta_tags'] = !empty($model->meta) ? unserialize($model->meta) : '';
        return $this->render('@app/views/'.Yii::$app->params['theme'].'/page/page',[
            'page' => $model
        ]);
    }
}