<?php

namespace app\controllers;
use app\models\Collections;
use app\models\ProductSearch;
use app\models\SiteSeo;
use app\models\Types;
use Yii;

class ProductsBoyController extends Controller
{
    public function actionIndex(){
        $searchData = new ProductSearch();
        $catalog = $searchData->search([
            'ProductSearch' => [
                'is18plus' => 0,
                'visible' => 1,
                'id_sex' => 2,
                'children' => 1,
            ]
        ],$this->per_page);
        SiteSeo::catalogMetaData('boy');
        return $this->getTemplate($catalog);
    }

    public function actionCollections($collection){
        Yii::$app->params['active_collection'] = $collection;
        $collection = Collections::getCollectionByIdent($collection);
        if($collection){
            $this->redirectCollection($collection);
            $collection = SiteSeo::collectionMetaData($collection,'boy');
            Yii::$app->params['active_collection'] = $collection;
            $searchData = new ProductSearch();
            $catalog = $searchData->search([
                'ProductSearch' => [
                    'visible' => 1,
                    'id_my_collection' => $collection->id_collection,
                    'is18plus' => 0,
                    'id_sex' => 2,
                    'children' => 1,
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
                    'is18plus' => 0,
                    'id_sex' => 2,
                    'children' => 1,
                ]
            ],$this->per_page);
            SiteSeo::typeMetaData($type,'boy');
            return $this->getTemplate($catalog);
        }
        throw new \yii\web\NotFoundHttpException();
    }

    public function actionTypesCollection($type,$collection){
        $type = Types::getByIdent($type);
        $collection = Collections::getCollectionByIdent($collection);
        if($type && $collection){
            $this->redirectTypeCollection($type,$collection);
            $collection = SiteSeo::collectionTypesMetaData($type,$collection,'boy');
            Yii::$app->params['active_collection'] = $collection;
            Yii::$app->params['active_type'] = $type;
            $searchData = new ProductSearch();
            $catalog = $searchData->search([
                'ProductSearch' => [
                    'id_type' => $type->id_type,
                    'visible' => 1,
                    'id_my_collection' => $collection->id_collection,
                    'is18plus' => 0,
                    'id_sex' => 2,
                    'children' => 1,
                ]
            ],$this->per_page);
            return $this->getTemplate($catalog);
        }
        throw new \yii\web\NotFoundHttpException();
    }
}