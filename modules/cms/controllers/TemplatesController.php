<?php


namespace app\modules\cms\controllers;


class TemplatesController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }
}