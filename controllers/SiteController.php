<?php

namespace app\controllers;
use app\models\SiteSeo;
use Yii;
use app\models\ProductSearch;

class SiteController extends Controller
{
    public function actionIndex()
    {
        $searchData = new ProductSearch();
        $catalog = $searchData->search([
            'ProductSearch' => [
                'is_main_page' => 1,
                'visible' => 1
            ]
        ],$this->per_page);
        SiteSeo::catalogMetaData();
        return $this->getTemplate($catalog);
    }

    public function actionError()
    {
        return $this->render('_404');
    }
}
