<?php

namespace app\controllers;
use app\models\Collections;
use app\models\PrintProducts;
use app\models\Prints;
use app\models\SiteSeo;
use app\models\Sizes;
use app\models\Types;
use Yii;

class ProductController extends Controller
{
    public function actionProduct($ident){
        if($ident){
            $product = PrintProducts::findOne(['ident'=>$ident]);
            if(!$product){
                $product = PrintProducts::findOne(['url'=>$ident]);
            }
            if($product){
                $this->redirectProduct($product,$ident);
                $print = Prints::findOne(['id_print'=>$product->id_print]);
                $sizes = Sizes::find()->asArray()->all();
                $types = Types::find()->all();
                $collection = Collections::findOne(['id_collection'=>$print->id_my_collection]);
                $sex = '';
                if($product->id_sex == 1){
                    $sex = 'woman';
                }elseif ($product->id_sex == 2){
                    $sex = 'men';
                }
                $product = SiteSeo::productMetaData($product,$print,$sex);
                return $this->render('@app/views/'.Yii::$app->params['theme'].'/product/product',[
                    'product' => $product,
                    'print' => $print,
                    'sizes' => $sizes,
                    'types' => $types,
                    'collection' => $collection,
                    'sex' => $product->id_sex
                ]);
            }
        }
        throw new \yii\web\NotFoundHttpException();
    }

    public function actionSexIdent($sex,$ident){
        if($sex  && $ident){
            $sex_list = [
                'men' => '2',
                'woman' => '1',
                'boy' => '2',
                'girl' => '1'
            ];
            $product = PrintProducts::findOne(['ident'=>$ident,'id_sex' => isset($sex_list[$sex]) ? $sex_list[$sex] : 2]);
            if(!$product){
                $product = PrintProducts::findOne(['url'=>$ident,'id_sex' => isset($sex_list[$sex]) ? $sex_list[$sex] : 2]);
            }
            if($product){
                $this->redirectSexProduct($product,$sex,$ident);
                $print = Prints::findOne(['id_print'=>$product->id_print]);
                $sizes = Sizes::find()->asArray()->all();
                $types = Types::find()->all();
                $collection = Collections::findOne(['id_collection'=>$print->id_my_collection]);
                $product = SiteSeo::productMetaData($product,$print,$sex);
                return $this->render('@app/views/'.Yii::$app->params['theme'].'/product/product',[
                    'product' => $product,
                    'print' => $print,
                    'sizes' => $sizes,
                    'types' => $types,
                    'collection' => $collection,
                    'sex' => $sex
                ]);
            }
        }
        throw new \yii\web\NotFoundHttpException();
    }

    public function actionProductByModel($model)
    {
        if($model){
            $print = Prints::findOne(['id_print'=>$model->id_print]);
            $sizes = Sizes::find()->asArray()->all();
            $types = Types::find()->all();
            $collection = Collections::findOne(['id_collection'=>$print->id_my_collection]);
            return $this->render('@app/views/'.Yii::$app->params['theme'].'/product/product',[
                'product' => $model,
                'print' => $print,
                'sizes' => $sizes,
                'types' => $types,
                'collection' => $collection,
                'sex' => $model->id_sex
            ]);
        }
        throw new \yii\web\NotFoundHttpException();
    }

}