<?php


namespace app\controllers;
use app\models\Collections;
use app\models\ProductSearch;
use app\models\SiteSeo;
use app\models\Types;
use Yii;

class ProductsWomanController extends Controller
{
    public function actionIndex(){
        $searchData = new ProductSearch();
        $catalog = $searchData->search([
            'ProductSearch' => [
                'id_sex'  => 1,
                'visible' => 1
            ]
        ],$this->per_page);
        SiteSeo::catalogMetaData('woman');
        return $this->getTemplate($catalog);
    }

    public function actionCollections($collection){
        $collection = Collections::getCollectionByIdent($collection);
        if($collection){
            $this->redirectCollection($collection);
            $collection = SiteSeo::collectionMetaData($collection,'woman');
            Yii::$app->params['active_collection'] = $collection;
            $searchData = new ProductSearch();
            $catalog = $searchData->search([
                'ProductSearch' => [
                    'visible' => 1,
                    'id_sex'  => 1,
                    'id_my_collection' => $collection->id_collection
                ]
            ],$this->per_page);
            return $this->getTemplate($catalog);
        }
        throw new \yii\web\NotFoundHttpException();
    }

    public function actionTypes($type){
        $type = Types::getByIdent($type);
        if($type){
            $searchData = new ProductSearch();
            $catalog = $searchData->search([
                'ProductSearch' => [
                    'id_type' => $type->id_type,
                    'visible' => 1,
                    'id_sex'  => 1,
                ]
            ],$this->per_page);
            SiteSeo::typeMetaData($type,'woman');
            return $this->getTemplate($catalog);
        }
        throw new \yii\web\NotFoundHttpException();
    }

    public function actionTypesCollection($type,$collection){
        $type = Types::getByIdent($type);
        $collection = Collections::getCollectionByIdent($collection);
        if($type && $collection){
            $this->redirectTypeCollection($type,$collection);
            $collection = SiteSeo::collectionTypesMetaData($type,$collection,'woman');
            Yii::$app->params['active_collection'] = $collection;
            Yii::$app->params['active_type'] = $type;
            $searchData = new ProductSearch();
            $catalog = $searchData->search([
                'ProductSearch' => [
                    'id_type' => $type->id_type,
                    'visible' => 1,
                    'id_my_collection' => $collection->id_collection,
                    'id_sex' => 1,
                ]
            ],$this->per_page);
            return $this->getTemplate($catalog);
        }
        throw new \yii\web\NotFoundHttpException();
    }
}