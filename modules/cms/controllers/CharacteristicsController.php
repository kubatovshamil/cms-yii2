<?php


namespace app\modules\cms\controllers;
use app\models\Characteristics;

class CharacteristicsController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }
}