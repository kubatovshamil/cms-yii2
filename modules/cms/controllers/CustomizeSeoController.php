<?php


namespace app\modules\cms\controllers;


use app\models\SiteSeo;
use Yii;

class CustomizeSeoController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionStore()
    {
        $seo_data = Yii::$app->request->post('seo');
        if($seo_data && is_array($seo_data)){
            foreach ($seo_data as $key => $seo){
                $db_seo = SiteSeo::findOne([
                    'intended' => $key
                ]);
                if($db_seo){
                    $db_seo->updated_at = date('Y-m-d H:i:s');
                }else{
                    $db_seo = new SiteSeo();
                }
                $db_seo->intended = $key;
                $db_seo->title = $seo['title'];
                $db_seo->keywords = $seo['keywords'];
                $db_seo->description = $seo['description'];
                $db_seo->h1 = $seo['h1'];
                $db_seo->save(false);
            }
        }
        return $this->redirect(['index']);
    }

    public function actionTest()
    {
        $tags = SiteSeo::getMetaTags('product',[
            'title' => [
                '{$type_caption}' => 'Футболка',
                '{$sex}' => 'Мужчин',
                '{$print_caption}' => 'Медведь-боксер',
                '{$art}' => 'VSY-780159-hud-2',
                '{$siteName}' => 'BMW SHOP'
            ]
        ]);

        echo '<pre>';
        print_r($tags);exit();
    }
}