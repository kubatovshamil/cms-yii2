<?php


namespace app\modules\cms\controllers;

use app\components\PrintBarApi;
use app\models\Types;
use app\models\Prices;
use app\components\ManagePrice;

class PriceManagementController extends Controller
{
    public function actionIndex()
    {
        $types = ManagePrice::getPriceData();
        return $this->render('index',[
            'types' => $types
        ]);
    }

    public function actionStorePrices()
    {
        if(!empty(\Yii::$app->request->post('price'))){
            foreach (\Yii::$app->request->post('price') as $price){
                Prices::addOrUpdate($price['id_type'],$price);
            }
            return $this->redirect(['index']);
        }
    }
}