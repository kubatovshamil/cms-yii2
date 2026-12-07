<?php


namespace app\controllers;
use app\models\Collections;
use app\models\SiteSeo;
use Yii;
use app\models\Types;
use app\models\ProductSearch;

class ProductsController extends Controller
{
    public function actionIndex(){
        $searchData = new ProductSearch();
        $catalog = $searchData->search([
            'ProductSearch' => [
                'visible' => 1
            ]
        ],$this->per_page);
        SiteSeo::catalogMetaData();
        return $this->getTemplate($catalog);
    }

    public function actionCollections($collection){
        $collection = Collections::getCollectionByIdent($collection);
        if($collection){
            $this->redirectCollection($collection);
            $collection = SiteSeo::collectionMetaData($collection);
            Yii::$app->params['active_collection'] = $collection;
            $searchData = new ProductSearch();
            $catalog = $searchData->search([
                'ProductSearch' => [
                    'visible' => 1,
                    'id_my_collection' => $collection->id_collection
                ]
            ],$this->per_page);
            return $this->getTemplate($catalog);
        }

        throw new \yii\web\NotFoundHttpException();
    }

    public function actionTypesCollection($type,$collection){
        $type = Types::getByIdent($type);
        $collection = Collections::getCollectionByIdent($collection);
        if($type && $collection){
            $this->redirectTypeCollection($type,$collection);
            $collection = SiteSeo::collectionTypesMetaData($type,$collection);
            Yii::$app->params['active_collection'] = $collection;
            Yii::$app->params['active_type'] = $type;
            $searchData = new ProductSearch();
            $catalog = $searchData->search([
                'ProductSearch' => [
                    'id_type' => $type->id_type,
                    'visible' => 1,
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
                    'visible' => 1
                ]
            ],$this->per_page);
            SiteSeo::typeMetaData($type);
            return $this->getTemplate($catalog);
        }
        throw new \yii\web\NotFoundHttpException();
    }
}