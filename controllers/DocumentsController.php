<?php


namespace app\controllers;
use Yii;

class DocumentsController extends Controller
{
    public function actionPolzovatelskoeSoglashenie()
    {
        return $this->render('@app/views/'.Yii::$app->params['theme'].'/documents/polzovatelskoe_soglashenie',[]);
    }
}